<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// ກວດສອບ Preflight request (ສຳຄັນສຳລັບການຍິງ API ຂ້າມໂດເມນ ຫຼື ແບບ fetch)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 1. ເຊື່ອມຕໍ່ Database
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}
$conn->set_charset("utf8mb4");

// 2. ອ່ານຂໍ້ມູນ JSON ທີ່ສົ່ງມາແບບດິບ (Raw Payload)
$jsonInput = file_get_contents("php://input");

// 3. ຖ້າບໍ່ມີ JSON ສົ່ງມາ ໃຫ້ລອງອ່ານຈາກ $_POST (ກໍລະນີສົ່ງແບບ FormData)
if (empty($jsonInput)) {
    $data = $_POST;
} else {
    // ແປງ JSON ເປັນ Array
    $data = json_decode($jsonInput, true);
    
    // ຖ້າແປງ JSON ບໍ່ສຳເລັດ (Error)
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format', 'raw_input' => $jsonInput]);
        exit;
    }
}

// 4. ກວດສອບວ່າໄດ້ຮັບຂໍ້ມູນຄົບຖ້ວນຫຼືບໍ່
if (!isset($data['eval_id']) || !isset($data['status'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields (eval_id or status)', 'received_data' => $data]);
    exit;
}

// 5. ກຽມຂໍ້ມູນກ່ອນບັນທຶກລົງຖານຂໍ້ມູນ (ປ້ອງກັນ SQL Injection)
$eval_id = (int)$data['eval_id'];
$status = $conn->real_escape_string(trim($data['status']));
$remark = isset($data['remark']) ? $conn->real_escape_string(trim($data['remark'])) : null;

// 6. ອັບເດດສະຖານະໃນຕາຕະລາງຫຼັກ
if ($remark !== null) {
    $sql = "UPDATE lth_evaluations_v5 SET status = '$status', ceo_remark = '$remark' WHERE id = $eval_id";
} else {
    $sql = "UPDATE lth_evaluations_v5 SET status = '$status' WHERE id = $eval_id";
}

if ($conn->query($sql) === TRUE) {
    echo json_encode(['status' => 'success', 'updated_id' => $eval_id, 'new_status' => $status]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to update database: ' . $conn->error]);
}

$conn->close();
?>