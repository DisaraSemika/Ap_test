<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["invoice_id"])) {
    $invoice_id = intval($_POST["invoice_id"]);
    
    Database::setUpConnection();
    
    // Get invoice with order details
    $invoiceQuery = "SELECT i.*, oh.discount, oh.term,
                            c.cus_name, c.address_line1, c.address_line2, c.cus_phone,
                            r.route_name,
                            CONCAT(sr.rep_fname, ' ', sr.rep_lname) as rep_name
                     FROM `invoice` i
                     INNER JOIN `orderform_head` oh ON i.oh_id = oh.of_id
                     INNER JOIN `customer` c ON oh.cus_id = c.cus_id
                     INNER JOIN `route` r ON oh.route_id = r.route_id
                     INNER JOIN `sales_rep` sr ON oh.rep_id = sr.rep_id
                     WHERE i.invoice_id = '" . $invoice_id . "'";
    
    $invoiceResult = Database::search($invoiceQuery);
    
    if ($invoiceResult && $invoiceResult->num_rows > 0) {
        $invoice = $invoiceResult->fetch_assoc();
        
        // Get items
        $itemsQuery = "SELECT ob.*, it.item_code, it.product_name, sc.sub_category_name
                       FROM `orderform_body` ob
                       INNER JOIN `item` it ON ob.item_id = it.item_id
                       INNER JOIN `sub_category` sc ON it.sub_category_id = sc.sub_category_id
                       WHERE ob.ofhead = '" . $invoice['oh_id'] . "'";
        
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
        echo json_encode(["error" => "Invoice not found"]);
    }
} else {
    echo json_encode(["error" => "Invoice ID not provided"]);
}
?>