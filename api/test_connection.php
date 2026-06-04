<?php
header("Content-Type: application/json");

// ຮັບຂໍ້ຄວາມຈາກໜ້າເວັບ
$input = json_decode(file_get_contents("php://input"), true);
$userMessage = $input['message'] ?? ($_GET['test'] ?? '');

if (empty($userMessage)) {
    echo json_encode(["error" => "ກະລຸນາພິມຂໍ້ຄວາມ"]);
    exit;
}

// ✅ ໃຊ້ Key ທີ່ເຈົ້າຫາກໍ່ສົ່ງມາ
$apiKey = "AIzaSyDUKIcovgrAwR50meph21FLTy2wwxF1g-s"; 

// ໃຊ້ URL ທີ່ຮອງຮັບ gemini-1.5-flash (ເວີຊັນລ້າສຸດ)
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

$payload = [
    "contents" => [
        ["parts" => [["text" => $userMessage]]]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ສົ່ງຄຳຕອບອອກໄປ
http_response_code($httpCode);
echo $response;
?>