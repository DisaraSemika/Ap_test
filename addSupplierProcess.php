<?php
require_once "connection.php";

$supplier_id = $_POST["supplier_id"];
$supplier_name = $_POST["supplier_name"];
$contact_person = $_POST["contact_person"];
$supplier_phone = $_POST["supplier_phone"];
$supplier_address = $_POST["supplier_address"];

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
} else {
    
    Database::setUpConnection();
    
    // Check if supplier ID already exists
    $checkId = Database::search("SELECT * FROM `supplier` WHERE `supplier_id`='" . $supplier_id . "'");
    if ($checkId->num_rows > 0) {
        echo "Supplier ID already exists";
    } else {
        
        // Check if supplier name already exists
        $supplier_name_check = mysqli_real_escape_string(Database::$connection, $supplier_name);
        $checkName = Database::search("SELECT * FROM `supplier` WHERE `supplier_name`='" . $supplier_name_check . "'");
        if ($checkName->num_rows > 0) {
            echo "Supplier name already exists";
        } else {
            
            // Sanitize inputs
            $supplier_id = mysqli_real_escape_string(Database::$connection, $supplier_id);
            $supplier_name = mysqli_real_escape_string(Database::$connection, $supplier_name);
            $contact_person = mysqli_real_escape_string(Database::$connection, $contact_person);
            $supplier_phone = mysqli_real_escape_string(Database::$connection, $supplier_phone);
            $supplier_address = mysqli_real_escape_string(Database::$connection, $supplier_address);
            
            // Insert supplier with status = 1 (Active by default)
            Database::iud("INSERT INTO `supplier` 
                          (`supplier_id`, `supplier_name`, `contact_person`, `phone`, `address`, `status`) 
                          VALUES ('" . $supplier_id . "', '" . $supplier_name . "', '" . $contact_person . "', '" . $supplier_phone . "', '" . $supplier_address . "', '1')");
            
            echo "success";
        }
    }
}
?>