<?php
include 'db_connect.php';
$data = json_decode(file_get_contents('php://input'), true);
$pid = $conn->real_escape_string($data['product_id']);
$qty = intval($data['qty']);
$sql = "UPDATE showroom_data SET Quantity_in_Stock = $qty WHERE Product_ID = '$pid'";
$conn->query($sql);
echo json_encode(['status'=>'ok']);
?>