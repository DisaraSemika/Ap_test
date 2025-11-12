<?php
require "connection.php";

Database::setUpConnection();

$month = $_POST["month"] ?? "";
$rep   = $_POST["rep"] ?? "";

$monthStart = !empty($month) ? date("Y-m-01", strtotime($month)) : "";
$monthEnd   = !empty($month) ? date("Y-m-t", strtotime($month)) : "";

$where = "WHERE 1=1";

// Apply filters
if (!empty($rep)) {
    $rep = mysqli_real_escape_string(Database::$connection, $rep);
    $where .= " AND sr.rep_id = '$rep'";
}
if (!empty($month)) {
    $where .= " AND cp.payment_date BETWEEN '$monthStart' AND '$monthEnd'";
}

// --- Main Query ---
//  Includes:
//  ✅ Commission rate from settings (table commission_settings)
//  ✅ Cleared payment sum from customer_payment (joined via payment_allocation)
//  ✅ Sales targets (import/publisher)
//  ✅ Grouped by rep + month
$sql = "
    SELECT 
        sr.rep_id, 
        CONCAT(sr.rep_fname,' ',sr.rep_lname) AS rep_name,
        IFNULL(SUM(cp.total_amount),0) AS cleared_amount,
        cs.commission_rate,
        st.import_target, 
        st.publishers_target, 
        st.month
    FROM sales_rep sr
    LEFT JOIN orderform_head oh ON sr.rep_id = oh.rep_id
    LEFT JOIN invoice i ON oh.of_id = i.oh_id
    LEFT JOIN payment_allocation pa ON i.invoice_id = pa.invoice_id
    LEFT JOIN customer_payment cp ON pa.payment_id = cp.payment_id
    LEFT JOIN commission_settings cs ON cs.setting_id = 1
    LEFT JOIN sales_target st ON st.rep_id = sr.rep_id
    $where
    GROUP BY sr.rep_id, st.month, cs.commission_rate
";

$res = Database::search($sql);

if (!$res || $res->num_rows == 0) {
    echo "<tr><td colspan='7' class='text-center text-muted'>No commission data</td></tr>";
    exit;
}

while ($r = $res->fetch_assoc()) {
    $rate = floatval($r["commission_rate"]);
    $cleared = floatval($r["cleared_amount"]);
    $comm = ($cleared * $rate) / 100;

    echo "<tr>
            <td>{$r['rep_name']}</td>
            <td>" . (!empty($r["month"]) ? date("Y - F", strtotime($r["month"])) : "-") . "</td>
            <td class='text-end'>" . number_format($cleared, 2) . "</td>
            <td class='text-end'>" . number_format($rate, 2) . "</td>
            <td class='text-end text-success fw-semibold'>" . number_format($comm, 2) . "</td>
            <td class='text-end'>" . number_format($r['import_target'], 2) . "</td>
            <td class='text-end'>" . number_format($r['publishers_target'], 2) . "</td>
          </tr>";
}
?>