<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ຕັ້ງຄ່າການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lth_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit;
}
mysqli_set_charset($conn, "utf8mb4");

// Query ຂໍ້ມູນສະເພາະສາຂາທີ່ກຳນົດ
$sql = "SELECT 
            customer_id, 
            MAX(customer_name) AS customer_name, 
            SUM(total_price) AS total_spent
        FROM sales_data
        WHERE customer_id IN ('1895', '2064', '2132', '2135', '2215', '2227', '2242', '2265', '7', '5', '1', '1560', '1940', '2244', '851', '852', '857', '971', '2475', '2376', '2166')
        AND YEAR(invoice_date) = YEAR(CURDATE()) 
        GROUP BY customer_id
        ORDER BY total_spent DESC";

$result = $conn->query($sql);
$data = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $data[] = [
            'customer_id' => $row['customer_id'],
            'customer_name' => $row['customer_name'],
            'total_spent' => (float)$row['total_spent']
        ];
    }
}

echo json_encode(["status" => "success", "data" => $data]);
$conn->close();
?>