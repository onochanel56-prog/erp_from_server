<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset("utf8mb4");

$emp_id = isset($_GET['emp_id']) ? $conn->real_escape_string($_GET['emp_id']) : '';

$sql = "SELECT * FROM lth_evaluations_v5 WHERE emp_id = '$emp_id' ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $eval = $result->fetch_assoc();
    $items = ['1.1' => [], '1.2' => [], '1.3' => [], '2' => []];
    
    $res_items = $conn->query("SELECT * FROM lth_evaluation_items_v5 WHERE evaluation_id = " . $eval['id']);
    while($row = $res_items->fetch_assoc()) {
        $items[$row['part_section']][] = $row;
    }
    echo json_encode(['status' => 'success', 'data' => ['evaluation' => $eval, 'items' => $items]]);
} else {
    echo json_encode(['status' => 'not_found']);
}
?>