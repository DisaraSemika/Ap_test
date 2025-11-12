<?php
require_once "connection.php";

$of_id = $_POST["of_id"];
$terms = $_POST["terms"];
$vat_type = $_POST["vat_type"];
$discount = $_POST["discount"];
$order_items = json_decode($_POST["order_items"], true);

// Validations
if (empty($of_id)) {
    echo "Order Form ID is required";
    exit;
}
if (empty($terms)) {
    echo "Terms is required";
    exit;
}
if (empty($vat_type)) {
    echo "VAT type is required";
    exit;
}
if (empty($order_items) || count($order_items) == 0) {
    echo "Please add at least one item";
    exit;
}

Database::setUpConnection();

// Sanitize inputs
$of_id = intval($of_id);
$terms = mysqli_real_escape_string(Database::$connection, $terms);
$vat_type = mysqli_real_escape_string(Database::$connection, $vat_type);
$discount = floatval($discount);

// Check if order exists
$checkOrder = Database::search("SELECT * FROM `orderform_head` WHERE `of_id`='" . $of_id . "'");
if ($checkOrder->num_rows == 0) {
    echo "Order not found";
    exit;
}

// Validate terms
$validTerms = ['credit', 'cash'];
if (!in_array($terms, $validTerms)) {
    echo "Invalid terms selected";
    exit;
}

// Validate VAT type
$validVatTypes = ['vat', 'non_vat'];
if (!in_array($vat_type, $validVatTypes)) {
    echo "Invalid VAT type selected";
    exit;
}

// Update order head
Database::iud("UPDATE `orderform_head` 
SET `term`='{$terms}', `vat_type`='{$vat_type}', `discount`='{$discount}' 
WHERE `of_id`='{$of_id}'");

// Delete existing order items
Database::iud("DELETE FROM `orderform_body` WHERE `ofhead`='{$of_id}'");

// Insert updated order items
foreach ($order_items as $item) {
    $item_id = intval($item['item_id']);
    $price = floatval($item['price']);
    $qty = intval($item['qty']);
    
    // Verify item exists
    $checkItem = Database::search("SELECT * FROM `item` WHERE `item_id`='" . $item_id . "'");
    if ($checkItem->num_rows > 0) {
        Database::iud("INSERT INTO `orderform_body` (`item_id`, `ofhead`, `price`, `qty`) 
        VALUES ('{$item_id}', '{$of_id}', '{$price}', '{$qty}')");
    }
}

echo "success";
?>