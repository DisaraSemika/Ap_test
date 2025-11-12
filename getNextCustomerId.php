<?php
require_once "connection.php";

$rs = Database::search("SELECT MAX(cus_id) AS max_id FROM `customer`");
$data = $rs->fetch_assoc();

if ($data['max_id'] == null) {
    echo "000001";
} else {
    $nextId = $data['max_id'] + 1;
    echo str_pad($nextId, 6, '0', STR_PAD_LEFT);
}
?>