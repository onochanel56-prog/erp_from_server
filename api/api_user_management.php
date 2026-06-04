<?php
/**
 * api_user_management.php
 * CRUD สำหรับจัดการ Users — เฉพาะ management role
 *
 * GET  ?action=list&search=&dept=&role=&status=&page=1
 * GET  ?action=depts   → distinct departments
 * POST {action:'save', ...}          → create/update
 * POST {action:'toggle_status', id}  → active ↔ inactive
 * POST {action:'reset_password', id, password}
 * POST {action:'delete', id}         → hard delete (ระวัง)
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$conn = new mysqli('localhost','root','1234','lth_db');
$conn->set_charset('utf8mb4');
if ($conn->connect_error) { echo json_encode(['status'=>'error','message'=>'DB error']); exit; }

function e($c,$v){ return $c->real_escape_string(trim($v??'')); }
function ok($d=null,$m=''){ echo json_encode(['status'=>'success','data'=>$d,'message'=>$m],JSON_UNESCAPED_UNICODE); }
function err($m){ echo json_encode(['status'=>'error','message'=>$m]); }

// ══ GET ═══════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? 'list';

    // departments list
    if ($action === 'depts') {
        $r = $conn->query("SELECT DISTINCT department FROM users WHERE department IS NOT NULL AND department != '' ORDER BY department");
        $d = [];
        while ($row = $r->fetch_assoc()) $d[] = $row['department'];
        ok($d); exit;
    }

    // user list (paginated)
    $search = e($conn, $_GET['search'] ?? '');
    $dept   = e($conn, $_GET['dept']   ?? '');
    $role   = e($conn, $_GET['role']   ?? '');
    $status = e($conn, $_GET['status'] ?? '');
    $page   = max(1, (int)($_GET['page'] ?? 1));
    $limit  = 20;
    $offset = ($page - 1) * $limit;

    $where = "WHERE 1=1";
    if ($search) $where .= " AND (name LIKE '%$search%' OR username LIKE '%$search%' OR staff_code LIKE '%$search%' OR phone LIKE '%$search%')";
    if ($dept)   $where .= " AND department = '$dept'";
    if ($role)   $where .= " AND role = '$role'";
    if ($status) $where .= " AND status = '$status'";

    // Total count
    $cnt = $conn->query("SELECT COUNT(*) AS c FROM users $where");
    $total = $cnt->fetch_assoc()['c'];

    // Users (no password)
    $r = $conn->query("SELECT id, staff_code, username, name, role, department,
                              position, branch, business_unit, phone, status, created_at
                       FROM users $where
                       ORDER BY created_at DESC
                       LIMIT $limit OFFSET $offset");
    $users = [];
    while ($row = $r->fetch_assoc()) $users[] = $row;

    // Stats
    $stats_r = $conn->query("SELECT role, status, COUNT(*) AS c FROM users GROUP BY role, status");
    $stats = [];
    while ($row = $stats_r->fetch_assoc()) $stats[] = $row;

    ok(['users'=>$users, 'total'=>$total, 'page'=>$page, 'pages'=>ceil($total/$limit), 'stats'=>$stats]);
    exit;
}

// ══ POST ══════════════════════════════════════════════════════
$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $body['action'] ?? '';

// ── save (create / update) ────────────────────────────────────
if ($action === 'save') {
    $id          = (int)($body['id'] ?? 0);
    $staff_code  = e($conn, $body['staff_code']  ?? '');
    $username    = e($conn, $body['username']     ?? '');
    $name        = e($conn, $body['name']         ?? '');
    $role        = e($conn, $body['role']         ?? 'staff');
    $dept        = e($conn, $body['department']   ?? '');
    $position    = e($conn, $body['position']     ?? '');
    $branch      = e($conn, $body['branch']       ?? '');
    $bu          = e($conn, $body['business_unit']?? '');
    $phone       = e($conn, $body['phone']        ?? '');
    $status      = e($conn, $body['status']       ?? 'active');
    $password    = $body['password'] ?? '';

    if (!$username || !$name) { err('username และ name ต้องกรอก'); exit; }

    if ($id > 0) {
        // UPDATE
        $set = "staff_code='$staff_code', name='$name', role='$role',
                department='$dept', position='$position', branch='$branch',
                business_unit='$bu', phone='$phone', status='$status'";
        // Update password only if provided
        if (!empty($password)) {
            $pass_val = $conn->real_escape_string($password);
            $set .= ", password='$pass_val'";
        }
        // Check username unique (exclude self)
        $chk = $conn->query("SELECT id FROM users WHERE username='$username' AND id != $id");
        if ($chk && $chk->num_rows > 0) { err('Username นี้ถูกใช้แล้ว'); exit; }
        $conn->query("UPDATE users SET $set WHERE id=$id");
        ok(['id'=>$id], 'อัพเดตสำเร็จ');
    } else {
        // INSERT
        if (empty($password)) { err('กรุณากรอก Password สำหรับ User ใหม่'); exit; }
        // Check username unique
        $chk = $conn->query("SELECT id FROM users WHERE username='$username'");
        if ($chk && $chk->num_rows > 0) { err('Username นี้ถูกใช้แล้ว'); exit; }
        $pass_val = $conn->real_escape_string($password);
        $conn->query("INSERT INTO users
            (staff_code, username, password, name, role, department, position, branch, business_unit, phone, status)
            VALUES ('$staff_code','$username','$pass_val','$name','$role','$dept','$position','$branch','$bu','$phone','$status')");
        ok(['id'=>$conn->insert_id], 'เพิ่ม User สำเร็จ');
    }
    exit;
}

// ── toggle_status ─────────────────────────────────────────────
if ($action === 'toggle_status') {
    $id = (int)($body['id'] ?? 0);
    if (!$id) { err('id required'); exit; }
    $r = $conn->query("SELECT status FROM users WHERE id=$id");
    $cur = $r->fetch_assoc()['status'] ?? 'active';
    $new = $cur === 'active' ? 'inactive' : 'active';
    $conn->query("UPDATE users SET status='$new' WHERE id=$id");
    ok(['id'=>$id, 'status'=>$new]);
    exit;
}

// ── reset_password ────────────────────────────────────────────
if ($action === 'reset_password') {
    $id  = (int)($body['id'] ?? 0);
    $pwd = $body['password'] ?? '';
    if (!$id || strlen($pwd) < 4) { err('id และ password (min 4 chars) required'); exit; }
    $pass_val = $conn->real_escape_string($pwd);
    $conn->query("UPDATE users SET password='$pass_val' WHERE id=$id");
    ok(null, 'Reset password สำเร็จ');
    exit;
}

// ── delete (soft — เปลี่ยน status เป็น deleted) ───────────────
if ($action === 'delete') {
    $id = (int)($body['id'] ?? 0);
    if (!$id) { err('id required'); exit; }
    $conn->query("UPDATE users SET status='deleted' WHERE id=$id");
    ok(['id'=>$id], 'ลบ User สำเร็จ');
    exit;
}

err('Unknown action: '.$action);
?>
