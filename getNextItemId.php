<?php
require_once "connection.php";

header("Content-Type: text/plain; charset=UTF-8");

try {
    // Get the highest existing item_id
    $result = Database::search("SELECT item_id FROM item ORDER BY item_id DESC LIMIT 1");

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $nextId = intval($data["item_id"]) + 1;
    } else {
        $nextId = 1;
    }

    // Return formatted ID (e.g., 000001)
    echo str_pad($nextId, 6, "0", STR_PAD_LEFT);

} catch (Exception $e) {
    error_log("getNextItemId error: " . $e->getMessage());
    echo "000001";
}
?>
