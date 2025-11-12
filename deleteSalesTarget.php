<?php
require "connection.php";

$id = $_POST["id"] ?? "";

if (empty($id)) {
    echo "Invalid target ID.";
    exit;
}

Database::iud("DELETE FROM sales_target WHERE target_id='$id'");
echo "Target deleted successfully.";
?>
