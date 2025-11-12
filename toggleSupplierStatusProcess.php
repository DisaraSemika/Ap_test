<?php
require_once "connection.php";

$supplier_id = $_POST["supplier_id"];
$status = $_POST["status"];

// Validations
if (empty($supplier_id)) {
    echo "Supplier ID is required";
} else if (!isset($status) || $status === "") {
    echo "Status is required";
} else if (!in_array($status, ['1', '2'])) {
    echo "Invalid status value";
} else {
    
    Database::setUpConnection();
    
    // Sanitize input
    $supplier_id = mysqli_real_escape_string(Database::$connection, $supplier_id);
    
    // Check if supplier exists
    $checkSupplier = Database::search("SELECT * FROM `supplier` WHERE `supplier_id`='" . $supplier_id . "'");
    if ($checkSupplier->num_rows == 0) {
        echo "Supplier not found";
    } else {
        
        // Check if supplier is being deactivated and has pending GRNs
        if ($status == 2) {
            $checkGRNs = Database::search("SELECT * FROM `grn` WHERE `supplier_id`='" . $supplier_id . "' AND `status`='1'");
            if ($checkGRNs->num_rows > 0) {
                echo "Cannot deactivate supplier. It has " . $checkGRNs->num_rows . " active GRN(s).";
            } else {
                // Update supplier status
                Database::iud("UPDATE `supplier` SET `status`='" . $status . "' WHERE `supplier_id`='" . $supplier_id . "'");
                echo "success";
            }
        } else {
            // Activating - no restrictions
            Database::iud("UPDATE `supplier` SET `status`='" . $status . "' WHERE `supplier_id`='" . $supplier_id . "'");
            echo "success";
        }
    }
}
?>