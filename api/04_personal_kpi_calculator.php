<?php
/**
 * 04_personal_kpi_calculator.php
 * =====================================================================
 * Helper Functions สำหรับคำนวณคะแนน Personal KPI (Annual Evaluation)
 *
 * ⚠️  GRADING POLICY ต่างจาก Probation Evaluation:
 *
 *  Personal KPI (Annual)      Probation Evaluation (90 วัน)
 *  ─────────────────────      ─────────────────────────────
 *  ≥ 95.00   → Excellent      ≥ 90.00   → Excellent
 *  ≥ 88.35   → Good           ≥ 81.65   → Good
 *  ≥ 81.65   → Fair           ≥ 73.35   → Fair
 *  ≥ 75.00   → Poor           ≥ 65.00   → Poor
 *  < 75.00   → Fail           < 65.00   → Fail
 *
 * Functions:
 *   pkpi_get_position_weights($conn, $position)
 *   pkpi_normalize($actual, $max)
 *   pkpi_calc_total($comp100, $obj100, $cw, $ow)
 *   pkpi_get_grade($total_score)           ← NEW Grading Policy
 *   pkpi_grade_label($grade)
 *   pkpi_calc_result($conn, ...)           ← All-in-one
 * =====================================================================
 */

// ─────────────────────────────────────────────────────────────────────
// 1. ดึง Weight จาก lth_position_profiles
// ─────────────────────────────────────────────────────────────────────
function pkpi_get_position_weights(mysqli $conn, string $position): array
{
    $result = ['comp_weight' => 0.40, 'obj_weight' => 0.60, 'found' => false];
    if (empty(trim($position))) return $result;

    $stmt = $conn->prepare(
        "SELECT kpi_comp_weight, kpi_obj_weight
         FROM   lth_position_profiles
         WHERE  `position` = ?
           AND  `status`   = 'active'
         LIMIT  1"
    );
    if (!$stmt) return $result;

    $stmt->bind_param('s', $position);
    $stmt->execute();
    $stmt->bind_result($cw, $ow);

    if ($stmt->fetch()) {
        $result['comp_weight'] = (float)$cw;
        $result['obj_weight']  = (float)$ow;
        $result['found']       = true;
    }
    $stmt->close();
    return $result;
}

// ─────────────────────────────────────────────────────────────────────
// 2. Normalize คะแนนดิบเป็นเต็ม 100
//    เช่น actual=42, max=50 → 84.00
// ─────────────────────────────────────────────────────────────────────
function pkpi_normalize(float $actual, float $max): float
{
    if ($max <= 0) return 0.0;
    return round(($actual / $max) * 100, 4);
}

// ─────────────────────────────────────────────────────────────────────
// 3. คำนวณ Total Score (ถ่วงน้ำหนัก)
//    สูตร: (comp100 × comp_weight) + (obj100 × obj_weight)
// ─────────────────────────────────────────────────────────────────────
function pkpi_calc_total(float $comp100, float $obj100, float $cw, float $ow): float
{
    return round(($comp100 * $cw) + ($obj100 * $ow), 4);
}

// ─────────────────────────────────────────────────────────────────────
// 4. ตัดเกรด — Personal KPI Annual Grading Policy (ใหม่)
//
//   ≥ 95.00   → Excellent (ດີເລີດ / ดีเยี่ยม)
//   ≥ 88.35   → Good      (ດີ / ดี)
//   ≥ 81.65   → Fair      (ພໍໃຊ້ / พอใช้)
//   ≥ 75.00   → Poor      (ຄ່ອນຂ້າງແຍ່ / ค่อนข้างแย่)
//    < 75.00  → Fail      (ບໍ່ຜ່ານ / ไม่ผ่าน)
// ─────────────────────────────────────────────────────────────────────
function pkpi_get_grade(float $total_score): string
{
    if ($total_score >= 95.00) return 'Excellent';
    if ($total_score >= 88.35) return 'Good';
    if ($total_score >= 81.65) return 'Fair';
    if ($total_score >= 75.00) return 'Poor';
    return 'Fail';
}

// ─────────────────────────────────────────────────────────────────────
// 5. แปลเกรดเป็นคำอธิบาย (Lao / Thai)
// ─────────────────────────────────────────────────────────────────────
function pkpi_grade_label(string $grade): string
{
    $labels = [
        'Excellent' => '🏆 ດີເລີດ / ดีเยี่ยม  (≥ 95.00%)',
        'Good'      => '✅ ດີ / ดี            (88.35 – 94.99%)',
        'Fair'      => '🔵 ພໍໃຊ້ / พอใช้      (81.65 – 88.34%)',
        'Poor'      => '⚠️ ຄ່ອນຂ້າງແຍ່ / ค่อนข้างแย่ (75.00 – 81.64%)',
        'Fail'      => '❌ ບໍ່ຜ່ານ / ไม่ผ่าน  (< 75.00%)',
    ];
    return $labels[$grade] ?? $grade;
}

// ─────────────────────────────────────────────────────────────────────
// 6. All-in-one: คำนวณผลลัพธ์ทั้งหมด
//    @return array { comp_score_100, obj_score_100, comp_weight,
//                   obj_weight, total_score, grade, weight_found }
// ─────────────────────────────────────────────────────────────────────
function pkpi_calc_result(
    mysqli $conn,
    float  $p1_actual,
    float  $p1_max,
    float  $p2_actual,
    float  $p2_max,
    string $position
): array {
    $weights  = pkpi_get_position_weights($conn, $position);
    $comp100  = pkpi_normalize($p1_actual, $p1_max);
    $obj100   = pkpi_normalize($p2_actual, $p2_max);
    $total    = pkpi_calc_total($comp100, $obj100, $weights['comp_weight'], $weights['obj_weight']);
    $grade    = pkpi_get_grade($total);

    return [
        'comp_score_100' => $comp100,
        'obj_score_100'  => $obj100,
        'comp_weight'    => $weights['comp_weight'],
        'obj_weight'     => $weights['obj_weight'],
        'total_score'    => $total,
        'grade'          => $grade,
        'weight_found'   => $weights['found'],
    ];
}
?>
