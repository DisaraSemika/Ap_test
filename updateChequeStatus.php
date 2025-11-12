<?php
require "connection.php";

$id     = $_POST["id"] ?? "";
$status = $_POST["status"] ?? "";
$reason = $_POST["reason"] ?? "";

if (empty($id) || empty($status)) {
    echo "Invalid request.";
    exit;
}

if ($status == "2") {
    // Mark as Cleared
    $sql = "UPDATE cheque SET status='2', cleared_date=CURDATE() WHERE cheque_id='$id'";
    Database::iud($sql);
    echo "Cheque marked as Cleared successfully.";
} elseif ($status == "3") {
    // Mark as Returned
    $sql = "UPDATE cheque SET status='3', cleared_date=CURDATE() WHERE cheque_id='$id'";
    Database::iud($sql);

    if (!empty($reason)) {
        // Store return reason (optional note field)
        $sql2 = "UPDATE cheque SET notes='" . $reason . "' WHERE cheque_id='$id'";
        Database::iud($sql2);
    }

    echo "Cheque marked as Returned.";
} else {
    echo "Invalid status.";
}
?>
