<?php
require_once "connection.php";

$itemid       = $_POST["itemid"];
$itemcode     = $_POST["itemcode"];
$productname  = $_POST["productname"];
$category     = $_POST["category"];
$subcategory  = $_POST["subcategory"];
$costprice    = $_POST["costprice"];
$cashprice    = $_POST["cashprice"];
$creditprice  = $_POST["creditprice"];
$itemtype     = $_POST["itemtype"];

// --- Validation ---
if (!$itemcode) { echo "Item code is required"; exit; }
if (!$productname) { echo "Product name required"; exit; }
if (!$category || !$subcategory) { echo "Select category and subcategory"; exit; }
if (!is_numeric($costprice) || $costprice <= 0) { echo "Invalid cost"; exit; }
if (!is_numeric($cashprice) || $cashprice <= 0) { echo "Invalid cash"; exit; }
if (!is_numeric($creditprice) || $creditprice <= 0) { echo "Invalid credit"; exit; }
if ($cashprice < $costprice || $creditprice < $costprice) { echo "Selling price < cost"; exit; }

// --- Get VAT ---
$vat_rs = Database::search("SELECT vat_precentage FROM vat_settings ORDER BY vat_id DESC LIMIT 1");
$vat_percent = ($vat_rs->num_rows > 0) ? floatval($vat_rs->fetch_assoc()["vat_precentage"]) : 0;

// --- Calculate VAT-exclusive ---
$vat_cash = $vat_percent > 0 ? ($cashprice / (1 + $vat_percent / 100)) : $cashprice;
$vat_credit = $vat_percent > 0 ? ($creditprice / (1 + $vat_percent / 100)) : $creditprice;

// --- Check duplicates ---
$check = Database::search("SELECT * FROM item WHERE item_code='$itemcode'");
if ($check->num_rows > 0) { echo "Item already exists"; exit; }

// --- Insert ---
Database::iud("
INSERT INTO item 
(item_code, product_name, category_id, sub_category_id, cost_price, cash_price, credit_price, vat_cash_price, vat_credit_price, item_type)
VALUES 
('$itemcode','$productname','$category','$subcategory','$costprice','$cashprice','$creditprice','$vat_cash','$vat_credit','$itemtype')
");

echo "success";
?>
