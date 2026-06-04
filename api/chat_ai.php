<?php
// ອະນຸຍາດໃຫ້ Browser ເຂົ້າເຖິງໄດ້ (ແກ້ໄຂບັນຫາ CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// ຖ້າເປັນ Method OPTIONS ໃຫ້ຢຸດການເຮັດວຽກ (Preflight request)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

// 1. ຕັ້ງຄ່າ API Key
$api_key = "AIzaSyCqd8dqv4la0h3dlZ_DV5uc-6_DNt15Ylg"; 
$model_id = "gemini-1.5-flash"; 

// 2. ຮັບຂໍ້ມູນຈາກ React
$input = json_decode(file_get_contents("php://input"), true);
$user_message = $input['message'] ?? '';

if (empty($user_message)) {
    echo json_encode(["error" => "ຂໍອະໄພ, ບໍ່ມີຂໍ້ຄວາມສົ່ງມາ"]);
    exit;
}

// 3. ຕັ້ງຄ່າ URL
$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model_id}:generateContent?key={$api_key}";

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $user_message]
            ]
        ]
    ]
];

// 4. ສົ່ງ Request ດ້ວຍ CURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

// --- ສ່ວນທີ່ແກ້ໄຂເພີ່ມເຕີມ: ປິດການກວດສອບ SSL ຊົ່ວຄາວເພື່ອໃຫ້ທົດສອບໄດ້ທຸກ Server ---
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
$curl_error = curl_error($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// 5. ສົ່ງຄຳຕອບກັບ
if ($curl_error) {
    echo json_encode(["error" => "CURL Error: " . $curl_error]);
} elseif ($http_code !== 200) {
    echo json_encode([
        "error" => "Google API Error (Status $http_code)",
        "details" => json_decode($response)
    ]);
} else {
    echo $response;
}
?>