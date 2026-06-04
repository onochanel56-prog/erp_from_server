<?php
/**
 * api_get_personal_kpi.php
 * =====================================================================
 * ดึงข้อมูล Personal KPI evaluation รายบุคคล (พร้อม items + logs)
 *
 * Method : GET
 * Params :
 *   kpi_id   (int)    → ดึงตาม ID โดยตรง
 *   emp_id   (string) → กรองตามพนักงาน
 *   year     (int)    → กรองตามปี
 *   period   (string) → กรองตามรอบ (1st_half / 2nd_half / full_year)
 *
 * Response: {
 *   status,
 *   evaluation: { ...kpi_fields },
 *   items:      { '1.1':[], '1.2':[], '1.3':[], '2':[] },
 *   logs:       [ ...audit_trail ]
 * }
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset('utf8mb4');
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB connection failed']); exit;
}

// ── Parameters ──────────────────────────────────────────────
$kpi_id      = (int)($_GET['kpi_id'] ?? 0);
$emp_id      = $_GET['emp_id']  ?? null;
$eval_year   = (int)($_GET['year']   ?? 0);
$eval_period = $_GET['period']  ?? null;

// ── Build Main Query ─────────────────────────────────────────
if ($kpi_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM lth_personal_kpi WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $kpi_id);

} elseif ($emp_id && $eval_year > 0 && $eval_period) {
    $stmt = $conn->prepare(
        "SELECT * FROM lth_personal_kpi
         WHERE emp_id = ? AND eval_year = ? AND eval_period = ?
         ORDER BY updated_at DESC LIMIT 1"
    );
    $stmt->bind_param('sis', $emp_id, $eval_year, $eval_period);

} elseif ($emp_id && $eval_year > 0) {
    $stmt = $conn->prepare(
        "SELECT * FROM lth_personal_kpi
         WHERE emp_id = ? AND eval_year = ?
         ORDER BY updated_at DESC LIMIT 1"
    );
    $stmt->bind_param('si', $emp_id, $eval_year);

} elseif ($emp_id) {
    $stmt = $conn->prepare(
        "SELECT * FROM lth_personal_kpi
         WHERE emp_id = ?
         ORDER BY eval_year DESC, updated_at DESC LIMIT 1"
    );
    $stmt->bind_param('s', $emp_id);

} else {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาระบุ kpi_id หรือ emp_id']); exit;
}

$stmt->execute();
$kpi = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$kpi) {
    echo json_encode(['status' => 'not_found', 'message' => 'ไม่พบข้อมูลการประเมิน']); exit;
}

// ── Load Items ───────────────────────────────────────────────
$items_stmt = $conn->prepare(
    "SELECT * FROM lth_personal_kpi_items
     WHERE kpi_id = ?
     ORDER BY part_section, id"
);
$items_stmt->bind_param('i', $kpi['id']);
$items_stmt->execute();
$items_result = $items_stmt->get_result();

$grouped = ['1.1' => [], '1.2' => [], '1.3' => [], '2' => []];
while ($row = $items_result->fetch_assoc()) {
    $sec = $row['part_section'];
    if (!isset($grouped[$sec])) $grouped[$sec] = [];
    $grouped[$sec][] = $row;
}
$items_stmt->close();

// ── Load Workflow Logs ───────────────────────────────────────
$log_stmt = $conn->prepare(
    "SELECT action, actor_id, actor_name, from_status, to_status, comment, created_at
     FROM lth_personal_kpi_logs
     WHERE kpi_id = ?
     ORDER BY created_at ASC
     LIMIT 30"
);
$log_stmt->bind_param('i', $kpi['id']);
$log_stmt->execute();
$logs = $log_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$log_stmt->close();

$conn->close();

// ── Return flat structure (evaluation + items + logs at top level) ──
echo json_encode([
    'status'     => 'success',
    'evaluation' => $kpi,
    'items'      => $grouped,
    'logs'       => $logs,
], JSON_UNESCAPED_UNICODE);
?>
