<?php
require_once "connection.php";
header("Content-Type: application/json");

Database::setUpConnection();

try {
    if (!isset($_POST["supplier_id"]) || !isset($_POST["grn_date"]) || !isset($_POST["items"])) {
        throw new Exception("Missing required data");
    }

    $supplier_id = intval($_POST["supplier_id"]);
    $grn_date = $_POST["grn_date"];
    $remarks = $_POST["remarks"] ?? "";
    $items = json_decode($_POST["items"], true);

    if (empty($items)) {
        throw new Exception("No items found in GRN");
    }

    // ---- Start Transaction ----
    Database::$connection->begin_transaction();

    // Generate GRN No (YYYYMMDD + random 4)
    $grn_no = "GRN" . date("Ymd") . rand(1000, 9999);

    // Insert GRN Header
    $total_amount = 0;
    foreach ($items as $i) {
        $total_amount += ($i["unitPrice"] * $i["qty"]);
    }

    $insertGRN = "INSERT INTO grn (grn_no, supplier_id, grn_date, total_amount, status)
                  VALUES ('$grn_no', '$supplier_id', '$grn_date', '$total_amount', 1)";
    Database::iud($insertGRN);
    $grn_id = Database::$connection->insert_id;

    // ---- Insert GRN Body + Update Stocks ----
    foreach ($items as $i) {
        $itemCode = mysqli_real_escape_string(Database::$connection, $i["code"]);
        $unitPrice = floatval($i["unitPrice"]);
        $qty = floatval($i["qty"]);

        // Get item_id
        $qItem = Database::search("SELECT item_id FROM item WHERE item_code='$itemCode' LIMIT 1");
        if (!$qItem || $qItem->num_rows == 0) {
            throw new Exception("Item not found: $itemCode");
        }
        $itemRow = $qItem->fetch_assoc();
        $item_id = $itemRow["item_id"];

        // Insert into grn_body
        $insertBody = "INSERT INTO grn_body (grn_id, item_id, qty, unit_price)
                       VALUES ('$grn_id', '$item_id', '$qty', '$unitPrice')";
        Database::iud($insertBody);

        // Update item_stock
        $updateStock = "INSERT INTO item_stock (item_id, qty)
                        VALUES ('$item_id', '$qty')
                        ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)";
        Database::iud($updateStock);

        // Insert into stock_movement
        $insertMovement = "INSERT INTO stock_movement (item_id, ref_type, ref_id, qty_change)
                           VALUES ('$item_id', 'GRN', '$grn_id', '$qty')";
        Database::iud($insertMovement);
    }

    // ---- Commit Transaction ----
    Database::$connection->commit();

    echo json_encode([
        "success" => true,
        "message" => "GRN saved successfully",
        "grn_id" => $grn_id,
        "grn_no" => $grn_no
    ]);
} catch (Exception $e) {
    Database::$connection->rollback();
    echo json_encode(["error" => $e->getMessage()]);
}
?>
