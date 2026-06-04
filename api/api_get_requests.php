<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ lth_db
$host = "localhost"; 
$user = "root";
$pass = "1234";
$db   = "lth_db"; 

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "ເຊື່ອມຕໍ່ຖານຂໍ້ມູນບໍ່ສຳເລັດ"]);
    exit;
}

// ຮັບຄ່າ requester_id (ຄົນທີ່ Login ຢູ່)
$requester_id = isset($_GET['requester_id']) ? intval($_GET['requester_id']) : 0;

// ດຶງຂໍ້ມູນລຽງຈາກໃໝ່ໄປເກົ່າ
$sql = "SELECT id, ticket_no, category, title, current_level, status, created_at 
        FROM approval_requests 
        WHERE requester_id = $requester_id 
        ORDER BY created_at DESC";

$result = $conn->query($sql);
$data = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // ແປງຮູບແບບວັນທີໃຫ້ງາມຂຶ້ນ (ຖ້າຕ້ອງການ)
        $row['created_at'] = date("d/m/Y H:i", strtotime($row['created_at']));
        $data[] = $row;
    }
    echo json_encode(["status" => "success", "data" => $data]);
} else {
    echo json_encode(["status" => "success", "data" => []]);
}

$conn->close();
?>