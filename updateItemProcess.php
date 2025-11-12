<?php
require_once "connection.php";

// === Read current VAT percentage ===
$vat_result = Database::search("SELECT vat_precentage FROM vat_settings ORDER BY vat_id DESC LIMIT 1");
$vat_row = $vat_result->fetch_assoc();
$VAT_PERCENT = isset($vat_row["vat_precentage"]) ? (float)$vat_row["vat_precentage"] : 0;

// === Read POST data ===
$item_code    = $_POST["item_code"] ?? "";
$cost_price   = $_POST["cost_price"] ?? "";
$cash_price   = $_POST["cash_price"] ?? "";
$credit_price = $_POST["credit_price"] ?? "";

// === Validations ===
if (empty($item_code)) {
    echo "Item code is required";
    exit;
} elseif (empty($cost_price)) {
    echo "Cost price is required";
    exit;
} elseif (!is_numeric($cost_price) || $cost_price <= 0) {
    echo "Invalid cost price";
    exit;
} elseif (empty($cash_price)) {
    echo "Cash price is required";
    exit;
} elseif (!is_numeric($cash_price) || $cash_price <= 0) {
    echo "Invalid cash price";
    exit;
} elseif ($cash_price < $cost_price) {
    echo "Cash price cannot be less than cost price";
    exit;
} elseif (empty($credit_price)) {
    echo "Credit price is required";
    exit;
} elseif (!is_numeric($credit_price) || $credit_price <= 0) {
    echo "Invalid credit price";
    exit;
} elseif ($credit_price < $cost_price) {
    echo "Credit price cannot be less than cost price";
    exit;
}

// === Check item exists ===
$item_check = Database::search("SELECT * FROM item WHERE item_code='" . $item_code . "'");
if ($item_check->num_rows === 0) {
    echo "Item not found";
    exit;
}

// === Sanitize inputs ===
$item_code = mysqli_real_escape_string(Database::$connection, $item_code);
$cost_price = (float)$cost_price;
$cash_price = (float)$cash_price;
$credit_price = (float)$credit_price;

// === Calculate VAT-exclusive prices (for display/logging or future use) ===
$vat_ex_cash   = $VAT_PERCENT > 0 ? round(($cash_price / (100 + $VAT_PERCENT)) * 100, 2) : $cash_price;
$vat_ex_credit = $VAT_PERCENT > 0 ? round(($credit_price / (100 + $VAT_PERCENT)) * 100, 2) : $credit_price;

// === Update record ===
Database::iud("
    UPDATE item SET
        cost_price = '{$cost_price}',
        cash_price = '{$cash_price}',
        credit_price = '{$credit_price}'
    WHERE item_code = '{$item_code}'
");

echo "success";
?>
