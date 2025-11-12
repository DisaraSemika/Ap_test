<?php
require_once "connection.php";

$repid = $_POST["repid"];
$repfname = $_POST["repfname"];
$replname = $_POST["replname"];
$repmobile = $_POST["repmobile"];

// Validations
if (empty($repid)) {
    echo "Rep ID is required";
} else if (empty($repfname)) {
    echo "First name is required";
} else if (strlen($repfname) < 2) {
    echo "First name must be at least 2 characters long";
} else if (strlen($repfname) > 50) {
    echo "First name must not exceed 50 characters";
} else if (!preg_match("/^[a-zA-Z\s]+$/", $repfname)) {
    echo "First name can only contain letters and spaces";
} else if (empty($replname)) {
    echo "Last name is required";
} else if (strlen($replname) < 2) {
    echo "Last name must be at least 2 characters long";
} else if (strlen($replname) > 50) {
    echo "Last name must not exceed 50 characters";
} else if (!preg_match("/^[a-zA-Z\s]+$/", $replname)) {
    echo "Last name can only contain letters and spaces";
} else if (empty($repmobile)) {
    echo "Mobile number is required";
} else if (!preg_match("/^[0-9]{10,11}$/", $repmobile)) {
    echo "Mobile number must be 10 or 11 digits";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Check if rep ID already exists
    $checkId = Database::search("SELECT * FROM `sales_rep` WHERE `rep_id`='" . $repid . "'");
    if ($checkId->num_rows > 0) {
        echo "Rep ID already exists";
    } else {
        
        // Check if mobile number already exists
        $checkMobile = Database::search("SELECT * FROM `sales_rep` WHERE `rep_mobile`='" . $repmobile . "'");
        if ($checkMobile->num_rows > 0) {
            echo "Mobile number already exists";
        } else {
            
            // Sanitize inputs
            $repid = mysqli_real_escape_string(Database::$connection, $repid);
            $repfname = mysqli_real_escape_string(Database::$connection, $repfname);
            $replname = mysqli_real_escape_string(Database::$connection, $replname);
            $repmobile = mysqli_real_escape_string(Database::$connection, $repmobile);
            
            // Insert sales rep with status = 1 (Active by default)
            Database::iud("INSERT INTO `sales_rep` (`rep_id`, `rep_fname`, `rep_lname`, `rep_mobile`, `status`) 
            VALUES ('" . $repid . "', '" . $repfname . "', '" . $replname . "', '" . $repmobile . "', '1')");
            
            echo "success";
        }
    }
}
?>