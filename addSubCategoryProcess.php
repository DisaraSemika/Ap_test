<?php
require_once "connection.php";

$subcategoryid = $_POST["subcategoryid"];
$subcategoryname = $_POST["subcategoryname"];
$category = $_POST["category"];

// Validations
if (empty($subcategoryid)) {
    echo "Sub category ID is required";
} else if (empty($subcategoryname)) {
    echo "Sub category name is required";
} else if (strlen($subcategoryname) < 2) {
    echo "Sub category name must be at least 2 characters long";
} else if (strlen($subcategoryname) > 100) {
    echo "Sub category name must not exceed 100 characters";
} else if (!preg_match("/^[a-zA-Z0-9\s\-_.&()]+$/", $subcategoryname)) {
    echo "Sub category name contains invalid characters";
} else if (empty($category)) {
    echo "Please select a category";
} else if (!is_numeric($category)) {
    echo "Invalid category selected";
} else {
    
    Database::setUpConnection();
    
    // Check if sub category ID already exists
    $checkId = Database::search("SELECT * FROM `sub_category` WHERE `sub_category_id`='" . $subcategoryid . "'");
    if ($checkId->num_rows > 0) {
        echo "Sub category ID already exists";
    } else {
        
        // Check if sub category name already exists in the same category
        $checkName = Database::search("SELECT * FROM `sub_category` WHERE `sub_category_name`='" . $subcategoryname . "' AND `category_id`='" . $category . "'");
        if ($checkName->num_rows > 0) {
            echo "Sub category name already exists in this category";
        } else {
            
            // Verify category exists
            $checkCategory = Database::search("SELECT * FROM `category` WHERE `category_id`='" . $category . "'");
            if ($checkCategory->num_rows == 0) {
                echo "Selected category does not exist";
            } else {
                
                // Sanitize inputs
                $subcategoryid = mysqli_real_escape_string(Database::$connection, $subcategoryid);
                $subcategoryname = mysqli_real_escape_string(Database::$connection, $subcategoryname);
                $category = mysqli_real_escape_string(Database::$connection, $category);
                
                // Insert sub category
                Database::iud("INSERT INTO `sub_category` (`sub_category_id`, `sub_category_name`, `category_id`) 
                VALUES ('" . $subcategoryid . "', '" . $subcategoryname . "', '" . $category . "')");
                
                echo "success";
            }
        }
    }
}
?>