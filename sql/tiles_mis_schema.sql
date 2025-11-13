CREATE DATABASE IF NOT EXISTS tiles_mis;
USE tiles_mis;

DROP TABLE IF EXISTS showroom_data;
CREATE TABLE showroom_data (
  Sale_ID VARCHAR(10) PRIMARY KEY,
  Date DATE,
  Product_ID VARCHAR(10),
  Product_Name VARCHAR(100),
  Category VARCHAR(50),
  Brand VARCHAR(50),
  Size VARCHAR(20),
  Finish VARCHAR(20),
  Color VARCHAR(30),
  Base_Price_per_sqft DECIMAL(10,2),
  Discount DECIMAL(5,2),
  GST DECIMAL(5,2),
  Final_Price_per_sqft DECIMAL(10,2),
  Quantity_Sold INT,
  Customer_Name VARCHAR(100),
  City VARCHAR(50),
  Payment_Mode VARCHAR(50),
  Warehouse_Location VARCHAR(50),
  Quantity_in_Stock INT,
  Reorder_Level INT,
  Supplier_Name VARCHAR(100),
  Total_Amount DECIMAL(12,2)
);
