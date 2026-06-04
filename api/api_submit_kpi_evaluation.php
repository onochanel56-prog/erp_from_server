<?php
/**
 * api_submit_kpi_evaluation.php
 * =====================================================================
 * บันทึก / อัปเดต Personal KPI Evaluation
 *
 * Logic:
 *  - รับข้อมูล JSON จาก Frontend
 *  - ตรวจสอบว่าพนักงานมี MGR หรือไม่
 *      → มี MGR  → status = pending_mgr
 *      → ไม่มี MGR → status = pending_ceo (Bypass ตรงไป CEO)
 *  - บันทึกข้อมูลลง lth_kpi_evaluations + lth_kpi_evaluation_items
 *  - คืนผลการคำนวณ (ถ้า status = draft) หรือผลสุดท้าย (ถ้า MGR submit)
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// ── 0. โหลด Helper ─────────────────────────────────────────
require_once __DIR__ . '/04_kpi_score_calculator.php';

// ── 1. เชื่อมต่อ Database ────────────────────────────────────
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// ── 2. รับ JSON ──────────────────────────────────────────────
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No data received']);
    exit;
}

// ── 3. เตรียมตัวแปร ─────────────────────────────────────────
$eval_id    = isset($data['eval_id']) && $data['eval_id'] ? (int)$data['eval_id'] : null;
$status_in  = $conn->real_escape_string($data['status'] ?? 'draft');
$emp_id     = $conn->real_escape_string($data['emp_id']   ?? '');
$emp_name   = $conn->real_escape_string($data['emp_name'] ?? '');
$position   = $conn->real_escape_string($data['position'] ?? '');
$department = $conn->real_escape_string($data['department'] ?? '');
$branch     = $conn->real_escape_string($data['branch'] ?? '');
$eval_year  = (int)($data['eval_year']  ?? date('Y'));
$eval_round = in_array($data['eval_round'] ?? '', ['1st_half','2nd_half'])
              ? $data['eval_round'] : '1st_half';
$emp_comment = $conn->real_escape_string($data['emp_comment'] ?? '');

// คะแนนดิบ
$p1_max    = (float)($data['p1_max']    ?? 0);
$p1_actual = (float)($data['p1_actual'] ?? 0);
$p2_max    = (float)($data['p2_max']    ?? 0);
$p2_actual = (float)($data['p2_actual'] ?? 0);

// ── 4. ตรวจหา Evaluator (MGR หรือ CEO) ─────────────────────
// เฉพาะกรณีที่ Employee Submit (status = pending_mgr หรือ pending_ceo)
$evaluator_id   = $conn->real_escape_string($data['evaluator_id']   ?? '');
$evaluator_name = $conn->real_escape_string($data['evaluator_name'] ?? '');
$final_status   = $status_in;

if ($status_in === 'pending_mgr') {
    // ── ค้นหา MGR ในแผนกเดียวกัน ──
    $mgr_stmt = $conn->prepare(
        "SELECT staff_code, name
         FROM   users
         WHERE  (role = 'mgr' OR role = 'management')
           AND  department = ?
           AND  status = 'active'
         LIMIT  1"
    );
    $mgr_found = false;
    if ($mgr_stmt) {
        $mgr_stmt->bind_param('s', $department);
        $mgr_stmt->execute();
        $mgr_stmt->bind_result($mgr_code, $mgr_name);
        if ($mgr_stmt->fetch()) {
            $evaluator_id   = $conn->real_escape_string($mgr_code);
            $evaluator_name = $conn->real_escape_string($mgr_name);
            $mgr_found      = true;
        }
        $mgr_stmt->close();
    }

    if (!$mgr_found) {
        // ── Bypass → ส่งตรงไป CEO ──
        $final_status   = 'pending_ceo';
        $evaluator_id   = 'CEO';
        $evaluator_name = 'CEO (ຜູ້ບໍລິຫານສູງສຸດ)';
    } else {
        $final_status = 'pending_mgr';
    }
}

// ── 5. คำนวณคะแนน (สำหรับ draft หรือ submit) ────────────────
$calc = kpi_calc_result($conn, $p1_actual, $p1_max, $p2_actual, $p2_max, $position);

$comp_score_100 = $calc['comp_score_100'];
$obj_score_100  = $calc['obj_score_100'];
$comp_weight    = $calc['comp_weight'];
$obj_weight     = $calc['obj_weight'];
$total_score    = $calc['total_score'];
$grade          = $calc['grade'];

// ── 6. คะแนน MGR (ถ้า MGR กำลัง submit evaluation) ──────────
$mgr_comment = $conn->real_escape_string($data['mgr_comment'] ?? '');

// ── 7. บันทึกลง Database (Transaction) ─────────────────────
$conn->begin_transaction();

try {
    if ($eval_id) {
        // ── UPDATE ──
        $sql = "UPDATE lth_kpi_evaluations SET
                    evaluator_id   = '$evaluator_id',
                    evaluator_name = '$evaluator_name',
                    `position`     = '$position',
                    department     = '$department',
                    branch         = '$branch',
                    eval_year      = $eval_year,
                    eval_round     = '$eval_round',
                    p1_max         = $p1_max,
                    p1_actual      = $p1_actual,
                    p2_max         = $p2_max,
                    p2_actual      = $p2_actual,
                    comp_score_100 = $comp_score_100,
                    obj_score_100  = $obj_score_100,
                    comp_weight    = $comp_weight,
                    obj_weight     = $obj_weight,
                    total_score    = $total_score,
                    grade          = '$grade',
                    status         = '$final_status',
                    emp_comment    = '$emp_comment',
                    mgr_comment    = '$mgr_comment',
                    updated_at     = NOW()
                WHERE id = $eval_id";
        if (!$conn->query($sql)) {
            throw new Exception('Update main failed: ' . $conn->error);
        }

        // ลบ items เก่า แล้ว insert ใหม่
        $conn->query("DELETE FROM lth_kpi_evaluation_items WHERE evaluation_id = $eval_id");

    } else {
        // ── INSERT ──
        $sql = "INSERT INTO lth_kpi_evaluations
                    (emp_id, emp_name, evaluator_id, evaluator_name,
                     `position`, department, branch,
                     eval_year, eval_round,
                     p1_max, p1_actual, p2_max, p2_actual,
                     comp_score_100, obj_score_100,
                     comp_weight, obj_weight,
                     total_score, grade,
                     status, emp_comment, mgr_comment)
                VALUES
                    ('$emp_id', '$emp_name', '$evaluator_id', '$evaluator_name',
                     '$position', '$department', '$branch',
                     $eval_year, '$eval_round',
                     $p1_max, $p1_actual, $p2_max, $p2_actual,
                     $comp_score_100, $obj_score_100,
                     $comp_weight, $obj_weight,
                     $total_score, '$grade',
                     '$final_status', '$emp_comment', '$mgr_comment')";
        if (!$conn->query($sql)) {
            throw new Exception('Insert main failed: ' . $conn->error);
        }
        $eval_id = $conn->insert_id;
    }

    // ── 8. บันทึก Items ────────────────────────────────────
    if (!empty($data['items'])) {
        $stmt_item = $conn->prepare(
            "INSERT INTO lth_kpi_evaluation_items
                 (evaluation_id, part_section, title, expected_result,
                  expect_level, actual_level, max_score, actual_score)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt_item) {
            throw new Exception('Prepare items failed: ' . $conn->error);
        }

        foreach ($data['items'] as $sec => $items) {
            foreach ($items as $item) {
                $title    = $item['title']           ?? '';
                $exp_res  = $item['expected_result'] ?? '';
                $exp_lvl  = (float)($item['expect_level']  ?? 0);
                $act_lvl  = isset($item['actual_level']) && $item['actual_level'] !== ''
                            ? (float)$item['actual_level'] : null;
                $max_sc   = (float)($item['max_score']    ?? 0);
                $act_sc   = (float)($item['actual_score'] ?? 0);

                $stmt_item->bind_param(
                    'isssdddd',
                    $eval_id, $sec, $title, $exp_res,
                    $exp_lvl, $act_lvl, $max_sc, $act_sc
                );
                if (!$stmt_item->execute()) {
                    throw new Exception('Insert item failed: ' . $stmt_item->error);
                }
            }
        }
        $stmt_item->close();
    }

    // ── 9. บันทึก Audit Log ────────────────────────────────
    $actor_id   = $conn->real_escape_string($data['actor_id']   ?? $emp_id);
    $actor_name = $conn->real_escape_string($data['actor_name'] ?? $emp_name);
    $log_sql = "INSERT INTO lth_kpi_approval_logs
                    (evaluation_id, actor_id, actor_name, action, to_status, comment)
                VALUES
                    ($eval_id, '$actor_id', '$actor_name',
                     'submit', '$final_status', '$emp_comment')";
    $conn->query($log_sql); // ไม่ throw ถ้า log ล้มเหลว

    $conn->commit();

    echo json_encode([
        'status'      => 'success',
        'eval_id'     => $eval_id,
        'final_status'=> $final_status,
        'evaluator_id'=> $evaluator_id,
        'score_summary' => [
            'comp_score_100' => $comp_score_100,
            'obj_score_100'  => $obj_score_100,
            'comp_weight'    => $comp_weight,
            'obj_weight'     => $obj_weight,
            'total_score'    => $total_score,
            'grade'          => $grade,
            'grade_label'    => kpi_grade_label($grade),
            'weight_found'   => $calc['weight_found'],
        ],
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
