<?php
/**
 * api_personal_kpi_workflow.php  (v2 — Bypass Support)
 * =====================================================================
 * State Machine สำหรับ Personal KPI Workflow (Annual Evaluation)
 *
 * POST JSON body:
 *   { kpi_id, action, comment, actor_id, actor_name }
 *
 * ── Normal Flow (พนักงานมี MGR) ──────────────────────────────────
 *   staff_submit  : draft | mgr_revision   → pending_mgr  (หรือ pending_ceo ถ้า bypass)
 *   mgr_revision  : pending_mgr            → mgr_revision
 *   mgr_approve   : pending_mgr            → pending_ceo
 *   ceo_reject    : pending_ceo            → pending_mgr  (หรือ mgr_revision ถ้า bypass)
 *   ceo_approve   : pending_ceo            → completed
 *
 * ── Bypass Flow (ไม่มี MGR — evaluator_id ว่าง/null) ─────────────
 *   staff_submit  : draft | mgr_revision   → pending_ceo  (ข้าม MGR)
 *   ceo_reject    : pending_ceo            → mgr_revision (พนักงานแก้ไขเอง)
 *   ceo_approve   : pending_ceo            → completed
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST')    { echo json_encode(['status'=>'error','message'=>'POST only']); exit; }

$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
if ($conn->connect_error) {
    echo json_encode(['status'=>'error','message'=>'DB connection failed: '.$conn->connect_error]);
    exit;
}
$conn->set_charset('utf8mb4');

$raw        = file_get_contents('php://input');
$body       = json_decode($raw, true);

$kpi_id     = intval($body['kpi_id']    ?? 0);
$action     = trim($body['action']      ?? '');
$comment    = trim($body['comment']     ?? '');
$actor_id   = trim($body['actor_id']    ?? '');
$actor_name = trim($body['actor_name']  ?? '');

if (!$kpi_id || !$action || !$actor_id) {
    echo json_encode(['status'=>'error','message'=>'kpi_id, action, actor_id are required']);
    exit;
}

// ─────────────────────────────────────────────────────────────────────
// 1. Transition Map — allowed 'from' statuses for each action
//    NOTE: 'to' for staff_submit is determined dynamically (bypass check)
// ─────────────────────────────────────────────────────────────────────
$allowed_from = [
    'staff_submit' => ['draft', 'mgr_revision'],
    'mgr_revision' => ['pending_mgr'],
    'mgr_approve'  => ['pending_mgr'],
    'ceo_reject'   => ['pending_ceo'],
    'ceo_approve'  => ['pending_ceo'],
];

$known_actions = array_keys($allowed_from);
if (!in_array($action, $known_actions)) {
    echo json_encode(['status'=>'error','message'=>"Unknown action: $action"]);
    exit;
}

// ─────────────────────────────────────────────────────────────────────
// 2. ดึง record ปัจจุบัน
// ─────────────────────────────────────────────────────────────────────
$stmt = $conn->prepare(
    "SELECT id, status, emp_id, emp_name, evaluator_id, mgr_comment, ceo_comment
     FROM lth_personal_kpi WHERE id = ? LIMIT 1"
);
$stmt->bind_param('i', $kpi_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['status'=>'error','message'=>"KPI record #$kpi_id not found"]);
    exit;
}
$record     = $result->fetch_assoc();
$cur_status = $record['status'];
$stmt->close();

// ─────────────────────────────────────────────────────────────────────
// 3. ตรวจสอบ transition ถูกต้องหรือไม่
// ─────────────────────────────────────────────────────────────────────
if (!in_array($cur_status, $allowed_from[$action])) {
    echo json_encode([
        'status'  => 'error',
        'message' => "ไม่สามารถดำเนินการ '$action' จาก status '$cur_status' ได้ (อนุญาตจาก: "
                     . implode(', ', $allowed_from[$action]) . ")",
    ]);
    exit;
}

// ─────────────────────────────────────────────────────────────────────
// 4. คำนวณ to_status + Bypass Logic
//
//    Bypass = พนักงานไม่มี MGR (evaluator_id ว่าง/null/CEO เท่านั้น)
//    ► staff_submit → pending_ceo  (ข้าม MGR)
//    ► ceo_reject   → mgr_revision (พนักงานแก้เอง แล้วค่อย submit ตรง CEO อีกครั้ง)
// ─────────────────────────────────────────────────────────────────────
$evaluator_id = trim($record['evaluator_id'] ?? '');
$is_bypass    = empty($evaluator_id) || strtoupper($evaluator_id) === 'CEO';

switch ($action) {
    case 'staff_submit':
        $new_status = $is_bypass ? 'pending_ceo' : 'pending_mgr';
        break;
    case 'mgr_revision':
        $new_status = 'mgr_revision';
        break;
    case 'mgr_approve':
        $new_status = 'pending_ceo';
        break;
    case 'ceo_reject':
        // Bypass: ส่งกลับพนักงานโดยตรง (ไม่ผ่าน MGR)
        // Normal: ส่งกลับ MGR ก่อน
        $new_status = $is_bypass ? 'mgr_revision' : 'pending_mgr';
        break;
    case 'ceo_approve':
        $new_status = 'completed';
        break;
    default:
        $new_status = 'draft';
}

// ─────────────────────────────────────────────────────────────────────
// 5. อัปเดต status + comment ใน lth_personal_kpi
// ─────────────────────────────────────────────────────────────────────
$mgr_comment_val = $record['mgr_comment'];
$ceo_comment_val = $record['ceo_comment'];

if (in_array($action, ['mgr_revision', 'mgr_approve']) && $comment !== '') {
    $mgr_comment_val = $comment;
}
if (in_array($action, ['ceo_reject', 'ceo_approve']) && $comment !== '') {
    $ceo_comment_val = $comment;
}

$stmt = $conn->prepare(
    "UPDATE lth_personal_kpi
     SET status = ?, mgr_comment = ?, ceo_comment = ?, updated_at = NOW()
     WHERE id = ?"
);
$stmt->bind_param('sssi', $new_status, $mgr_comment_val, $ceo_comment_val, $kpi_id);
if (!$stmt->execute()) {
    echo json_encode(['status'=>'error','message'=>'Update failed: '.$stmt->error]);
    exit;
}
$stmt->close();

// ─────────────────────────────────────────────────────────────────────
// 6. บันทึก Audit Log
// ─────────────────────────────────────────────────────────────────────
$log_comment = $comment;
if ($action === 'staff_submit' && $is_bypass) {
    $log_comment = '[BYPASS - ไม่มี MGR] ' . $comment;
}

$stmt = $conn->prepare(
    "INSERT INTO lth_personal_kpi_logs
       (kpi_id, action, from_status, to_status, actor_id, actor_name, comment, created_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
);
$stmt->bind_param('issssss',
    $kpi_id, $action, $cur_status, $new_status,
    $actor_id, $actor_name, $log_comment
);
$stmt->execute();
$stmt->close();

// ─────────────────────────────────────────────────────────────────────
// 7. Response
// ─────────────────────────────────────────────────────────────────────
$action_labels = [
    'staff_submit' => $is_bypass
        ? '🚀 ສົ່ງໃຫ້ CEO ໂດຍກົງ (Bypass MGR — ບໍ່ມີຫົວໜ້າ)'
        : '✉️ ສົ່ງໃຫ້ MGR ກວດສອບ',
    'mgr_revision' => '↩️ ສົ່ງກັບໃຫ້ພະນັກງານແກ້ໄຂ',
    'mgr_approve'  => '✅ MGR ອະນຸມັດ → ສົ່ງ CEO',
    'ceo_reject'   => $is_bypass
        ? '❌ CEO ປະຕິເສດ → ພະນັກງານແກ້ໄຂ'
        : '❌ CEO ປະຕິເສດ → ສົ່ງກັບ MGR',
    'ceo_approve'  => '🏆 CEO ອະນຸມັດ ✅ ສຳເລັດ',
];

$status_labels = [
    'draft'        => 'ຮ່າງ (Draft)',
    'pending_mgr'  => 'ລໍຖ້າ MGR',
    'mgr_revision' => 'ໃຫ້ພະນັກງານແກ້ໄຂ',
    'pending_ceo'  => 'ລໍຖ້າ CEO',
    'completed'    => 'ສຳເລັດ ✅',
];

$conn->close();

echo json_encode([
    'status'          => 'success',
    'kpi_id'          => $kpi_id,
    'action'          => $action,
    'action_label'    => $action_labels[$action] ?? $action,
    'from_status'     => $cur_status,
    'to_status'       => $new_status,
    'to_status_label' => $status_labels[$new_status] ?? $new_status,
    'is_bypass'       => $is_bypass,
    'message'         => $action_labels[$action] ?? 'ດຳເນີນການສຳເລັດ',
], JSON_UNESCAPED_UNICODE);
?>
