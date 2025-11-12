<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["supplier_id"]) && !empty($_POST["supplier_id"])) {
    $supplier_id = $_POST["supplier_id"];
    
    Database::setUpConnection();
    $supplier_id = mysqli_real_escape_string(Database::$connection, $supplier_id);
    
    $query = "SELECT * FROM `supplier` WHERE `supplier_id`='" . $supplier_id . "'";
    $result = Database::search($query);
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        echo json_encode(["error" => "Supplier not found"]);
    }
} else {
    echo json_encode(["error" => "Supplier ID not provided"]);
}
?>