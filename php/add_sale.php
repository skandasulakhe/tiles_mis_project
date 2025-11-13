<?php
include 'db_connect.php';
$data = json_decode(file_get_contents('php://input'), true);
$pid = $conn->real_escape_string($data['product_id']);
$qty = intval($data['quantity']);
$cust = $conn->real_escape_string($data['customer'] ?? 'Walk-in');
$city = $conn->real_escape_string($data['city'] ?? '');
// fetch product price and stock
$r = $conn->query("SELECT Final_Price_per_sqft, Quantity_in_Stock FROM showroom_data WHERE Product_ID='$pid' LIMIT 1")->fetch_assoc();
if(!$r){ echo json_encode(['error'=>'Product not found']); exit; }
$price = floatval($r['Final_Price_per_sqft']);
$stock = intval($r['Quantity_in_Stock']);
if($qty > $stock){ echo json_encode(['error'=>'Insufficient stock']); exit; }
$total = $price * $qty;
$sale_id = 'S'.str_pad(rand(10000,99999),5,'0',STR_PAD_LEFT);
$date = date('Y-m-d');
$stmt = $conn->prepare("INSERT INTO showroom_data (Sale_ID, Date, Product_ID, Product_Name, Category, Brand, Size, Finish, Color, Base_Price_per_sqft, Discount, GST, Final_Price_per_sqft, Quantity_Sold, Customer_Name, City, Payment_Mode, Warehouse_Location, Quantity_in_Stock, Reorder_Level, Supplier_Name, Total_Amount) SELECT ?, ?, Product_ID, Product_Name, Category, Brand, Size, Finish, Color, Base_Price_per_sqft, Discount, GST, Final_Price_per_sqft, ?, ?, City, 'Cash', Warehouse_Location, Quantity_in_Stock-?, Reorder_Level, Supplier_Name, ? FROM showroom_data WHERE Product_ID = ? LIMIT 1");
$stmt->bind_param('ssiiids', $sale_id, $date, $qty, $cust, $qty, $total, $pid);
@$stmt->execute();
echo json_encode(['msg'=>'Sale recorded', 'sale_id'=>$sale_id]);
?>