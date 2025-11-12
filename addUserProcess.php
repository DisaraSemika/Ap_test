<?php
require_once "connection.php";

$userid = $_POST["userid"];
$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$username = $_POST["username"];
$password = $_POST["password"];
$confirmpassword = $_POST["confirmpassword"];
$usertype = $_POST["usertype"];

// Validations
if (empty($userid)) {
    echo "User ID is required";
} else if (empty($firstname)) {
    echo "First name is required";
} else if (strlen($firstname) < 2) {
    echo "First name must be at least 2 characters long";
} else if (strlen($firstname) > 50) {
    echo "First name must not exceed 50 characters";
} else if (!preg_match("/^[a-zA-Z\s]+$/", $firstname)) {
    echo "First name can only contain letters and spaces";
} else if (empty($lastname)) {
    echo "Last name is required";
} else if (strlen($lastname) < 2) {
    echo "Last name must be at least 2 characters long";
} else if (strlen($lastname) > 50) {
    echo "Last name must not exceed 50 characters";
} else if (!preg_match("/^[a-zA-Z\s]+$/", $lastname)) {
    echo "Last name can only contain letters and spaces";
} else if (empty($username)) {
    echo "Username is required";
} else if (strlen($username) < 4) {
    echo "Username must be at least 4 characters long";
} else if (strlen($username) > 45) {
    echo "Username must not exceed 45 characters";
} else if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
    echo "Username can only contain letters, numbers, and underscores";
} else if (empty($password)) {
    echo "Password is required";
} else if (strlen($password) < 6) {
    echo "Password must be at least 6 characters long";
} else if (strlen($password) > 45) {
    echo "Password must not exceed 45 characters";
} else if (empty($confirmpassword)) {
    echo "Please confirm your password";
} else if ($password !== $confirmpassword) {
    echo "Passwords do not match";
} else if (empty($usertype)) {
    echo "Please select a user type";
} else if (!is_numeric($usertype) || !in_array($usertype, ['1', '2', '3'])) {
    echo "Invalid user type selected";
} else {
    
    // Setup connection
    Database::setUpConnection();
    
    // Check if user ID already exists
    $checkId = Database::search("SELECT * FROM `user` WHERE `user_id`='" . $userid . "'");
    if ($checkId->num_rows > 0) {
        echo "User ID already exists";
    } else {
        
        // Check if username already exists
        $checkUsername = Database::search("SELECT * FROM `user` WHERE `username`='" . $username . "'");
        if ($checkUsername->num_rows > 0) {
            echo "Username already exists";
        } else {
            
            // Sanitize inputs
            $userid = mysqli_real_escape_string(Database::$connection, $userid);
            $firstname = mysqli_real_escape_string(Database::$connection, $firstname);
            $lastname = mysqli_real_escape_string(Database::$connection, $lastname);
            $username = mysqli_real_escape_string(Database::$connection, $username);
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user with status = 1 (Active by default)
            Database::iud("INSERT INTO `user` (`user_id`, `first_name`, `last_name`, `username`, `password`, `user_type`, `status`) 
            VALUES ('" . $userid . "', '" . $firstname . "', '" . $lastname . "', '" . $username . "', '" . $hashedPassword . "', '" . $usertype . "', '1')");
            
            echo "success";
        }
    }
}
?>