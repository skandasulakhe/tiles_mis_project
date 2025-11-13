<?php
include 'db_connect.php';
$sql = "SELECT Product_ID, Base_Price_per_sqft, Discount, GST, Final_Price_per_sqft FROM showroom_data GROUP BY Product_ID";
$res = $conn->query($sql);
$out=[]; while($r=$res->fetch_assoc()) $out[]=$r;
echo json_encode($out);
?>