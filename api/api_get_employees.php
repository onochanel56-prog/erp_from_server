<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// 1. ຕັ້ງຄ່າການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
$host = 'localhost';
$user = 'root';
$pass = '1234'; 
$db   = 'lth_db'; 

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'ບໍ່ສາມາດເຊື່ອມຕໍ່ຖານຂໍ້ມູນໄດ້']);
    exit;
}
$conn->set_charset("utf8mb4");

// ຮັບຊື່ພະແນກທີ່ສົ່ງມາຈາກໜ້າເວັບ
$dept = isset($_GET['dept']) ? $conn->real_escape_string($_GET['dept']) : '';

// 🌟 ແກ້ໄຂ: ເພີ່ມ 'role' ເຂົ້າໄປໃນ SELECT ແລະ ເອົາເງື່ອນໄຂທີ່ລ໋ອກສະເພາະ R1-R3 ອອກ!
$sql = "SELECT staff_code, name, position, role, department, business_unit 
        FROM users 
        WHERE status = 'active' 
        AND staff_code IS NOT NULL 
        AND staff_code != ''";

// ຖ້າມີການສົ່ງພະແນກມາ ໃຫ້ຕອງເອົາສະເພາະຄົນໃນພະແນກດຽວກັນ
if (!empty($dept) && $dept !== 'all' && $dept !== 'null') {
    $sql .= " AND department = '$dept'";
}

$sql .= " ORDER BY name ASC";

$result = $conn->query($sql);
$employees = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
}

echo json_encode(['status' => 'success', 'data' => $employees]);
?>