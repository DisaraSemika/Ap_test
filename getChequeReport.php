<?php
require "connection.php";

$sort       = $_POST["sort"] ?? "new";
$customer   = $_POST["customer"] ?? "";
$cheque_no  = $_POST["cheque_no"] ?? "";

$where = [];
if (!empty($customer)) {
    $where[] = "cu.cus_name LIKE '%" . $customer . "%'";
}
if (!empty($cheque_no)) {
    $where[] = "c.cheque_no LIKE '%" . $cheque_no . "%'";
}
$whereSQL = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$order = $sort == "old" ? "ASC" : "DESC";

$sql = "
SELECT 
    c.cheque_no,
    c.bank_name,
    c.cheque_date,
    c.amount,
    c.status,
    c.cleared_date,
    cu.cus_name
FROM cheque c
JOIN payment_cheque pc ON c.cheque_id = pc.cheque_id
JOIN customer_payment cp ON pc.payment_id = cp.payment_id
JOIN customer cu ON cp.customer_id = cu.cus_id
$whereSQL
ORDER BY c.cheque_date $order
";

$res = Database::search($sql);

// --- Print Layout ---
echo "<html><head>
<title>Cheque Register</title>
<style>
body { font-family: Arial, sans-serif; font-size: 13px; margin: 30px; }
h2 { text-align: center; margin-bottom: 15px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { border: 1px solid #333; padding: 5px; text-align: left; }
th { background-color: #f0f0f0; }
tfoot td { font-weight: bold; }
</style>
</head><body>";

echo "<h2>Cheque Register</h2>";
echo "<table>
<thead>
<tr>
<th>Cheque No</th>
<th>Bank</th>
<th>Date</th>
<th>Customer</th>
<th>Amount (Rs.)</th>
<th>Status</th>
<th>Cleared / Returned</th>
</tr>
</thead>
<tbody>";

$total = 0;
while ($r = $res->fetch_assoc()) {
    $statusText = "Pending";
    if ($r["status"] == 2) $statusText = "Cleared";
    if ($r["status"] == 3) $statusText = "Returned";

    echo "<tr>
        <td>{$r['cheque_no']}</td>
        <td>{$r['bank_name']}</td>
        <td>{$r['cheque_date']}</td>
        <td>{$r['cus_name']}</td>
        <td class='text-end'>".number_format($r['amount'],2)."</td>
        <td>$statusText</td>
        <td>".($r["cleared_date"] ?? "-")."</td>
    </tr>";

    $total += $r["amount"];
}

echo "</tbody>
<tfoot>
<tr><td colspan='4' class='text-end'>Total:</td><td colspan='3'>Rs. ".number_format($total,2)."</td></tr>
</tfoot>
</table></body></html>";
?>
