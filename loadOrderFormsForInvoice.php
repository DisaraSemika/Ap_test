<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

$page = isset($_POST["page"]) ? intval($_POST["page"]) : 1;
$per_page = isset($_POST["per_page"]) ? intval($_POST["per_page"]) : 20;
$sort_order = isset($_POST["sort_order"]) ? $_POST["sort_order"] : 'DESC';
$search_term = isset($_POST["search_term"]) ? $_POST["search_term"] : '';

Database::setUpConnection();

$offset = ($page - 1) * $per_page;

// Build WHERE clause
$whereClause = "WHERE oh.is_invoice = 0";

if (!empty($search_term)) {
    $search_term = mysqli_real_escape_string(Database::$connection, $search_term);
    $whereClause .= " AND (oh.of_id LIKE '%" . $search_term . "%' OR c.cus_name LIKE '%" . $search_term . "%')";
}

// Validate sort order
$sort_order = ($sort_order === 'ASC') ? 'ASC' : 'DESC';

// Get total count
$countQuery = "SELECT COUNT(*) as total 
               FROM `orderform_head` oh
               INNER JOIN `customer` c ON oh.cus_id = c.cus_id
               " . $whereClause;
$countResult = Database::search($countQuery);
$countData = $countResult->fetch_assoc();
$total = $countData['total'];
$total_pages = ceil($total / $per_page);

// Get order forms
$query = "SELECT oh.of_id, oh.date, oh.delivery_onum, oh.discount,
                 c.cus_name, r.route_name,
                 (SELECT SUM(ob.price * ob.qty) FROM `orderform_body` ob WHERE ob.ofhead = oh.of_id) as total_amount,
                 (SELECT COUNT(*) FROM `orderform_body` ob WHERE ob.ofhead = oh.of_id) as item_count
          FROM `orderform_head` oh
          INNER JOIN `customer` c ON oh.cus_id = c.cus_id
          INNER JOIN `route` r ON oh.route_id = r.route_id
          " . $whereClause . "
          ORDER BY oh.date " . $sort_order . ", oh.of_id " . $sort_order . "
          LIMIT " . $per_page . " OFFSET " . $offset;

$result = Database::search($query);

$orders = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

echo json_encode([
    "orders" => $orders,
    "total_pages" => $total_pages,
    "current_page" => $page
]);
?>