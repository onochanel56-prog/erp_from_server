<?php
header("Content-Type: text/html; charset=utf-8");

// ໃຊ້ Key ໃໝ່ທີ່ທ່ານໄດ້ມາ
$api_key = "AIzaSyCbAA5dEr7gMHPeAX-vvd8vdITSJxvfCUE"; 

// ປ່ຽນ Model ເປັນ gemini-pro (ຕົວນີ້ມັກຈະ Error ນ້ອຍກວ່າໃນຂັ້ນຕອນທົດສອບ)
$model_id = "gemini-pro"; 

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => "ສະບາຍດີ, ນີ້ແມ່ນການທົດສອບ connection"]
            ]
        ]
    ]
];

// ໃຊ້ v1beta ທີ່ເປັນ URL ມາດຕະຖານຂອງ AI Studio
$url = "https://generativelanguage.googleapis.com/v1beta/models/{$model_id}:generateContent?key={$api_key}";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

// ສິ່ງສຳຄັນ: ຖ້າ Run ຢູ່ Localhost ຫຼື Server ໃນລາວ/ໄທ ແລ້ວຕິດ 404 
// ບາງເທື່ອຕ້ອງໃຊ້ Proxy ຫຼື ກວດເຊັກວ່າ IP ຖືກບລັອກຫຼືບໍ່
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

echo "<h2>ຜົນການກວດສອບ</h2>";
echo "HTTP Status: " . $http_code . "<br>";

if ($http_code == 200) {
    echo "<b style='color:green;'>✅ ສຳເລັດ! ເຊື່ອມຕໍ່ໄດ້ແລ້ວ.</b><br>";
    $json = json_decode($response, true);
    echo "AI Response: " . $json['candidates'][0]['content']['parts'][0]['text'];
} else {
    echo "<b style='color:red;'>❌ ຍັງຕິດ Error $http_code:</b><br>";
    echo "ສາເຫດ: " . htmlspecialchars($response);
}
?>