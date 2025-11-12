<?php
require "connection.php";

$from = $_POST["from"] ?? "";
$to   = $_POST["to"] ?? "";

$where = "WHERE 1=1";
if (!empty($from)) $where .= " AND ir.return_date >= '$from'";
if (!empty($to))   $where .= " AND ir.return_date <= '$to'";

$sql = "SELECT ir.return_date, i.invoice_no, it.product_name, ri.returned_qty, ri.return_amount, ir.reason
        FROM invoice_return ir
        INNER JOIN invoice i ON ir.invoice_id = i.invoice_id
        INNER JOIN return_items ri ON ir.return_id = ri.return_id
        INNER JOIN item it ON ri.item_id = it.item_id
        $where
        ORDER BY ir.return_date ASC";

$res = Database::search($sql);
if ($res->num_rows == 0) {
    echo "<tr><td colspan='6' class='text-center text-muted'>No returns found</td></tr>";
    exit;
}

$total = 0;
while ($r = $res->fetch_assoc()) {
    $total += $r["return_amount"];
    echo "<tr>
            <td>{$r['return_date']}</td>
            <td>{$r['invoice_no']}</td>
            <td>{$r['product_name']}</td>
            <td class='text-end'>{$r['returned_qty']}</td>
            <td class='text-end'>".number_format($r['return_amount'],2)."</td>
            <td>{$r['reason']}</td>
          </tr>";
}
echo "<tr class='table-info'><td colspan='4' class='text-end'><strong>Total Returned Value</strong></td>
      <td class='text-end'><strong>Rs. ".number_format($total,2)."</strong></td><td></td></tr>";
?>
