<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

// Get POST data
$invoice_id = isset($_POST["invoice_id"]) ? intval($_POST["invoice_id"]) : 0;
$return_date = isset($_POST["return_date"]) ? $_POST["return_date"] : '';
$return_reason = isset($_POST["return_reason"]) ? $_POST["return_reason"] : '';
$return_items = isset($_POST["return_items"]) ? json_decode($_POST["return_items"], true) : [];

// Validations
if (empty($invoice_id)) {
    echo json_encode(["success" => false, "error" => "Invoice ID is required"]);
    exit;
}

if (empty($return_date)) {
    echo json_encode(["success" => false, "error" => "Return date is required"]);
    exit;
}

if (empty($return_reason)) {
    echo json_encode(["success" => false, "error" => "Return reason is required"]);
    exit;
}

if (empty($return_items) || count($return_items) == 0) {
    echo json_encode(["success" => false, "error" => "No items selected for return"]);
    exit;
}

Database::setUpConnection();

// Sanitize inputs
$invoice_id = mysqli_real_escape_string(Database::$connection, $invoice_id);
$return_date = mysqli_real_escape_string(Database::$connection, $return_date);
$return_reason = mysqli_real_escape_string(Database::$connection, $return_reason);

// Check if invoice exists
$checkInvoice = Database::search("SELECT * FROM `invoice` WHERE `invoice_id`='" . $invoice_id . "'");
if ($checkInvoice->num_rows == 0) {
    echo json_encode(["success" => false, "error" => "Invoice not found"]);
    exit;
}

$invoiceData = $checkInvoice->fetch_assoc();
$oh_id = $invoiceData['oh_id'];

// Calculate total return amount
$total_return_amount = 0;
foreach ($return_items as $item) {
    if ($item['return_qty'] > 0) {
        $total_return_amount += floatval($item['return_amount']);
    }
}

if ($total_return_amount <= 0) {
    echo json_encode(["success" => false, "error" => "Total return amount must be greater than zero"]);
    exit;
}

// Start transaction
Database::$connection->begin_transaction();

try {
    // Insert invoice return header
    $insertReturn = "INSERT INTO `invoice_return` 
                     (`invoice_id`, `return_date`, `total_return_amount`, `reason`) 
                     VALUES ('" . $invoice_id . "', '" . $return_date . "', '" . $total_return_amount . "', '" . $return_reason . "')";
    
    Database::iud($insertReturn);
    $return_id = Database::$connection->insert_id;
    
    if (!$return_id) {
        throw new Exception("Failed to create return record");
    }
    
    // Process return items
    foreach ($return_items as $item) {
        $item_id = intval($item['item_id']);
        $return_qty = intval($item['return_qty']);
        $price = floatval($item['price']);
        $return_amount = floatval($item['return_amount']);
        
        if ($return_qty > 0) {
            // Verify item exists in original order
            $checkItem = Database::search("SELECT * FROM `orderform_body` 
                                          WHERE `ofhead` = '" . $oh_id . "' 
                                          AND `item_id` = '" . $item_id . "'");
            if ($checkItem->num_rows == 0) {
                throw new Exception("Item #" . $item_id . " not found in original order");
            }
            
            $originalItem = $checkItem->fetch_assoc();
            $original_qty = intval($originalItem['qty']);
            
            // Check already returned quantity
            $returnedQtyQuery = Database::search("SELECT COALESCE(SUM(ri.returned_qty), 0) as total_returned
                                                  FROM `return_items` ri
                                                  INNER JOIN `invoice_return` ir ON ri.return_id = ir.return_id
                                                  WHERE ir.invoice_id = '" . $invoice_id . "'
                                                  AND ri.item_id = '" . $item_id . "'");
            $returnedQtyData = $returnedQtyQuery->fetch_assoc();
            $already_returned = intval($returnedQtyData['total_returned']);
            
            $available_to_return = $original_qty - $already_returned;
            
            if ($return_qty > $available_to_return) {
                throw new Exception("Cannot return " . $return_qty . " of item #" . $item_id . ". Only " . $available_to_return . " available to return.");
            }
            
            // Insert return item
            $insertReturnItem = "INSERT INTO `return_items` 
                                (`return_id`, `item_id`, `returned_qty`, `price`, `return_amount`) 
                                VALUES ('" . $return_id . "', '" . $item_id . "', '" . $return_qty . "', '" . $price . "', '" . $return_amount . "')";
            
            Database::iud($insertReturnItem);

            // ✅ Restore stock
            Database::iud("UPDATE item_stock SET qty = qty + $return_qty WHERE item_id = '$item_id'");

            // ✅ Log stock movement
            Database::iud("INSERT INTO stock_movement (item_id, ref_type, ref_id, qty_change)
                           VALUES ('$item_id', 'RETURN', '$return_id', '$return_qty')");
        }
    }
    
    // Update invoice - Add to return_amount and recalc balance
    $updateInvoice = "UPDATE `invoice` 
                     SET `return_amount` = `return_amount` + " . $total_return_amount . ",
                         `balance` = `total_amount` - `paid_amount` - (`return_amount` + " . $total_return_amount . ")
                     WHERE `invoice_id` = '" . $invoice_id . "'";
    
    Database::iud($updateInvoice);
    
    // Verify update
    $verifyUpdate = Database::search("SELECT * FROM `invoice` WHERE `invoice_id` = '" . $invoice_id . "'");
    if ($verifyUpdate->num_rows == 0) {
        throw new Exception("Failed to update invoice");
    }
    
    // Commit transaction
    Database::$connection->commit();
    
    echo json_encode([
        "success" => true, 
        "return_id" => $return_id,
        "message" => "Return processed successfully"
    ]);
    
} catch (Exception $e) {
    Database::$connection->rollback();
    echo json_encode([
        "success" => false, 
        "error" => "Transaction failed: " . $e->getMessage()
    ]);
}
?>