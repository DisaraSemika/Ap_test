<?php
require_once "connection.php";

$rs = Database::search("SELECT * FROM `category` ORDER BY `category_name` ASC");
$num = $rs->num_rows;

echo '<option value="">Select Category</option>';

for ($x = 0; $x < $num; $x++) {
    $data = $rs->fetch_assoc();
    echo '<option value="' . $data['category_id'] . '">' . $data['category_name'] . '</option>';
}
?>