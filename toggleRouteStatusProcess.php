<?php
require_once "connection.php";

$route_id = $_POST["route_id"];
$status = $_POST["status"];

// Validations
if (empty($route_id)) {
    echo "Route ID is required";
} else if (!isset($status) || $status === "") {
    echo "Status is required";
} else if (!in_array($status, ['1', '2'])) {
    echo "Invalid status value";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Sanitize input
    $route_id = mysqli_real_escape_string(Database::$connection, $route_id);
    
    // Check if route exists
    $checkRoute = Database::search("SELECT * FROM `route` WHERE `route_id`='" . $route_id . "'");
    if ($checkRoute->num_rows == 0) {
        echo "Route not found";
    } else {
        
        // Check if route is assigned to any active customers
        if ($status == 2) { // If trying to deactivate
            $checkCustomers = Database::search("SELECT * FROM `customer` WHERE `route`='" . $route_id . "' AND `status`='1'");
            if ($checkCustomers->num_rows > 0) {
                echo "Cannot deactivate route. It is assigned to " . $checkCustomers->num_rows . " active customer(s)";
            } else {
                // Update route status
                Database::iud("UPDATE `route` SET `status`='" . $status . "' WHERE `route_id`='" . $route_id . "'");
                echo "success";
            }
        } else {
            // Update route status (activating)
            Database::iud("UPDATE `route` SET `status`='" . $status . "' WHERE `route_id`='" . $route_id . "'");
            echo "success";
        }
    }
}
?>