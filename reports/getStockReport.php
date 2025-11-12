<?php
require "connection.php";

$sql = "SELECT i.item_code, i.product_name, c.category_name, i.item_type,
               IFNULL(s.qty,0) AS qty
        FROM item i
        INNER JOIN category c ON i.category_id = c.category_id
        LEFT JOIN item_stock s ON i.item_id = s.item_id
        ORDER BY i.product_name ASC";

$res = Database::search($sql);
if ($res->num_rows == 0) {
    echo "<tr><td colspan='5' class='text-center text-muted'>No stock data</td></tr>";
    exit;
}

$totalQty = 0;
while ($row = $res->fetch_assoc()) {
    $totalQty += $row["qty"];
    $type = $row["item_type"] == 1 ? "<span class='badge bg-info'>Import</span>" : "<span class='badge bg-success'>Publisher</span>";
    echo "<tr>
            <td>{$row['item_code']}</td>
            <td>{$row['product_name']}</td>
            <td>{$row['category_name']}</td>
            <td>{$type}</td>
            <td class='text-end'>".number_format($row['qty'],2)."</td>
          </tr>";
}
echo "<tr class='table-info'><td colspan='4' class='text-end'><strong>Total Stock</strong></td>
      <td class='text-end'><strong>".number_format($totalQty,2)."</strong></td></tr>";
?>
