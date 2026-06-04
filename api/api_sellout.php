<?php
// ໄຟລ໌: api_sellout.php
// ຟັງຊັນດຶງຂໍ້ມູນຈາກ Local API (ເວີຊັນໂຊທຸກຂໍ້ມູນ + ແປງຊື່ສາຂາອັດຕະໂນມັດ)

function getSellOutFromAPI(string $startDate, string $endDate): ?array {
    // 1. URL ຂອງ Local API ທີ່ເຮົາສ້າງມາ
    $apiUrl = "http://localhost/sale_api/api.php"; 
    
    $payload = json_encode([
        "fromDate" => $startDate,
        "toDate" => $endDate
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60); 
    
    // ປິດ SSL Verify ກໍລະນີລັນໃນບາງ Server ແລ້ວຕິດບັນຫາ
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $result = json_decode($response, true);
        
        if (isset($result['datas'])) {
            $formattedData = [];
            
            // 🌟 ກຳນົດລາຍຊື່ແປງລະຫັດ CustomerID ເປັນ ຊື່ສາຂາ (Map ຊື່)
            $branchMapping = [
                "1895" => "LTH Store Khounta (LTH KT)",
                "2064" => "LTH Phonhong (LTH PH)",
                "2132" => "LTH Savannakhet",
                "2135" => "LTH Luangprabang",
                "2215" => "LTH Big C Plaza",
                "2227" => "LTH Big C Super market",
                "2242" => "Mongo Phone Dongpalane SH",
                "2265" => "Mango Trust",
                "7"    => "Mango Trust",
                "5"    => "LTH Luangprabang Mango",
                "1"    => "Mongo Phone Dongpalane Mango",
                "1560" => "LTH Sales Booth",
                "1940" => "LTH Store Dongdok",
                "2166" => "LTH Online",
                "2244" => "Showroom Samsung CSP",
                "851"  => "Samsung Dongpalane",
                "852"  => "LTH Store Dongpalane",
                "857"  => "Samsung iTecc Mall",
                "971"  => "LTH Store Dongpalane SO",
                "2375" => "LTH Store Dongpalane Vat",
                "2376" => "Samsung Dongpalane Vat"
            ];

            foreach ($result['datas'] as $row) {
                // ດຶງຄ່າ CustomerID ຈາກ API
                $customerId = isset($row['CUSTOMERID']) ? (string)$row['CUSTOMERID'] : '';

                // 🌟 ແປງຊື່ສາຂາ: ຖ້າມີໃນລາຍຊື່ກໍປ່ຽນຊື່, ຖ້າບໍ່ມີກໍໃຊ້ລະຫັດເດີມ
                $branchName = $customerId;
                if (isset($branchMapping[$customerId])) {
                    $branchName = $branchMapping[$customerId];
                } elseif ($customerId === '') {
                    $branchName = "ບໍ່ລະບຸ"; 
                }

                // 🌟 ເອົາຂໍ້ມູນທັງໝົດລົງ Array ເລີຍ ໂດຍບໍ່ຕັດຖິ້ມ
                $formattedData[] = [
                    "InvoiceNo"    => isset($row['INVOICENO']) ? $row['INVOICENO'] : '',
                    "InvoiceDate"  => isset($row['INVOICEDATE']) ? $row['INVOICEDATE'] : '',
                    
                    // 🌟 ເພີ່ມ BranchName ເຂົ້າໄປ ເພື່ອໃຫ້ໄປສະແດງເປັນຊື່ສາຂາ
                    "BranchName"   => $branchName,
                    "CustomerID"   => $customerId,
                    
                    "CustomerName" => isset($row['CUSTOMERNAME']) ? $row['CUSTOMERNAME'] : '',
                    "BrandID"      => isset($row['BRANDID']) ? $row['BRANDID'] : '',
                    "ItemTypeID"   => isset($row['ITEMTYPEID']) ? $row['ITEMTYPEID'] : '',
                    "Description"  => (isset($row['MODELID']) ? $row['MODELID'] : '') . " " . (isset($row['COLORID']) ? $row['COLORID'] : ''),
                    
                    // ✅ ໃຊ້ QTYORDER ແລະ TOTALPRICE ໃຫ້ກົງກັບ api.php ຫຼັກ
                    "Qty"          => isset($row['QTYORDER']) ? $row['QTYORDER'] : 0,
                    "Total"        => isset($row['TOTALPRICE']) ? $row['TOTALPRICE'] : 0
                ];
            }
            
            return $formattedData;
        }
    }
    
    return null;
}
?>