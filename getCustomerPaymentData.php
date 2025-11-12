<?php
// ========================================================
// getCustomerPaymentData.php
// ========================================================

// --- Enable debugging (turn off in production) ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// --- Always send JSON response ---
header('Content-Type: application/json');

// --- Include DB connection ---
require_once "connection.php";

try {
    if (!isset($_POST["customer_id"]) || empty($_POST["customer_id"])) {
        echo json_encode(["error" => "Customer ID not provided"]);
        exit;
    }

    $customer_id = $_POST["customer_id"];

    Database::setUpConnection();
    $customer_id = mysqli_real_escape_string(Database::$connection, $customer_id);

    // --- Get customer info ---
    $customerQuery = "
        SELECT c.*, r.route_name 
        FROM customer c 
        INNER JOIN route r ON c.route = r.route_id 
        WHERE c.cus_id = '" . $customer_id . "'";
    $customerResult = Database::search($customerQuery);

    if (!$customerResult || $customerResult->num_rows == 0) {
        echo json_encode(["error" => "Customer not found"]);
        exit;
    }

    $customer = $customerResult->fetch_assoc();

    // --- Fix balances in invoice table (join through orderform_head) ---
    $fixBalanceQuery = "
        UPDATE invoice i
        INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
        SET i.balance = ROUND(i.total_amount - i.paid_amount - i.return_amount, 2)
        WHERE oh.cus_id = '" . $customer_id . "'";
    Database::iud($fixBalanceQuery);

    // --- Get all pending invoices (balance > 0.01) ---
    $invoicesQuery = "
        SELECT 
            i.*, 
            oh.term,
            (
                SELECT GROUP_CONCAT(DISTINCT it.item_type)
                FROM orderform_body ob
                INNER JOIN item it ON ob.item_id = it.item_id
                WHERE ob.ofhead = i.oh_id
            ) AS item_type
        FROM invoice i
        INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
        WHERE oh.cus_id = '" . $customer_id . "'
          AND ROUND(i.balance, 2) > 0.01
        ORDER BY i.inv_date ASC";

    $invoicesResult = Database::search($invoicesQuery);

    $invoices = [];
    if ($invoicesResult && $invoicesResult->num_rows > 0) {
        while ($invoice = $invoicesResult->fetch_assoc()) {
            // Determine item type (1 = import, 0 = publisher)
            $itemTypes = explode(',', $invoice['item_type']);
            $invoice['item_type'] = in_array('1', $itemTypes) ? '1' : '0';

            // Format numeric fields
            $invoice['total_amount'] = number_format((float)$invoice['total_amount'], 2, '.', '');
            $invoice['paid_amount']  = number_format((float)$invoice['paid_amount'], 2, '.', '');
            $invoice['return_amount'] = number_format((float)$invoice['return_amount'], 2, '.', '');
            $invoice['balance']      = number_format((float)$invoice['balance'], 2, '.', '');

            $invoices[] = $invoice;
        }
    }

    echo json_encode([
        "customer" => $customer,
        "invoices" => $invoices
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    // --- Error handling ---
    error_log("getCustomerPaymentData Error: " . $e->getMessage());
    echo json_encode(["error" => "Internal Server Error: " . $e->getMessage()]);
}