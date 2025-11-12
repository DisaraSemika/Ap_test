<?php
require "connection.php";

if (!isset($_POST["invoice_id"])) {
    echo "<div class='text-danger'>Invoice ID not provided.</div>";
    exit;
}

$invoice_id = intval($_POST["invoice_id"]);

Database::setUpConnection();

// --- Get invoice + customer + route + rep info ---
$sql = "
SELECT i.*, c.cus_name, c.address_line1, c.address_line2, c.cus_phone,
       r.route_name, CONCAT(sr.rep_fname, ' ', sr.rep_lname) AS rep_name,
       oh.term, oh.discount
FROM invoice i
INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
INNER JOIN customer c ON oh.cus_id = c.cus_id
LEFT JOIN sales_rep sr ON oh.rep_id = sr.rep_id
LEFT JOIN route r ON oh.route_id = r.route_id
WHERE i.invoice_id = '$invoice_id'
";

$res = Database::search($sql);
if ($res->num_rows == 0) {
    echo "<div class='text-danger'>Invoice not found.</div>";
    exit;
}

$invoice = $res->fetch_assoc();

// --- Get invoice items ---
$itemsQuery = "
SELECT ob.item_id, it.item_code, it.product_name, sc.sub_category_name,
       ob.price, ob.qty, (ob.price * ob.qty) AS total
FROM orderform_body ob
INNER JOIN item it ON ob.item_id = it.item_id
LEFT JOIN sub_category sc ON it.sub_category_id = sc.sub_category_id
WHERE ob.ofhead = '{$invoice['oh_id']}'
ORDER BY it.item_code ASC
";
$itemsRes = Database::search($itemsQuery);

$total = 0;
$html = "
<div class='text-start'>
    <h5 class='fw-bold mb-2'>Invoice #{$invoice['invoice_id']}</h5>
    <p class='mb-1'><strong>Date:</strong> {$invoice['inv_date']}</p>
    <p class='mb-1'><strong>Customer:</strong> {$invoice['cus_name']}</p>
    <p class='mb-1'><strong>Route:</strong> {$invoice['route_name']}</p>
    <p class='mb-1'><strong>Sales Rep:</strong> {$invoice['rep_name']}</p>
    <p class='mb-1'><strong>Term:</strong> " . strtoupper(str_replace('_',' ',$invoice['term'])) . "</p>
    <hr>
    <div class='table-responsive'>
        <table class='table table-sm table-bordered'>
            <thead class='table-light'>
                <tr>
                    <th>Item Code</th>
                    <th>Item Name</th>
                    <th>Sub Category</th>
                    <th class='text-end'>Qty</th>
                    <th class='text-end'>Price</th>
                    <th class='text-end'>Total</th>
                </tr>
            </thead>
            <tbody>";
while ($it = $itemsRes->fetch_assoc()) {
    $total += $it["total"];
    $html .= "
        <tr>
            <td>{$it['item_code']}</td>
            <td>{$it['product_name']}</td>
            <td>{$it['sub_category_name']}</td>
            <td class='text-end'>{$it['qty']}</td>
            <td class='text-end'>".number_format($it['price'],2)."</td>
            <td class='text-end'>".number_format($it['total'],2)."</td>
        </tr>";
}

$net = $total - floatval($invoice["discount"]);
$bal = floatval($invoice["balance"]);

$html .= "
        </tbody>
    </table>
    <hr>
    <div class='text-end'>
        <p><strong>Sub Total:</strong> Rs. ".number_format($total,2)."</p>
        <p><strong>Discount:</strong> Rs. ".number_format($invoice["discount"],2)."</p>
        <h5><strong>Net Total:</strong> Rs. ".number_format($net,2)."</h5>
        <p><strong>Balance:</strong> Rs. ".number_format($bal,2)."</p>
    </div>
</div>
";

echo $html;
?>
