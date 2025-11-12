<?php
require_once "connection.php";

$rs = Database::search("SELECT MAX(category_id) AS max_id FROM `category`");
$data = $rs->fetch_assoc();

if ($data['max_id'] == null) {
    echo "1";
} else {
    echo $data['max_id'] + 1;
}
?>