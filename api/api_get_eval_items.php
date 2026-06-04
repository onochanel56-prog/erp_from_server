<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset("utf8mb4");

// ຮັບຄ່າ ID ຂອງເອກະສານປະເມີນ
$eval_id = isset($_GET['eval_id']) ? (int)$_GET['eval_id'] : 0;

$items = ['1.1' => [], '1.2' => [], '1.3' => [], '2' => [], '3' => []];

if ($eval_id > 0) {
    // ດຶງຂໍ້ມູນລາຍລະອຽດທັງໝົດທີ່ຂຶ້ນກັບເອກະສານໃບນີ້
    $sql = "SELECT * FROM lth_evaluation_items_v5 WHERE evaluation_id = $eval_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $items[$row['part_section']][] = $row;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $items]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Evaluation ID']);
}
?>