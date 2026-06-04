<?php
/**
 * probation_score_calculator.php
 * =====================================================================
 * Helper Functions สำหรับคำนวณคะแนน Probation Evaluation
 * ใช้ include/require ไฟล์นี้ในไฟล์ API ที่ต้องการ
 *
 * Functions:
 *   1. lth_get_position_weights($conn, $position)   → ดึงน้ำหนักจาก DB
 *   2. lth_normalize_score($actual, $max)           → normalize เป็นเต็ม 100
 *   3. lth_calc_total_score($comp100, $obj100, $cw, $ow) → คะแนนรวม
 *   4. lth_get_grade($total_score)                  → ตัดเกรด
 *   5. lth_calc_probation_result($conn, $p1a, $p1m, $p2a, $p2m, $position)
 *      → รวมทุกขั้นตอนในฟังก์ชันเดียว คืน Array ผลลัพธ์ครบ
 * =====================================================================
 */

// ─────────────────────────────────────────────────────────────────────
// 1. ดึงค่าน้ำหนัก (Weight) ของตำแหน่งงานจาก lth_position_profiles
//    คืน ['comp_weight' => float, 'obj_weight' => float, 'found' => bool]
// ─────────────────────────────────────────────────────────────────────
function lth_get_position_weights(mysqli $conn, string $position): array
{
    // Default fallback
    $result = ['comp_weight' => 0.40, 'obj_weight' => 0.60, 'found' => false];

    if (empty(trim($position))) {
        return $result;
    }

    $stmt = $conn->prepare(
        "SELECT kpi_comp_weight, kpi_obj_weight
         FROM   lth_position_profiles
         WHERE  `position` = ?
           AND  `status`   = 'active'
         LIMIT  1"
    );

    if (!$stmt) {
        return $result; // ถ้า prepare ล้มเหลว คืน Default
    }

    $stmt->bind_param('s', $position);
    $stmt->execute();
    $stmt->bind_result($comp_w, $obj_w);

    if ($stmt->fetch()) {
        $result['comp_weight'] = (float)$comp_w;
        $result['obj_weight']  = (float)$obj_w;
        $result['found']       = true;
    }

    $stmt->close();
    return $result;
}

// ─────────────────────────────────────────────────────────────────────
// 2. Normalize คะแนนดิบเป็นคะแนนเต็ม 100
//    เช่น actual=35, max=50 → 70.00
// ─────────────────────────────────────────────────────────────────────
function lth_normalize_score(float $actual, float $max): float
{
    if ($max <= 0) return 0.0;
    return round(($actual / $max) * 100, 4);
}

// ─────────────────────────────────────────────────────────────────────
// 3. คำนวณ Total Score (คะแนนรวมถ่วงน้ำหนัก)
//    สูตร: (comp_score_100 × comp_weight) + (obj_score_100 × obj_weight)
// ─────────────────────────────────────────────────────────────────────
function lth_calc_total_score(
    float $comp_score_100,
    float $obj_score_100,
    float $comp_weight,
    float $obj_weight
): float {
    $total = ($comp_score_100 * $comp_weight) + ($obj_score_100 * $obj_weight);
    return round($total, 4);
}

// ─────────────────────────────────────────────────────────────────────
// 4. ตัดเกรดตาม LTH Grading Policy
//    ≥ 90.00            → Excellent
//    81.65 – < 90.00    → Good
//    73.35 – < 81.65    → Fair
//    65.00 – < 73.35    → Poor
//    < 65.00            → Fail
// ─────────────────────────────────────────────────────────────────────
function lth_get_grade(float $total_score): string
{
    if ($total_score >= 90.00) {
        return 'Excellent';
    } elseif ($total_score >= 81.65) {
        return 'Good';
    } elseif ($total_score >= 73.35) {
        return 'Fair';
    } elseif ($total_score >= 65.00) {
        return 'Poor';
    } else {
        return 'Fail';
    }
}

// ─────────────────────────────────────────────────────────────────────
// 5. All-in-one: คำนวณผลลัพธ์ทั้งหมดในครั้งเดียว
//
//    @param mysqli  $conn      Connection object
//    @param float   $p1_actual คะแนนดิบ Competency (actual)
//    @param float   $p1_max    คะแนนเต็ม Competency (max)
//    @param float   $p2_actual คะแนนดิบ Objectives (actual)
//    @param float   $p2_max    คะแนนเต็ม Objectives (max)
//    @param string  $position  ชื่อตำแหน่งงาน
//
//    @return array {
//      comp_score_100 : float,
//      obj_score_100  : float,
//      comp_weight    : float,
//      obj_weight     : float,
//      total_score    : float,
//      grade          : string,
//      weight_found   : bool    // true ถ้าพบ position ใน lth_position_profiles
//    }
// ─────────────────────────────────────────────────────────────────────
function lth_calc_probation_result(
    mysqli $conn,
    float  $p1_actual,
    float  $p1_max,
    float  $p2_actual,
    float  $p2_max,
    string $position
): array {
    // ขั้นที่ 1 : ดึง Weight
    $weights = lth_get_position_weights($conn, $position);

    // ขั้นที่ 2 : Normalize คะแนนเป็นเต็ม 100
    $comp100 = lth_normalize_score($p1_actual, $p1_max);
    $obj100  = lth_normalize_score($p2_actual, $p2_max);

    // ขั้นที่ 3 : คำนวณ Total Score
    $total = lth_calc_total_score(
        $comp100,
        $obj100,
        $weights['comp_weight'],
        $weights['obj_weight']
    );

    // ขั้นที่ 4 : ตัดเกรด
    $grade = lth_get_grade($total);

    return [
        'comp_score_100' => $comp100,
        'obj_score_100'  => $obj100,
        'comp_weight'    => $weights['comp_weight'],
        'obj_weight'     => $weights['obj_weight'],
        'total_score'    => $total,
        'grade'          => $grade,
        'weight_found'   => $weights['found']
    ];
}
