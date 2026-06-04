<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// ຮັບຄ່າ Role ແລະ ລະຫັດພະນັກງານ ຈາກໜ້າເວັບ
$role = isset($_GET['role']) ? $_GET['role'] : 'staff'; 
$emp_id = isset($_GET['emp_id']) ? $conn->real_escape_string($_GET['emp_id']) : '';

// 🌟 ແປງ Role ໃຫ້ເປັນຕົວອັກສອນນ້ອຍທັງໝົດ
$role_lower = strtolower($role);
$sql = "";

if ($role_lower === 'ceo' || $role_lower === 'management') {
    // 1. ຖ້າເປັນ CEO: ດຶງເອກະສານທັງໝົດມາເບິ່ງໄດ້ເລີຍ ໂດຍລຽງເອົາອັນທີ່ລໍຖ້າອະນຸມັດ (pending_ceo) ຂຶ້ນກ່ອນ
    $sql = "SELECT * FROM lth_evaluations_v5 ORDER BY 
            CASE WHEN status = 'pending_ceo' THEN 1 ELSE 2 END, id DESC";

} else if ($role_lower === 'mgr' || $role_lower === 'manager') {
    // 2. ຖ້າເປັນ Manager: 
    //    - ເຫັນໃບປະເມີນຂອງຕົນເອງ (emp_id = '$emp_id')
    //    - ເຫັນໃບປະເມີນທີ່ຕົນເອງເປັນຜູ້ປະເມີນ (FIND_IN_SET('$emp_id', evaluator_id)) ແຕ່ຕ້ອງບໍ່ແມ່ນສະຖານະ 'draft'
    $sql = "SELECT * FROM lth_evaluations_v5 
            WHERE emp_id = '$emp_id' 
            OR (FIND_IN_SET('$emp_id', evaluator_id) > 0 AND status != 'draft')
            ORDER BY id DESC";

} else {
    // 3. ຖ້າເປັນ Staff ທົ່ວໄປ: ເຫັນສະເພາະໃບປະເມີນຂອງຕົນເອງເທົ່ານັ້ນ
    $sql = "SELECT * FROM lth_evaluations_v5 WHERE emp_id = '$emp_id' ORDER BY id DESC";
}

$result = $conn->query($sql);
$data = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => $data]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Query Error: ' . $conn->error]);
}
$conn->close();
?>