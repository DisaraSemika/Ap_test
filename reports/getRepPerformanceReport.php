<?php
require "connection.php";

$from = $_POST["from"] ?? "";
$to   = $_POST["to"] ?? "";

$where = "";
if (!empty($from)) $where .= " AND i.inv_date >= '$from'";
if (!empty($to))   $where .= " AND i.inv_date <= '$to'";

$sql = "SELECT sr.rep_id, CONCAT(sr.rep_fname,' ',sr.rep_lname) AS rep_name,
               COUNT(DISTINCT i.invoice_id) AS total_invoices,
               SUM(i.total_amount) AS total_sales,
               SUM(i.paid_amount) AS total_paid
        FROM sales_rep sr
        LEFT JOIN orderform_head oh ON sr.rep_id = oh.rep_id
        LEFT JOIN invoice i ON oh.of_id = i.oh_id
        WHERE 1=1 $where
        GROUP BY sr.rep_id
        ORDER BY sr.rep_fname ASC";

$res = Database::search($sql);
if ($res->num_rows == 0) {
    echo "<tr><td colspan='5' class='text-center text-muted'>No performance data</td></tr>";
    exit;
}

while ($r = $res->fetch_assoc()) {
    $balance = $r["total_sales"] - $r["total_paid"];
    echo "<tr>
            <td>{$r['rep_name']}</td>
            <td class='text-center'>{$r['total_invoices']}</td>
            <td class='text-end'>".number_format($r['total_sales'],2)."</td>
            <td class='text-end text-success'>".number_format($r['total_paid'],2)."</td>
            <td class='text-end text-danger'>".number_format($balance,2)."</td>
          </tr>";
}
?>
