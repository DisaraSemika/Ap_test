<?php
require_once "connection.php";

$cusid = $_POST["cusid"];
$cusname = $_POST["cusname"];
$addressline1 = $_POST["addressline1"];
$addressline2 = $_POST["addressline2"];
$cusphone = $_POST["cusphone"];
$route = $_POST["route"];

// Validations
if (empty($cusid)) {
    echo "Customer ID is required";
} else if (empty($cusname)) {
    echo "Customer name is required";
} else if (strlen($cusname) < 3) {
    echo "Customer name must be at least 3 characters long";
} else if (strlen($cusname) > 150) {
    echo "Customer name must not exceed 150 characters";
} else if (!preg_match("/^[a-zA-Z0-9\s\-_.&()]+$/", $cusname)) {
    echo "Customer name contains invalid characters";
} else if (empty($addressline1)) {
    echo "Address Line 1 is required";
} else if (strlen($addressline1) > 100) {
    echo "Address Line 1 must not exceed 100 characters";
} else if (!empty($addressline2) && strlen($addressline2) > 100) {
    echo "Address Line 2 must not exceed 100 characters";
} else if (empty($cusphone)) {
    echo "Phone number is required";
} else if (!preg_match("/^[0-9]{10,11}$/", $cusphone)) {
    echo "Phone number must be 10 or 11 digits";
} else if (empty($route)) {
    echo "Please select a route";
} else if (!is_numeric($route)) {
    echo "Invalid route selected";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Check if customer ID already exists
    $checkId = Database::search("SELECT * FROM `customer` WHERE `cus_id`='" . $cusid . "'");
    if ($checkId->num_rows > 0) {
        echo "Customer ID already exists";
    } else {
        
        // Check if customer name already exists
        $checkName = Database::search("SELECT * FROM `customer` WHERE `cus_name`='" . $cusname . "'");
        if ($checkName->num_rows > 0) {
            echo "Customer name already exists";
        } else {
            
            // Verify route exists and is active
            $checkRoute = Database::search("SELECT * FROM `route` WHERE `route_id`='" . $route . "' AND `status`='1'");
            if ($checkRoute->num_rows == 0) {
                echo "Selected route does not exist or is inactive";
            } else {
                
                // Sanitize inputs
                $cusid = mysqli_real_escape_string(Database::$connection, $cusid);
                $cusname = mysqli_real_escape_string(Database::$connection, $cusname);
                $addressline1 = mysqli_real_escape_string(Database::$connection, $addressline1);
                $addressline2 = mysqli_real_escape_string(Database::$connection, $addressline2);
                $cusphone = mysqli_real_escape_string(Database::$connection, $cusphone);
                
                // Insert customer with status = 1 (Active by default)
                Database::iud("INSERT INTO `customer` (`cus_id`, `cus_name`, `address_line1`, `address_line2`, `cus_phone`, `status`, `route`) 
                VALUES ('" . $cusid . "', '" . $cusname . "', '" . $addressline1 . "', '" . $addressline2 . "', '" . $cusphone . "', '1', '" . $route . "')");
                
                echo "success";
            }
        }
    }
}
?>