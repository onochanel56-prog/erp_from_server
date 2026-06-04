<?php
/**
 * api_menu_permissions.php
 * จัดการ Menu Visibility Permissions
 *
 * GET  ?action=get  → {menu_id: {role: 0|1}, ...}
 * POST {action:'set',   menu_id, role, visible: 0|1}
 * POST {action:'clear', menu_id, role}   → คืน Default (ลบ row)
 * POST {action:'clear_all'}              → reset ทั้งหมด
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$conn = new mysqli('localhost','root','1234','lth_db');
$conn->set_charset('utf8mb4');
if ($conn->connect_error) { echo json_encode(['status'=>'error','message'=>'DB error']); exit; }

function ok($d=null){ echo json_encode(['status'=>'success','data'=>$d],JSON_UNESCAPED_UNICODE); }
function err($m)    { echo json_encode(['status'=>'error','message'=>$m]); }

// ── GET: list all permissions ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $r = $conn->query("SELECT menu_id, role, visible FROM lth_menu_permissions");
    $data = [];
    while ($row = $r->fetch_assoc()) {
        $data[$row['menu_id']][$row['role']] = (int)$row['visible'];
    }
    ok($data);
    exit;
}

// ── POST ──────────────────────────────────────────────────────
$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $body['action'] ?? '';

// Set: always show or always hide
if ($action === 'set') {
    $mid     = $conn->real_escape_string(trim($body['menu_id'] ?? ''));
    $role    = $conn->real_escape_string(trim($body['role']    ?? ''));
    $visible = isset($body['visible']) ? (int)(bool)$body['visible'] : 1;
    if (!$mid || !$role) { err('menu_id and role required'); exit; }
    $conn->query("INSERT INTO lth_menu_permissions (menu_id, role, visible)
                  VALUES ('$mid','$role',$visible)
                  ON DUPLICATE KEY UPDATE visible=$visible");
    ok(['menu_id'=>$mid,'role'=>$role,'visible'=>$visible]);
    exit;
}

// Clear: remove override → falls back to system default logic
if ($action === 'clear') {
    $mid  = $conn->real_escape_string(trim($body['menu_id'] ?? ''));
    $role = $conn->real_escape_string(trim($body['role']    ?? ''));
    if (!$mid || !$role) { err('menu_id and role required'); exit; }
    $conn->query("DELETE FROM lth_menu_permissions WHERE menu_id='$mid' AND role='$role'");
    ok(['menu_id'=>$mid,'role'=>$role,'visible'=>null]);
    exit;
}

// Clear all: reset everything
if ($action === 'clear_all') {
    $conn->query("TRUNCATE TABLE lth_menu_permissions");
    ok(null);
    exit;
}

err('Unknown action: '.$action);
?>
