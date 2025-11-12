<?php
session_start();

require "connection.php";

$un = $_POST["username"];
$pw = $_POST["password"];

if (empty($un)) {
    echo "Please enter your username";
} else if (empty($pw)) {
    echo "Please enter your password";
} else {
    $rs = Database::search("SELECT * FROM `user` INNER JOIN `user_type` ON `user`.user_type = `user_type`.utype_id WHERE `username` ='" . $un . "' AND `password` ='" . $pw . "' AND `status` = '1'");
    $n = $rs->num_rows;

    if ($n == 1) {
        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;
        echo "success";
    } else {
        echo "Invalid details";
    }
}
