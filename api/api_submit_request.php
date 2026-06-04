<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");
date_default_timezone_set("Asia/Vientiane");

// 1. ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
$host = "localhost"; 
$user = "root";
$pass = "1234";
$db   = "lth_db"; // ປ່ຽນຊື່ຖານຂໍ້ມູນໃຫ້ກົງກັບຂອງເຈົ້າ

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "ເຊື່ອມຕໍ່ຖານຂໍ້ມູນບໍ່ສຳເລັດ"]);
    exit;
}

// 2. ຮັບຂໍ້ມູນຈາກ Frontend
// ສົມມຸດວ່າສົ່ງມາເປັນແບບ Form Data
$title = $_POST['title'] ?? '';
$details = $_POST['details'] ?? '';
$category = $_POST['category'] ?? 'Memo';
$requester_id = $_POST['requester_id'] ?? 0; // ຄວນດຶງຈາກຜູ້ໃຊ້ທີ່ Login

if(empty($title) || empty($category)) {
    echo json_encode(["status" => "error", "message" => "ກະລຸນາກອກຂໍ້ມູນໃຫ້ຄົບຖ້ວນ"]);
    exit;
}

// 3. Generate ເລກ Ticket (ຕົວຢ່າງ: REQ-2025-0001)
$year = date("Y");
$sql_count = "SELECT COUNT(id) AS total FROM approval_requests WHERE YEAR(created_at) = '$year'";
$res_count = $conn->query($sql_count);
$row = $res_count->fetch_assoc();
$next_id = $row['total'] + 1;

$prefix = "REQ"; // ເຈົ້າສາມາດປ່ຽນເປັນ IT, HR ຕາມ Category ໄດ້
$ticket_no = $prefix . "-" . $year . "-" . str_pad($next_id, 4, '0', STR_PAD_LEFT);

// 4. ບັນທຶກລົງຖານຂໍ້ມູນ
$sql = "INSERT INTO approval_requests (ticket_no, requester_id, category, title, details, current_level, status) 
        VALUES ('$ticket_no', '$requester_id', '$category', '$title', '$details', 1, 'Pending')";

if ($conn->query($sql) === TRUE) {
    echo json_encode([
        "status" => "success", 
        "message" => "ສ້າງຄຳຂໍສຳເລັດແລ້ວ!",
        "ticket_no" => $ticket_no
    ]);
    
    // (ໃນອະນາຄົດ: ເຈົ້າຈະຂຽນ Code ສົ່ງ Email ແຈ້ງເຕືອນ Level 1 ໄວ້ລຸ່ມນີ້)
    
} else {
    echo json_encode(["status" => "error", "message" => "ເກີດຂໍ້ຜິດພາດ: " . $conn->error]);
}

$conn->close();
?>