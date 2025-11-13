<?php
include 'db_connect.php';
$q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
$sql = "SELECT Sale_ID, Product_ID, Product_Name, Warehouse_Location, Quantity_in_Stock, Reorder_Level FROM showroom_data
        WHERE Product_Name LIKE '%$q%' OR Product_ID LIKE '%$q%' OR Brand LIKE '%$q%'
        LIMIT 500";
$res = $conn->query($sql);
$out = [];
while($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>