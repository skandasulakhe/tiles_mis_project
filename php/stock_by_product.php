<?php
include 'db_connect.php';
$sql = "SELECT Product_ID AS product, SUM(Quantity_in_Stock) AS stock FROM showroom_data GROUP BY Product_ID";
$res = $conn->query($sql);
$out = [];
while($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>