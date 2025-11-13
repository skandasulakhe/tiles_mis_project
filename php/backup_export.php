<?php
include 'db_connect.php';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="backup_' . date('Ymd_His') . '.csv"');
$out = fopen('php://output', 'w');
$res = $conn->query('SELECT * FROM showroom_data');
$first = true;
while($row = $res->fetch_assoc()){
    if($first){ fputcsv($out, array_keys($row)); $first=false; }
    fputcsv($out, $row);
}
fclose($out);
exit;
?>