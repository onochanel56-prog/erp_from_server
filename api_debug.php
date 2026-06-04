<?php
// api_debug.php
header("Content-Type: text/html; charset=UTF-8");

// 1. ໃຊ້ API Key ໃໝ່ລ້າສຸດ
$apiKey = "AIzaSyCqd8dqv4la0h3dlZ_DV5uc-6_DNt15Ylg"; 

// 2. ໃຊ້ URL ທີ່ຮອງຮັບ API Key ຟຣີໄດ້ດີທີ່ສຸດ (v1beta)
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

$payload = [
    "contents" => [
        ["parts" => [["text" => "ສະບາຍດີ Gemini, ເຈົ້າພ້ອມເຮັດວຽກກັບ LTH ERP ແລ້ວບໍ່?"]]]
    ]
];

echo "<h2>--- ທົດສອບການເຊື່ອມຕໍ່ດ້ວຍ Key ໃໝ່ ---</h2>";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<b>HTTP Status Code:</b> " . $httpCode . "<br><br>";
echo "<b>ຜົນລັດຈາກ Google:</b>";
echo "<pre style='background:#f4f4f4; padding:15px; border:1px solid #ccc;'>" . htmlspecialchars($response) . "</pre>";
?>