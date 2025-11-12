<?php
require "connection.php";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=report.xls");

$type = $_POST["type"] ?? "";

switch ($type) {
  case "sales":
    $sql = "SELECT i.invoice_no AS 'Invoice No', i.inv_date AS 'Date', c.cus_name AS 'Customer',
                   CONCAT(sr.rep_fname,' ',sr.rep_lname) AS 'Sales Rep', r.route_name AS 'Route', i.total_amount AS 'Total'
            FROM invoice i
            INNER JOIN orderform_head oh ON i.oh_id=oh.of_id
            INNER JOIN customer c ON oh.cus_id=c.cus_id
            INNER JOIN sales_rep sr ON oh.rep_id=sr.rep_id
            INNER JOIN route r ON oh.route_id=r.route_id";
    break;

  case "payment":
    $sql = "SELECT cp.payment_date AS 'Date', c.cus_name AS 'Customer',
                   pm.method_name AS 'Method', cp.cash_amount AS 'Cash', cp.cheque_amount AS 'Cheque', cp.total_amount AS 'Total'
            FROM customer_payment cp
            INNER JOIN customer c ON cp.customer_id=c.cus_id
            INNER JOIN payment_method pm ON cp.payment_method_id=pm.method_id";
    break;

  case "commission":
    $sql = "SELECT CONCAT(sr.rep_fname,' ',sr.rep_lname) AS 'Sales Rep',
                   st.month AS 'Month', cs.commission_rate AS 'Rate', 
                   SUM(cp.total_amount) AS 'Cleared Amount'
            FROM sales_rep sr
            LEFT JOIN orderform_head oh ON sr.rep_id=oh.rep_id
            LEFT JOIN invoice i ON oh.of_id=i.oh_id
            LEFT JOIN payment_allocation pa ON i.invoice_id=pa.invoice_id
            LEFT JOIN customer_payment cp ON pa.payment_id=cp.payment_id
            LEFT JOIN commission_settings cs ON cs.setting_id=1
            LEFT JOIN sales_target st ON st.rep_id=sr.rep_id
            GROUP BY sr.rep_id, st.month";
    break;

  case "stock":
    $sql = "SELECT i.item_code AS 'Code', i.product_name AS 'Name', c.category_name AS 'Category',
                   IF(i.item_type=1,'Import','Publisher') AS 'Type', s.qty AS 'Qty'
            FROM item i
            INNER JOIN category c ON i.category_id=c.category_id
            LEFT JOIN item_stock s ON i.item_id=s.item_id";
    break;

  case "return":
    $sql = "SELECT ir.return_date AS 'Date', i.invoice_no AS 'Invoice', it.product_name AS 'Item',
                   ri.returned_qty AS 'Qty', ri.return_amount AS 'Amount', ir.reason AS 'Reason'
            FROM invoice_return ir
            INNER JOIN invoice i ON ir.invoice_id=i.invoice_id
            INNER JOIN return_items ri ON ir.return_id=ri.return_id
            INNER JOIN item it ON ri.item_id=it.item_id";
    break;

  case "rep":
    $sql = "SELECT CONCAT(sr.rep_fname,' ',sr.rep_lname) AS 'Sales Rep',
                   COUNT(DISTINCT i.invoice_id) AS 'Invoices', SUM(i.total_amount) AS 'Sales',
                   SUM(i.paid_amount) AS 'Payments', (SUM(i.total_amount)-SUM(i.paid_amount)) AS 'Balance'
            FROM sales_rep sr
            LEFT JOIN orderform_head oh ON sr.rep_id=oh.rep_id
            LEFT JOIN invoice i ON oh.of_id=i.oh_id
            GROUP BY sr.rep_id";
    break;

  default:
    die("Invalid report type");
}

$res = Database::search($sql);
if ($res->num_rows > 0) {
  $fields = array_keys($res->fetch_assoc());
  echo "<table border='1'><tr>";
  foreach ($fields as $f) echo "<th>".htmlspecialchars($f)."</th>";
  echo "</tr>";
  $res->data_seek(0);
  while ($r = $res->fetch_assoc()) {
    echo "<tr>";
    foreach ($r as $v) echo "<td>".htmlspecialchars($v)."</td>";
    echo "</tr>";
  }
  echo "</table>";
} else {
  echo "No data available.";
}
?>
