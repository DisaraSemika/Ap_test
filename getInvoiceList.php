<?php
require "connection.php";

Database::setUpConnection();

$from = $_POST["from"] ?? "";
$to = $_POST["to"] ?? "";
$rep = $_POST["rep"] ?? "";
$route = $_POST["route"] ?? "";
$search = $_POST["search"] ?? "";
$page = intval($_POST["page"] ?? 1);
$limit = 20;
$offset = ($page - 1) * $limit;

$where = "WHERE 1=1";

// Apply filters
if (!empty($from)) $where .= " AND i.inv_date >= '$from'";
if (!empty($to)) $where .= " AND i.inv_date <= '$to'";
if (!empty($rep)) $where .= " AND sr.rep_id = '$rep'";
if (!empty($route)) $where .= " AND r.route_id = '$route'";
if (!empty($search)) {
    $s = mysqli_real_escape_string(Database::$connection, $search);
    $where .= " AND (i.invoice_id LIKE '%$s%' OR c.cus_name LIKE '%$s%')";
}

// Count total for pagination
$countQuery = "
    SELECT COUNT(*) as total
    FROM invoice i
    INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
    INNER JOIN customer c ON oh.cus_id = c.cus_id
    LEFT JOIN sales_rep sr ON oh.rep_id = sr.rep_id
    LEFT JOIN route r ON oh.route_id = r.route_id
    $where
";
$countResult = Database::search($countQuery);
$totalRows = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Main data query
$sql = "
    SELECT i.*, c.cus_name, sr.rep_fname, sr.rep_lname, r.route_name
    FROM invoice i
    INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
    INNER JOIN customer c ON oh.cus_id = c.cus_id
    LEFT JOIN sales_rep sr ON oh.rep_id = sr.rep_id
    LEFT JOIN route r ON oh.route_id = r.route_id
    $where
    ORDER BY i.inv_date DESC
    LIMIT $limit OFFSET $offset
";
$res = Database::search($sql);

if ($res->num_rows == 0) {
    echo json_encode([
        "html" => "<tr><td colspan='10' class='text-center text-muted py-3'>No invoices found</td></tr>",
        "total" => $totalRows,
        "page" => $page,
        "pages" => $totalPages
    ]);
    exit;
}

$html = "";
while ($r = $res->fetch_assoc()) {
    $status = "";
    if ($r["balance"] <= 0.99) {
        $status = "<span class='badge bg-success'>Paid</span>";
    } elseif ($r["paid_amount"] > 0) {
        $status = "<span class='badge bg-warning text-dark'>Partial</span>";
    } else {
        $status = "<span class='badge bg-danger'>Unpaid</span>";
    }

    $html .= "
        <tr>
            <td>{$r['invoice_id']}</td>
            <td>{$r['inv_date']}</td>
            <td>{$r['cus_name']}</td>
            <td>{$r['rep_fname']} {$r['rep_lname']}</td>
            <td>{$r['route_name']}</td>
            <td class='text-end'>".number_format($r['total_amount'],2)."</td>
            <td class='text-end'>".number_format($r['paid_amount'],2)."</td>
            <td class='text-end'>".number_format($r['balance'],2)."</td>
            <td class='text-center'>$status</td>
            <td class='text-center'>
                <button class='btn btn-sm btn-outline-primary' onclick='openInvoice({$r['invoice_id']});'>
                    <i class='bi bi-eye'></i>
                </button>
                <button class='btn btn-sm btn-outline-success ms-1' onclick='printInvoice({$r['invoice_id']});'>
                    <i class='bi bi-printer'></i>
                </button>
            </td>
        </tr>
    ";
}

echo json_encode([
    "html" => $html,
    "total" => $totalRows,
    "page" => $page,
    "pages" => $totalPages
]);
?>
