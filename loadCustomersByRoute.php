<?php
require_once "connection.php";

$route_id = $_POST["route_id"];

Database::setUpConnection();
$route_id = mysqli_real_escape_string(Database::$connection, $route_id);

$rs = Database::search("SELECT * FROM `customer` WHERE `route`='" . $route_id . "' AND `status`='1' ORDER BY `cus_name` ASC");
$num = $rs->num_rows;

echo '<option value="">Select Customer</option>';

for ($x = 0; $x < $num; $x++) {
    $data = $rs->fetch_assoc();
    echo '<option value="' . $data['cus_id'] . '">' . $data['cus_name'] . '</option>';
}
?>