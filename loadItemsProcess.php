<?php
require_once "connection.php";

// === Get current VAT percentage dynamically ===
$vat_result = Database::search("SELECT vat_precentage FROM vat_settings ORDER BY vat_id DESC LIMIT 1");
$vat_row = $vat_result->fetch_assoc();
$VAT_PERCENT = isset($vat_row["vat_precentage"]) ? (float)$vat_row["vat_precentage"] : 0;

// === Pagination settings ===
$items_per_page = isset($_POST["items_per_page"]) ? (int)$_POST["items_per_page"] : 20;
$page = isset($_POST["page"]) ? (int)$_POST["page"] : 1;
$offset = ($page - 1) * $items_per_page;

// === Filter handling ===
$filter = $_POST["filter"] ?? "All";
$where = "";

if ($filter === "0") {
    $where = "WHERE i.item_type = 0"; // Publisher
} elseif ($filter === "1") {
    $where = "WHERE i.item_type = 1"; // Import
}

// === Count total rows for pagination ===
$count_query = "
SELECT COUNT(*) AS total
FROM item i
{$where}
";
$count_result = Database::search($count_query);
$total_rows = $count_result->fetch_assoc()["total"] ?? 0;
$total_pages = ceil($total_rows / $items_per_page);

// === Main query with LIMIT for pagination ===
$query = "
SELECT i.*, c.category_name, s.sub_category_name
FROM item i
LEFT JOIN category c ON i.category_id = c.category_id
LEFT JOIN sub_category s ON i.sub_category_id = s.sub_category_id
{$where}
ORDER BY i.item_id DESC
LIMIT {$offset}, {$items_per_page}
";
$result = Database::search($query);

// === If no results ===
if ($result->num_rows === 0) {
    echo '<tr><td colspan="10" class="text-center text-muted py-3">No items found.</td></tr>';
    exit;
}

// === Display results ===
$index = $offset + 1;
while ($row = $result->fetch_assoc()) {
    $cost = (float)$row["cost_price"];
    $cash = (float)$row["cash_price"];
    $credit = (float)$row["credit_price"];

    // --- VAT-exclusive calculations ---
    $vat_cash = $VAT_PERCENT > 0 ? round(($cash / (100 + $VAT_PERCENT)) * 100, 2) : $cash;
    $vat_credit = $VAT_PERCENT > 0 ? round(($credit / (100 + $VAT_PERCENT)) * 100, 2) : $credit;

    echo "
    <tr>
        <td>{$index}</td>
        <td>{$row['item_code']}</td>
        <td>{$row['product_name']}</td>
        <td>{$row['category_name']}</td>
        <td class='text-end'>".number_format($cost, 2)."</td>
        <td class='text-end'>".number_format($cash, 2)."</td>
        <td class='text-end'>".number_format($credit, 2)."</td>
        <td class='text-end text-secondary'>".number_format($vat_cash, 2)."</td>
        <td class='text-end text-secondary'>".number_format($vat_credit, 2)."</td>
        <td class='text-center'>
            <button class='btn btn-sm btn-outline-primary' onclick=\"openUpdateModal('{$row['item_code']}')\">
                <i class='bi bi-pencil-square'></i>
            </button>
        </td>
    </tr>";
    $index++;
}

// === Pagination footer ===
echo "
<tr>
    <td colspan='10' class='text-center py-2'>
        <nav>
            <ul class='pagination justify-content-center m-0'>
";

// Previous button
$prev_disabled = ($page <= 1) ? "disabled" : "";
echo "
<li class='page-item {$prev_disabled}'>
    <button class='page-link' onclick='changePage(" . ($page - 1) . ")'>&laquo;</button>
</li>
";

// Page numbers
for ($i = 1; $i <= $total_pages; $i++) {
    $active = ($i === $page) ? "active" : "";
    echo "
    <li class='page-item {$active}'>
        <button class='page-link' onclick='changePage({$i})'>{$i}</button>
    </li>";
}

// Next button
$next_disabled = ($page >= $total_pages) ? "disabled" : "";
echo "
<li class='page-item {$next_disabled}'>
    <button class='page-link' onclick='changePage(" . ($page + 1) . ")'>&raquo;</button>
</li>
";

echo "
            </ul>
        </nav>
    </td>
</tr>
";
?>
