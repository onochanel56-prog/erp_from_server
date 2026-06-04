<?php
// ============================================================
// api/api_o2b.php  —  Online-to-Branch API
// วางไฟล์นี้ที่: erp/api/api_o2b.php
// ============================================================
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
date_default_timezone_set('Asia/Vientiane');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ── DB Connection (เหมือนกันทุก API ใน ERP) ─────────────────
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB connection failed']);
    exit;
}
$conn->set_charset('utf8mb4');

// ── Router ───────────────────────────────────────────────────
// รองรับทั้ง GET params, POST form-data และ POST JSON body
$action = $_GET['action'] ?? $_POST['action'] ?? '';
if (!$action && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawBody = file_get_contents('php://input');
    if ($rawBody) {
        $jsonBody = json_decode($rawBody, true);
        $action   = $jsonBody['action'] ?? '';
        $GLOBALS['_JSON_BODY'] = $jsonBody ?? [];
    }
}

switch ($action) {
    case 'create':  handleCreate();  break;
    case 'list':    handleList();    break;
    case 'detail':  handleDetail();  break;
    case 'close':   handleClose();   break;
    case 'cancel':  handleCancel();  break;
    default:
        echo json_encode(['status' => 'error', 'message' => 'Unknown action: ' . $action]);
}

$conn->close();

