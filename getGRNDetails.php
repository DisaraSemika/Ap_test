<?php
require_once "connection.php";
header("Content-Type: application/json");

if (!isset($_POST["grn_id"]) || empty($_POST["grn_id"])) {
    echo json_encode(["error" => "GRN ID not provided"]);
    exit;
}

$grn_id = intval($_POST["grn_id"]);
Database::setUpConnection();

// --- Get GRN Header Info ---
$headSQL = "SELECT g.grn_id, g.grn_date, s.supplier_name
            FROM grn g
            INNER JOIN supplier s ON g.supplier_id = s.supplier_id
            WHERE g.grn_id = $grn_id
            LIMIT 1";
$headRes = Database::search($headSQL);

if (!$headRes || $headRes->num_rows === 0) {
    echo json_encode(["error" => "GRN not found"]);
    exit;
}

$head = $headRes->fetch_assoc();

// --- Get GRN Item Details ---
$itemsSQL = "SELECT i.item_code, i.product_name, b.qty, b.unit_price
             FROM grn_body b
             INNER JOIN item i ON b.item_id = i.item_id
             WHERE b.grn_id = $grn_id";

$itemsRes = Database::search($itemsSQL);
$items = [];
if ($itemsRes && $itemsRes->num_rows > 0) {
    while ($row = $itemsRes->fetch_assoc()) {
        $items[] = [
            "item_code" => $row["item_code"],
            "product_name" => $row["product_name"],
            "qty" => (float)$row["qty"],
            "unit_price" => (float)$row["unit_price"]
        ];
    }
}

echo json_encode([
    "head" => $head,
    "items" => $items
]);
?>
