<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (isset($_POST["of_id"]) && !empty($_POST["of_id"])) {
    $of_id = $_POST["of_id"];
    
    Database::setUpConnection();
    $of_id = mysqli_real_escape_string(Database::$connection, $of_id);
    
    // Get order header with joins
    $headerQuery = "SELECT oh.*, c.cus_name, c.address_line1, c.address_line2, c.cus_phone, 
                    r.route_name, CONCAT(sr.rep_fname, ' ', sr.rep_lname) as rep_name
                    FROM `orderform_head` oh
                    INNER JOIN `customer` c ON oh.cus_id = c.cus_id
                    INNER JOIN `route` r ON oh.route_id = r.route_id
                    INNER JOIN `sales_rep` sr ON oh.rep_id = sr.rep_id
                    WHERE oh.of_id = '" . $of_id . "' AND oh.is_invoice = '0'";
    
    $headerResult = Database::search($headerQuery);
    
    if ($headerResult && $headerResult->num_rows > 0) {
        $headerData = $headerResult->fetch_assoc();
        
        // Get order items
        $itemsQuery = "SELECT ob.*, i.item_code, i.product_name, sc.sub_category_name
                       FROM `orderform_body` ob
                       INNER JOIN `item` i ON ob.item_id = i.item_id
                       INNER JOIN `sub_category` sc ON i.sub_category_id = sc.sub_category_id
                       WHERE ob.ofhead = '" . $of_id . "'";
        
        $itemsResult = Database::search($itemsQuery);
        
        $items = [];
        if ($itemsResult && $itemsResult->num_rows > 0) {
            while ($itemData = $itemsResult->fetch_assoc()) {
                $items[] = $itemData;
            }
        }
        
        $response = [
            "header" => $headerData,
            "items" => $items
        ];
        
        echo json_encode($response);
    } else {
        echo json_encode(["error" => "Order not found with ID: " . $of_id]);
    }
} else {
    echo json_encode(["error" => "Order Form ID not provided"]);
}
?>