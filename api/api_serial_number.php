<?php
// ============================================================
// LTH ERP — api_serial_number.php  (v3)
// ============================================================
ob_start(); // buffer all output — ປ້ອງກັນ PHP warnings corrupt JSON
error_reporting(0);
ini_set('display_errors', '0');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");
date_default_timezone_set("Asia/Vientiane");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ── DB Connection ─────────────────────────────────────────────
$host = "localhost";
$user = "root";
$pass = "1234";
$db   = "lth_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed: " . $conn->connect_error]);
    exit;
}
$conn->set_charset("utf8mb4");

// ── Router ────────────────────────────────────────────────────
$input  = json_decode(file_get_contents("php://input"), true) ?? [];
$action = $input['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_items':    getActiveItems($conn);          break;
    case 'generate':     generateSN($conn, $input);      break;
    case 'mark_printed': markPrinted($conn, $input);     break;
    case 'search':       searchSN($conn, $input);        break;
    case 'void':         voidSN($conn, $input);          break;
    case 'get_by_ids':   getByIds($conn, $input);        break;
    default:
        echo json_encode(["status" => "error", "message" => "Unknown action: " . htmlspecialchars($action)]);
}
$conn->close();

// ══════════════════════════════════════════════════════════════
// 1. GET ACTIVE ITEMS  —  ດຶງລາຍການ Item Code ທັງໝົດ
// ══════════════════════════════════════════════════════════════
function getActiveItems($conn) {
    $sql = "SELECT
                ItemCode,
                Description,
                BrandID,
                ModelID,
                ColorID,
                ItemTypeID,
                StockByIMEI
            FROM lth_product_items
            WHERE Status = 'Active'
            ORDER BY BrandID, ItemCode";

    $res = $conn->query($sql);
    if (!$res) {
        echo json_encode(["status" => "error", "message" => "Query failed: " . $conn->error]);
        return;
    }
    $rows = [];
    while ($row = $res->fetch_assoc()) $rows[] = $row;
    echo json_encode(["status" => "ok", "count" => count($rows), "data" => $rows]);
}

