<?php
require "connection.php";

$from = $_POST["from"] ?? "";
$to   = $_POST["to"] ?? "";
$rep  = $_POST["rep"] ?? "";

$where = "WHERE 1=1";
if (!empty($from)) $where .= " AND i.inv_date >= '$from'";
if (!empty($to))   $where .= " AND i.inv_date <= '$to'";
if (!empty($rep))  $where .= " AND sr.rep_id = '$rep'";

$sql = "SELECT i.invoice_id, i.invoice_no, i.inv_date, i.total_amount,
               c.cus_name, r.route_name, CONCAT(sr.rep_fname,' ',sr.rep_lname) AS rep_name
        FROM invoice i
        INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
        INNER JOIN customer c ON oh.cus_id = c.cus_id
        INNER JOIN route r ON oh.route_id = r.route_id
        INNER JOIN sales_rep sr ON oh.rep_id = sr.rep_id
        $where
        ORDER BY i.inv_date ASC";

$res = Database::search($sql);
if ($res->num_rows == 0) {
    echo "<tr><td colspan='6' class='text-center text-muted'>No records found</td></tr>";
    exit;
}

$total = 0;
while ($row = $res->fetch_assoc()) {
    $total += $row["total_amount"];
    echo "<tr>
            <td>{$row['invoice_no']}</td>
            <td>{$row['inv_date']}</td>
            <td>{$row['cus_name']}</td>
            <td>{$row['rep_name']}</td>
            <td>{$row['route_name']}</td>
            <td class='text-end'>".number_format($row['total_amount'],2)."</td>
          </tr>";
}
echo "<tr class='table-info'><td colspan='5' class='text-end'><strong>Total Sales</strong></td>
      <td class='text-end'><strong>Rs. ".number_format($total,2)."</strong></td></tr>";
?>
