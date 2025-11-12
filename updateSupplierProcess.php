<?php
require_once "connection.php";

$supplier_id = $_POST["supplier_id"];
$supplier_name = $_POST["supplier_name"];
$contact_person = $_POST["contact_person"];
$supplier_phone = $_POST["supplier_phone"];
$supplier_address = $_POST["supplier_address"];
$supplier_status = $_POST["supplier_status"];

// Validations
if (empty($supplier_id)) {
    echo "Supplier ID is required";
} else if (empty($supplier_name)) {
    echo "Supplier name is required";
} else if (strlen($supplier_name) < 2) {
    echo "Supplier name must be at least 2 characters long";
} else if (strlen($supplier_name) > 150) {
    echo "Supplier name must not exceed 150 characters";
} else if (empty($supplier_phone)) {
    echo "Phone number is required";
} else if (!preg_match("/^[0-9]{10,15}$/", $supplier_phone)) {
    echo "Phone number must be 10-15 digits";
} else if (!empty($contact_person) && strlen($contact_person) > 100) {
    echo "Contact person name must not exceed 100 characters";
} else if (!empty($supplier_address) && strlen($supplier_address) > 500) {
    echo "Address must not exceed 500 characters";
} else if (!in_array($supplier_status, ['1', '2'])) {
    echo "Invalid status value";
} else {
    
    Database::setUpConnection();
    
    // Sanitize inputs
    $supplier_id = mysqli_real_escape_string(Database::$connection, $supplier_id);
    $supplier_name = mysqli_real_escape_string(Database::$connection, $supplier_name);
    $contact_person = mysqli_real_escape_string(Database::$connection, $contact_person);
    $supplier_phone = mysqli_real_escape_string(Database::$connection, $supplier_phone);
    $supplier_address = mysqli_real_escape_string(Database::$connection, $supplier_address);
    
    // Check if supplier exists
    $checkSupplier = Database::search("SELECT * FROM `supplier` WHERE `supplier_id`='" . $supplier_id . "'");
    if ($checkSupplier->num_rows == 0) {
        echo "Supplier not found";
    } else {
        
        // Check if supplier name already exists for another supplier
        $checkName = Database::search("SELECT * FROM `supplier` WHERE `supplier_name`='" . $supplier_name . "' AND `supplier_id`!='" . $supplier_id . "'");
        if ($checkName->num_rows > 0) {
            echo "Supplier name already exists";
        } else {
            
            // Update supplier
            Database::iud("UPDATE `supplier` SET 
                `supplier_name`='" . $supplier_name . "', 
                `contact_person`='" . $contact_person . "', 
                `phone`='" . $supplier_phone . "', 
                `address`='" . $supplier_address . "',
                `status`='" . $supplier_status . "'
                WHERE `supplier_id`='" . $supplier_id . "'");
            
            echo "success";
        }
    }
}
?>