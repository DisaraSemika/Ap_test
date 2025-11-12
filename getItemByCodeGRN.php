<?php
require_once "connection.php";
header("Content-Type: application/json");

if (!isset($_POST["item_code"]) || empty($_POST["item_code"])) {
    echo json_encode(["error" => "Item code not provided"]);
    exit;
}

$item_code = $_POST["item_code"];
Database::setUpConnection();

// Fetch item details including item_type
$q = "SELECT 
        item_id,
        item_code,
        product_name,
        cost_price,
        item_type
      FROM item 
      WHERE item_code = '" . $item_code . "' 
      LIMIT 1";

$r = Database::search($q);

if ($r && $r->num_rows > 0) {
    $item = $r->fetch_assoc();
    echo json_encode($item);
} else {
    echo json_encode(["error" => "Item not found"]);
}
?>
