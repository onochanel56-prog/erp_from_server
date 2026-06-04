<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");
date_default_timezone_set("Asia/Vientiane");

// 处理 OPTIONS 请求 (Preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 1. ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
$host = "localhost"; 
$user = "root";
$pass = "";
$db   = "lth_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "ເຊື່ອມຕໍ່ຖານຂໍ້ມູນບໍ່ສຳເລັດ"]);
    exit;
}

// ຕັ້ງຄ່າ charset ໃຫ້ຮອງຮັບພາສາລາວ
$conn->set_charset("utf8mb4");

// ຮັບຂໍ້ມູນ JSON ຈາກ Frontend
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($data['username']) ? $conn->real_escape_string($data['username']) : '';
    $password = isset($data['password']) ? $conn->real_escape_string($data['password']) : '';

    if (empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "ກະລຸນາປ້ອນຂໍ້ມູນໃຫ້ຄົບ"]);
        exit;
    }

    // ✅ ແກ້ໄຂ: ເພີ່ມ profile_pic ເຂົ້າໃນຄຳສັ່ງ SELECT
    // ✅ ແກ້ໄຂ: ເພີ່ມ staff_code ແລະ business_unit ເຂົ້າໃນຄຳສັ່ງ SELECT
    $sql = "SELECT id, staff_code, username, name, role, department, position, business_unit, profile_pic FROM users WHERE username = '$username' AND password = '$password' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user_data = $result->fetch_assoc();
        
        // ປັບປຸງການສົ່ງຄ່າ Role: ລຶບຊ່ອງວ່າງ ແລະ ເຮັດໃຫ້ເປັນຕົວພິມນ້ອຍເພື່ອໃຫ້ Frontend ກວດເຊັກໄດ້ງ່າຍ
        $cleanRole = strtolower(trim($user_data['role']));

        echo json_encode([
            "status" => "success",
            "user" => [
                "id" => $user_data['id'],
                "username" => $user_data['username'],
                "name" => $user_data['name'],
                "role" => $user_data['role'], // ຊື່ Role ຕົ້ນສະບັບ (ສຳລັບສະແດງຜົນ)
                "roleId" => $cleanRole,       // ID Role ທີ່ສະອາດແລ້ວ (ສຳລັບເຊັກສິດ)
                "department" => $user_data['department'],
                "position" => $user_data['position'], // 👈 ຕື່ມແຖວນີ້ເຂົ້າໄປ
                "staffCode" => $user_data['staff_code'],     // 👈 ເພີ່ມແຖວນີ້
                "businessUnit" => $user_data['business_unit'], // 👈 ເພີ່ມແຖວນີ້
                "profilePic" => $user_data['profile_pic'] // ✅ ແກ້ໄຂ: ເພີ່ມແຖວນີ້ເພື່ອສົ່ງຮູບໄປໃຫ້ Frontend
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "ຊື່ຜູ້ໃຊ້ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request Method"]);
}

$conn->close();
?>