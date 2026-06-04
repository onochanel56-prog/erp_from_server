<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$host = 'localhost'; $user = 'root'; $pass = '1234'; $db = 'lth_db';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

$target_r = $_GET['target_r'] ?? '';
$dept     = trim($_GET['department'] ?? '');
$pos      = trim($_GET['position']   ?? '');

// ── Step 1: ดู params ที่รับมา ──────────────────────────────
$debug = [];
$debug['received'] = [
    'target_r'   => $target_r,
    'department' => $dept,
    'position'   => $pos,
];

// ── Step 2: ค้นหา position ใน lth_position_profiles ─────────
$r1 = $conn->query("SELECT * FROM lth_position_profiles 
    WHERE TRIM(LOWER(position)) = TRIM(LOWER('". $conn->real_escape_string($pos) ."')) LIMIT 1");
$profile_match = $r1 ? $r1->fetch_assoc() : null;
$debug['profile_match'] = $profile_match;

// ── Step 3: ค้นหาแบบ LIKE (กรณี spacing ต่าง) ───────────────
$r2 = $conn->query("SELECT position, department, r_level FROM lth_position_profiles 
    WHERE position LIKE '%" . $conn->real_escape_string(substr($pos,0,10)) . "%' LIMIT 5");
$like_matches = [];
while ($r2 && $row = $r2->fetch_assoc()) $like_matches[] = $row;
$debug['similar_positions_in_profiles'] = $like_matches;

// ── Step 4: ดู position ใน lth_position_competencies ─────────
$r3 = $conn->query("SELECT DISTINCT position, r_level FROM lth_position_competencies 
    WHERE position LIKE '%" . $conn->real_escape_string(substr($pos,0,10)) . "%' LIMIT 5");
$comp_matches = [];
while ($r3 && $row = $r3->fetch_assoc()) $comp_matches[] = $row;
$debug['similar_positions_in_competencies'] = $comp_matches;

// ── Step 5: ตรวจ users table ว่า position field ตรงกันไหม ───
$r4 = $conn->query("SELECT DISTINCT position, department, business_unit FROM users 
    WHERE position LIKE '%" . $conn->real_escape_string(substr($pos,0,6)) . "%' LIMIT 5");
$user_pos = [];
while ($r4 && $row = $r4->fetch_assoc()) $user_pos[] = $row;
$debug['users_with_similar_position'] = $user_pos;

// ── Step 6: ลอง JOIN ดูว่า match ไหม ────────────────────────
$pos_esc = $conn->real_escape_string($pos);
$dept_esc = $conn->real_escape_string($dept);
$r5 = $conn->query("
    SELECT m.id, m.title, m.target_level,
           pc.expect_level AS pos_level,
           m.expect_level  AS master_level
    FROM lth_competency_master m
    LEFT JOIN lth_position_competencies pc
           ON pc.competency_id = m.id
          AND TRIM(LOWER(pc.position)) = TRIM(LOWER('$pos_esc'))
    WHERE m.status='active' LIMIT 10
");
$join_result = [];
while ($r5 && $row = $r5->fetch_assoc()) $join_result[] = $row;
$debug['join_test_result'] = $join_result;

echo json_encode($debug, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
