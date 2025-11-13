<?php
include 'db_connect.php';
$sql = "SELECT Sale_ID, Date, Product_ID, Quantity_Sold, Total_Amount FROM showroom_data ORDER BY Date DESC LIMIT 200";
$res = $conn->query($sql);
$out=[]; while($r=$res->fetch_assoc()) $out[]=$r;
echo json_encode($out);
?>