// ═══════════════════════════════════════════════════════════
//  CREATE  —  ทีมออนไลน์สร้างเคสใหม่ (POST multipart/form-data)
// ═══════════════════════════════════════════════════════════
function handleCreate() {
    global $conn;

    // รองรับทั้ง JSON body และ form-data
    if (empty($_POST)) {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? [];
    } else {
        $data = $_POST;
    }

    // Validate required fields
    $customer_name = trim($data['customer_name'] ?? '');
    $branch_code   = trim($data['branch_code']   ?? '');
    $created_by    = intval($data['created_by']   ?? 0);
    if (!$customer_name || !$branch_code || !$created_by) {
        echo json_encode(['status' => 'error', 'message' => 'ຂໍ້ມູນບໍ່ຄົບ: ຕ້ອງການ customer_name, branch_code, created_by']);
        return;
    }

    $phone          = $conn->real_escape_string(trim($data['phone']        ?? ''));
    $product_name   = $conn->real_escape_string(trim($data['product_name'] ?? ''));
    $visit_type     = in_array($data['visit_type'] ?? '', ['Deposit','Walk-in']) ? $data['visit_type'] : 'Walk-in';
    $deposit_amount = floatval($data['deposit_amount'] ?? 0);
    $remark         = $conn->real_escape_string(trim($data['remark'] ?? ''));
    $customer_name  = $conn->real_escape_string($customer_name);
    $branch_code    = $conn->real_escape_string($branch_code);

    // สร้าง order_code แบบ OTB-YYYYMMDD-XXXX
    // ใช้ MAX แทน COUNT เพื่อป้องกัน duplicate เมื่อมีการลบ record
    $today    = date('Ymd');
    $prefix   = 'OTB-' . $today . '-';
    $maxSql   = "SELECT MAX(CAST(SUBSTRING(order_code, -4) AS UNSIGNED)) AS max_seq
                 FROM online_orders
                 WHERE order_code LIKE '{$prefix}%'";
    $maxRes   = $conn->query($maxSql);
    $maxSeq   = $maxRes ? (int)($maxRes->fetch_assoc()['max_seq'] ?? 0) : 0;
    $seq      = $maxSeq + 1;
    $order_code = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

    $conn->begin_transaction();
    try {
        $sql = "INSERT INTO online_orders
                  (order_code, customer_name, phone, branch_code, product_name,
                   visit_type, deposit_amount, remark, status, created_by)
                VALUES
                  ('$order_code','$customer_name','$phone','$branch_code','$product_name',
                   '$visit_type', $deposit_amount, '$remark', 'Pending', $created_by)";
        $conn->query($sql);
        $order_id = $conn->insert_id;

        // บันทึก Audit Log
        $conn->query("INSERT INTO order_status_logs (order_id, old_status, new_status, changed_by, note)
                      VALUES ($order_id, NULL, 'Pending', $created_by, 'ສ້າງເຄດໃໝ່')");

        // อัปโหลดรูปภาพ (ถ้ามี) — ใช้ DOCUMENT_ROOT เพื่อไม่ต้องพึ่ง absolute path
        $docRoot       = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
        $baseUploadDir = $docRoot . '/erp/uploads/o2b/';
        $uploadDir     = $baseUploadDir . $order_id . '/';

        $uploadErrors  = [];
        $uploadedImages = [];

        // สร้าง folder + บังคับ permission 0777 ให้ Apache เขียนได้
        if (!is_dir($baseUploadDir)) mkdir($baseUploadDir, 0777, true);
        if (!is_dir($uploadDir))     mkdir($uploadDir,     0777, true);
        // chmod แบบ recursive — แก้กรณี folder มีอยู่แล้วแต่ permission ไม่พอ
        @chmod($baseUploadDir, 0777);
        @chmod($uploadDir,     0777);

        if (!empty($_FILES['images']['name'][0])) {

            // ตรวจสอบว่า folder เขียนได้จริง (หลัง chmod แล้ว)
            if (!is_writable($uploadDir)) {
                $uploadErrors[] = 'Upload folder not writable even after chmod: ' . $uploadDir;
            } else {
                $types      = $_FILES['images']['type'];
                $tmp_names  = $_FILES['images']['tmp_name'];
                $names      = $_FILES['images']['name'];
                $sizes      = $_FILES['images']['size'];
                $imageTypes = $_POST['image_types'] ?? [];

                foreach ($tmp_names as $i => $tmp) {
                    if (!is_uploaded_file($tmp)) continue;

                    // ตรวจ MIME จาก content จริง (ไม่เชื่อ browser)
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime  = $finfo->file($tmp);
                    $allowedMime = ['image/jpeg','image/png','image/gif','image/webp','image/heic'];
                    if (!in_array($mime, $allowedMime)) {
                        $uploadErrors[] = 'Skipped (invalid type): ' . $names[$i] . ' → ' . $mime;
                        continue;
                    }
                    if ($sizes[$i] > 10 * 1024 * 1024) {
                        $uploadErrors[] = 'Skipped (too large): ' . $names[$i];
                        continue;
                    }

                    // ตั้งชื่อไฟล์ปลอดภัย
                    $extMap   = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp','image/heic'=>'heic'];
                    $ext      = $extMap[$mime] ?? pathinfo($names[$i], PATHINFO_EXTENSION) ?: 'jpg';
                    $safeName = date('YmdHis') . '_' . $i . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $dest     = $uploadDir . $safeName;

                    if (move_uploaded_file($tmp, $dest)) {
                        @chmod($dest, 0644);
                        // เก็บเป็น absolute web path: /erp/uploads/o2b/{id}/file.jpg
                        // ใช้งานได้ทุก page ไม่ขึ้นกับ relative path
                        $webRoot = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
                        $relPath  = $conn->real_escape_string($webRoot . '/uploads/o2b/' . $order_id . '/' . $safeName);
                        $safeOrig = $conn->real_escape_string($names[$i]);
                        $imgType  = $conn->real_escape_string($imageTypes[$i] ?? 'other');
                        $sz       = intval($sizes[$i]);
                        $safeMime = $conn->real_escape_string($mime);
                        $conn->query("INSERT INTO order_images
                                      (order_id, image_path, file_name, file_size, mime_type, image_type, uploaded_by)
                                      VALUES ($order_id, '$relPath', '$safeOrig', $sz, '$safeMime', '$imgType', $created_by)");
                        $uploadedImages[] = $relPath;
                    } else {
                        $uploadErrors[] = 'move_uploaded_file failed: ' . $names[$i] . ' → ' . $dest;
                    }
                }
            }
        }

        $conn->commit();
        echo json_encode([
            'status'          => 'success',
            'order_id'        => $order_id,
            'order_code'      => $order_code,
            'uploaded_images' => count($uploadedImages),
            'upload_errors'   => $uploadErrors,
            'debug' => [                                        // ลบ block นี้หลัง debug เสร็จ
                'upload_dir'   => $uploadDir,
                'is_writable'  => is_writable($uploadDir),
                'doc_root'     => $_SERVER['DOCUMENT_ROOT'],
                'script_name'  => $_SERVER['SCRIPT_NAME'],
                'web_root'     => rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/'),
                'sample_url'   => rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/') . '/uploads/o2b/' . $order_id . '/sample.jpg',
                'saved_paths'  => $uploadedImages,
            ],
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ═══════════════════════════════════════════════════════════
//  LIST  —  ดึงรายการ (GET)
//  Query params: branch_code, status, limit, offset, search
// ═══════════════════════════════════════════════════════════
function handleList() {
    global $conn;

    $branch_code = $conn->real_escape_string($_GET['branch_code'] ?? '');
    $status      = in_array($_GET['status'] ?? '', ['Pending','Completed','Cancelled','all'])
                   ? ($_GET['status'] === 'all' ? '' : $_GET['status']) : 'Pending';
    $search      = $conn->real_escape_string($_GET['search'] ?? '');
    $limit       = max(1, min(200, intval($_GET['limit']  ?? 50)));
    $offset      = max(0, intval($_GET['offset'] ?? 0));

    $where = ['1=1'];
    if ($branch_code) $where[] = "o.branch_code = '$branch_code'";
    if ($status)      $where[] = "o.status = '$status'";
    if ($search)      $where[] = "(o.customer_name LIKE '%$search%' OR o.phone LIKE '%$search%' OR o.order_code LIKE '%$search%' OR o.invoice_number LIKE '%$search%')";

    $whereStr = implode(' AND ', $where);

    $sql = "SELECT
              o.order_id, o.order_code, o.customer_name, o.phone,
              o.branch_code, o.product_name, o.visit_type,
              o.deposit_amount, o.status, o.remark,
              o.invoice_number, o.created_at, o.completed_at,
              u.name AS created_by_name,
              COUNT(img.image_id) AS image_count
            FROM online_orders o
            LEFT JOIN users u       ON u.id = o.created_by
            LEFT JOIN order_images img ON img.order_id = o.order_id
            WHERE $whereStr
            GROUP BY o.order_id
            ORDER BY o.created_at DESC
            LIMIT $limit OFFSET $offset";

    $result = $conn->query($sql);
    $rows   = [];
    if ($result) while ($r = $result->fetch_assoc()) {
        $r['deposit_amount'] = floatval($r['deposit_amount']);
        $rows[] = $r;
    }

    // นับรวม
    $countSql = "SELECT COUNT(*) AS total FROM online_orders o WHERE $whereStr";
    $cr  = $conn->query($countSql);
    $tot = $cr ? intval($cr->fetch_assoc()['total']) : 0;

    echo json_encode(['status' => 'success', 'data' => $rows, 'total' => $tot]);
}

// ═══════════════════════════════════════════════════════════
//  DETAIL  —  ดูรายละเอียดพร้อมรูปภาพ (GET ?order_id=X)
// ═══════════════════════════════════════════════════════════
function handleDetail() {
    global $conn;

    $order_id = intval($_GET['order_id'] ?? 0);
    if (!$order_id) { echo json_encode(['status' => 'error', 'message' => 'Missing order_id']); return; }

    $sql = "SELECT o.*, u.name AS created_by_name, cb.name AS closed_by_name
            FROM online_orders o
            LEFT JOIN users u  ON u.id  = o.created_by
            LEFT JOIN users cb ON cb.id = o.closed_by
            WHERE o.order_id = $order_id LIMIT 1";
    $res  = $conn->query($sql);
    if (!$res || !($order = $res->fetch_assoc())) {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']); return;
    }
    $order['deposit_amount'] = floatval($order['deposit_amount']);

    // ดึงรูปภาพ
    $imgSql = "SELECT image_id, image_path, file_name, image_type, uploaded_at
               FROM order_images WHERE order_id = $order_id ORDER BY uploaded_at ASC";
    $imgRes = $conn->query($imgSql);
    $images = [];
    if ($imgRes) while ($img = $imgRes->fetch_assoc()) $images[] = $img;
    $order['images'] = $images;

    echo json_encode(['status' => 'success', 'data' => $order]);
}

// ═══════════════════════════════════════════════════════════
//  CLOSE  —  สาขาปิดเคส + กรอก Invoice (POST JSON)
// ═══════════════════════════════════════════════════════════
function handleClose() {
    global $conn;

    // ใช้ body ที่ Router parse ไว้แล้ว (ป้องกัน php://input อ่านซ้ำแล้วว่าง)
    $data = $GLOBALS['_JSON_BODY'] ?? [];
    if (empty($data)) {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
    }

    $order_id      = intval($data['order_id']      ?? 0);
    $invoice_number = trim($data['invoice_number'] ?? '');
    $closed_by     = intval($data['closed_by']      ?? 0);

    if (!$order_id || !$invoice_number || !$closed_by) {
        echo json_encode(['status' => 'error', 'message' => 'ຂໍ້ມູນບໍ່ຄົບ: ຕ້ອງການ order_id, invoice_number, closed_by']);
        return;
    }

    $safe_invoice = $conn->real_escape_string($invoice_number);

    $conn->begin_transaction();
    try {
        // ตรวจสอบว่ายังเป็น Pending อยู่ + lock row
        $check = $conn->query("SELECT status FROM online_orders WHERE order_id = $order_id FOR UPDATE");
        if (!$check || !($row = $check->fetch_assoc())) throw new Exception('Order not found');
        if ($row['status'] !== 'Pending') throw new Exception('ເຄດນີ້ status ເປັນ ' . $row['status'] . ' ແລ້ວ ບໍ່ສາມາດປິດໄດ້');

        $conn->query("UPDATE online_orders
                      SET invoice_number = '$safe_invoice',
                          status         = 'Completed',
                          closed_by      = $closed_by,
                          completed_at   = NOW()
                      WHERE order_id = $order_id");

        $conn->query("INSERT INTO order_status_logs (order_id, old_status, new_status, changed_by, note)
                      VALUES ($order_id, 'Pending', 'Completed', $closed_by, 'Invoice: $safe_invoice')");

        $conn->commit();
        echo json_encode(['status' => 'success', 'order_id' => $order_id, 'invoice_number' => $invoice_number]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

// ═══════════════════════════════════════════════════════════
//  CANCEL  —  ยกเลิกเคส (POST JSON)
// ═══════════════════════════════════════════════════════════
function handleCancel() {
    global $conn;

    $data = $GLOBALS['_JSON_BODY'] ?? [];
    if (empty($data)) {
        $raw  = file_get_contents('php://input');
        $data = json_decode($raw, true) ?? $_POST;
    }

    $order_id   = intval($data['order_id'] ?? 0);
    $changed_by = intval($data['changed_by'] ?? 0);
    $note       = $conn->real_escape_string(trim($data['note'] ?? 'ຍົກເລີກໂດຍ Admin'));

    if (!$order_id || !$changed_by) {
        echo json_encode(['status' => 'error', 'message' => 'Missing order_id or changed_by']); return;
    }

    $check = $conn->query("SELECT status FROM online_orders WHERE order_id = $order_id LIMIT 1");
    if (!$check || !($row = $check->fetch_assoc())) { echo json_encode(['status' => 'error', 'message' => 'Order not found']); return; }
    if ($row['status'] === 'Completed') { echo json_encode(['status' => 'error', 'message' => 'ເຄດທີ່ Completed ແລ້ວ ບໍ່ສາມາດຍົກເລີກໄດ້']); return; }

    $conn->query("UPDATE online_orders SET status = 'Cancelled' WHERE order_id = $order_id");
    $conn->query("INSERT INTO order_status_logs (order_id, old_status, new_status, changed_by, note)
                  VALUES ($order_id, '{$row['status']}', 'Cancelled', $changed_by, '$note')");

    echo json_encode(['status' => 'success', 'order_id' => $order_id]);
}
