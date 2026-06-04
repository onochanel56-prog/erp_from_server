<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$host = 'localhost'; $user = 'root'; $pass = '1234'; $db = 'lth_db';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

$emp_id = isset($_GET['emp_id']) ? $conn->real_escape_string($_GET['emp_id']) : '';

if (empty($emp_id)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing emp_id']);
    exit;
}

// ດຶງໃບປະເມີນຫຼ້າສຸດຂອງພະນັກງານຄົນນີ້
$sql = "SELECT * FROM lth_evaluations_v2 WHERE emp_id = '$emp_id' ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $eval = $result->fetch_assoc();
    $eval_id = $eval['id'];
    
    // ດຶງຄະແນນແຕ່ລະຂໍ້
    $sql_items = "SELECT * FROM lth_evaluation_items WHERE evaluation_id = $eval_id";
    $res_items = $conn->query($sql_items);
    
    $items = ['1.1' => [], '1.2' => [], '1.3' => [], '2' => []];
    
    while($row = $res_items->fetch_assoc()) {
        $section = $row['part_section'];
        if(isset($items[$section])) {
            $items[$section][] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'target' => $row['expected_target'],
                'max' => (float)$row['max_score'],
                'score' => (float)$row['actual_score']
            ];
        }
    }
    
    echo json_encode(['status' => 'success', 'data' => [
        'evaluation' => $eval,
        'items' => $items
    ]]);
} else {
    echo json_encode(['status' => 'not_found', 'message' => 'No evaluation found']);
}
$conn->close();
?>