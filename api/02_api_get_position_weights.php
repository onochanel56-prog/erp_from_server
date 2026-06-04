<?php
/**
 * api_get_position_weights.php
 * =====================================================================
 * ดึงค่าน้ำหนัก (Weight %) ของ Competency และ Objectives จากตำแหน่งงาน
 * โดยอ้างอิงจาก lth_position_profiles
 *
 * Method : GET  (หรือ POST ก็ได้)
 * Param  : position (string) — ชื่อตำแหน่งงาน
 *          หรือส่ง emp_id (string) — ระบบจะ lookup position จาก users table
 *
 * Response JSON:
 * {
 *   "status"        : "success" | "not_found" | "error",
 *   "position"      : "Retail Sales Representative IM",
 *   "comp_weight"   : 0.60,
 *   "obj_weight"    : 0.40,
 *   "r_level"       : "R1-R3",
 *   "role_type"     : "พนักงาน",
 *   "lv"            : 2
 * }
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

// ── Database Connection ───────────────────────────────────────────────
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// ── รับ Parameter ────────────────────────────────────────────────────
$position = null;
$emp_id   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $body     = json_decode(file_get_contents('php://input'), true) ?? [];
    $position = $body['position'] ?? null;
    $emp_id   = $body['emp_id']   ?? null;
} else {
    $position = $_GET['position'] ?? null;
    $emp_id   = $_GET['emp_id']   ?? null;
}

// ── ถ้าส่ง emp_id มา → ดึง position จาก users table ก่อน ─────────────
if (!$position && $emp_id) {
    $stmt = $conn->prepare(
        "SELECT position FROM users WHERE staff_code = ? AND status = 'active' LIMIT 1"
    );
    $stmt->bind_param('s', $emp_id);
    $stmt->execute();
    $stmt->bind_result($position);
    if (!$stmt->fetch()) {
        $position = null;
    }
    $stmt->close();
}

if (!$position) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'กรุณาระบุ position หรือ emp_id'
    ]);
    exit;
}

// ── ดึง Weight จาก lth_position_profiles ─────────────────────────────
$stmt = $conn->prepare(
    "SELECT
         `position`,
         `kpi_comp_weight`,
         `kpi_obj_weight`,
         `r_level`,
         `role_type`,
         `lv`,
         `department`,
         `division`
     FROM lth_position_profiles
     WHERE `position` = ?
       AND `status`   = 'active'
     LIMIT 1"
);
$stmt->bind_param('s', $position);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'status'       => 'success',
        'position'     => $row['position'],
        'comp_weight'  => (float)$row['kpi_comp_weight'],   // น้ำหนัก Competency
        'obj_weight'   => (float)$row['kpi_obj_weight'],    // น้ำหนัก Objectives
        'r_level'      => $row['r_level'],
        'role_type'    => $row['role_type'],
        'lv'           => (int)$row['lv'],
        'department'   => $row['department'],
        'division'     => $row['division']
    ]);
} else {
    echo json_encode([
        'status'      => 'not_found',
        'message'     => "ไม่พบตำแหน่ง '$position' ใน lth_position_profiles",
        'position'    => $position,
        'comp_weight' => 0.40,   // ค่า Default fallback
        'obj_weight'  => 0.60
    ]);
}

$stmt->close();
$conn->close();
?>
