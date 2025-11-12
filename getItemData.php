<?php
require_once "connection.php";
header("Content-Type: application/json; charset=UTF-8");

if (empty($_POST["item_code"])) {
    echo json_encode(["error" => "Missing item code"]);
    exit;
}

$item_code = $_POST["item_code"];
$result = Database::search("SELECT * FROM item WHERE item_code='" . $item_code . "' LIMIT 1");

if ($result->num_rows === 0) {
    echo json_encode(["error" => "Item not found"]);
    exit;
}

$row = $result->fetch_assoc();
echo json_encode($row);
?>