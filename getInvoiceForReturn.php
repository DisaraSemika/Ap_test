<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["invoice_id"]) && !empty($_POST["invoice_id"])) {
    $invoice_id = intval($_POST["invoice_id"]);

    Database::setUpConnection();

    // Get invoice with customer details
    $invoiceQuery = "
        SELECT 
            i.*, 
            oh.of_id, 
            c.cus_name, 
            c.cus_id
        FROM invoice i
        INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
        INNER JOIN customer c ON oh.cus_id = c.cus_id
        WHERE i.invoice_id = $invoice_id
        LIMIT 1
    ";

    $invoiceResult = Database::search($invoiceQuery);

    if ($invoiceResult && $invoiceResult->num_rows > 0) {
        $invoice = $invoiceResult->fetch_assoc();

        // Get returnable items for this invoice
        $itemsQuery = "
            SELECT 
                ob.item_id,
                i.item_code,
                i.product_name,
                ob.qty AS original_qty,
                ob.price,
                COALESCE(SUM(ri.returned_qty), 0) AS returned_qty,
                (ob.qty - COALESCE(SUM(ri.returned_qty), 0)) AS available_to_return
            FROM orderform_body ob
            INNER JOIN item i ON ob.item_id = i.item_id
            LEFT JOIN return_items ri 
                ON ri.item_id = ob.item_id
                AND ri.return_id IN (
                    SELECT return_id 
                    FROM invoice_return 
                    WHERE invoice_id = $invoice_id
                )
            WHERE ob.ofhead = '" . $invoice['of_id'] . "'
            GROUP BY ob.item_id, i.item_code, i.product_name, ob.qty, ob.price
            HAVING available_to_return > 0
            ORDER BY i.item_code ASC
        ";

        $itemsResult = Database::search($itemsQuery);

        $items = [];
        if ($itemsResult && $itemsResult->num_rows > 0) {
            while ($item = $itemsResult->fetch_assoc()) {
                $items[] = $item;
            }
        }

        echo json_encode([
            "invoice" => $invoice,
            "items" => $items
        ]);
    } else {
        echo json_encode(["error" => "Invoice not found with ID: " . $invoice_id]);
    }
} else {
    echo json_encode(["error" => "Invoice ID not provided"]);
}
?>
