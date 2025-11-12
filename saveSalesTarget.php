<?php
require "connection.php";

$month   = $_POST["month"] ?? "";
$rep     = $_POST["rep"] ?? "";
$importT = $_POST["importT"] ?? "";
$pubT    = $_POST["pubT"] ?? "";

if (empty($month) || empty($rep) || $importT === "" || $pubT === "") {
    echo "All fields are required.";
    exit;
}

$month_date = date("Y-m-01", strtotime($month)); // normalize to 1st day of month

// check if already exists
$check = Database::search("SELECT * FROM sales_target WHERE rep_id='$rep' AND month='$month_date'");
if ($check->num_rows > 0) {
    $sql = "UPDATE sales_target 
            SET import_target='$importT', publishers_target='$pubT'
            WHERE rep_id='$rep' AND month='$month_date'";
    Database::iud($sql);
    echo "Existing target updated successfully.";
} else {
    $sql = "INSERT INTO sales_target (rep_id, month, import_target, publishers_target)
            VALUES ('$rep', '$month_date', '$importT', '$pubT')";
    Database::iud($sql);
    echo "New sales target added successfully.";
}
?>