// ══════════════════════════════════════════════════════════════
// 2. GENERATE SN  —  ສ້າງ Serial Number ໃໝ່
// Format: YYYYMMDDxxxx  e.g. 202606020001
// Running per-day (global, all items share same counter per day)
// ══════════════════════════════════════════════════════════════
function generateSN($conn, $input) {
    $item_code  = trim($input['item_code']  ?? '');
    $quantity   = intval($input['quantity'] ?? 0);
    $created_by = trim($input['created_by'] ?? 'system');

    if ($item_code === '') {
        echo json_encode(["status" => "error", "message" => "ກະລຸນາເລືອກ Item Code"]);
        return;
    }
    if ($quantity < 1 || $quantity > 1000) {
        echo json_encode(["status" => "error", "message" => "ຈຳນວນຕ້ອງຢູ່ລະຫວ່າງ 1-1000"]);
        return;
    }

    // ── ກວດ Item Code ມີໃນ DB
    $chk = $conn->prepare("SELECT ItemCode FROM lth_product_items WHERE ItemCode = ? AND Status = 'Active' LIMIT 1");
    if (!$chk) {
        echo json_encode(["status" => "error", "message" => "DB prepare error: " . $conn->error]);
        return;
    }
    $chk->bind_param("s", $item_code);
    $chk->execute();
    $chk_found = $chk->get_result()->fetch_assoc();
    $chk->close();
    if (!$chk_found) {
        echo json_encode(["status" => "error", "message" => "Item Code ບໍ່ພົບ ຫຼື ບໍ່ Active"]);
        return;
    }

    // ── ກວດວ່າ table lth_serial_numbers ມີຢູ່
    $tbl = $conn->query("SHOW TABLES LIKE 'lth_serial_numbers'");
    if (!$tbl || $tbl->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "Table 'lth_serial_numbers' ຍັງບໍ່ໄດ້ສ້າງ — ກະລຸນາ run sn_migration.sql ກ່ອນ"]);
        return;
    }

    $date_part = date('Ymd');   // e.g. 20260602
    $like_pat  = $date_part . '%';

    // ── ໃຊ້ Transaction ແທນ LOCK TABLES (compatible ກັບ prepared stmt)
    $conn->begin_transaction();

    try {
        // ຫາ running max ຂອງວັນນີ້ (ທຸກ Item) ດ້ວຍ FOR UPDATE
        $last_res = $conn->query(
            "SELECT Serial_Number FROM lth_serial_numbers
             WHERE Serial_Number LIKE '$like_pat'
               AND Serial_Number REGEXP '^[0-9]{12}$'
             ORDER BY Serial_Number DESC
             LIMIT 1
             FOR UPDATE"
        );
        $last_row = $last_res ? $last_res->fetch_assoc() : null;
        $running  = $last_row ? intval(substr($last_row['Serial_Number'], 8)) : 0;

        // ── Generate SN list
        $generated = [];
        for ($i = 0; $i < $quantity; $i++) {
            $running++;
            if ($running > 9999) {
                $conn->rollback();
                echo json_encode(["status" => "error", "message" => "SN ຂອງວັນນີ້ເຕັມ (max 9999/day)"]);
                return;
            }
            $generated[] = $date_part . str_pad($running, 4, '0', STR_PAD_LEFT);
        }

        // ── ກວດ duplicate (safety)
        $ph = implode(',', array_fill(0, count($generated), '?'));
        $dup = $conn->prepare("SELECT Serial_Number FROM lth_serial_numbers WHERE Serial_Number IN ($ph)");
        $dup->bind_param(str_repeat('s', count($generated)), ...$generated);
        $dup->execute();
        $dup_res = $dup->get_result();
        $dups = [];
        while ($r = $dup_res->fetch_assoc()) $dups[$r['Serial_Number']] = true;
        $dup->close();

        $generated = array_values(array_filter($generated, fn($sn) => !isset($dups[$sn])));
        if (count($generated) < $quantity) {
            $conn->rollback();
            echo json_encode(["status" => "error", "message" => "SN ຊ້ຳ ກະລຸນາລອງໃໝ່"]);
            return;
        }

        // ── INSERT batch
        $vals  = implode(',', array_fill(0, count($generated), '(?,?,?,?)'));
        $ins   = $conn->prepare("INSERT INTO lth_serial_numbers (Item_Code, Serial_Number, Status, Generated_By) VALUES $vals");
        $types = str_repeat('ssss', count($generated));
        $args  = [];
        foreach ($generated as $sn) {
            $args[] = $item_code; $args[] = $sn;
            $args[] = 'Generated'; $args[] = $created_by;
        }
        $ins->bind_param($types, ...$args);

        if (!$ins->execute()) {
            $err = $ins->error;
            $ins->close();
            $conn->rollback();
            echo json_encode(["status" => "error", "message" => "Insert failed: $err"]);
            return;
        }
        $first_id = $conn->insert_id;
        $ins->close();
        $conn->commit();

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => "Transaction error: " . $e->getMessage()]);
        return;
    }

    // ── ດຶງ records ທີ່ insert ໄປ return
    $id_list = range($first_id, $first_id + count($generated) - 1);
    $ph_sel  = implode(',', array_fill(0, count($id_list), '?'));
    $sel = $conn->prepare(
        "SELECT s.SN_ID, s.Item_Code, s.Serial_Number, s.Status,
                s.Generated_Date, s.Generated_By,
                p.Description AS Item_Name, p.BrandID AS Brand, p.ModelID AS Model
         FROM lth_serial_numbers s
         LEFT JOIN lth_product_items p ON p.ItemCode = s.Item_Code
         WHERE s.SN_ID IN ($ph_sel)
         ORDER BY s.SN_ID"
    );
    $sel->bind_param(str_repeat('i', count($id_list)), ...$id_list);
    $sel->execute();
    $rows = [];
    $res2 = $sel->get_result();
    while ($r = $res2->fetch_assoc()) $rows[] = $r;
    $sel->close();

    echo json_encode([
        "status"  => "ok",
        "message" => "ສ້າງ SN ສຳເລັດ " . count($rows) . " ລາຍການ",
        "data"    => $rows
    ]);
}

// ══════════════════════════════════════════════════════════════
// 3. MARK PRINTED  —  ອັບເດດ Status → Printed
// ══════════════════════════════════════════════════════════════
function markPrinted($conn, $input) {
    $ids = $input['sn_ids']    ?? [];
    $by  = $input['printed_by'] ?? 'system';

    if (empty($ids)) {
        echo json_encode(["status" => "error", "message" => "ບໍ່ມີ SN_ID"]);
        return;
    }

    $now = date('Y-m-d H:i:s');
    $ph  = implode(',', array_fill(0, count($ids), '?'));
    $st  = $conn->prepare(
        "UPDATE lth_serial_numbers
         SET Status = 'Printed', Printed_Date = ?, Printed_By = ?
         WHERE SN_ID IN ($ph) AND Status = 'Generated'"
    );
    $types = 'ss' . str_repeat('i', count($ids));
    $args  = array_merge([$now, $by], array_map('intval', $ids));
    $st->bind_param($types, ...$args);
    $st->execute();
    $affected = $st->affected_rows;
    $st->close();

    echo json_encode(["status" => "ok", "affected" => $affected]);
}

