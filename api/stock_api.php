<?php
// 🌟 1. ຕັ້ງຄ່າ Memory ແລະ ເວລາ (ຫຼຸດ Memory ລົງມາເຫຼືອ 512M ເພາະເຮົາມີລະບົບ Cache ແລ້ວ ບໍ່ກິນ RAM ຫຼາຍ)
set_time_limit(0); 
ini_set('memory_limit', '512M');

date_default_timezone_set('Asia/Vientiane'); // ຕັ້ງໂຊນເວລາໃຫ້ຖືກຕ້ອງສຳລັບການບັນທຶກ Cache

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

// =========================================================
// 1. ຕັ້ງຄ່າ Token ພາຍໃນ (Local Security Token)
// ຕ້ອງກົງກັບ TOKEN ໃນໄຟລ໌ index.php ເພື່ອໃຫ້ມັນ "ເຫັນກັນ"
// =========================================================
$local_auth_token = "Bearer LTH-SECURE-ACCESS-2024";

$headers = apache_request_headers();
$received_token = isset($headers['Authorization']) ? $headers['Authorization'] : '';

// ກວດສອບສິດການເຂົ້າເຖິງ
if ($received_token !== $local_auth_token) {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized access: Token ບໍ່ຖືກຕ້ອງ ຫຼື ບໍ່ກົງກັນ!"
    ]);
    exit;
}

// =========================================================
// 2. ຟັງຊັນດຶງຂໍ້ມູນຈາກ API ຂອງ LTH
// =========================================================
function getStockFromAPI() {
    $apiUrl = "http://lth.com.la/grownlthapi/v1/index.php"; // ແກ້ URL ໃຫ້ຖືກຕ້ອງ
    $lthToken = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpZCI6MjkyLCJ1c2VyTmFtZSI6ImFwaSIsImNvbXBhbnlJRCI6IidMVEgnIiwiZXhwIjoxODAxMzYzNTk0fQ.bp7UpvNu2mt_suOQxD9_LRQt0LD0WC5obkaoa_wgswk";

    $body = [
        "action" => "getStock",
        "dataSaveArr" => new stdClass()
    ];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorizationgrown: $lthToken"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));

    // ຕັ້ງຄ່າ Timeout ໃຫ້ພໍດີ
    curl_setopt($ch, CURLOPT_TIMEOUT, 30); // ສຳລັບ Real-time ໃຫ້ຖ້າສູງສຸດ 30 ວິ ພໍ
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
    curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4); 

    $response = curl_exec($ch);

    if(curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);
        return ["status" => "error", "message" => "cURL Error: " . $error_msg];
    }

    curl_close($ch);
    return json_decode($response, true);
}

// =========================================================
// 3. ລະບົບ Micro-Caching (ຮອງຮັບ 150+ Users ໂດຍບໍ່ໃຫ້ Server ລົ້ມ)
// =========================================================
$cacheFile = __DIR__ . '/stock_cache_realtime.json';
$cacheTime = 5; // ⚡ ຕັ້ງເວລາອັບເດດສົດທຸກໆ 10 ວິນາທີ (ສາມາດປ່ຽນເປັນ 5 ໄດ້ ຖ້າຢາກໃຫ້ສົດກວ່ານີ້)

// 3.1 ກວດສອບວ່າມີໄຟລ໌ Cache ທີ່ອາຍຸຍັງບໍ່ຮອດ 10 ວິນາທີບໍ່?
if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
    // ຖ້າມີ: ໃຫ້ສົ່ງຂໍ້ມູນຈາກໄຟລ໌ເລີຍ (User ທີ 2 ຮອດ 157 ຈະໄດ້ຮັບຂໍ້ມູນຈາກບ່ອນນີ້ໃນ 0.01 ວິນາທີ)
    $cachedData = file_get_contents($cacheFile);
    echo $cachedData;
    exit; // ຢຸດການເຮັດວຽກ ບໍ່ຕ້ອງລົງໄປດຶງ API
}

// 3.2 ຖ້າບໍ່ມີ ຫຼື ໄຟລ໌ໝົດອາຍຸ 10 ວິນາທີແລ້ວ: ໃຫ້ໄປດຶງຈາກ LTH API ໃໝ່ (ສະເພາະ User ທຳອິດທີ່ຈະເຮັດໜ້າທີ່ນີ້)
$data = getStockFromAPI();

if(isset($data['datas']) && is_array($data['datas'])) {
    // ກອງເອົາສະເພາະສາຂາທີ່ບໍ່ມີບັນຫາ
    $filtered = array_filter($data['datas'], function($item) {
        return isset($item['LocationID']) && $item['LocationID'] !== 'Loc-Data Problem';
    });
    
    // ສ້າງຂໍ້ມູນທີ່ຈະສົ່ງອອກ ພ້ອມແນບເວລາອັບເດດລ່າສຸດ
    $outputData = json_encode([
        "status" => "success",
        "data" => array_values($filtered),
        "timestamp" => date("Y-m-d H:i:s") 
    ]);

    // 🌟 ບັນທຶກລົງໄຟລ໌ Cache ເພື່ອໃຫ້ຄົນອື່ນໆໃນ 10 ວິນາທີຕໍ່ໄປໄດ້ໃຊ້
    file_put_contents($cacheFile, $outputData);

    // ສົ່ງຂໍ້ມູນໃຫ້ຄົນທຳອິດທີ່ຮ້ອງຂໍ
    echo $outputData;
} else {
    // 🌟 ຖ້າມີ Error ຈາກ LTH API, ໃຫ້ສົ່ງ Error ກັບໄປ (ແຕ່ບໍ່ຕ້ອງ Save ລົງ Cache ເພື່ອບໍ່ໃຫ້ຂໍ້ມູນເກົ່າເສຍຫາຍ)
    echo json_encode([
        "status" => "error",
        "message" => "ບໍ່ສາມາດດຶງຂໍ້ມູນຈາກ Server ຫຼັກໄດ້ ຫຼື ຂໍ້ມູນບໍ່ຖືກຕ້ອງ",
        "debug_info" => $data 
    ]);
}
?>