<?php
/**
 * api_get_competency_master.php (v10)
 * KEY FIX: 1.1/1.3 fallback runs even when pos="" 
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli('localhost','root','1234','lth_db');
$conn->set_charset('utf8mb4');
if ($conn->connect_error) { echo json_encode(['status'=>'error','message'=>'DB error']); exit; }

$pos  = trim($conn->real_escape_string($_GET['position']   ?? ''));
$dept = trim($conn->real_escape_string($_GET['department'] ?? ''));

// ── Resolve r_level ───────────────────────────────────────────
$r_level = 'R1-R3';
if (!empty($pos)) {
    $rq = $conn->query("SELECT r_level FROM lth_position_profiles
                         WHERE TRIM(LOWER(position))=TRIM(LOWER('$pos')) LIMIT 1");
    if ($rq && $row=$rq->fetch_assoc()) $r_level = $row['r_level'];
}
if (!empty($_GET['target_r'])) {
    $tr = strtoupper($_GET['target_r']);
    if     (strpos($tr,'R5')!==false || strpos($tr,'R6')!==false) $r_level = 'R5-R6';
    elseif (strpos($tr,'R4')!==false)                              $r_level = 'R4';
}

$data = ['1.1'=>[], '1.2'=>[], '1.3'=>[]];

// ── 1.1 + 1.3 via position (INNER JOIN) ──────────────────────
if (!empty($pos)) {
    $r13 = $conn->query("
        SELECT m.part_type, m.title, m.description, m.max_score, pc.expect_level
        FROM lth_competency_master m
        INNER JOIN lth_position_competencies pc
                ON pc.competency_id = m.id
               AND TRIM(LOWER(pc.position)) = TRIM(LOWER('$pos'))
        WHERE m.status='active' AND m.part_type IN ('1.1','1.3')
        ORDER BY m.part_type, m.id
    ");
    while ($r13 && $row=$r13->fetch_assoc()) {
        $data[$row['part_type']][] = [
            'title'          => $row['title'],
            'expected_result'=> $row['description'] ?? '',
            'expected_level' => (int)$row['expect_level'],
            'max_score'      => (int)$row['max_score'],
            'actual_level'   => 0,
        ];
    }
}

// ── FALLBACK: runs when pos empty OR position has no mapping ──
// Always populate 1.1 and 1.3 from master table when still empty
if (empty($data['1.1'])) {
    $rf = $conn->query("
        SELECT part_type, title, description, max_score, expect_level
        FROM lth_competency_master
        WHERE status='active'
          AND part_type IN ('1.1','1.3')
          AND (target_level='ALL' OR target_level='$r_level')
        ORDER BY part_type, id
    ");
    while ($rf && $row=$rf->fetch_assoc()) {
        $data[$row['part_type']][] = [
            'title'          => $row['title'],
            'expected_result'=> $row['description'] ?? '',
            'expected_level' => (int)($row['expect_level'] ?? 3),
            'max_score'      => (int)$row['max_score'],
            'actual_level'   => 0,
        ];
    }
}

// ── 1.2 Functional (exact position) ──────────────────────────
if (!empty($dept) && !empty($pos)) {
    $r12 = $conn->query("
        SELECT di.title, di.description,
               COALESCE(dip.expect_level,3) AS expect_level
        FROM lth_dept_items di
        INNER JOIN lth_dept_item_positions dip
               ON dip.item_id = di.id
              AND CONVERT(dip.position USING utf8mb4) COLLATE utf8mb4_general_ci
                = CONVERT('$pos' USING utf8mb4) COLLATE utf8mb4_general_ci
              AND dip.expect_level IS NOT NULL
        WHERE CONVERT(di.department USING utf8mb4) COLLATE utf8mb4_general_ci
            = CONVERT('$dept' USING utf8mb4) COLLATE utf8mb4_general_ci
          AND di.part_type='1.2' AND di.status='active'
        ORDER BY di.sort_order, di.id
    ");
    while ($r12 && $row=$r12->fetch_assoc()) {
        $data['1.2'][] = [
            'title'          => $row['title'],
            'expected_result'=> $row['description'] ?? '',
            'expected_level' => (int)$row['expect_level'],
            'max_score'      => 10,
            'actual_level'   => 0,
        ];
    }
} elseif (!empty($dept)) {
    // Fallback: dept only, no position
    $r12f = $conn->query("
        SELECT di.title, di.description, COALESCE(MIN(dip.expect_level),3) AS expect_level
        FROM lth_dept_items di
        JOIN lth_dept_item_positions dip ON dip.item_id = di.id
        JOIN lth_position_profiles pp
          ON CONVERT(pp.position USING utf8mb4) COLLATE utf8mb4_general_ci
           = CONVERT(dip.position USING utf8mb4) COLLATE utf8mb4_general_ci
         AND pp.r_level = '$r_level'
        WHERE CONVERT(di.department USING utf8mb4) COLLATE utf8mb4_general_ci
            = CONVERT('$dept' USING utf8mb4) COLLATE utf8mb4_general_ci
          AND di.part_type='1.2' AND di.status='active'
        GROUP BY di.id ORDER BY di.sort_order
    ");
    while ($r12f && $row=$r12f->fetch_assoc()) {
        $data['1.2'][] = [
            'title'          => $row['title'],
            'expected_result'=> $row['description'] ?? '',
            'expected_level' => (int)$row['expect_level'],
            'max_score'      => 10,
            'actual_level'   => 0,
        ];
    }
}

// ── Objectives — ALL for dept (employee selects via dropdown) ─
$objectives = [];
if (!empty($dept)) {
    $ro = $conn->query("
        SELECT id, title, description
        FROM lth_dept_items
        WHERE CONVERT(department USING utf8mb4) COLLATE utf8mb4_general_ci
            = CONVERT('$dept' USING utf8mb4) COLLATE utf8mb4_general_ci
          AND part_type='2' AND status='active'
        ORDER BY sort_order, id
    ");
    while ($ro && $row=$ro->fetch_assoc()) {
        $objectives[] = [
            'id'          => (int)$row['id'],
            'title'       => $row['title'],
            'description' => $row['description'] ?? '',
        ];
    }
}

echo json_encode([
    'status'     => 'success',
    'data'       => $data,
    'objectives' => $objectives,
    'debug'      => ['r_level'=>$r_level,'pos'=>$pos,'dept'=>$dept], // remove after testing
], JSON_UNESCAPED_UNICODE);
?>
