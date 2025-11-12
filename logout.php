<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy the session completely
session_unset();
session_destroy();

// Return a JSON response
echo json_encode([
    "success" => true,
    "message" => "Logged out successfully"
]);
exit;
?>
