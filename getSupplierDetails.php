<?php
require_once "connection.php";
header("Content-Type: application/json");

if (!isset($_POST["supplier_id"]) || empty($_POST["supplier_id"])) {
    echo json_encode(["error" => "Supplier ID not provided"]);
    exit;
}

$supplier_id = intval($_POST["supplier_id"]);

Database::setUpConnection();
$q = "SELECT `supplier_name`, `contact_person`, `phone`, `address` 
      FROM `supplier` WHERE `supplier_id` = '".$supplier_id."' AND status='1' LIMIT 1";
$r = Database::search($q);

if ($r && $r->num_rows > 0) {
    $data = $r->fetch_assoc();
    echo json_encode($data);
} else {
    echo json_encode(["error" => "Supplier not found"]);
}
?>
