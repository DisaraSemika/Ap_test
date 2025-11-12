<?php
require "connection.php";

if (!isset($_POST["invoice_id"])) {
    echo json_encode(["error" => "Invoice ID not provided"]);
    exit;
}

$invoice_id = intval($_POST["invoice_id"]);

Database::setUpConnection();

// --- Get invoice & related data ---
$sql = "
SELECT i.*, c.cus_name, c.address_line1, c.address_line2, c.cus_phone,
       r.route_name, CONCAT(sr.rep_fname, ' ', sr.rep_lname) AS rep_name,
       oh.term, oh.discount
FROM invoice i
INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
INNER JOIN customer c ON oh.cus_id = c.cus_id
LEFT JOIN sales_rep sr ON oh.rep_id = sr.rep_id
LEFT JOIN route r ON oh.route = r.route_id
WHERE i.invoice_id = '$invoice_id'
";
$res = Database::search($sql);

if ($res->num_rows == 0) {
    echo json_encode(["error" => "Invoice not found"]);
    exit;
}

$invoice = $res->fetch_assoc();

// --- Get item list ---
$itemsQuery = "
SELECT ob.item_id, it.item_code, it.product_name, sc.sub_category_name,
       ob.price, ob.qty
FROM orderform_body ob
INNER JOIN item it ON ob.item_id = it.item_id
LEFT JOIN sub_category sc ON it.sub_category_id = sc.sub_category_id
WHERE ob.ofhead = '{$invoice['oh_id']}'
ORDER BY it.item_code ASC
";
$itemsRes = Database::search($itemsQuery);

$items = [];
while ($row = $itemsRes->fetch_assoc()) {
    $items[] = [
        "item_id" => $row["item_id"],
        "item_code" => $row["item_code"],
        "product_name" => $row["product_name"],
        "sub_category_name" => $row["sub_category_name"],
        "price" => floatval($row["price"]),
        "qty" => intval($row["qty"])
    ];
}

// --- Return full JSON ---
echo json_encode([
    "invoice" => $invoice,
    "items" => $items
]);
?>
