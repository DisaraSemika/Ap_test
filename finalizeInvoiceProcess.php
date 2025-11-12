<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["oh_id"]) && isset($_POST["order_no"])) {
    $oh_id = intval($_POST["oh_id"]);
    $order_no = $_POST["order_no"];
    
    // --- Validate order number ---
    if (!preg_match('/^\d+$/', $order_no)) {
        echo json_encode(["success" => false, "error" => "Order number must contain only numbers"]);
        exit;
    }
    
    $order_no_int = intval($order_no);
    if ($order_no_int < 0 || $order_no_int > 999) {
        echo json_encode(["success" => false, "error" => "Order number must be between 0 and 999"]);
        exit;
    }
    
    // Format as 3-digit (e.g., 007)
    $order_no_formatted = str_pad($order_no, 3, '0', STR_PAD_LEFT);
    
    Database::setUpConnection();
    
    // --- Validate order existence and invoicing status ---
    $checkOrder = Database::search("SELECT * FROM `orderform_head` WHERE `of_id`='" . $oh_id . "' AND `is_invoice`='0'");
    if ($checkOrder->num_rows == 0) {
        echo json_encode(["success" => false, "error" => "Order not found or already invoiced"]);
        exit;
    }
    
    // --- Check for duplicate order number ---
    $checkOrderNo = Database::search("SELECT * FROM `invoice` WHERE `order_no`='" . $order_no_formatted . "'");
    if ($checkOrderNo->num_rows > 0) {
        echo json_encode(["success" => false, "error" => "Order number already exists"]);
        exit;
    }

    // --- Step 1: Verify stock availability ---
    $itemsQuery = "SELECT ob.item_id, ob.qty, i.item_code, i.product_name 
                   FROM `orderform_body` ob
                   INNER JOIN `item` i ON ob.item_id = i.item_id
                   WHERE ob.ofhead = '" . $oh_id . "'";
    $itemsResult = Database::search($itemsQuery);

    $insufficient = [];
    while ($row = $itemsResult->fetch_assoc()) {
        $item_id = $row["item_id"];
        $qty = floatval($row["qty"]);

        // Get current stock
        $stockRes = Database::search("SELECT qty FROM item_stock WHERE item_id = '$item_id'");
        $stockRow = $stockRes->fetch_assoc();
        $availableQty = floatval($stockRow["qty"]);

        if ($availableQty < $qty) {
            $insufficient[] = $row["product_name"] . " (Available: $availableQty, Required: $qty)";
        }
    }

    // If insufficient stock found
    if (!empty($insufficient)) {
        echo json_encode([
            "success" => false,
            "error" => "Insufficient stock for the following items:\n" . implode("\n", $insufficient)
        ]);
        exit;
    }

    // --- Step 2: Deduct stock and log movement ---
    $itemsResult->data_seek(0); // reset cursor
    while ($row = $itemsResult->fetch_assoc()) {
        $item_id = $row["item_id"];
        $qty = floatval($row["qty"]);

        // Decrease stock
        Database::iud("UPDATE item_stock SET qty = qty - $qty WHERE item_id = '$item_id'");

        // Record movement
        Database::iud("INSERT INTO stock_movement (item_id, ref_type, ref_id, qty_change)
                       VALUES ('$item_id', 'INVOICE', '$oh_id', '-$qty')");
    }

    // --- Step 3: Calculate totals and insert invoice ---
    $totalQuery = "SELECT SUM(ob.price * ob.qty) AS total_amount 
                   FROM `orderform_body` ob 
                   WHERE ob.ofhead = '" . $oh_id . "'";
    $totalResult = Database::search($totalQuery);
    $totalData = $totalResult->fetch_assoc();
    $total_amount = floatval($totalData['total_amount']);

    // Get discount from order head
    $orderData = $checkOrder->fetch_assoc();
    $discount = floatval($orderData['discount']);

    // Calculate balance
    $balance = $total_amount - $discount;
    $inv_date = date('Y-m-d');

    // Insert invoice
    Database::iud("INSERT INTO `invoice` 
                   (`oh_id`, `order_no`, `inv_date`, `total_amount`, `paid_amount`, `return_amount`, `balance`) 
                   VALUES ('$oh_id', '$order_no_formatted', '$inv_date', '$total_amount', '0', '0', '$balance')");

    $invoice_id = Database::$connection->insert_id;

    // Update order head
    Database::iud("UPDATE `orderform_head` SET `is_invoice`='1' WHERE `of_id`='$oh_id'");

    echo json_encode(["success" => true, "invoice_id" => $invoice_id]);
} else {
    echo json_encode(["success" => false, "error" => "Required data not provided"]);
}
?>
