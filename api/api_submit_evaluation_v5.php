<?php
/**
 * api_submit_evaluation_v5.php  (Updated — v5.1)
 * =====================================================================
 * บันทึก / อัปเดต Probation Evaluation พร้อมคำนวณ:
 *   - comp_score_100  (Competency เต็ม 100)
 *   - obj_score_100   (Objectives เต็ม 100)
 *   - comp_weight / obj_weight (ดึงจาก lth_position_profiles)
 *   - total_score     (คะแนนรวมถ่วงน้ำหนัก)
 *   - grade           (Excellent / Good / Fair / Poor / Fail)
 * =====================================================================
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// ── 0. โหลด Helper Functions ─────────────────────────────────────────
require_once __DIR__ . '/03_probation_score_calculator.php';

// ── 1. เชื่อมต่อ Database ────────────────────────────────────────────
$conn = new mysqli('localhost', 'root', '1234', 'lth_db');
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// ── 2. รับข้อมูล JSON จากหน้าบ้าน ──────────────────────────────────
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No data received from frontend']);
    exit;
}

// ── 3. เตรียมตัวแปรหลัก ─────────────────────────────────────────────
$eval_id  = isset($data['eval_id']) && $data['eval_id'] !== null ? (int)$data['eval_id'] : null;
$status   = isset($data['status']) ? $conn->real_escape_string($data['status']) : 'draft';

// ค่าคะแนนดิบ
$p1_max    = (float)($data['p1_max']    ?? 0);
$p1_actual = (float)($data['p1_actual'] ?? 0);
$p2_max    = (float)($data['p2_max']    ?? 0);
$p2_actual = (float)($data['p2_actual'] ?? 0);
$net_score = (float)($data['net_score'] ?? 0);

// ตำแหน่งงานของพนักงาน
// รับจาก frontend โดยตรง หรือ lookup จาก users table ด้วย emp_id
$position = $conn->real_escape_string($data['position'] ?? '');

if (empty($position) && !empty($data['emp_id'])) {
    // ── ถ้าไม่ส่ง position มา → ดึงจาก users table ──
    $stmt_pos = $conn->prepare(
        "SELECT position FROM users WHERE staff_code = ? AND status = 'active' LIMIT 1"
    );
    $stmt_pos->bind_param('s', $data['emp_id']);
    $stmt_pos->execute();
    $stmt_pos->bind_result($position);
    if (!$stmt_pos->fetch()) {
        $position = '';
    }
    $stmt_pos->close();
}

// ── 4. คำนวณคะแนน (ใช้ Helper Functions) ────────────────────────────
$calc = lth_calc_probation_result($conn, $p1_actual, $p1_max, $p2_actual, $p2_max, $position);

$comp_score_100 = $calc['comp_score_100'];
$obj_score_100  = $calc['obj_score_100'];
$comp_weight    = $calc['comp_weight'];
$obj_weight     = $calc['obj_weight'];
$total_score    = $calc['total_score'];
$grade          = $calc['grade'];

// ── 5. คะแนน 30/60/90 วัน ───────────────────────────────────────────
$net30 = (float)($data['net_score_30'] ?? 0);
$net60 = (float)($data['net_score_60'] ?? 0);
$net90 = (float)($data['net_score_90'] ?? 0);

// ── 6. บันทึกข้อมูลลง Database (Transaction) ────────────────────────
$conn->begin_transaction();

try {
    // =========================================================================
    // 🌟 Part 1: บันทึก / อัปเดต ตารางหลัก (lth_evaluations_v5)
    // =========================================================================
    if ($eval_id) {
        // ── กรณีอัปเดต (มี ID แล้ว) ──
        $evaluator_id_upd   = $conn->real_escape_string($data['evaluator_id']   ?? '');
        $evaluator_name_upd = $conn->real_escape_string($data['evaluator_name'] ?? '');

        $sql = "UPDATE lth_evaluations_v5 SET
                    evaluator_id     = '$evaluator_id_upd',
                    evaluator_name   = '$evaluator_name_upd',
                    `position`       = '$position',
                    p1_max           = $p1_max,
                    p1_actual        = $p1_actual,
                    p2_max           = $p2_max,
                    p2_actual        = $p2_actual,
                    net_score        = $net_score,
                    net_score_30     = $net30,
                    net_score_60     = $net60,
                    net_score_90     = $net90,
                    net_30           = $net30,
                    net_60           = $net60,
                    net_90           = $net90,
                    comp_score_100   = $comp_score_100,
                    obj_score_100    = $obj_score_100,
                    comp_weight      = $comp_weight,
                    obj_weight       = $obj_weight,
                    total_score      = $total_score,
                    grade            = '$grade',
                    status           = '$status',
                    updated_at       = NOW()
                WHERE id = $eval_id";

        if (!$conn->query($sql)) {
            throw new Exception('Error updating main evaluation: ' . $conn->error);
        }

        // ลบ Item เก่าทิ้ง เพื่อ Insert ใหม่ทับลงไป
        $conn->query("DELETE FROM lth_evaluation_items_v5 WHERE evaluation_id = $eval_id");

    } else {
        // ── กรณีสร้างใหม่ ──
        $emp_id         = $conn->real_escape_string($data['emp_id']         ?? '');
        $emp_name       = $conn->real_escape_string($data['emp_name']       ?? '');
        $evaluator_id   = $conn->real_escape_string($data['evaluator_id']   ?? '');
        $evaluator_name = $conn->real_escape_string($data['evaluator_name'] ?? '');

        $sql = "INSERT INTO lth_evaluations_v5
                    (emp_id, emp_name, evaluator_id, evaluator_name,
                     `position`,
                     p1_max, p1_actual, p2_max, p2_actual,
                     net_score,
                     comp_score_100, obj_score_100,
                     comp_weight, obj_weight,
                     total_score, grade,
                     status)
                VALUES
                    ('$emp_id', '$emp_name', '$evaluator_id', '$evaluator_name',
                     '$position',
                     $p1_max, $p1_actual, $p2_max, $p2_actual,
                     $net_score,
                     $comp_score_100, $obj_score_100,
                     $comp_weight, $obj_weight,
                     $total_score, '$grade',
                     '$status')";

        if (!$conn->query($sql)) {
            throw new Exception('Error creating evaluation record: ' . $conn->error);
        }

        $eval_id = $conn->insert_id;
    }

    // =========================================================================
    // 🌟 Part 2: บันทึกรายละเอียด Item (lth_evaluation_items_v5)
    // =========================================================================
    $stmt_item = $conn->prepare(
        "INSERT INTO lth_evaluation_items_v5
             (evaluation_id, part_section, title, expected_result,
              expect_level, actual_level,
              track_30_status, track_30_comment, track_30_score,
              track_60_status, track_60_comment, track_60_score,
              track_90_status, track_90_comment, track_90_score,
              max_score, actual_score)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt_item) {
        throw new Exception('Prepare statement failed: ' . $conn->error);
    }

    foreach ($data['items'] as $sec => $items) {
        foreach ($items as $item) {
            $title    = $item['title']           ?? '';
            $exp_res  = $item['expected_result'] ?? '';
            $exp_lvl  = (int)($item['expect_level']  ?? 0);
            $act_lvl  = (int)($item['actual_level']  ?? 0);

            $t30_status  = $item['track_30_status']  ?? '';
            $t30_comment = $item['track_30_comment'] ?? '';
            $t30_score   = ($item['track_30_score']  !== '' && isset($item['track_30_score']))
                           ? (float)$item['track_30_score'] : 0.0;

            $t60_status  = $item['track_60_status']  ?? '';
            $t60_comment = $item['track_60_comment'] ?? '';
            $t60_score   = ($item['track_60_score']  !== '' && isset($item['track_60_score']))
                           ? (float)$item['track_60_score'] : 0.0;

            $t90_status  = $item['track_90_status']  ?? '';
            $t90_comment = $item['track_90_comment'] ?? '';
            $t90_score   = ($item['track_90_score']  !== '' && isset($item['track_90_score']))
                           ? (float)$item['track_90_score'] : 0.0;

            $max_sc  = (float)($item['max_score']    ?? 0);
            $act_sc  = (float)($item['actual_score'] ?? 0);

            $stmt_item->bind_param(
                'isssiisssdsdsdsdd',
                $eval_id, $sec, $title, $exp_res, $exp_lvl, $act_lvl,
                $t30_status, $t30_comment, $t30_score,
                $t60_status, $t60_comment, $t60_score,
                $t90_status, $t90_comment, $t90_score,
                $max_sc, $act_sc
            );

            if (!$stmt_item->execute()) {
                throw new Exception('Error inserting item: ' . $stmt_item->error);
            }
        }
    }

    // สำเร็จ
    $conn->commit();

    echo json_encode([
        'status'         => 'success',
        'eval_id'        => $eval_id,
        // ── ส่งผลการคำนวณกลับให้ Frontend แสดงผล ──
        'score_summary'  => [
            'comp_score_100' => $comp_score_100,
            'obj_score_100'  => $obj_score_100,
            'comp_weight'    => $comp_weight,
            'obj_weight'     => $obj_weight,
            'total_score'    => $total_score,
            'grade'          => $grade,
            'weight_found'   => $calc['weight_found'],
            'grade_label'    => lth_grade_label($grade)
        ]
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

// ── Helper: แปลเกรดเป็นคำอธิบายภาษาไทย/ลาว ──────────────────────────
function lth_grade_label(string $grade): string
{
    $labels = [
        'Excellent' => '🏆 ดีเยี่ยม (≥ 90%)',
        'Good'      => '✅ ดี (81.65 – 89.99%)',
        'Fair'      => '🔵 พอใช้ (73.35 – 81.64%)',
        'Poor'      => '⚠️ ต้องปรับปรุง (65 – 73.34%)',
        'Fail'      => '❌ ไม่ผ่านทดลองงาน (< 65%)',
    ];
    return $labels[$grade] ?? $grade;
}
?>
