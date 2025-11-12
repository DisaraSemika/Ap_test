<?php
require_once "connection.php";

$rep_id = $_POST["rep_id"];
$rep_mobile = $_POST["rep_mobile"];
$rep_status = $_POST["rep_status"];

// Validations
if (empty($rep_id)) {
    echo "Rep ID is required";
} else if (empty($rep_mobile)) {
    echo "Mobile number is required";
} else if (!preg_match("/^[0-9]{10,11}$/", $rep_mobile)) {
    echo "Mobile number must be 10 or 11 digits";
} else if (empty($rep_status)) {
    echo "Status is required";
} else if (!in_array($rep_status, ['1', '2'])) {
    echo "Invalid status value";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Sanitize input
    $rep_id = mysqli_real_escape_string(Database::$connection, $rep_id);
    $rep_mobile = mysqli_real_escape_string(Database::$connection, $rep_mobile);
    
    // Check if rep exists
    $checkRep = Database::search("SELECT * FROM `sales_rep` WHERE `rep_id`='" . $rep_id . "'");
    if ($checkRep->num_rows == 0) {
        echo "Sales rep not found";
    } else {
        
        // Check if mobile number already exists for another rep
        $checkMobile = Database::search("SELECT * FROM `sales_rep` WHERE `rep_mobile`='" . $rep_mobile . "' AND `rep_id`!='" . $rep_id . "'");
        if ($checkMobile->num_rows > 0) {
            echo "Mobile number already exists for another sales rep";
        } else {
            
            // Update sales rep
            Database::iud("UPDATE `sales_rep` SET 
                `rep_mobile`='" . $rep_mobile . "', 
                `status`='" . $rep_status . "' 
                WHERE `rep_id`='" . $rep_id . "'");
            
            echo "success";
        }
    }
}
?>