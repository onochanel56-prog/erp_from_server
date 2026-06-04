<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "1234", "lth_db");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB Error"]);
    exit;
}

$role = $_GET['role'] ?? '';

// ກຳນົດວ່າ Role ໃດ ມີສິດເຫັນເອກະສານ Level ໃດ
$target_level = 0;
if ($role === 'supervisor') $target_level = 1;
else if ($role === 'mgr' || $role === 'manager') $target_level = 2;
else if ($role === 'management' || $role === 'admin') $target_level = 3;

if ($target_level === 0) {
    echo json_encode(["status" => "success", "data" => [], "message" => "ບໍ່ມີສິດອະນຸມັດ"]);
    exit;
}

// ດຶງເອກະສານທີ່ຍັງ Pending ແລະ ກົງກັບ Level ຂອງຜູ້ທີ່ Login
$sql = "SELECT id, ticket_no, category, title, requester_id, created_at, current_level 
        FROM approval_requests 
        WHERE status = 'Pending' AND current_level = $target_level 
        ORDER BY created_at ASC";

$result = $conn->query($sql);
$data = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $row['created_at'] = date("d/m/Y H:i", strtotime($row['created_at']));
        $data[] = $row;
    }
}

echo json_encode(["status" => "success", "data" => $data, "target_level" => $target_level]);
$conn->close();
?>