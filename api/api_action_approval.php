<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "1234", "lth_db");
$conn->set_charset("utf8mb4");

// ຮັບຂໍ້ມູນຈາກ Frontend
$data = json_decode(file_get_contents("php://input"), true);

$request_id = $data['request_id'] ?? 0;
$approver_id = $data['approver_id'] ?? 0;
$action = $data['action'] ?? ''; // 'Approve' ຫຼື 'Reject'
$comment = $data['comment'] ?? '';

if (!$request_id || !$approver_id || !in_array($action, ['Approve', 'Reject'])) {
    echo json_encode(["status" => "error", "message" => "ຂໍ້ມູນບໍ່ຄົບຖ້ວນ"]);
    exit;
}

// 1. ກວດສອບເອກະສານປັດຈຸບັນ
$sql_req = "SELECT current_level, status FROM approval_requests WHERE id = $request_id";
$res_req = $conn->query($sql_req);
$req = $res_req->fetch_assoc();

if (!$req) {
    echo json_encode(["status" => "error", "message" => "ບໍ່ພົບເອກະສານນີ້ໃນຖານຂໍ້ມູນ"]);
    exit;
}

if ($req['status'] !== 'Pending') {
    echo json_encode(["status" => "error", "message" => "ເອກະສານນີ້ຖືກຈັດການໄປແລ້ວ (Status: " . $req['status'] . ")"]);
    exit;
}

$current_level = (int)$req['current_level'];

// 2. ບັນທຶກປະຫວັດການກົດ (Log)
$sql_log = "INSERT INTO approval_logs (request_id, approver_id, step_level, action, comment) 
            VALUES ($request_id, $approver_id, $current_level, '$action', '$comment')";
$conn->query($sql_log);

// 3. ອັບເດດສະຖານະຫຼັກ ແລະ ສ້າງຂໍ້ຄວາມແຈ້ງເຕືອນ
$update_sql = "";
$status_message = "";

if ($action === 'Reject') {
    $update_sql = "UPDATE approval_requests SET status = 'Rejected' WHERE id = $request_id";
    $status_message = "❌ ປະຕິເສດເອກະສານແລ້ວ";
    
} else if ($action === 'Approve') {
    if ($current_level === 1) {
        $update_sql = "UPDATE approval_requests SET current_level = 2 WHERE id = $request_id";
        $status_message = "✅ ອະນຸມັດສຳເລັດ (ສົ່ງຕໍ່ໃຫ້ Manager Level 2 ແລ້ວ)";
    } else if ($current_level === 2) {
        $update_sql = "UPDATE approval_requests SET current_level = 3 WHERE id = $request_id";
        $status_message = "✅ ອະນຸມັດສຳເລັດ (ສົ່ງຕໍ່ໃຫ້ Management Level 3 ແລ້ວ)";
    } else if ($current_level >= 3) {
        $update_sql = "UPDATE approval_requests SET status = 'Completed' WHERE id = $request_id";
        $status_message = "🌟 ອະນຸມັດສຳເລັດ 100% (Completed)";
    }
}

// 4. ລັນຄຳສັ່ງອັບເດດ Database
if ($update_sql !== "") {
    if ($conn->query($update_sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => $status_message]);
    } else {
        echo json_encode(["status" => "error", "message" => "ອັບເດດຖານຂໍ້ມູນບໍ່ສຳເລັດ: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ບໍ່ມີການປ່ຽນແປງໃດໆ"]);
}

$conn->close();
?>