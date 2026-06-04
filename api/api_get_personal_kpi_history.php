<?php
/**
 * api_get_personal_kpi_history.php
 * =====================================================================
 * ดึงรายการ Personal KPI ย้อนหลัง พร้อม Filter
 *
 * Method : GET
 * Params :
 *   emp_id        — กรองตามพนักงาน (ถ้าไม่ระบุ = ทุกคน, สำหรับ MGR/CEO)
 *   year          — ปีที่ประเมิน
 *   period        — รอบ (1st_half / 2nd_half / full_year)
 *   status_filter — สถานะ
 *   dept          — แผนก
 *   page          — หน้า (default: 1, limit: 20 records/page)
 *
 * Response:
 *   { status, data:[...], total, page, total_pages, years:[], periods:[] }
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
$emp_id      = trim($_GET['emp_id']        ?? '');
$eval_year   = (int)($_GET['year']          ?? 0);
$eval_period = trim($_GET['period']         ?? '');
$status_f    = trim($_GET['status_filter']  ?? '');
$dept        = trim($_GET['dept']           ?? '');
$page        = max(1, (int)($_GET['page']   ?? 1));
$per_page    = 20;
$offset      = ($page - 1) * $per_page;

// ── Build WHERE Clause ───────────────────────────────────────
$where  = ['1=1'];
$params = [];
$types  = '';

if ($emp_id !== '') {
    $where[] = 'emp_id = ?';
    $params[] = $emp_id; $types .= 's';
}
if ($eval_year > 0) {
    $where[] = 'eval_year = ?';
    $params[] = $eval_year; $types .= 'i';
}
if ($eval_period !== '') {
    $where[] = 'eval_period = ?';
    $params[] = $eval_period; $types .= 's';
}
if ($status_f !== '') {
    $where[] = 'status = ?';
    $params[] = $status_f; $types .= 's';
}
if ($dept !== '') {
    $where[] = 'department = ?';
    $params[] = $dept; $types .= 's';
}

$where_sql = implode(' AND ', $where);

// ── Count Total ──────────────────────────────────────────────
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM lth_personal_kpi WHERE $where_sql");
if ($types && count($params) > 0) {
    $count_stmt->bind_param($types, ...$params);
}
$count_stmt->execute();
$count_stmt->bind_result($total_count);
$count_stmt->fetch();
$count_stmt->close();

// ── Fetch Records ────────────────────────────────────────────
$sql = "SELECT
            id, eval_year, eval_period,
            emp_id, emp_name,
            `position`, department, division,
            evaluator_name,
            comp_weight, obj_weight,
            comp_score_100, obj_score_100,
            total_score, grade, status,
            mgr_comment, ceo_comment,
            created_at, updated_at
        FROM lth_personal_kpi
        WHERE $where_sql
        ORDER BY eval_year DESC,
                 FIELD(eval_period, '2nd_half', '1st_half', 'full_year'),
                 updated_at DESC
        LIMIT ? OFFSET ?";

$list_params = $params;
$list_types  = $types . 'ii';
$list_params[] = $per_page;
$list_params[] = $offset;

$stmt = $conn->prepare($sql);
if (count($list_params) > 0) {
    $stmt->bind_param($list_types, ...$list_params);
}
$stmt->execute();
$result  = $stmt->get_result();
$records = [];
while ($row = $result->fetch_assoc()) {
    // Friendly period label
    $row['period_label'] = match($row['eval_period']) {
        '1st_half'  => '1st Half (ມ.ກ.–ມິ.ຖ.)',
        '2nd_half'  => '2nd Half (ກ.ກ.–ທ.ວ.)',
        'full_year' => 'Full Year',
        default     => $row['eval_period'],
    };
    $records[] = $row;
}
$stmt->close();

// ── Available Years (for dropdown) ──────────────────────────
$yr_where = $emp_id ? "WHERE emp_id = ?" : '';
$yr_stmt  = $conn->prepare(
    "SELECT DISTINCT eval_year FROM lth_personal_kpi $yr_where ORDER BY eval_year DESC"
);
if ($emp_id) {
    $yr_stmt->bind_param('s', $emp_id);
}
$yr_stmt->execute();
$yr_result = $yr_stmt->get_result();
$years = [];
while ($yr = $yr_result->fetch_assoc()) {
    $years[] = (int)$yr['eval_year'];
}
$yr_stmt->close();

// ── Pending approvals count (for MGR badge) ──────────────────
$pending_mgr_count = 0;
if ($dept !== '') {
    $pm_stmt = $conn->prepare(
        "SELECT COUNT(*) FROM lth_personal_kpi WHERE department = ? AND status = 'pending_mgr'"
    );
    $pm_stmt->bind_param('s', $dept);
    $pm_stmt->execute();
    $pm_stmt->bind_result($pending_mgr_count);
    $pm_stmt->fetch();
    $pm_stmt->close();
}

echo json_encode([
    'status'            => 'success',
    'data'              => $records,
    'total'             => (int)$total_count,
    'page'              => $page,
    'per_page'          => $per_page,
    'total_pages'       => (int)ceil($total_count / $per_page),
    'years'             => $years,
    'pending_mgr_count' => $pending_mgr_count,
]);

$conn->close();
?>