// ══════════════════════════════════════════════════════════════
// 4. SEARCH SN  —  ຄົ້ນຫາດ້ວຍ filter
// ══════════════════════════════════════════════════════════════
function searchSN($conn, $input) {
    $item_code  = trim($input['item_code']  ?? '');
    $sn_keyword = trim($input['sn_keyword'] ?? '');
    $status     = trim($input['status']     ?? '');
    $date_from  = trim($input['date_from']  ?? '');
    $date_to    = trim($input['date_to']    ?? '');
    $limit      = min(intval($input['limit'] ?? 200), 500);

    $where  = ['1=1'];
    $types  = '';
    $params = [];

    if ($item_code  !== '') { $where[] = 's.Item_Code = ?';             $types .= 's'; $params[] = $item_code; }
    if ($sn_keyword !== '') { $where[] = 's.Serial_Number LIKE ?';      $types .= 's'; $params[] = "%$sn_keyword%"; }
    if ($status     !== '') { $where[] = 's.Status = ?';                $types .= 's'; $params[] = $status; }
    if ($date_from  !== '') { $where[] = 'DATE(s.Generated_Date) >= ?'; $types .= 's'; $params[] = $date_from; }
    if ($date_to    !== '') { $where[] = 'DATE(s.Generated_Date) <= ?'; $types .= 's'; $params[] = $date_to; }

    $sql = "SELECT
                s.SN_ID, s.Item_Code, s.Serial_Number, s.Status,
                s.Generated_Date, s.Generated_By,
                s.Printed_Date, s.Printed_By,
                p.Description AS Item_Name, p.BrandID AS Brand
            FROM lth_serial_numbers s
            LEFT JOIN lth_product_items p ON p.ItemCode = s.Item_Code
            WHERE " . implode(' AND ', $where) . "
            ORDER BY s.SN_ID DESC
            LIMIT $limit";

    $st = $conn->prepare($sql);
    if ($types !== '') $st->bind_param($types, ...$params);
    $st->execute();
    $res  = $st->get_result();
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $st->close();

    echo json_encode(["status" => "ok", "count" => count($rows), "data" => $rows]);
}

// ══════════════════════════════════════════════════════════════
// 5. VOID SN  —  ຍົກເລີກ SN
// ══════════════════════════════════════════════════════════════
function voidSN($conn, $input) {
    $ids    = $input['sn_ids']  ?? [];
    $by     = $input['void_by'] ?? 'system';
    $remark = trim($input['remark'] ?? '');

    if (empty($ids)) {
        echo json_encode(["status" => "error", "message" => "ບໍ່ມີ SN_ID"]);
        return;
    }

    $now = date('Y-m-d H:i:s');
    $ph  = implode(',', array_fill(0, count($ids), '?'));
    $st  = $conn->prepare(
        "UPDATE lth_serial_numbers
         SET Status = 'Void', Void_Date = ?, Void_By = ?, Remark = ?
         WHERE SN_ID IN ($ph)"
    );
    $types = 'sss' . str_repeat('i', count($ids));
    $args  = array_merge([$now, $by, $remark], array_map('intval', $ids));
    $st->bind_param($types, ...$args);
    $st->execute();
    $affected = $st->affected_rows;
    $st->close();

    echo json_encode(["status" => "ok", "affected" => $affected]);
}

// ══════════════════════════════════════════════════════════════
// 6. GET BY IDs  —  ດຶງ SN ສຳລັບ Reprint
// ══════════════════════════════════════════════════════════════
function getByIds($conn, $input) {
    $ids = $input['sn_ids'] ?? [];
    if (empty($ids)) {
        echo json_encode(["status" => "error", "message" => "ບໍ່ມີ SN_ID"]);
        return;
    }

    $ph = implode(',', array_fill(0, count($ids), '?'));
    $st = $conn->prepare(
        "SELECT s.SN_ID, s.Item_Code, s.Serial_Number, s.Status,
                s.Generated_Date, s.Generated_By,
                s.Printed_Date, s.Printed_By,
                p.Description AS Item_Name, p.BrandID AS Brand, p.ModelID AS Model
         FROM lth_serial_numbers s
         LEFT JOIN lth_product_items p ON p.ItemCode = s.Item_Code
         WHERE s.SN_ID IN ($ph)
         ORDER BY s.SN_ID"
    );
    $st->bind_param(str_repeat('i', count($ids)), ...array_map('intval', $ids));
    $st->execute();
    $rows = [];
    $res  = $st->get_result();
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $st->close();

    echo json_encode(["status" => "ok", "data" => $rows]);
}
