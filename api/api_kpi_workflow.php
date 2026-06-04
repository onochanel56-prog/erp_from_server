<?php
/**
 * api_kpi_workflow.php
 * =====================================================================
 * ควบคุม Workflow การประเมิน Personal KPI (State Machine)
 *
 * State Flow:
 *   draft
 *     ↓ [emp_submit]
 *   pending_mgr  ──── (no MGR found) ──── pending_ceo
 *     ↓ [mgr_evaluate]                       ↓ [ceo_evaluate]
 *   mgr_evaluated                         mgr_evaluated (same node)
 *     ↓ [staff_ack_accept]
 *   completed
 *     ← [staff_ack_reject] → pending_mgr (MGR ประเมินใหม่)
 *
 * Actions:
 *   emp_submit        → พนักงาน Submit KPI
 *   mgr_evaluate      → MGR ให้คะแนนและ Submit
 *   ceo_evaluate      → CEO ให้คะแนนและ Submit (Bypass)
 *   staff_ack_accept  → พนักงานรับทราบผล
 *   staff_ack_reject  → พนักงานปฏิเสธผล (กลับไปให้ MGR ประเมินใหม่)
 *   emp_recall        → พนักงานดึงกลับ (ต้องอยู่ใน pending_mgr เท่านั้น)
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db_connection.php';

$data      = json_decode(file_get_contents('php://input'), true);
$eval_id   = isset($data['eval_id']) ? (int)$data['eval_id'] : 0;
$action    = isset($data['action'])  ? trim($data['action'])  : '';
$comment   = isset($data['comment']) ? trim($data['comment']) : '';
$actor_id  = isset($data['actor_id'])   ? trim($data['actor_id'])   : '';
$actor_name= isset($data['actor_name']) ? trim($data['actor_name']) : '';

if ($eval_id <= 0 || empty($action)) {
    echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบถ้วน (Missing eval_id or action)']);
    exit;
}

try {
    // ── STEP 1: ดึงสถานะปัจจุบัน ────────────────────────────
    $check = $conn->prepare(
        "SELECT status, emp_id, evaluator_id, eval_year, eval_round
         FROM lth_kpi_evaluations
         WHERE id = ?"
    );
    $check->bind_param('i', $eval_id);
    $check->execute();
    $cur = $check->get_result()->fetch_assoc();
    $check->close();

    if (!$cur) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบข้อมูลใบประเมิน KPI นี้']);
        exit;
    }

    $current_status = $cur['status'];

    // ── STEP 2: ตรวจสอบ Lock ──────────────────────────────
    // พนักงานดึงกลับได้เฉพาะตอน pending_mgr เท่านั้น
    if ($action === 'emp_recall' && $current_status !== 'pending_mgr') {
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถดึงกลับได้ในสถานะนี้']);
        exit;
    }

    // ป้องกัน re-submit หลังจากส่งไปแล้ว
    if ($action === 'emp_submit' && !in_array($current_status, ['draft', 'staff_ack_reject'])) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถ Submit ได้ในสถานะปัจจุบัน: ' . $current_status]);
        exit;
    }

    // ── STEP 3: State Machine ─────────────────────────────
    $new_status = '';

    switch ($action) {
        // พนักงาน Submit KPI
        case 'emp_submit':
            // ตรวจว่ามี MGR ไหม (ดูจาก evaluator_id ที่บันทึกตอน submit)
            $ev = $cur['evaluator_id'] ?? '';
            $new_status = ($ev === 'CEO') ? 'pending_ceo' : 'pending_mgr';
            break;

        // MGR ให้คะแนนและ Submit
        case 'mgr_evaluate':
            if ($current_status !== 'pending_mgr' && $current_status !== 'staff_ack_reject') {
                echo json_encode(['status' => 'error', 'message' => 'สถานะไม่ถูกต้องสำหรับ MGR Evaluate']);
                exit;
            }
            $new_status = 'mgr_evaluated';
            break;

        // CEO ให้คะแนน (กรณี Bypass ไม่มี MGR)
        case 'ceo_evaluate':
            if ($current_status !== 'pending_ceo') {
                echo json_encode(['status' => 'error', 'message' => 'สถานะไม่ถูกต้องสำหรับ CEO Evaluate']);
                exit;
            }
            $new_status = 'mgr_evaluated'; // ใช้ node เดียวกัน → รอพนักงานรับทราบ
            break;

        // พนักงานรับทราบผลการประเมิน
        case 'staff_ack_accept':
            if ($current_status !== 'mgr_evaluated') {
                echo json_encode(['status' => 'error', 'message' => 'ต้องรอ MGR/CEO ประเมินก่อน']);
                exit;
            }
            $new_status = 'completed';
            break;

        // พนักงานปฏิเสธผลการประเมิน
        case 'staff_ack_reject':
            if ($current_status !== 'mgr_evaluated') {
                echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถปฏิเสธได้ในสถานะนี้']);
                exit;
            }
            $new_status = 'staff_ack_reject'; // กลับไปให้ MGR ดู
            break;

        // พนักงานดึงกลับ (ยกเลิก submission)
        case 'emp_recall':
            $new_status = 'draft';
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Action ไม่ถูกต้อง: ' . $action]);
            exit;
    }

    // ── STEP 4: อัปเดต Database ─────────────────────────────
    $conn->begin_transaction();

    // Update สถานะหลัก
    $upd = $conn->prepare(
        "UPDATE lth_kpi_evaluations
         SET status = ?, updated_at = NOW()
         WHERE id = ?"
    );
    $upd->bind_param('si', $new_status, $eval_id);
    $upd->execute();
    $upd->close();

    // ถ้า MGR/CEO ใส่ comment → บันทึก mgr_comment
    if (!empty($comment) && in_array($action, ['mgr_evaluate', 'ceo_evaluate'])) {
        $esc = $conn->real_escape_string($comment);
        $conn->query("UPDATE lth_kpi_evaluations SET mgr_comment = '$esc' WHERE id = $eval_id");
    }

    // ถ้าพนักงาน reject → บันทึก reject_reason
    if ($action === 'staff_ack_reject' && !empty($comment)) {
        $esc = $conn->real_escape_string($comment);
        $conn->query("UPDATE lth_kpi_evaluations SET reject_reason = '$esc' WHERE id = $eval_id");
    }

    // บันทึก Audit Log
    $esc_actor   = $conn->real_escape_string($actor_id);
    $esc_aname   = $conn->real_escape_string($actor_name);
    $esc_action  = $conn->real_escape_string($action);
    $esc_comment = $conn->real_escape_string($comment);
    $esc_from    = $conn->real_escape_string($current_status);

    $conn->query(
        "INSERT INTO lth_kpi_approval_logs
             (evaluation_id, actor_id, actor_name, action,
              from_status, to_status, comment)
         VALUES
             ($eval_id, '$esc_actor', '$esc_aname', '$esc_action',
              '$esc_from', '$new_status', '$esc_comment')"
    );

    $conn->commit();

    echo json_encode([
        'status'       => 'success',
        'message'      => 'ດຳເນີນການສຳເລັດ',
        'eval_id'      => $eval_id,
        'prev_status'  => $current_status,
        'new_status'   => $new_status,
        'action'       => $action,
    ]);

} catch (Exception $e) {
    if ($conn->in_transaction ?? false) {
        $conn->rollback();
    }
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
