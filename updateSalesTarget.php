<?php
require "connection.php";

$id      = $_POST["id"] ?? "";
$importT = $_POST["importT"] ?? "";
$pubT    = $_POST["pubT"] ?? "";

if (empty($id) || $importT === "" || $pubT === "") {
    echo "Invalid data.";
    exit;
}

$sql = "UPDATE sales_target 
        SET import_target='$importT', publishers_target='$pubT' 
        WHERE target_id='$id'";

Database::iud($sql);
echo "Sales target updated successfully.";
?>
