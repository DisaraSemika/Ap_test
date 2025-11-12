<?php
require "connection.php";

$from      = $_POST["from"] ?? "";
$to        = $_POST["to"] ?? "";
$status    = $_POST["status"] ?? "";
$bank      = $_POST["bank"] ?? "";
$cheque_no = $_POST["cheque_no"] ?? "";
$customer  = $_POST["customer"] ?? "";

// --- Build dynamic WHERE clause ---
$where = [];
if (!empty($from) && !empty($to)) {
    $where[] = "c.cheque_date BETWEEN '$from' AND '$to'";
}
if (!empty($status)) {
    $where[] = "c.status = '$status'";
}
if (!empty($bank)) {
    $where[] = "c.bank_name LIKE '%" . $bank . "%'";
}
if (!empty($cheque_no)) {
    $where[] = "c.cheque_no LIKE '%" . $cheque_no . "%'";
}
if (!empty($customer)) {
    $where[] = "cu.cus_name LIKE '%" . $customer . "%'";
}

$whereSQL = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

// --- Main Query ---
$sql = "
SELECT 
    c.cheque_id,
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
ORDER BY c.cheque_date DESC
LIMIT 100
";

$res = Database::search($sql);

if ($res->num_rows == 0) {
    echo "<tr><td colspan='8' class='text-center text-muted'>No cheques found</td></tr>";
    exit;
}

while ($row = $res->fetch_assoc()) {
    $statusText = "Pending";
    $statusClass = "badge bg-warning text-dark";
    if ($row["status"] == 2) {
        $statusText = "Cleared";
        $statusClass = "badge bg-success";
    } elseif ($row["status"] == 3) {
        $statusText = "Returned";
        $statusClass = "badge bg-danger";
    }

    echo "<tr>
        <td>{$row['cheque_no']}</td>
        <td>{$row['bank_name']}</td>
        <td>{$row['cheque_date']}</td>
        <td>{$row['cus_name']}</td>
        <td class='text-end'>".number_format($row['amount'],2)."</td>
        <td><span class='$statusClass'>$statusText</span></td>
        <td>".($row['cleared_date'] ?? '-')."</td>
        <td>
            <button class='btn btn-sm btn-outline-primary' onclick='openStatusModal({$row['cheque_id']})'>
                Update
            </button>
        </td>
    </tr>";
}
?>
