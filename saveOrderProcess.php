<?php
require_once "connection.php";

$of_id = $_POST["of_id"];
$cus_id = $_POST["cus_id"];
$route_id = $_POST["route_id"];
$rep_id = $_POST["rep_id"];
$delivery_onum = $_POST["delivery_onum"];
$vehicle_no = $_POST["vehicle_no"];
$terms = $_POST["terms"];
$vat_type = $_POST["vat_type"];
$discount = $_POST["discount"];
$order_date = $_POST["order_date"];
$order_items = json_decode($_POST["order_items"], true);

// Validations
if (empty($of_id)) {
    echo "Order Form ID is required";
    exit;
}
if (empty($cus_id)) {
    echo "Customer is required";
    exit;
}
if (empty($route_id)) {
    echo "Route is required";
    exit;
}
if (empty($rep_id)) {
    echo "Sales representative is required";
    exit;
}
if (empty($delivery_onum)) {
    echo "Delivery order number is required";
    exit;
}
if (empty($vehicle_no)) {
    echo "Vehicle number is required";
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
$cus_id = mysqli_real_escape_string(Database::$connection, $cus_id);
$route_id = mysqli_real_escape_string(Database::$connection, $route_id);
$rep_id = mysqli_real_escape_string(Database::$connection, $rep_id);
$delivery_onum = mysqli_real_escape_string(Database::$connection, $delivery_onum);
$vehicle_no = mysqli_real_escape_string(Database::$connection, $vehicle_no);
$terms = mysqli_real_escape_string(Database::$connection, $terms);
$vat_type = mysqli_real_escape_string(Database::$connection, $vat_type);
$discount = floatval($discount);
$order_date = mysqli_real_escape_string(Database::$connection, $order_date);

// Check if order form ID already exists
$checkOrderId = Database::search("SELECT * FROM `orderform_head` WHERE `of_id`='" . $of_id . "'");
if ($checkOrderId->num_rows > 0) {
    echo "Order Form ID already exists. Please refresh the page.";
    exit;
}

// Check if delivery order number already exists
$checkDeliveryNum = Database::search("SELECT * FROM `orderform_head` WHERE `delivery_onum`='" . $delivery_onum . "'");
if ($checkDeliveryNum->num_rows > 0) {
    echo "Delivery order number already exists";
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

// Insert order head with explicit of_id
Database::iud("INSERT INTO `orderform_head` 
(`of_id`, `cus_id`, `route_id`, `rep_id`, `date`, `delivery_onum`, `term`, `vat_type`, `vehicle_no`, `discount`, `is_invoice`) 
VALUES ('{$of_id}', '{$cus_id}', '{$route_id}', '{$rep_id}', '{$order_date}', '{$delivery_onum}', '{$terms}', '{$vat_type}', '{$vehicle_no}', '{$discount}', '0')");

// Verify insertion
$verifyInsert = Database::search("SELECT * FROM `orderform_head` WHERE `of_id`='" . $of_id . "'");
if ($verifyInsert->num_rows > 0) {
    // Insert order items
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
} else {
    echo "Failed to create order";
}
?>