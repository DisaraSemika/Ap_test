<?php
require_once "connection.php";
header("Content-Type: text/html; charset=UTF-8");

if (!isset($_POST["category_id"]) || !is_numeric($_POST["category_id"])) {
    echo "<option value=''>Select Sub Category</option>";
    exit;
}

$category_id = $_POST["category_id"];
$result = Database::search("SELECT * FROM sub_category WHERE category_id='" . $category_id . "' ORDER BY sub_category_name ASC");

if ($result->num_rows === 0) {
    echo "<option value=''>No Sub Categories Found</option>";
    exit;
}

while ($row = $result->fetch_assoc()) {
    echo "<option value='{$row['sub_category_id']}'>{$row['sub_category_name']}</option>";
}
?>
