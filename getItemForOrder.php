<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["item_code"]) && !empty($_POST["item_code"]) 
    && isset($_POST["terms"]) && !empty($_POST["terms"])
    && isset($_POST["vat_type"]) && !empty($_POST["vat_type"])) {
    
    $item_code = $_POST["item_code"];
    $terms = $_POST["terms"];
    $vat_type = $_POST["vat_type"];
    $item_type = isset($_POST["item_type"]) ? $_POST["item_type"] : null;
    
    Database::setUpConnection();
    $item_code = mysqli_real_escape_string(Database::$connection, $item_code);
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
    
    // Build query based on whether item_type is provided
    if ($item_type !== null && $item_type !== '') {
        // Validate item type
        if (!in_array($item_type, ['0', '1'])) {
            echo json_encode(["error" => "Invalid item type"]);
            exit;
        }
        $item_type = mysqli_real_escape_string(Database::$connection, $item_type);
        
        $query = "SELECT i.*, sc.sub_category_name, i." . $priceField . " as price 
                  FROM `item` i 
                  INNER JOIN `sub_category` sc ON i.sub_category_id = sc.sub_category_id 
                  WHERE i.`item_code`='" . $item_code . "' AND i.`item_type`='" . $item_type . "'";
    } else {
        $query = "SELECT i.*, sc.sub_category_name, i." . $priceField . " as price 
                  FROM `item` i 
                  INNER JOIN `sub_category` sc ON i.sub_category_id = sc.sub_category_id 
                  WHERE i.`item_code`='" . $item_code . "'";
    }
    
    $result = Database::search($query);
    
    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        if ($item_type !== null && $item_type !== '') {
            $itemTypeName = $item_type == '0' ? 'Publisher' : 'Import';
            echo json_encode(["error" => "No " . $itemTypeName . " item found with code: " . $item_code]);
        } else {
            echo json_encode(["error" => "No item found with code: " . $item_code]);
        }
    }
} else {
    echo json_encode(["error" => "Item code, terms, or VAT type not provided"]);
}
?>