<?php
// api/api_ceo_insights.php
set_time_limit(0); 
ini_set('memory_limit', '512M');
date_default_timezone_set('Asia/Vientiane');

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$conn = new mysqli("localhost", "root", "1234", "lth_db");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}
$conn->set_charset("utf8mb4");

// 1. 10 ອັນດັບສິນຄ້າຂາຍດີທີ່ສຸດ (ຕາມຈຳນວນຊິ້ນ)
$top_products = [];
$res = $conn->query("SELECT item_code, SUM(qty_order) as total_qty FROM sales_data GROUP BY item_code ORDER BY total_qty DESC LIMIT 10");
if($res) while($row = $res->fetch_assoc()) $top_products[] = ["item_code" => $row['item_code'], "total_qty" => (int)$row['total_qty']];

// 2. ສັດສ່ວນລາຍຮັບແຍກຕາມແບຣນ (Brand Share)
$brand_share = [];
$res = $conn->query("SELECT brand_id as name, SUM(total_price) as value FROM sales_data WHERE brand_id != '' GROUP BY brand_id ORDER BY value DESC");
if($res) while($row = $res->fetch_assoc()) $brand_share[] = ["name" => $row['name'], "value" => (float)$row['value']];

// 3. ສັດສ່ວນລາຍຮັບແຍກຕາມປະເພດ (Category Share)
$type_share = [];
$res = $conn->query("SELECT item_type_id as name, SUM(total_price) as value FROM sales_data WHERE item_type_id != '' GROUP BY item_type_id ORDER BY value DESC");
if($res) while($row = $res->fetch_assoc()) $type_share[] = ["name" => $row['name'], "value" => (float)$row['value']];

// 🌟 4. ຈັດອັນດັບພະນັກງານຂາຍດີເດັ່ນ 5 ອັນດັບ (Top 5 Salesman ຕາມຍອດເງິນ)
$top_salesman = [];
$res = $conn->query("SELECT sale_man as name, SUM(total_price) as total_sales, SUM(qty_order) as total_qty FROM sales_data WHERE sale_man != '' GROUP BY sale_man ORDER BY total_sales DESC LIMIT 5");
if($res) while($row = $res->fetch_assoc()) {
    // ຕັດຊື່ໃຫ້ສັ້ນລົງ (ຖ້າມີວົງເລັບ)
    $short_name = preg_replace('/\\s*\\([^\\)]+\\)/', '', $row['name']);
    $top_salesman[] = [
        "name" => $short_name, 
        "total_sales" => (float)$row['total_sales'],
        "total_qty" => (int)$row['total_qty']
    ];
}

// 🌟 5. ໂປຣໂມຊັ່ນທີ່ສ້າງຍອດຂາຍສູງສຸດ 5 ອັນດັບ (Top Promotions)
$top_promotions = [];
$res = $conn->query("SELECT promotion_id as name, SUM(total_price) as total_sales, SUM(discount) as total_discount FROM sales_data WHERE promotion_id != '' AND promotion_id != '0' GROUP BY promotion_id ORDER BY total_sales DESC LIMIT 5");
if($res) while($row = $res->fetch_assoc()) $top_promotions[] = [
    "name" => $row['name'], 
    "total_sales" => (float)$row['total_sales'],
    "total_discount" => (float)$row['total_discount']
];

echo json_encode([
    "status" => "success", 
    "top_products" => $top_products,
    "brand_share" => $brand_share,
    "type_share" => $type_share,
    "top_salesman" => $top_salesman,       // ສົ່ງຂໍ້ມູນພະນັກງານອອກໄປ
    "top_promotions" => $top_promotions    // ສົ່ງຂໍ້ມູນໂປຣໂມຊັ່ນອອກໄປ
]);

$conn->close();
?>