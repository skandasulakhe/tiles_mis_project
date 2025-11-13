<?php
include 'db_connect.php';
$sql = "SELECT 
            IFNULL(SUM(Total_Amount),0) AS total_sales,
            COUNT(DISTINCT Product_ID) AS total_products,
            IFNULL(SUM(Quantity_in_Stock),0) AS total_stock
        FROM showroom_data";
$res = $conn->query($sql);
$data = $res->fetch_assoc();
echo json_encode($data);
?>