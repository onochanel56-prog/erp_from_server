<?php
// 1. ຕັ້ງຄ່າ Memory ແລະ ເວລາ
set_time_limit(0); 
ini_set('memory_limit', '512M');
date_default_timezone_set('Asia/Vientiane');

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

// =================================================================
// 2. ເຊື່ອມຕໍ່ Database ທ້ອງຖິ່ນ (ດຶງຍອດຂາຍ)
// =================================================================
$conn = new mysqli("localhost", "root", "1234", "lth_db");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed"]));
}
$conn->set_charset("utf8mb4");

// ດຶງຂໍ້ມູນຍອດຂາຍຍ້ອນຫຼັງ 30 ມື້
$sql_sales = "SELECT 
                item_code, 
                SUM(qty_order) as total_sold,
                (SUM(qty_order) / 30) as ads_30_days 
              FROM sales_data 
              WHERE invoice_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
              GROUP BY item_code";

$result_sales = $conn->query($sql_sales);
$sales_data = [];
if ($result_sales) {
    while($row = $result_sales->fetch_assoc()) {
        $sales_data[$row['item_code']] = $row;
    }
}
$conn->close();

// =================================================================
// 3. ດຶງຂໍ້ມູນສະຕັອກປັດຈຸບັນ (Cache / API)
// =================================================================
$stock_data = [];
$cacheFile = __DIR__ . '/stock_cache_realtime.json';

// ກວດສອບ Cache (ຖ້າອາຍຸບໍ່ເກີນ 10 ນາທີ ຫຼື 600 ວິ ໃຫ້ໃຊ້ Cache ຈະໄວຫຼາຍ)
if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 600) { 
    $cacheContent = file_get_contents($cacheFile);
    $parsed = json_decode($cacheContent, true);
    if(isset($parsed['data'])) {
        $stock_data = $parsed['data'];
    }
} 

// ຖ້າບໍ່ມີ Cache ໃຫ້ໄປດຶງກົງຈາກ API
if (empty($stock_data)) {
    $apiUrl = "http://lth.com.la/grownlthapi/v1/index.php";
    $lthToken = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6MjkyLCJ1c2VyTmFtZSI6ImFwaSIsImNvbXBhbnlJRCI6IidMVEgnIiwiZXhwIjoxODAxMzYzNTk0fQ.bp7UpvNu2mt_suOQxD9_LRQt0LD0WC5obkaoa_wgswk";
    
    $body = ["action" => "getStock", "dataSaveArr" => new stdClass()];
    
    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorizationgrown: $lthToken"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $api_result = json_decode($response, true);
    if(isset($api_result['datas'])) {
        $stock_data = array_filter($api_result['datas'], function($item) {
            return isset($item['LocationID']) && $item['LocationID'] !== 'Loc-Data Problem';
        });
    }
}

// =================================================================
// 4. ນຳຂໍ້ມູນສະຕັອກ ແລະ ຍອດຂາຍມາປະມວນຜົນ (Merge Data)
// =================================================================
$forecast_result = [];
$grouped_stock = [];

// 4.1 ລວບລວມສະຕັອກ ແລະ ດຶງຄ່າຕ່າງໆ
foreach($stock_data as $stock) {
    $item_code = $stock['ItemCode'] ?? $stock['item_code'] ?? '';
    $item_name = $stock['Description'] ?? $stock['item_name'] ?? 'Unknown Item';
    $item_type = $stock['ItemTypeID'] ?? $stock['item_type_id'] ?? 'Other';      
    $brand_id  = $stock['BrandID'] ?? $stock['brand_id'] ?? 'Other'; 
    $color_id  = $stock['ColorID'] ?? $stock['color_id'] ?? 'N/A'; // 🌟 ດຶງ ColorID ມາແລ້ວ
    $qty = (float)($stock['StockQty'] ?? $stock['qty'] ?? 0);                    
    
    if($item_code == '') continue;
    
    if(!isset($grouped_stock[$item_code])) {
        $grouped_stock[$item_code] = [
            'name' => $item_name,
            'type' => $item_type,
            'brand' => $brand_id,
            'color' => $color_id, // 🌟 ເກັບສີໄວ້
            'qty' => 0
        ];
    }
    $grouped_stock[$item_code]['qty'] += $qty;
}

// 4.2 ຄຳນວນວັນທີ່ເຄື່ອງຈະໝົດ
foreach($grouped_stock as $item_code => $stock_info) {
    $current_qty = $stock_info['qty'];
    $ads = isset($sales_data[$item_code]) ? (float)$sales_data[$item_code]['ads_30_days'] : 0.00;
    
    if ($ads > 0) {
        $days_left = floor($current_qty / $ads);
    } else {
        $days_left = 999; 
    }
    
    if ($days_left <= 7) { $status = "CRITICAL"; } 
    elseif ($days_left <= 15) { $status = "WARNING"; } 
    else { $status = "GOOD"; }
    
    if ($current_qty > 0 || $ads > 0) {
        $forecast_result[] = [
            "item_code" => $item_code,
            "item_name" => $stock_info['name'],
            "item_type" => $stock_info['type'],           
            "brand_id"  => $stock_info['brand'],
            "color_id"  => $stock_info['color'],  // 🌟 ສົ່ງ Color ອອກໄປໃຫ້ React
            "current_stock" => $current_qty,
            "avg_daily_sales" => round($ads, 2),
            "days_left" => $days_left == 999 ? "ບໍ່ມີການຂາຍ" : $days_left,
            "status" => $status
        ];
    }
}

// 4.3 ຈັດລຽງລຳດັບ: ສີແດງ (CRITICAL) ຂຶ້ນກ່ອນ ຕາມດ້ວຍ ສີສົ້ມ (WARNING)
usort($forecast_result, function($a, $b) {
    $status_weight = ["CRITICAL" => 1, "WARNING" => 2, "GOOD" => 3];
    $weight_a = $status_weight[$a['status']] ?? 4;
    $weight_b = $status_weight[$b['status']] ?? 4;
    
    if ($weight_a == $weight_b) {
        $da = $a['days_left'] === "ບໍ່ມີການຂາຍ" ? 9999 : (int)$a['days_left'];
        $db = $b['days_left'] === "ບໍ່ມີການຂາຍ" ? 9999 : (int)$b['days_left'];
        return $da <=> $db;
    }
    return $weight_a <=> $weight_b;
});

// =================================================================
// 5. ສົ່ງຜົນລັບອອກໄປ
// =================================================================
echo json_encode([
    "status" => "success", 
    "total_items" => count($forecast_result),
    "data" => $forecast_result
]);
?>