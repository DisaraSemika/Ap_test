<?php
require_once "connection.php";
header('Content-Type: application/json');
Database::setUpConnection();

try {
    // 1️⃣ Sales Target (This Month)
    $targets = [];
    $monthStart = date('Y-m-01');
    $monthEnd = date('Y-m-t');

    $repResult = Database::search("
        SELECT sr.rep_id, CONCAT(sr.rep_fname, ' ', sr.rep_lname) AS rep_name,
               COALESCE(st.import_target + st.publishers_target, 0) AS target
        FROM sales_rep sr
        LEFT JOIN sales_target st ON sr.rep_id = st.rep_id AND MONTH(st.month)=MONTH(CURDATE()) AND YEAR(st.month)=YEAR(CURDATE())
        WHERE sr.status=1
    ");

    while ($rep = $repResult->fetch_assoc()) {
        $salesRes = Database::search("
            SELECT COALESCE(SUM(i.total_amount),0) AS covered
            FROM invoice i
            INNER JOIN orderform_head oh ON i.oh_id = oh.of_id
            WHERE oh.rep_id='{$rep['rep_id']}' AND i.inv_date BETWEEN '$monthStart' AND '$monthEnd'
        ");
        $covered = $salesRes->fetch_assoc()['covered'];
        $rep['covered'] = $covered;
        $targets[] = $rep;
    }

    // 2️⃣ Monthly Sales Trend (Last 6 Months)
    $trend = [];
    $trendRes = Database::search("
        SELECT DATE_FORMAT(i.inv_date, '%Y-%m') AS month,
               SUM(i.total_amount) AS total_sales
        FROM invoice i
        WHERE i.inv_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY month
        ORDER BY month ASC
    ");
    while ($row = $trendRes->fetch_assoc()) $trend[] = $row;

    // 3️⃣ Low Stock (qty < 10)
    $lowStock = [];
    $lowRes = Database::search("
        SELECT it.item_code, it.product_name, s.qty
        FROM item_stock s
        INNER JOIN item it ON s.item_id = it.item_id
        WHERE s.qty < 10
        ORDER BY s.qty ASC
    ");
    while ($row = $lowRes->fetch_assoc()) $lowStock[] = $row;

    // 4️⃣ Pending Cheques (This Week)
    $weekStart = date('Y-m-d', strtotime('monday this week'));
    $weekEnd = date('Y-m-d', strtotime('sunday this week'));
    $pending = [];
    $chqRes = Database::search("
        SELECT cheque_no, bank_name, amount, cheque_date
        FROM cheque
        WHERE cheque_date BETWEEN '$weekStart' AND '$weekEnd'
        AND status=1
        ORDER BY cheque_date ASC
    ");
    while ($row = $chqRes->fetch_assoc()) $pending[] = $row;

    echo json_encode([
        "success" => true,
        "salesTargets" => $targets,
        "salesTrend" => $trend,
        "lowStock" => $lowStock,
        "pendingCheques" => $pending
    ]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
