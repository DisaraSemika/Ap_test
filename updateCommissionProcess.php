<?php
require_once "connection.php";

if (ob_get_length()) ob_clean();
header('Content-Type: application/json');

if (!isset($_POST['rate']) || $_POST['rate'] === '') {
    echo json_encode(["success" => false, "error" => "Rate is required"]);
    exit;
}

$rate = floatval($_POST['rate']);
if ($rate < 0 || $rate > 100) {
    echo json_encode(["success" => false, "error" => "Rate must be between 0 and 100"]);
    exit;
}

Database::setUpConnection();

// Check existing row
$res = Database::search("SELECT * FROM commission_settings LIMIT 1");

if ($res->num_rows > 0) {
    Database::iud("UPDATE commission_settings 
                   SET commission_rate = '$rate', updated_at = NOW() 
                   WHERE id = 1");
} else {
    Database::iud("INSERT INTO commission_settings (id, commission_rate, updated_at)
                   VALUES (1, '$rate', NOW())");
}

echo json_encode([
    "success" => true,
    "message" => "Commission rate updated to " . number_format($rate, 2) . "%"
]);
?>
