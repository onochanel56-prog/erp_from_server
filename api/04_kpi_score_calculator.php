<?php
/**
 * 04_kpi_score_calculator.php
 * =====================================================================
 * Helper Functions สำหรับคำนวณคะแนน Personal KPI (Annual Evaluation)
 *
 * Functions:
 *   1. kpi_get_position_weights($conn, $position)   → ดึงน้ำหนักจาก DB
 *   2. kpi_normalize_score($actual, $max)            → normalize เป็น /100
 *   3. kpi_calc_total_score($comp100, $obj100, $cw, $ow) → คะแนนรวม
 *   4. kpi_get_grade($total_score)                   → ตัดเกรด (LTH Annual Policy)
 *   5. kpi_grade_label($grade)                       → คำอธิบายเกรด (ไทย/ลาว)
 *   6. kpi_calc_result($conn, $p1a, $p1m, $p2a, $p2m, $position) → All-in-one
 *
 * =====================================================================
 * 🌟 LTH Annual KPI Grading Policy (ต่างจาก Probation)
 * ─────────────────────────────────────────────────────
 *   ≥ 95.00%                  → Excellent (ດີເຍ່ຍ)
 *   88.35% – < 95.00%         → Good      (ດີ)
 *   81.65% – < 88.35%         → Fair      (ພໍໃຊ້)
 *   75.00% – < 81.65%         → Poor      (ຄ່ອນຂ້າງແຍ່)
 *   < 75.00%                  → Fail      (ບໍ່ຜ່ານ)
 * =====================================================================
 */

// ─────────────────────────────────────────────────────────────────────
// 1. ดึงค่าน้ำหนัก (Weight) ของตำแหน่งงานจาก lth_position_profiles
//    คืน ['comp_weight'=>float, 'obj_weight'=>float, 'found'=>bool]
// ─────────────────────────────────────────────────────────────────────
function kpi_get_position_weights(mysqli $conn, string $position): array
{
    $default = ['comp_weight' => 0.40, 'obj_weight' => 0.60, 'found' => false];

    if (empty(trim($position))) {
        return $default;
    }

    $stmt = $conn->prepare(
        "SELECT kpi_comp_weight, kpi_obj_weight
         FROM   lth_position_profiles
         WHERE  `position` = ?
           AND  `status`   = 'active'
         LIMIT  1"
    );

    if (!$stmt) {
        return $default;
    }

    $stmt->bind_param('s', $position);
    $stmt->execute();
    $stmt->bind_result($comp_w, $obj_w);

    if ($stmt->fetch()) {
        $default['comp_weight'] = (float)$comp_w;
        $default['obj_weight']  = (float)$obj_w;
        $default['found']       = true;
    }

    $stmt->close();
    return $default;
}

// ─────────────────────────────────────────────────────────────────────
// 2. Normalize คะแนนดิบเป็น /100
//    เช่น actual=42, max=60 → 70.00
// ─────────────────────────────────────────────────────────────────────
function kpi_normalize_score(float $actual, float $max): float
{
    if ($max <= 0) return 0.0;
    return round(($actual / $max) * 100, 4);
}

// ─────────────────────────────────────────────────────────────────────
// 3. คำนวณ Total Score (คะแนนรวมถ่วงน้ำหนัก)
//    สูตร: (comp_score_100 × comp_weight) + (obj_score_100 × obj_weight)
// ─────────────────────────────────────────────────────────────────────
function kpi_calc_total_score(
    float $comp_score_100,
    float $obj_score_100,
    float $comp_weight,
    float $obj_weight
): float {
    $total = ($comp_score_100 * $comp_weight) + ($obj_score_100 * $obj_weight);
    return round($total, 4);
}

// ─────────────────────────────────────────────────────────────────────
// 4. ตัดเกรดตาม LTH Annual KPI Grading Policy
//
//   ≥ 95.00          → Excellent
//   88.35 – < 95.00  → Good
//   81.65 – < 88.35  → Fair
//   75.00 – < 81.65  → Poor
//   < 75.00           → Fail
// ─────────────────────────────────────────────────────────────────────
function kpi_get_grade(float $total_score): string
{
    if ($total_score >= 95.00) {
        return 'Excellent';
    } elseif ($total_score >= 88.35) {
        return 'Good';
    } elseif ($total_score >= 81.65) {
        return 'Fair';
    } elseif ($total_score >= 75.00) {
        return 'Poor';
    } else {
        return 'Fail';
    }
}

// ─────────────────────────────────────────────────────────────────────
// 5. แปลเกรดเป็นคำอธิบาย (ไทย/ลาว/อังกฤษ)
// ─────────────────────────────────────────────────────────────────────
function kpi_grade_label(string $grade): string
{
    $labels = [
        'Excellent' => '🏆 ດີເຍ່ຍ (Excellent) ≥ 95%',
        'Good'      => '✅ ດີ (Good) 88.35 – 94.99%',
        'Fair'      => '🔵 ພໍໃຊ້ (Fair) 81.65 – 88.34%',
        'Poor'      => '⚠️ ຄ່ອນຂ້າງແຍ່ (Poor) 75 – 81.64%',
        'Fail'      => '❌ ບໍ່ຜ່ານ (Fail) < 75%',
    ];
    return $labels[$grade] ?? $grade;
}

// ─────────────────────────────────────────────────────────────────────
// 6. All-in-one: คำนวณผลลัพธ์ทั้งหมดในครั้งเดียว
//
//    @return array {
//      comp_score_100 : float,
//      obj_score_100  : float,
//      comp_weight    : float,
//      obj_weight     : float,
//      total_score    : float,
//      grade          : string,
//      grade_label    : string,
//      weight_found   : bool
//    }
// ─────────────────────────────────────────────────────────────────────
function kpi_calc_result(
    mysqli $conn,
    float  $p1_actual,
    float  $p1_max,
    float  $p2_actual,
    float  $p2_max,
    string $position
): array {
    // Step 1: ดึง Weight
    $weights = kpi_get_position_weights($conn, $position);

    // Step 2: Normalize
    $comp100 = kpi_normalize_score($p1_actual, $p1_max);
    $obj100  = kpi_normalize_score($p2_actual, $p2_max);

    // Step 3: Total Score
    $total = kpi_calc_total_score(
        $comp100,
        $obj100,
        $weights['comp_weight'],
        $weights['obj_weight']
    );

    // Step 4: Grade
    $grade = kpi_get_grade($total);

    return [
        'comp_score_100' => $comp100,
        'obj_score_100'  => $obj100,
        'comp_weight'    => $weights['comp_weight'],
        'obj_weight'     => $weights['obj_weight'],
        'total_score'    => $total,
        'grade'          => $grade,
        'grade_label'    => kpi_grade_label($grade),
        'weight_found'   => $weights['found'],
    ];
}
