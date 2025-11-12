<?php
require_once "connection.php";

$user_id = $_POST["user_id"];
$status = $_POST["status"];

// Validations
if (empty($user_id)) {
    echo "User ID is required";
} else if (!isset($status) || $status === "") {
    echo "Status is required";
} else if (!in_array($status, ['1', '2'])) {
    echo "Invalid status value";
} else {
    
    // Setup connection first
    Database::setUpConnection();
    
    // Sanitize input
    $user_id = mysqli_real_escape_string(Database::$connection, $user_id);
    
    // Check if user exists
    $checkUser = Database::search("SELECT * FROM `user` WHERE `user_id`='" . $user_id . "'");
    if ($checkUser->num_rows == 0) {
        echo "User not found";
    } else {
        
        // Update user status
        Database::iud("UPDATE `user` SET `status`='" . $status . "' WHERE `user_id`='" . $user_id . "'");
        
        echo "success";
    }
}
?>