<?php
require "connection.php";

$from = $_POST["from"] ?? "";
$to   = $_POST["to"] ?? "";
$customer = trim($_POST["customer"] ?? "");

$where = "WHERE 1=1";
if (!empty($from)) $where .= " AND cp.payment_date >= '$from'";
if (!empty($to))   $where .= " AND cp.payment_date <= '$to'";
if (!empty($customer)) $where .= " AND c.cus_name LIKE '%$customer%'";

$sql = "SELECT cp.*, c.cus_name, pm.method_name
        FROM customer_payment cp
        INNER JOIN customer c ON cp.customer_id = c.cus_id
        INNER JOIN payment_method pm ON cp.payment_method_id = pm.method_id
        $where
        ORDER BY cp.payment_date ASC";

$res = Database::search($sql);
if ($res->num_rows == 0) {
    echo "<tr><td colspan='6' class='text-center text-muted'>No records found</td></tr>";
    exit;
}

$totalCash = $totalChq = $total = 0;
while ($row = $res->fetch_assoc()) {
    $totalCash += $row["cash_amount"];
    $totalChq  += $row["cheque_amount"];
    $total     += $row["total_amount"];
    echo "<tr>
            <td>{$row['payment_date']}</td>
            <td>{$row['cus_name']}</td>
            <td>{$row['method_name']}</td>
            <td class='text-end'>".number_format($row['cash_amount'],2)."</td>
            <td class='text-end'>".number_format($row['cheque_amount'],2)."</td>
            <td class='text-end'>".number_format($row['total_amount'],2)."</td>
          </tr>";
}
echo "<tr class='table-info'>
        <td colspan='3' class='text-end'><strong>Totals</strong></td>
        <td class='text-end'><strong>Rs. ".number_format($totalCash,2)."</strong></td>
        <td class='text-end'><strong>Rs. ".number_format($totalChq,2)."</strong></td>
        <td class='text-end'><strong>Rs. ".number_format($total,2)."</strong></td>
      </tr>";
?>
