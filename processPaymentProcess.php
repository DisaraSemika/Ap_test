<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

// Get POST data
$customer_id = isset($_POST["customer_id"]) ? $_POST["customer_id"] : '';
$payment_date = isset($_POST["payment_date"]) ? $_POST["payment_date"] : '';
$payment_method = isset($_POST["payment_method"]) ? $_POST["payment_method"] : '';
$cash_amount = isset($_POST["cash_amount"]) ? floatval($_POST["cash_amount"]) : 0;
$cheques = isset($_POST["cheques"]) ? json_decode($_POST["cheques"], true) : [];
$invoices = isset($_POST["invoices"]) ? json_decode($_POST["invoices"], true) : [];
$notes = isset($_POST["notes"]) ? $_POST["notes"] : '';

// Validations
if (empty($customer_id)) {
    echo json_encode(["success" => false, "error" => "Customer ID is required"]);
    exit;
}

if (empty($payment_date)) {
    echo json_encode(["success" => false, "error" => "Payment date is required"]);
    exit;
}

if (empty($payment_method) || !in_array($payment_method, ['1', '2', '3'])) {
    echo json_encode(["success" => false, "error" => "Invalid payment method"]);
    exit;
}

if (empty($invoices) || count($invoices) == 0) {
    echo json_encode(["success" => false, "error" => "No invoices selected"]);
    exit;
}

Database::setUpConnection();

// --- Calculate totals safely ---
$total_cheque_amount = 0;
if (is_array($cheques)) {
    foreach ($cheques as $cheque) {
        $total_cheque_amount += round(floatval($cheque['amount']), 2);
    }
}

$total_payment = round($cash_amount + $total_cheque_amount, 2);

// --- Validate total allocated equals total payment ---
$total_allocated = 0;
foreach ($invoices as $invoice) {
    $total_allocated += round(floatval($invoice['pay_amount']), 2);
}
$total_allocated = round($total_allocated, 2);

if ($total_payment <= 0) {
    echo json_encode(["success" => false, "error" => "Payment amount must be greater than zero"]);
    exit;
}

if (abs($total_payment - $total_allocated) > 0.01) {
    echo json_encode(["success" => false, "error" => "Total payment must equal total allocated amount"]);
    exit;
}

// Sanitize inputs
$customer_id = mysqli_real_escape_string(Database::$connection, $customer_id);
$payment_date = mysqli_real_escape_string(Database::$connection, $payment_date);
$payment_method = mysqli_real_escape_string(Database::$connection, $payment_method);
$notes = mysqli_real_escape_string(Database::$connection, $notes);

// Start transaction
Database::$connection->begin_transaction();

try {
    // --- Insert customer payment ---
    $insertPayment = "INSERT INTO `customer_payment` 
                      (`customer_id`, `payment_date`, `total_amount`, `payment_method_id`, 
                       `cash_amount`, `cheque_amount`, `notes`) 
                      VALUES ('" . $customer_id . "', '" . $payment_date . "', '" . $total_payment . "', 
                              '" . $payment_method . "', '" . $cash_amount . "', 
                              '" . $total_cheque_amount . "', '" . $notes . "')";
    
    Database::iud($insertPayment);
    $payment_id = Database::$connection->insert_id;
    
    if (!$payment_id) {
        throw new Exception("Failed to insert payment");
    }
    
    // --- Insert cheques if any ---
    if (is_array($cheques) && count($cheques) > 0) {
        foreach ($cheques as $cheque) {
            $cheque_no = mysqli_real_escape_string(Database::$connection, $cheque['cheque_no']);
            $bank_name = mysqli_real_escape_string(Database::$connection, $cheque['bank_name']);
            $cheque_date = mysqli_real_escape_string(Database::$connection, $cheque['cheque_date']);
            $cheque_amount = round(floatval($cheque['amount']), 2);

            // Optional duplicate cheque check (avoid same cheque twice)
            $checkDup = Database::search("SELECT * FROM `cheque` WHERE `cheque_no`='$cheque_no' AND `bank_name`='$bank_name' AND `cheque_date`='$cheque_date'");
            if ($checkDup->num_rows > 0) {
                throw new Exception("Duplicate cheque number found: $cheque_no");
            }

            // Insert cheque
            $insertCheque = "INSERT INTO `cheque` 
                             (`cheque_no`, `bank_name`, `cheque_date`, `amount`, `status`) 
                             VALUES ('" . $cheque_no . "', '" . $bank_name . "', '" . $cheque_date . "', '" . $cheque_amount . "', '1')";
            
            Database::iud($insertCheque);
            $cheque_id = Database::$connection->insert_id;
            
            if (!$cheque_id) {
                throw new Exception("Failed to insert cheque");
            }
            
            // Link cheque to payment
            $linkCheque = "INSERT INTO `payment_cheque` (`payment_id`, `cheque_id`) 
                           VALUES ('" . $payment_id . "', '" . $cheque_id . "')";
            
            Database::iud($linkCheque);
        }
    }
    
    // --- Allocate payment to invoices ---
    foreach ($invoices as $invoice) {
        $invoice_id = intval($invoice['invoice_id']);
        $allocated_amount = round(floatval($invoice['pay_amount']), 2);
        
        if ($allocated_amount > 0) {
            // Check if invoice exists
            $checkInvoice = Database::search("SELECT * FROM `invoice` WHERE `invoice_id` = '" . $invoice_id . "'");
            if ($checkInvoice->num_rows == 0) {
                throw new Exception("Invoice #" . $invoice_id . " not found");
            }
            
            // Insert payment allocation
            $insertAllocation = "INSERT INTO `payment_allocation` 
                                 (`payment_id`, `invoice_id`, `allocated_amount`) 
                                 VALUES ('" . $payment_id . "', '" . $invoice_id . "', '" . $allocated_amount . "')";
            
            Database::iud($insertAllocation);

            // --- Update invoice correctly (2-step update for clarity) ---
            Database::iud("UPDATE `invoice` 
                           SET `paid_amount` = ROUND(`paid_amount` + $allocated_amount, 2)
                           WHERE `invoice_id` = '$invoice_id'");

            Database::iud("UPDATE `invoice` 
                           SET `balance` = ROUND(`total_amount` - `paid_amount` - `return_amount`, 2)
                           WHERE `invoice_id` = '$invoice_id'");

            // Verify update
            $verifyUpdate = Database::search("SELECT * FROM `invoice` WHERE `invoice_id` = '" . $invoice_id . "'");
            if ($verifyUpdate->num_rows == 0) {
                throw new Exception("Failed to update invoice #" . $invoice_id);
            }
        }
    }
    
    // --- Commit transaction ---
    Database::$connection->commit();
    
    echo json_encode([
        "success" => true, 
        "payment_id" => $payment_id,
        "message" => "Payment processed successfully"
    ]);
    
} catch (Exception $e) {
    // Rollback on error
    Database::$connection->rollback();
    echo json_encode([
        "success" => false, 
        "error" => "Transaction failed: " . $e->getMessage()
    ]);
}
?>
