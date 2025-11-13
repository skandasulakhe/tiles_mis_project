<?php
include 'db_connect.php';
$data = json_decode(file_get_contents('php://input'), true);
$pid = $conn->real_escape_string($data['product_id']);
$base = floatval($data['base']);
$discount = floatval($data['discount']);
$gst = floatval($data['gst']);
$final = round($base * (1 - $discount/100) * (1 + $gst/100), 2);
$sql = "UPDATE showroom_data SET Base_Price_per_sqft=$base, Discount=$discount, GST=$gst, Final_Price_per_sqft=$final WHERE Product_ID='$pid'";
$conn->query($sql);
echo json_encode(['status'=>'ok','final'=>$final]);
?>