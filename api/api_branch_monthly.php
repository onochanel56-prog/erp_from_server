<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lth_rsd";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// ຮັບຄ່າ ID ສາຂາຈາກ URL
$branch_id = isset($_GET['branch_id']) ? $_GET['branch_id'] : '';

if (empty($branch_id)) {
    echo json_encode(["status" => "error", "message" => "No Branch ID provided"]);
    exit;
}

// ລາຍຊື່ Item Types ສຳລັບ CE ແລະ IM (ດຶງມາຈາກ api_dashboard_stats.php)
$ce_types = "'AIR COOLER', 'Air Fryer', 'Air Purifier', 'Air-Conditioner', 'Air-Conditioner (Out door)', 'Battery', 'Blender', 'CE Accessory', 'CE Premium', 'Dry Iron', 'Dryer', 'Electric Pan', 'Electric Stove', 'Fan', 'Food Steamer', 'FREEZER', 'Garment Steamer', 'Gas Stove', 'Griller', 'Home Theater', 'Hot Pot', 'Induction cooker', 'Iron', 'Juicer', 'Kettle', 'Mixer', 'Oven', 'Personal care', 'Refrigerator', 'Rice Cooker', 'Sandwich Maker', 'Steam Iron', 'Thermopot', 'Toaster', 'TV', 'Vacuum Cleaner', 'Washing Machine', 'Water Dispenser', 'water Heater', 'Coffee Maker', 'Wine Cabinet', 'Monitor', 'Slow Cooker', 'Mini Bar', 'Wall Mount', 'Speaker', 'FRYER', 'Air Dresser', 'Projector'";

$im_types = "'Computer', 'Computer Accessory', 'Free', 'Gadgets', 'Handheld Fan', 'Headset', 'Mouse', 'Phone', 'Phone Accessory', 'Phone Premium', 'Phone Refill', 'Premium', 'Tablets', 'Flash drive', 'Keyboard set', 'Printer'";

// Query ຍອດຂາຍແຍກຕາມເດືອນ ແລະ ແຍກຕາມ CE/IM
$sql = "SELECT 
            DATE_FORMAT(invoice_date, '%m') as month_num,
            SUM(total_price) as monthly_actual,
            SUM(CASE WHEN item_type_id IN ($ce_types) THEN total_price ELSE 0 END) as ce_sales,
            SUM(CASE WHEN item_type_id IN ($im_types) THEN total_price ELSE 0 END) as im_sales
        FROM sales_data 
        WHERE customer_id = '$branch_id' 
        AND YEAR(invoice_date) = YEAR(CURDATE())
        GROUP BY month_num
        ORDER BY month_num ASC";

$result = $conn->query($sql);
$monthly_data = [];
if ($result) {
    while($row = $result->fetch_assoc()) {
        $monthly_data[$row['month_num']] = [
            'total' => (float)$row['monthly_actual'],
            'ce'    => (float)$row['ce_sales'],
            'im'    => (float)$row['im_sales']
        ];
    }
}

// ກະກຽມຂໍ້ມູນ 12 ເດືອນ
$monthNames = ["", "ມ.ຄ.", "ກ.ພ.", "ມີ.ຄ.", "ເມ.ຍ.", "ພ.ຄ.", "ມິ.ຍ.", "ກ.ຄ.", "ສ.ຄ.", "ກ.ຍ.", "ຕ.ຄ.", "ພ.ຍ.", "ທ.ຄ."];
$finalData = [];

for ($i = 1; $i <= 12; $i++) {
    $m = str_pad($i, 2, "0", STR_PAD_LEFT);
    $finalData[] = [
        "month"    => $monthNames[$i],
        "sales"    => isset($monthly_data[$m]) ? $monthly_data[$m]['total'] : 0,
        "ce_sales" => isset($monthly_data[$m]) ? $monthly_data[$m]['ce'] : 0,
        "im_sales" => isset($monthly_data[$m]) ? $monthly_data[$m]['im'] : 0
    ];
}

echo json_encode(["status" => "success", "data" => $finalData]);
$conn->close();
?>