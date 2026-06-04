<?php
/**
 * Path: HTML/erp/api/api_probation_workflow.php
 * ไฟล์ระบบควบคุม Workflow การประเมินผลงาน (Probation Evaluation)
 */

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูลหลักของระบบคุณ
require_once 'db_connection.php'; 

// รับข้อมูลที่ส่งมาจาก Frontend
$data = json_decode(file_get_contents("php://input"), true);
$eval_id = isset($data['evaluation_id']) ? intval($data['evaluation_id']) : 0;
$action = isset($data['action']) ? trim($data['action']) : '';
$comment = isset($data['comment']) ? trim($data['comment']) : '';

// ดึงข้อมูล User จากระบบ (สมมุติอ้างอิงโครงสร้างตาราง users ของคุณ)
// ในระบบจริงควรดึงจาก $_SESSION['user_id'] หรือ $_SESSION['staff_code']
$user_id = 1; 

if ($eval_id <= 0 || empty($action)) {
    echo json_encode(["status" => "error", "message" => "ข้อมูลไม่ครบถ้วน (Missing evaluation_id or action)"]);
    exit;
}

try {
    // -----------------------------------------------------------------
    // STEP 1: ตรวจสอบสถานะปัจจุบันในตาราง lth_evaluations_v5 ก่อนทำรายการ
    // -----------------------------------------------------------------
    $check_query = "SELECT status, emp_id, evaluator_id FROM lth_evaluations_v5 WHERE id = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("i", $eval_id);
    $check_stmt->execute();
    $current_eval = $check_stmt->get_result()->fetch_assoc();

    if (!$current_eval) {
        echo json_encode(["status" => "error", "message" => "ไม่พบข้อมูลใบประเมินนี้ในระบบ"]);
        exit;
    }

    $current_status = $current_eval['status'];

    // -----------------------------------------------------------------
    // STEP 2: ป้องกันพนักงานแอบแก้ไขข้อมูลหลังจากกดส่ง (Submit) ไปแล้ว
    // -----------------------------------------------------------------
    if ($action == 'staff_submit_topic' && $current_status != 'draft' && $current_status != 'draft_topic') {
        echo json_encode(["status" => "error", "message" => "ล็อกการแก้ไข: หัวข้อนี้อยู่ระหว่างการพิจารณาของหัวหน้างานแล้ว"]);
        exit;
    }
    if ($action == 'staff_submit_30' && $current_status != 'pending_staff_30') {
        echo json_encode(["status" => "error", "message" => "ล็อกการแก้ไข: คุณได้ส่งผลประเมินรอบ 30 วันเข้าระบบไปแล้ว"]);
        exit;
    }
    if ($action == 'staff_submit_60' && $current_status != 'pending_staff_60') {
        echo json_encode(["status" => "error", "message" => "ล็อกการแก้ไข: คุณได้ส่งผลประเมินรอบ 60 วันเข้าระบบไปแล้ว"]);
        exit;
    }
    if ($action == 'staff_submit_90' && $current_status != 'pending_staff_90') {
        echo json_encode(["status" => "error", "message" => "ล็อกการแก้ไข: คุณได้ส่งผลประเมินรอบ 90 วันเข้าระบบไปแล้ว"]);
        exit;
    }

    // -----------------------------------------------------------------
    // STEP 3: คำนวณสถานะใหม่ (State Machine ลำดับขั้นการ Approve)
    // -----------------------------------------------------------------
    $new_status = '';

    switch($action) {
        // Phase 1: การตั้งหัวข้อการประเมิน
        case 'staff_submit_topic':    $new_status = 'pending_mgr_topic'; break;
        case 'mgr_approve_topic':     $new_status = 'pending_staff_30'; break;   // ไปข้อ 2
        case 'mgr_reject_topic':      $new_status = 'draft_topic'; break;         // กลับไปข้อ 1 ให้แก้ไข
        
        // Phase 2: การประเมินผลรอบ 30 วัน
        case 'staff_submit_30':       $new_status = 'pending_mgr_30'; break;      // ข้อ 2 -> ส่งให้ MGR
        case 'mgr_submit_30':         $new_status = 'pending_staff_ack_30'; break;// ข้อ 3,4 -> ส่งให้พนักงานรับทราบ
        case 'staff_ack_30_accept':   $new_status = 'pending_staff_60'; break;    // 5.1 ยอมรับผล -> ไปข้อ 6 (เริ่ม 60 วัน)
        case 'staff_ack_30_reject':   $new_status = 'pending_mgr_30'; break;      // 5.2 ไม่ยอมรับ -> กลับไปข้อ 3 ให้ MGR ประเมินใหม่

        // Phase 3: การประเมินผลรอบ 60 วัน (ใช้ Logic เดียวกับ 30 วัน)
        case 'staff_submit_60':       $new_status = 'pending_mgr_60'; break;
        case 'mgr_submit_60':         $new_status = 'pending_staff_ack_60'; break;
        case 'staff_ack_60_accept':   $new_status = 'pending_staff_90'; break;    // ผ่านรอบ 60 วัน -> ไปเริ่ม 90 วัน
        case 'staff_ack_60_reject':   $new_status = 'pending_mgr_60'; break;

        // Phase 4: การประเมินผลรอบ 90 วัน และการอนุมัติขั้นสุดท้าย
        case 'staff_submit_90':       $new_status = 'pending_mgr_90'; break;
        case 'mgr_submit_90':         $new_status = 'pending_staff_ack_90'; break;
        case 'staff_ack_90_accept':   $new_status = 'pending_mgr_final'; break;   // พนักงานยอมรับผล 90 วัน
        case 'staff_ack_90_reject':   $new_status = 'pending_mgr_90'; break;
        
        // หลัง MGR Approve 90 วัน ข้อมูลจะถูกล็อกส่งไปหา CEO
        case 'mgr_final_approve':     $new_status = 'pending_ceo'; break;         // ข้อ 8 -> สั่งล็อกและส่งหา CEO
        case 'ceo_approve':           $new_status = 'probation_passed'; break;    // 9.1 CEO Approve -> บันทึกผ่านประเมิน
        case 'ceo_reject':            $new_status = 'pending_staff_90'; break;    // 9.2 CEO ไม่ Approve -> กลับไปเริ่มประเมิน 90 วันใหม่
        
        default:
            echo json_encode(["status" => "error", "message" => "Action Code ไม่ถูกต้อง"]);
            exit;
    }

    // -----------------------------------------------------------------
    // STEP 4: อัปเดตข้อมูลลงฐานข้อมูลและบันทึกประวัติ (Logs)
    // -----------------------------------------------------------------
    $conn->begin_transaction();

    // อัปเดตสถานะในตารางหลัก
    $update_query = "UPDATE lth_evaluations_v5 SET status = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $new_status, $eval_id);
    $update_stmt->execute();

    // บันทึก Log ลงตาราง approval_logs ทุกครั้งที่มีการเปลี่ยนสถานะ
    $log_action = (strpos($action, 'reject') !== false) ? 'Reject' : 'Approve';
    $log_query = "INSERT INTO approval_logs (request_id, approver_id, step_level, action, comment) VALUES (?, ?, 1, ?, ?)";
    $log_stmt = $conn->prepare($log_query);
    $log_stmt->bind_param("iiss", $eval_id, $user_id, $log_action, $comment);
    $log_stmt->execute();

    $conn->commit();
    echo json_encode([
        "status" => "success", 
        "message" => "ดำเนินการสำเร็จ", 
        "current_status" => $new_status
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => "Database Error: " . $e->getMessage()]);
}
?>