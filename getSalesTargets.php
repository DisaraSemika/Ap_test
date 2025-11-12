<?php
require "connection.php";

$month = $_POST["month"] ?? "";

$where = "";
if (!empty($month)) {
    $month_date = date("Y-m-01", strtotime($month));
    $where = "WHERE st.month='$month_date'";
}

$sql = "SELECT st.*, CONCAT(sr.rep_fname, ' ', sr.rep_lname) AS rep_name
        FROM sales_target st
        INNER JOIN sales_rep sr ON st.rep_id = sr.rep_id
        $where
        ORDER BY st.month DESC, sr.rep_fname ASC";

$res = Database::search($sql);

if ($res->num_rows == 0) {
    echo "<tr><td colspan='5' class='text-center text-muted'>No targets found</td></tr>";
    exit;
}

while ($row = $res->fetch_assoc()) {
    $monthText = date("Y – F", strtotime($row["month"]));
    echo "<tr>
            <td>$monthText</td>
            <td>{$row['rep_name']}</td>
            <td class='text-end'>".number_format($row['import_target'],2)."</td>
            <td class='text-end'>".number_format($row['publishers_target'],2)."</td>
            <td class='text-center'>
                <button class='btn btn-sm btn-outline-primary me-1' 
                    onclick=\"openEditModal('{$row['target_id']}', '{$row['month']}', '{$row['rep_name']}', '{$row['import_target']}', '{$row['publishers_target']}')\">
                    <i class='bi bi-pencil'></i>
                </button>
                <button class='btn btn-sm btn-outline-danger' onclick='deleteTarget({$row['target_id']});'>
                    <i class='bi bi-trash'></i>
                </button>
            </td>
        </tr>";
}
?>
