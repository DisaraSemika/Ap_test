<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["customer_id"]) && !empty($_POST["customer_id"])) {
    $customer_id = $_POST["customer_id"];
    
    Database::setUpConnection();
    $customer_id = mysqli_real_escape_string(Database::$connection, $customer_id);
    
    $query = "SELECT * FROM `customer` WHERE `cus_id`='" . $customer_id . "' AND `status`='1'";
    $result = Database::search($query);
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "Customer not found"]);
    }
} else {
    echo json_encode(["error" => "Customer ID not provided"]);
}
?>