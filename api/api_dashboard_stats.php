<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// 1. ຕັ້ງຄ່າການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
$host = "localhost";
$user = "root";
$pass = "";

// ຮັບຄ່າພະແນກທີ່ສົ່ງມາ (ຄ່າເລີ່ມຕົ້ນແມ່ນ rsd)
$dept = isset($_GET['dept']) ? $_GET['dept'] : 'rsd';

// ກຳນົດຊື່ຖານຂໍ້ມູນຕາມພະແນກທີ່ເລືອກ
if ($dept === 'csd') {
    $db = "lth_csd";
} else if ($dept === 'opp') {
    $db = "lth_opp";
} else {
    $db = "lth_rsd"; // ປ່ຽນຈາກ lth_db ມາໃຊ້ lth_rsd
}

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode([]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// =========================================================
// Query 1: ລວມຍອດຂາຍຕົວຈິງທັງໝົດ (Overall Actual)
// =========================================================
$sql_all = "SELECT 
                DATE_FORMAT(invoice_date, '%m') as month_num,
                SUM(total_price) as total_actual
            FROM sales_data 
            WHERE YEAR(invoice_date) = YEAR(CURDATE())
            GROUP BY month_num
            ORDER BY month_num ASC";

$result_all = $conn->query($sql_all);
$actuals_all = [];
if ($result_all) {
    while($row = $result_all->fetch_assoc()) {
        $actuals_all[$row['month_num']] = (float)$row['total_actual'];
    }
}

// =========================================================
// Query 2: ລວມຍອດຂາຍສະເພາະ CE (CE Actual)
// =========================================================
$sql_ce = "SELECT 
                DATE_FORMAT(invoice_date, '%m') as month_num,
                SUM(total_price) as total_actual
            FROM sales_data 
            WHERE YEAR(invoice_date) = YEAR(CURDATE())
            AND item_type_id IN ('AIR COOLER', 'Air Fryer', 'Air Purifier', 'Air-Conditioner', 
                'Air-Conditioner (Out door)', 'Battery', 'Blender', 'CE Accessory', 
                'CE Premium', 'Dry Iron', 'Dryer', 'Electric Pan', 
                'Electric Stove', 'Fan', 'Food Steamer', 'FREEZER', 
                'Garment Steamer', 'Gas Stove', 'Griller', 'Home Theater', 
                'Hot Pot', 'Induction cooker', 'Iron', 'Juicer', 
                'Kettle', 'Mixer', 'Oven', 'Personal care', 
                'Refrigerator', 'Rice Cooker', 'Sandwich Maker', 'Steam Iron', 
                'Thermopot', 'Toaster', 'TV', 'Vacuum Cleaner', 
                'Washing Machine', 'Water Dispenser', 'water Heater', 'Coffee Maker', 
                'Wine Cabinet', 'Monitor', 'Slow Cooker', 'Mini Bar', 
                'Wall Mount', 'Speaker', 'FRYER', 'Air Dresser', 'Projector'
            )
            GROUP BY month_num
            ORDER BY month_num ASC";

$result_ce = $conn->query($sql_ce);
$actuals_ce = [];
if ($result_ce) {
    while($row = $result_ce->fetch_assoc()) {
        $actuals_ce[$row['month_num']] = (float)$row['total_actual'];
    }
}

// =========================================================
// Query 3: ລວມຍອດຂາຍສະເພາະ IM (IM Actual) -> [ ອັບເດດລາຍຊື່ສິນຄ້າໃໝ່ແລ້ວ ]
// =========================================================
$sql_im = "SELECT 
                DATE_FORMAT(invoice_date, '%m') as month_num,
                SUM(total_price) as total_actual
            FROM sales_data 
            WHERE YEAR(invoice_date) = YEAR(CURDATE())
            AND item_type_id IN (
                'Computer', 'Computer Accessory', 'Free', 'Gadgets', 
                'Handheld Fan', 'Headset', 'Mouse', 'Phone', 
                'Phone Accessory', 'Phone Premium', 'Phone Refill', 
                'Premium', 'Tablets', 'Flash drive', 'Keyboard set', 'Printer'
            )
            GROUP BY month_num
            ORDER BY month_num ASC";

$result_im = $conn->query($sql_im);
$actuals_im = [];
if ($result_im) {
    while($row = $result_im->fetch_assoc()) {
        $actuals_im[$row['month_num']] = (float)$row['total_actual'];
    }
}

// =========================================================
// Query 4: ລວມຍອດຂາຍສະເພາະ Online (Online Actual) -> [ ເພີ່ມໃໝ່ ]
// =========================================================
$sql_online = "SELECT 
                DATE_FORMAT(invoice_date, '%m') as month_num,
                SUM(total_price) as total_actual
            FROM sales_data 
            WHERE YEAR(invoice_date) = YEAR(CURDATE())
            AND invoice_no LIKE 'OS-%'
            GROUP BY month_num
            ORDER BY month_num ASC";

$result_online = $conn->query($sql_online);
$actuals_online = [];
if ($result_online) {
    while($row = $result_online->fetch_assoc()) {
        $actuals_online[$row['month_num']] = (float)$row['total_actual'];
    }
}

// =========================================================
// 5. ກະກຽມຂໍ້ມູນ 12 ເດືອນເພື່ອສົ່ງໃຫ້ React
// =========================================================
$monthNames = ["", "ມ.ຄ.", "ກ.ພ.", "ມີ.ຄ.", "ເມ.ຍ.", "ພ.ຄ.", "ມິ.ຍ.", "ກ.ຄ.", "ສ.ຄ.", "ກ.ຍ.", "ຕ.ຄ.", "ພ.ຍ.", "ທ.ຄ."];
$finalData = [];

for ($i = 1; $i <= 12; $i++) {
    $m = str_pad($i, 2, "0", STR_PAD_LEFT);
    $finalData[] = [
        "name" => $monthNames[$i],
        "Actual" => isset($actuals_all[$m]) ? $actuals_all[$m] : 0, 
        "CeActual" => isset($actuals_ce[$m]) ? $actuals_ce[$m] : 0,
        "ImActual" => isset($actuals_im[$m]) ? $actuals_im[$m] : 0,
        "OnlineActual" => isset($actuals_online[$m]) ? $actuals_online[$m] : 0 // ສົ່ງຍອດ Online ອອກໄປໃຫ້ React ໃຊ້ງານ
    ];
}

echo json_encode($finalData);
$conn->close();
?>