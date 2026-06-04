<?php
/**
 * api_get_competency_by_position.php
 * ດຶງ Competency Expectations ຕາມຕຳແໜ່ງ ແລະ ລະດັບ R
 * 
 * GET Parameters:
 *   position  - ຊື່ຕຳແໜ່ງ (required)
 *   department - ຊື່ Department (optional, ໃຊ້ຖ້າຕຳແໜ່ງຊ້ຳກັນ)
 * 
 * Response:
 *   status, position_profile, competencies (1.1, 1.2), kpi_weights
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$host = 'localhost';
$user = 'root';
$pass = '1234';
$db   = 'lth_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB connection failed']);
    exit;
}
$conn->set_charset("utf8mb4");

// ──────────────────────────────────────────
// รับ params
// ──────────────────────────────────────────
$position   = isset($_GET['position'])   ? trim($conn->real_escape_string($_GET['position']))   : '';
$department = isset($_GET['department']) ? trim($conn->real_escape_string($_GET['department'])) : '';

if (empty($position)) {
    echo json_encode(['status' => 'error', 'message' => 'position parameter is required']);
    exit;
}

// ──────────────────────────────────────────
// 1. ດຶງ Position Profile (r_level, lv, kpi weights)
// ──────────────────────────────────────────
$dept_clause = $department
    ? "AND TRIM(LOWER(pp.department)) = TRIM(LOWER('$department'))"
    : "";

$sql_profile = "
    SELECT pp.*, pp.r_level, pp.lv, pp.role_type,
           pp.kpi_obj_weight, pp.kpi_comp_weight
    FROM lth_position_profiles pp
    WHERE TRIM(LOWER(pp.position)) = TRIM(LOWER('$position'))
    $dept_clause
    LIMIT 1
";

$res_profile = $conn->query($sql_profile);

if (!$res_profile || $res_profile->num_rows === 0) {
    // Fallback: ຖ້າບໍ່ເຫັນໃນ profiles ໃຫ້ fallback ໄປຫາ users table
    $sql_fallback = "
        SELECT position, department, 'R1-R3' AS r_level, 3 AS lv,
               'พนักงาน' AS role_type, 0.60 AS kpi_obj_weight, 0.40 AS kpi_comp_weight
        FROM users
        WHERE TRIM(LOWER(position)) = TRIM(LOWER('$position'))
        LIMIT 1
    ";
    $res_profile = $conn->query($sql_fallback);
}

$profile = $res_profile ? $res_profile->fetch_assoc() : null;

if (!$profile) {
    echo json_encode([
        'status'  => 'error',
        'message' => "Position not found: $position"
    ]);
    exit;
}

$r_level = $profile['r_level'] ?? 'R1-R3';

// ──────────────────────────────────────────
// 2. ດຶງ Competency Expectations
// ──────────────────────────────────────────
// ດຶງ competency master ທີ່ຕົງກັບ position ນີ້
// target_level = 'ALL' (Core) ຫຼື ຕົງກັບ r_level ຂອງ position
$sql_comp = "
    SELECT 
        m.id            AS competency_id,
        m.part_type,
        m.target_level,
        m.title,
        m.description,
        m.max_score,
        COALESCE(pc.expect_level, m.expect_level) AS expect_level
    FROM lth_competency_master m
    LEFT JOIN lth_position_competencies pc
           ON pc.competency_id = m.id
          AND TRIM(LOWER(pc.position))   = TRIM(LOWER('$position'))
          AND TRIM(LOWER(pc.r_level))    = TRIM(LOWER('$r_level'))
    WHERE m.status = 'active'
      AND (
            m.target_level = 'ALL'
         OR m.target_level = '$r_level'
         -- Special case: ບາງ Lv4 ໃຊ້ Leader competency
         OR EXISTS (
               SELECT 1 FROM lth_position_competencies px
               WHERE px.competency_id = m.id
                 AND TRIM(LOWER(px.position)) = TRIM(LOWER('$position'))
            )
      )
    ORDER BY m.part_type, m.id
";

$res_comp = $conn->query($sql_comp);

$competencies = [
    '1.1' => [],  // Core - ທຸກຕຳແໜ່ງ
    '1.2' => [],  // Managerial - ຕາມ R level
];

if ($res_comp && $res_comp->num_rows > 0) {
    while ($row = $res_comp->fetch_assoc()) {
        $part = $row['part_type'];
        if (!isset($competencies[$part])) $competencies[$part] = [];
        $competencies[$part][] = [
            'competency_id' => (int)$row['competency_id'],
            'title'         => $row['title'],
            'description'   => $row['description'],
            'target_level'  => $row['target_level'],
            'expect_level'  => (int)$row['expect_level'],
            'max_score'     => (int)$row['max_score'],
            'actual_level'  => 0,
            'actual_score'  => 0,
        ];
    }
}

// ──────────────────────────────────────────
// 3. คำนวณ max_score summary
// ──────────────────────────────────────────
$total_comp_items = count($competencies['1.1']) + count($competencies['1.2']);
$p1_max = $total_comp_items * 10;

// ──────────────────────────────────────────
// 4. Response
// ──────────────────────────────────────────
echo json_encode([
    'status'           => 'success',
    'position_profile' => [
        'division'        => $profile['division'] ?? null,
        'department'      => $profile['department'] ?? null,
        'position'        => $profile['position']  ?? $position,
        'lv'              => (int)($profile['lv'] ?? 3),
        'r_level'         => $r_level,
        'role_type'       => $profile['role_type'] ?? null,
        'kpi_obj_weight'  => (float)($profile['kpi_obj_weight']  ?? 0.6),
        'kpi_comp_weight' => (float)($profile['kpi_comp_weight'] ?? 0.4),
    ],
    'competencies'     => $competencies,
    'summary'          => [
        'total_items'  => $total_comp_items,
        'p1_max_score' => $p1_max,
        'core_count'   => count($competencies['1.1']),
        'mgr_count'    => count($competencies['1.2']),
    ],
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

$conn->close();
?>
