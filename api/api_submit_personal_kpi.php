<?php
/**
 * api_submit_personal_kpi.php  (v1.0)
 * =====================================================================
 * บันทึก / อัปเดต Personal KPI (Annual Evaluation)
 *
 * Method : POST (JSON body)
 * Tables : lth_personal_kpi, lth_personal_kpi_items, lth_personal_kpi_logs
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

// ── Load Calculator ──────────────────────────────────────────
require_once __DIR__ . '/04_personal_kpi_calculator.php';

// ── Database ────────────────────────────────────────────────
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset('utf8mb4');
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// ── Receive Payload ─────────────────────────────────────────
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No JSON payload received']);
    exit;
}

// ── Core Fields ─────────────────────────────────────────────
$kpi_id     = isset($data['kpi_id']) && $data['kpi_id'] ? (int)$data['kpi_id'] : null;
$eval_year  = (int)($data['eval_year']   ?? date('Y'));
$eval_period = $conn->real_escape_string($data['eval_period'] ?? 'full_year');
$status     = $conn->real_escape_string($data['status']       ?? 'draft');

// ── Raw Scores ──────────────────────────────────────────────
$p1_max    = (float)($data['p1_max']    ?? 0);
$p1_actual = (float)($data['p1_actual'] ?? 0);
$p2_max    = (float)($data['p2_max']    ?? 0);
$p2_actual = (float)($data['p2_actual'] ?? 0);

// ── Position lookup (needed for weight) ─────────────────────
$position = $conn->real_escape_string($data['position'] ?? '');
if (empty($position) && !empty($data['emp_id'])) {
    $s = $conn->prepare(
        "SELECT position FROM users WHERE staff_code = ? AND status = 'active' LIMIT 1"
    );
    $s->bind_param('s', $data['emp_id']);
    $s->execute();
    $s->bind_result($position);
    if (!$s->fetch()) $position = '';
    $s->close();
}

// ── Calculate Scores ────────────────────────────────────────
$calc = pkpi_calc_result($conn, $p1_actual, $p1_max, $p2_actual, $p2_max, $position);
$comp_score_100 = $calc['comp_score_100'];
$obj_score_100  = $calc['obj_score_100'];
$comp_weight    = $calc['comp_weight'];
$obj_weight     = $calc['obj_weight'];
$total_score    = $calc['total_score'];
$grade          = $calc['grade'];

// ── Escape helper ────────────────────────────────────────────
$esc = fn($v) => $conn->real_escape_string((string)($v ?? ''));

// ── Department / Division ───────────────────────────────────
$dept    = $esc($data['department'] ?? '');
$div     = $esc($data['division']   ?? '');
$mgr_cmt = $esc($data['mgr_comment'] ?? '');
$eval_id_str   = $esc($data['evaluator_id']   ?? '');
$eval_name_str = $esc($data['evaluator_name'] ?? '');

// ── Transaction ─────────────────────────────────────────────
$conn->begin_transaction();

try {
    // ── UPSERT lth_personal_kpi ─────────────────────────────
    if ($kpi_id) {
        // UPDATE
        $sql = "UPDATE lth_personal_kpi SET
                    eval_year       = $eval_year,
                    eval_period     = '$eval_period',
                    evaluator_id    = '$eval_id_str',
                    evaluator_name  = '$eval_name_str',
                    `position`      = '$position',
                    department      = '$dept',
                    division        = '$div',
                    p1_max          = $p1_max,
                    p1_actual       = $p1_actual,
                    p2_max          = $p2_max,
                    p2_actual       = $p2_actual,
                    comp_score_100  = $comp_score_100,
                    obj_score_100   = $obj_score_100,
                    comp_weight     = $comp_weight,
                    obj_weight      = $obj_weight,
                    total_score     = $total_score,
                    grade           = '$grade',
                    status          = '$status',
                    mgr_comment     = '$mgr_cmt',
                    updated_at      = NOW()
                WHERE id = $kpi_id";

        if (!$conn->query($sql)) {
            throw new Exception('Update main record failed: ' . $conn->error);
        }
        // Delete old items for re-insert
        $conn->query("DELETE FROM lth_personal_kpi_items WHERE kpi_id = $kpi_id");

    } else {
        // INSERT
        $emp_id   = $esc($data['emp_id']   ?? '');
        $emp_name = $esc($data['emp_name'] ?? '');

        $sql = "INSERT INTO lth_personal_kpi
                    (eval_year, eval_period,
                     emp_id, emp_name, `position`, department, division,
                     evaluator_id, evaluator_name,
                     p1_max, p1_actual, p2_max, p2_actual,
                     comp_score_100, obj_score_100, comp_weight, obj_weight,
                     total_score, grade, status, mgr_comment)
                VALUES
                    ($eval_year, '$eval_period',
                     '$emp_id', '$emp_name', '$position', '$dept', '$div',
                     '$eval_id_str', '$eval_name_str',
                     $p1_max, $p1_actual, $p2_max, $p2_actual,
                     $comp_score_100, $obj_score_100, $comp_weight, $obj_weight,
                     $total_score, '$grade', '$status', '$mgr_cmt')";

        if (!$conn->query($sql)) {
            throw new Exception('Insert main record failed: ' . $conn->error);
        }
        $kpi_id = $conn->insert_id;
    }

    // ── INSERT lth_personal_kpi_items ───────────────────────
    $stmt_item = $conn->prepare(
        "INSERT INTO lth_personal_kpi_items
             (kpi_id, part_section, title, expected_result,
              expect_level, actual_level, max_score, actual_score, remark)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt_item) {
        throw new Exception('Prepare item statement failed: ' . $conn->error);
    }

    $items_data = $data['items'] ?? [];
    foreach ($items_data as $sec => $items) {
        foreach ($items as $item) {
            $sec_str  = (string)$sec;
            $title    = $item['title']           ?? '';
            $exp_res  = $item['expected_result'] ?? '';
            $exp_lvl  = (float)($item['expect_level']  ?? 0);
            $act_lvl  = (float)($item['actual_level']  ?? 0);
            $max_sc   = (float)($item['max_score']     ?? 0);
            $act_sc   = (float)($item['actual_score']  ?? 0);
            $remark   = $item['remark'] ?? '';

            $stmt_item->bind_param(
                'isssdddds',
                $kpi_id, $sec_str, $title, $exp_res,
                $exp_lvl, $act_lvl, $max_sc, $act_sc, $remark
            );

            if (!$stmt_item->execute()) {
                throw new Exception('Insert item failed: ' . $stmt_item->error);
            }
        }
    }
    $stmt_item->close();

    // ── INSERT lth_personal_kpi_logs ────────────────────────
    $actor_id   = $esc($data['actor_id']   ?? $data['emp_id']   ?? '');
    $actor_name = $esc($data['actor_name'] ?? $data['emp_name'] ?? '');
    $conn->query(
        "INSERT INTO lth_personal_kpi_logs
             (kpi_id, action, actor_id, actor_name, from_status, to_status)
         VALUES ($kpi_id, 'save', '$actor_id', '$actor_name', '', '$status')"
    );

    $conn->commit();

    echo json_encode([
        'status'        => 'success',
        'kpi_id'        => $kpi_id,
        'score_summary' => [
            'comp_score_100' => round($comp_score_100, 2),
            'obj_score_100'  => round($obj_score_100,  2),
            'comp_weight'    => $comp_weight,
            'obj_weight'     => $obj_weight,
            'total_score'    => round($total_score,    2),
            'grade'          => $grade,
            'grade_label'    => pkpi_grade_label($grade),
            'weight_found'   => $calc['weight_found'],
        ]
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
?>
