<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$host = "localhost"; 
$user = "root";
$pass = "1234";
$db   = "lth_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}
$conn->set_charset("utf8mb4");

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($data['id']) ? $conn->real_escape_string($data['id']) : '';
    $username = isset($data['username']) ? $conn->real_escape_string($data['username']) : ''; // ✅ ຮັບຄ່າ username
    $name = isset($data['name']) ? $conn->real_escape_string($data['name']) : '';
    $password = isset($data['password']) ? $conn->real_escape_string($data['password']) : '';
    $profile_pic = isset($data['profilePic']) ? $conn->real_escape_string($data['profilePic']) : '';

    if (empty($id)) {
        echo json_encode(["status" => "error", "message" => "ບໍ່ມີ ID ຜູ້ໃຊ້"]);
        exit;
    }

    // ✅ ອັບເດດ username ລົງຖານຂໍ້ມູນພ້ອມ
    if (!empty($password)) {
        $sql = "UPDATE users SET username = '$username', name = '$name', password = '$password', profile_pic = '$profile_pic' WHERE id = '$id'";
    } else {
        $sql = "UPDATE users SET username = '$username', name = '$name', profile_pic = '$profile_pic' WHERE id = '$id'";
    }

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "ອັບເດດຂໍ້ມູນສຳເລັດ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "ເກີດຂໍ້ຜິດພາດ: " . $conn->error]);
    }
}
$conn->close();
?>