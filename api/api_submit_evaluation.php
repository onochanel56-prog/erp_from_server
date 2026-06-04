<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) { 
    echo json_encode(['status' => 'error', 'message' => 'No Data received from frontend']); 
    exit; 
}

$eval_id = isset($data['eval_id']) && $data['eval_id'] !== null ? (int)$data['eval_id'] : null;
$status = isset($data['status']) ? $conn->real_escape_string($data['status']) : 'draft';

$conn->begin_transaction();
try {
    if($eval_id) {
        $sql = "UPDATE lth_evaluations_v5 SET 
                p1_max = {$data['p1_max']}, p1_actual = {$data['p1_actual']}, 
                p2_max = {$data['p2_max']}, p2_actual = {$data['p2_actual']}, 
                net_score = {$data['net_score']}, 
                net_score_30 = {$data['net_score_30']}, 
                net_score_60 = {$data['net_score_60']}, 
                net_score_90 = {$data['net_score_90']}, 
                status = '$status'
                WHERE id = $eval_id";
        if(!$conn->query($sql)) throw new Exception("Error updating main table: " . $conn->error);
        
        $conn->query("DELETE FROM lth_evaluation_items_v5 WHERE evaluation_id = $eval_id");
    } else {
        $emp_id = $conn->real_escape_string($data['emp_id']);
        $emp_name = $conn->real_escape_string($data['emp_name']);
        $evaluator_id = $conn->real_escape_string($data['evaluator_id']);
        $evaluator_name = $conn->real_escape_string($data['evaluator_name']);
        
        $sql = "INSERT INTO lth_evaluations_v5 
                (emp_id, emp_name, evaluator_id, evaluator_name, p1_max, p1_actual, p2_max, p2_actual, net_score, net_score_30, net_score_60, net_score_90, status) 
                VALUES ('$emp_id', '$emp_name', '$evaluator_id', '$evaluator_name', {$data['p1_max']}, {$data['p1_actual']}, {$data['p2_max']}, {$data['p2_actual']}, {$data['net_score']}, {$data['net_score_30']}, {$data['net_score_60']}, {$data['net_score_90']}, '$status')";
        if(!$conn->query($sql)) throw new Exception("Error creating main record: " . $conn->error);
        
        $eval_id = $conn->insert_id;
    }
    
    $stmt_item = $conn->prepare("INSERT INTO lth_evaluation_items_v5 
        (evaluation_id, part_section, title, expected_result, expect_level, actual_level, 
        track_30_status, track_30_comment, track_30_score, 
        track_60_status, track_60_comment, track_60_score, 
        track_90_status, track_90_comment, track_90_score, 
        max_score, actual_score) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($data['items'] as $sec => $items) {
        foreach ($items as $item) {
            $title   = isset($item['title']) ? $item['title'] : '';
            $exp_res = isset($item['expected_result']) ? $item['expected_result'] : '';
            $exp_lvl = isset($item['expect_level']) ? (int)$item['expect_level'] : 0;
            $act_lvl = isset($item['actual_level']) ? (int)$item['actual_level'] : 0;
            
            $t30_status  = isset($item['track_30_status']) ? $item['track_30_status'] : '';
            $t30_comment = isset($item['track_30_comment']) ? $item['track_30_comment'] : '';
            $t30_score   = isset($item['track_30_score']) && $item['track_30_score'] !== '' ? (float)$item['track_30_score'] : 0;

            $t60_status  = isset($item['track_60_status']) ? $item['track_60_status'] : '';
            $t60_comment = isset($item['track_60_comment']) ? $item['track_60_comment'] : '';
            $t60_score   = isset($item['track_60_score']) && $item['track_60_score'] !== '' ? (float)$item['track_60_score'] : 0;

            $t90_status  = isset($item['track_90_status']) ? $item['track_90_status'] : '';
            $t90_comment = isset($item['track_90_comment']) ? $item['track_90_comment'] : '';
            $t90_score   = isset($item['track_90_score']) && $item['track_90_score'] !== '' ? (float)$item['track_90_score'] : 0;

            $max_score   = isset($item['max_score']) ? (float)$item['max_score'] : 0;
            $actual_score= isset($item['actual_score']) ? (float)$item['actual_score'] : 0;

            $stmt_item->bind_param("isssiisssdsdsdsdd", 
                $eval_id, $sec, $title, $exp_res, $exp_lvl, $act_lvl, 
                $t30_status, $t30_comment, $t30_score,
                $t60_status, $t60_comment, $t60_score,
                $t90_status, $t90_comment, $t90_score,
                $max_score, $actual_score);
            
            $stmt_item->execute();
        }
    }
    
    $conn->commit();
    echo json_encode(['status' => 'success', 'eval_id' => $eval_id]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>