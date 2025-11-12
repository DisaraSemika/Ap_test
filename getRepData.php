<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["rep_id"]) && !empty($_POST["rep_id"])) {
    $rep_id = $_POST["rep_id"];
    
    // Setup connection
    Database::setUpConnection();
    
    // Sanitize
    $rep_id = mysqli_real_escape_string(Database::$connection, $rep_id);
    
    $query = "SELECT * FROM `sales_rep` WHERE `rep_id`='" . $rep_id . "'";
    $result = Database::search($query);
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data, JSON_NUMERIC_CHECK);
    } else {
        echo json_encode(["error" => "Sales rep not found for ID: " . $rep_id]);
    }
} else {
    echo json_encode(["error" => "Rep ID not provided"]);
}
?>