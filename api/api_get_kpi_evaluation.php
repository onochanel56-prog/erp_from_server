<?php
/**
 * api_get_kpi_evaluation.php
 * =====================================================================
 * ดึงข้อมูล Personal KPI Evaluation
 *
 * GET params:
 *   emp_id      – รหัสพนักงาน (required)
 *   eval_year   – ปี (optional, default = ปีปัจจุบัน)
 *   eval_round  – รอบ: 1st_half | 2nd_half (optional, default = 1st_half)
 *   eval_id     – ดึงตาม ID โดยตรง (optional, สำหรับ MGR view)
 *
 * History (GET param: mode=history):
 *   emp_id      – รหัสพนักงาน (required)
 *   → คืนรายการทุกปี/รอบ
 *
 * Pending (GET param: mode=pending&evaluator_id=xxx):
 *   → คืนรายการที่รอ MGR คนนี้ประเมิน
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'db_connection.php';

$mode    = $_GET['mode']   ?? 'single';
$emp_id  = trim($_GET['emp_id'] ?? '');
$eval_id = isset($_GET['eval_id']) ? (int)$_GET['eval_id'] : 0;

// ─── Mode: ดึง Pending รายการที่รอ Evaluator ────────────────
if ($mode === 'pending') {
    $evaluator_id = trim($_GET['evaluator_id'] ?? '');
    if (empty($evaluator_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing evaluator_id']);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT id, emp_id, emp_name, eval_year, eval_round, status,
                total_score, grade, created_at, updated_at
         FROM   lth_kpi_evaluations
         WHERE  evaluator_id = ?
           AND  status IN ('pending_mgr','pending_ceo','staff_ack_reject')
         ORDER BY eval_year DESC, eval_round DESC, updated_at DESC"
    );
    $stmt->bind_param('s', $evaluator_id);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo json_encode(['status' => 'success', 'data' => $rows]);
    exit;
}

// ─── Mode: ดึง History ทุกรอบของพนักงาน ──────────────────────
if ($mode === 'history') {
    if (empty($emp_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing emp_id']);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT e.id, e.emp_name, e.evaluator_name,
                e.eval_year, e.eval_round, e.status,
                e.total_score, e.grade,
                e.comp_score_100, e.obj_score_100,
                e.comp_weight, e.obj_weight,
                e.emp_comment, e.mgr_comment,
                e.created_at, e.updated_at
         FROM   lth_kpi_evaluations e
         WHERE  e.emp_id = ?
         ORDER BY e.eval_year DESC, e.eval_round DESC"
    );
    $stmt->bind_param('s', $emp_id);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    echo json_encode(['status' => 'success', 'data' => $rows]);
    exit;
}

// ─── Mode: ดึงโดย eval_id ────────────────────────────────────
if ($eval_id > 0) {
    $stmt = $conn->prepare(
        "SELECT * FROM lth_kpi_evaluations WHERE id = ? LIMIT 1"
    );
    $stmt->bind_param('i', $eval_id);
    $stmt->execute();
    $eval = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$eval) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูล']);
        exit;
    }

    // ดึง items
    $si = $conn->prepare(
        "SELECT * FROM lth_kpi_evaluation_items WHERE evaluation_id = ? ORDER BY part_section, id"
    );
    $si->bind_param('i', $eval_id);
    $si->execute();
    $items_raw = $si->get_result()->fetch_all(MYSQLI_ASSOC);
    $si->close();

    // จัดกลุ่ม items ตาม part_section
    $items_grouped = [];
    foreach ($items_raw as $item) {
        $sec = $item['part_section'];
        if (!isset($items_grouped[$sec])) $items_grouped[$sec] = [];
        $items_grouped[$sec][] = $item;
    }

    $eval['items'] = $items_grouped;
    echo json_encode(['status' => 'success', 'data' => $eval]);
    exit;
}

// ─── Mode: ดึงตาม emp_id + year + round ──────────────────────
if (empty($emp_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing emp_id']);
    exit;
}

$eval_year  = (int)($_GET['eval_year']  ?? date('Y'));
$eval_round = in_array($_GET['eval_round'] ?? '', ['1st_half','2nd_half'])
              ? $_GET['eval_round'] : '1st_half';

$stmt = $conn->prepare(
    "SELECT * FROM lth_kpi_evaluations
     WHERE  emp_id = ? AND eval_year = ? AND eval_round = ?
     LIMIT  1"
);
$stmt->bind_param('sis', $emp_id, $eval_year, $eval_round);
$stmt->execute();
$eval = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$eval) {
    echo json_encode(['status' => 'not_found', 'data' => null]);
    exit;
}

// ดึง items
$eid = (int)$eval['id'];
$si  = $conn->prepare(
    "SELECT * FROM lth_kpi_evaluation_items WHERE evaluation_id = ? ORDER BY part_section, id"
);
$si->bind_param('i', $eid);
$si->execute();
$items_raw = $si->get_result()->fetch_all(MYSQLI_ASSOC);
$si->close();

$items_grouped = [];
foreach ($items_raw as $item) {
    $sec = $item['part_section'];
    if (!isset($items_grouped[$sec])) $items_grouped[$sec] = [];
    $items_grouped[$sec][] = $item;
}

$eval['items'] = $items_grouped;
echo json_encode(['status' => 'success', 'data' => $eval]);
