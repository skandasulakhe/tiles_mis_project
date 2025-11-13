<?php
include 'db_connect.php';
$sql = "SELECT DATE_FORMAT(Date, '%Y-%m') AS month, IFNULL(SUM(Total_Amount),0) AS total FROM showroom_data GROUP BY month ORDER BY month";
$res = $conn->query($sql);
$out = [];
while($r = $res->fetch_assoc()) $out[] = $r;
echo json_encode($out);
?>