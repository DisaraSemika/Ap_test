<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["item_ids"]) && isset($_POST["terms"]) && isset($_POST["vat_type"])) {
    $item_ids = json_decode($_POST["item_ids"], true);
    $terms = $_POST["terms"];
    $vat_type = $_POST["vat_type"];
    
    Database::setUpConnection();
    $terms = mysqli_real_escape_string(Database::$connection, $terms);
    $vat_type = mysqli_real_escape_string(Database::$connection, $vat_type);
    
    // Validate terms
    $validTerms = ['credit', 'cash'];
    if (!in_array($terms, $validTerms)) {
        echo json_encode(["error" => "Invalid terms"]);
        exit;
    }
    
    // Validate VAT type
    $validVatTypes = ['vat', 'non_vat'];
    if (!in_array($vat_type, $validVatTypes)) {
        echo json_encode(["error" => "Invalid VAT type"]);
        exit;
    }
    
    // Determine price field based on terms and VAT type
    if ($vat_type === "vat") {
        $priceField = ($terms === "credit") ? "vat_credit_price" : "vat_cash_price";
    } else {
        $priceField = ($terms === "credit") ? "credit_price" : "cash_price";
    }
    
    $priceData = [];
    
    foreach ($item_ids as $item_id) {
        $item_id = intval($item_id);
        $query = "SELECT `item_id`, `" . $priceField . "` as price FROM `item` WHERE `item_id`='" . $item_id . "'";
        $result = Database::search($query);
        
        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
            $priceData[$data['item_id']] = $data['price'];
        }
    }
    
    echo json_encode($priceData);
} else {
    echo json_encode(["error" => "Missing required parameters"]);
}
?>