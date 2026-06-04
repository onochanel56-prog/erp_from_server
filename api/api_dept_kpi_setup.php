<?php
/**
 * api_dept_kpi_setup.php (v3 — position-based)
 *
 * GET  ?action=list&department=X
 *      ?action=r_level&position=X
 * POST { action, department, part_type, id?, title, description, sort_order?,
 *        positions: { "Developer": {expect_level|max_score|null}, ... } }
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

$conn = new mysqli('localhost','root','1234','lth_db');
$conn->set_charset('utf8mb4');
if ($conn->connect_error) { echo json_encode(['status'=>'error','message'=>'DB error']); exit; }

function esc($c,$v){ return $c->real_escape_string(trim($v??'')); }
function ok($d=null){ echo json_encode(['status'=>'success','data'=>$d],JSON_UNESCAPED_UNICODE); }
function err($m)    { echo json_encode(['status'=>'error','message'=>$m]); }

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? 'list';

    // ── r_level lookup ───────────────────────────────────────
    if ($action === 'r_level') {
        $pos = esc($conn, $_GET['position'] ?? '');
        $rq = $conn->query("SELECT r_level FROM lth_position_profiles
                             WHERE TRIM(LOWER(position))=TRIM(LOWER('$pos')) LIMIT 1");
        $rl = ($rq && $row=$rq->fetch_assoc()) ? $row['r_level'] : 'R1-R3';
        ok(['r_level' => $rl]); exit;
    }

    // ── list: items + positions ──────────────────────────────
    $dept = esc($conn, $_GET['department'] ?? '');
    if (!$dept) { err('department required'); exit; }

    // 1. Positions in this department (from lth_position_profiles)
    $rp = $conn->query("
        SELECT position, r_level, lv
        FROM lth_position_profiles
        WHERE CONVERT(department USING utf8mb4) COLLATE utf8mb4_general_ci
            = CONVERT('$dept' USING utf8mb4) COLLATE utf8mb4_general_ci
          AND status = 'active'
        ORDER BY lv, position
    ");
    $positions = [];
    while ($rp && $row = $rp->fetch_assoc()) {
        $positions[] = [
            'position' => $row['position'],
            'r_level'  => $row['r_level'],
            'lv'       => (int)$row['lv'],
        ];
    }

    // 2. Items with per-position values
    $ri = $conn->query("
        SELECT di.id, di.part_type, di.title, di.description, di.sort_order,
               dip.position AS pos, dip.expect_level, dip.max_score
        FROM lth_dept_items di
        LEFT JOIN lth_dept_item_positions dip ON dip.item_id = di.id
        WHERE CONVERT(di.department USING utf8mb4) COLLATE utf8mb4_general_ci
            = CONVERT('$dept' USING utf8mb4) COLLATE utf8mb4_general_ci
          AND di.status = 'active'
        ORDER BY di.part_type, di.sort_order, di.id
    ");

    $map = [];
    while ($ri && $row = $ri->fetch_assoc()) {
        $id = $row['id'];
        if (!isset($map[$id])) {
            $map[$id] = [
                'id'          => (int)$id,
                'part_type'   => $row['part_type'],
                'title'       => $row['title'],
                'description' => $row['description'] ?? '',
                'sort_order'  => (int)$row['sort_order'],
                'positions'   => [],
            ];
        }
        if ($row['pos']) {
            $map[$id]['positions'][$row['pos']] = [
                'expect_level' => $row['expect_level'] !== null ? (int)$row['expect_level']   : null,
                'max_score'    => $row['max_score']    !== null ? (float)$row['max_score']    : null,
            ];
        }
    }

    $functional = [];
    $objectives = [];
    foreach ($map as $item) {
        if ($item['part_type'] === '1.2') $functional[] = $item;
        else                              $objectives[]  = $item;
    }

    ok(['positions' => $positions, 'functional' => $functional, 'objectives' => $objectives]);
    exit;
}

// ══ POST ══════════════════════════════════════════════════════
$body   = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $body['action'] ?? '';

// ── save_item ────────────────────────────────────────────────
if ($action === 'save_item') {
    $dept      = esc($conn, $body['department'] ?? '');
    $part_type = esc($conn, $body['part_type']  ?? '');
    $title     = esc($conn, $body['title']      ?? '');
    $desc      = esc($conn, $body['description']?? '');
    $sort      = (int)($body['sort_order'] ?? 0);
    $id        = (int)($body['id'] ?? 0);
    $pos_data  = $body['positions'] ?? [];  // { "Developer": {expect_level:3} | null }

    if (!$title || !$dept || !in_array($part_type, ['1.2','2'])) {
        err('title, department, part_type required'); exit;
    }

    if ($id > 0) {
        $conn->query("UPDATE lth_dept_items
                      SET title='$title', description='$desc', sort_order=$sort
                      WHERE id=$id AND CONVERT(department USING utf8mb4) COLLATE utf8mb4_general_ci
                          = CONVERT('$dept' USING utf8mb4) COLLATE utf8mb4_general_ci");
    } else {
        $conn->query("INSERT INTO lth_dept_items
                      (department, part_type, title, description, sort_order)
                      VALUES ('$dept','$part_type','$title','$desc',$sort)");
        $id = $conn->insert_id;
    }

    // Upsert per-position values
    // For part_type='2' (objectives): no position assignment needed
    if ($part_type !== '2') {
        foreach ($pos_data as $pos => $val) {
            $pos_e = esc($conn, $pos);
            if ($val === null || $val === false) {
                $conn->query("DELETE FROM lth_dept_item_positions
                              WHERE item_id=$id AND position='$pos_e'");
            } else {
                $el = isset($val['expect_level']) && $val['expect_level'] !== null
                      ? (int)$val['expect_level'] : 'NULL';
                $conn->query("INSERT INTO lth_dept_item_positions
                                (item_id, position, expect_level, max_score)
                              VALUES ($id,'$pos_e',$el,NULL)
                              ON DUPLICATE KEY UPDATE
                                expect_level=$el, max_score=NULL");
            }
        }
    }

    ok(['id' => $id]);
    exit;
}

// ── delete_item ──────────────────────────────────────────────
if ($action === 'delete_item') {
    $id = (int)($body['id'] ?? 0);
    if (!$id) { err('id required'); exit; }
    $conn->query("UPDATE lth_dept_items SET status='inactive' WHERE id=$id");
    $conn->query("DELETE FROM lth_dept_item_positions WHERE item_id=$id");
    ok(['id' => $id]);
    exit;
}

// ── reorder ──────────────────────────────────────────────────
if ($action === 'reorder') {
    foreach (($body['items'] ?? []) as $item) {
        $oid = (int)($item['id'] ?? 0);
        $ord = (int)($item['sort_order'] ?? 0);
        if ($oid) $conn->query("UPDATE lth_dept_items SET sort_order=$ord WHERE id=$oid");
    }
    ok(); exit;
}

err('Unknown action: '.$action);
?>
