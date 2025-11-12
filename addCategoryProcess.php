<?php
require_once "connection.php";

$categoryid = $_POST["categoryid"];
$categoryname = $_POST["categoryname"];

// Validations
if (empty($categoryid)) {
    echo "Category ID is required";
} else if (empty($categoryname)) {
    echo "Category name is required";
} else if (strlen($categoryname) < 2) {
    echo "Category name must be at least 2 characters long";
} else if (strlen($categoryname) > 100) {
    echo "Category name must not exceed 100 characters";
} else if (!preg_match("/^[a-zA-Z0-9\s\-_.&()]+$/", $categoryname)) {
    echo "Category name contains invalid characters";
} else {
    
    Database::setUpConnection();
    
    // Check if category ID already exists
    $checkId = Database::search("SELECT * FROM `category` WHERE `category_id`='" . $categoryid . "'");
    if ($checkId->num_rows > 0) {
        echo "Category ID already exists";
    } else {
        
        // Check if category name already exists
        $checkName = Database::search("SELECT * FROM `category` WHERE `category_name`='" . $categoryname . "'");
        if ($checkName->num_rows > 0) {
            echo "Category name already exists";
        } else {
            
            // Sanitize inputs
            $categoryid = mysqli_real_escape_string(Database::$connection, $categoryid);
            $categoryname = mysqli_real_escape_string(Database::$connection, $categoryname);
            
            // Insert category with status = 1 (Active by default)
            Database::iud("INSERT INTO `category` (`category_id`, `category_name`) 
            VALUES ('" . $categoryid . "', '" . $categoryname . "')");
            
            echo "success";
        }
    }
}
?>