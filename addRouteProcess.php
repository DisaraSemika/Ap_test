<?php
require_once "connection.php";

$routeid = $_POST["routeid"];
$routename = $_POST["routename"];

// Validations
if (empty($routeid)) {
    echo "Route ID is required";
} else if (empty($routename)) {
    echo "Route name is required";
} else if (strlen($routename) < 2) {
    echo "Route name must be at least 2 characters long";
} else if (strlen($routename) > 45) {
    echo "Route name must not exceed 45 characters";
} else if (!preg_match("/^[a-zA-Z0-9\s\-_.&()]+$/", $routename)) {
    echo "Route name contains invalid characters";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Check if route ID already exists
    $checkId = Database::search("SELECT * FROM `route` WHERE `route_id`='" . $routeid . "'");
    if ($checkId->num_rows > 0) {
        echo "Route ID already exists";
    } else {
        
        // Check if route name already exists
        $checkName = Database::search("SELECT * FROM `route` WHERE `route_name`='" . $routename . "'");
        if ($checkName->num_rows > 0) {
            echo "Route name already exists";
        } else {
            
            // Sanitize inputs
            $routeid = mysqli_real_escape_string(Database::$connection, $routeid);
            $routename = mysqli_real_escape_string(Database::$connection, $routename);
            
            // Insert route with status = 1 (Active by default)
            Database::iud("INSERT INTO `route` (`route_id`, `route_name`, `status`) 
            VALUES ('" . $routeid . "', '" . $routename . "', '1')");
            
            echo "success";
        }
    }
}
?>