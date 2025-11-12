<?php
require_once "connection.php";
header("Content-Type: application/json");

Database::setUpConnection();

$query = isset($_POST["query"]) ? trim($_POST["query"]) : "";
$sort = isset($_POST["sort"]) && strtolower($_POST["sort"]) === "asc" ? "ASC" : "DESC";
$page = isset($_POST["page"]) ? max(1, intval($_POST["page"])) : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// --- Base WHERE ---
$where = "WHERE 1=1";
if ($query !== "") {
    $escaped = mysqli_real_escape_string(Database::$connection, $query);
    $where .= " AND (s.supplier_name LIKE '%$escaped%' OR g.grn_id LIKE '%$escaped%')";
}

// --- Total count for pagination ---
$countSQL = "SELECT COUNT(*) AS total
              FROM grn g
              INNER JOIN supplier s ON g.supplier_id = s.supplier_id
              $where";
$countRes = Database::search($countSQL);
$totalRows = ($countRes && $countRes->num_rows > 0) ? intval($countRes->fetch_assoc()["total"]) : 0;
$totalPages = ceil($totalRows / $limit);

// --- Fetch paginated GRNs with totals ---
$sql = "SELECT g.grn_id, g.grn_date, s.supplier_name,
               IFNULL(SUM(b.qty * b.unit_price), 0) AS total_amount
        FROM grn g
        INNER JOIN supplier s ON g.supplier_id = s.supplier_id
        LEFT JOIN grn_body b ON g.grn_id = b.grn_id
        $where
        GROUP BY g.grn_id, g.grn_date, s.supplier_name
        ORDER BY g.grn_date $sort
        LIMIT $limit OFFSET $offset";

$res = Database::search($sql);

$records = [];
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $records[] = [
            "grn_id" => $row["grn_id"],
            "supplier_name" => $row["supplier_name"],
            "grn_date" => $row["grn_date"],
            "total_amount" => (float)$row["total_amount"]
        ];
    }
}

echo json_encode([
    "records" => $records,
    "total_pages" => $totalPages,
]);
?>
