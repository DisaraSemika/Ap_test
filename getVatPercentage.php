<?php
require_once "connection.php";

header("Content-Type: text/plain; charset=UTF-8");

try {
    // Fetch the most recent VAT percentage
    $result = Database::search("SELECT vat_precentage FROM vat_settings ORDER BY vat_id DESC LIMIT 1");

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo floatval($data["vat_precentage"]);
    } else {
        // No VAT settings found, default to 0
        echo "0";
    }
} catch (Exception $e) {
    // Log or echo 0 for safety (to avoid breaking the JS)
    error_log("getVatPercentage error: " . $e->getMessage());
    echo "0";
}
?>
