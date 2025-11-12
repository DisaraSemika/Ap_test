<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["cus_id"]) && !empty($_POST["cus_id"])) {
    $cus_id = $_POST["cus_id"];
    
    // Setup connection
    Database::setUpConnection();
    
    // Sanitize
    $cus_id = mysqli_real_escape_string(Database::$connection, $cus_id);
    
    $query = "SELECT * FROM `customer` WHERE `cus_id`='" . $cus_id . "'";
    $result = Database::search($query);
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data, JSON_NUMERIC_CHECK);
    } else {
        echo json_encode(["error" => "Customer not found for ID: " . $cus_id]);
    }
} else {
    echo json_encode(["error" => "Customer ID not provided"]);
}
?>