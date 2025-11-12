<?php
require_once "connection.php";

$cus_id = $_POST["cus_id"];
$address_line1 = $_POST["address_line1"];
$address_line2 = $_POST["address_line2"];
$cus_phone = $_POST["cus_phone"];
$route = $_POST["route"];
$cus_status = $_POST["cus_status"];

// Validations
if (empty($cus_id)) {
    echo "Customer ID is required";
} else if (empty($address_line1)) {
    echo "Address Line 1 is required";
} else if (strlen($address_line1) > 100) {
    echo "Address Line 1 must not exceed 100 characters";
} else if (!empty($address_line2) && strlen($address_line2) > 100) {
    echo "Address Line 2 must not exceed 100 characters";
} else if (empty($cus_phone)) {
    echo "Phone number is required";
} else if (!preg_match("/^[0-9]{10,11}$/", $cus_phone)) {
    echo "Phone number must be 10 or 11 digits";
} else if (empty($route)) {
    echo "Please select a route";
} else if (!is_numeric($route)) {
    echo "Invalid route selected";
} else if (empty($cus_status)) {
    echo "Status is required";
} else if (!in_array($cus_status, ['1', '2'])) {
    echo "Invalid status value";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Sanitize inputs
    $cus_id = mysqli_real_escape_string(Database::$connection, $cus_id);
    $address_line1 = mysqli_real_escape_string(Database::$connection, $address_line1);
    $address_line2 = mysqli_real_escape_string(Database::$connection, $address_line2);
    $cus_phone = mysqli_real_escape_string(Database::$connection, $cus_phone);
    
    // Check if customer exists
    $checkCustomer = Database::search("SELECT * FROM `customer` WHERE `cus_id`='" . $cus_id . "'");
    if ($checkCustomer->num_rows == 0) {
        echo "Customer not found";
    } else {
        
        // Verify route exists and is active
        $checkRoute = Database::search("SELECT * FROM `route` WHERE `route_id`='" . $route . "' AND `status`='1'");
        if ($checkRoute->num_rows == 0) {
            echo "Selected route does not exist or is inactive";
        } else {
            
            // Update customer
            Database::iud("UPDATE `customer` SET 
                `address_line1`='" . $address_line1 . "', 
                `address_line2`='" . $address_line2 . "', 
                `cus_phone`='" . $cus_phone . "', 
                `route`='" . $route . "', 
                `status`='" . $cus_status . "' 
                WHERE `cus_id`='" . $cus_id . "'");
            
            echo "success";
        }
    }
}
?>