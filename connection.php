<?php
class Database {
    public static $connection;

    public static function setUpConnection() {
        if (!isset(Database::$connection)) {
            Database::$connection = new mysqli("localhost", "root", "123456", "anandaprinters", "3306");
            //Database::$connection = new mysqli("162.215.208.184", "anandapr_sysuser", "2DQnXgNxg6zN4TgH", "anandapr_system", "3306");
        }
    }

    public static function iud($q) {
        Database::setUpConnection();
        Database::$connection->query($q);
    }

    public static function search($q) {
        Database::setUpConnection();
        $resultset = Database::$connection->query($q);
        return $resultset;
    }
}
?>