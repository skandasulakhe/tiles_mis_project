<?php
include 'db_connect.php';

$sql = "SELECT Sale_ID, Date, Product_ID, Product_Name, Category, Brand, Size, Finish, Color, Final_Price_per_sqft FROM showroom_data";
$where = [];
if (isset($_GET['brand']) && $_GET['brand'] != '') {
  $where[] = "Brand = '" . $conn->real_escape_string($_GET['brand']) . "'";
}
if (isset($_GET['category']) && $_GET['category'] != '') {
  $where[] = "Category = '" . $conn->real_escape_string($_GET['category']) . "'";
}
if (count($where) > 0) {
  $sql .= " WHERE " . implode(' AND ', $where);
}

$res = $conn->query($sql);
$out=[];
while($r=$res->fetch_assoc()) $out[]=$r;
echo json_encode($out);
?>