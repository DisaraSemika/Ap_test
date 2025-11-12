<?php
require_once "connection.php";

$page = $_POST["page"];
$customers_per_page = $_POST["customers_per_page"];

$offset = ($page - 1) * $customers_per_page;

// Get total count
$countResult = Database::search("SELECT COUNT(*) as total FROM `customer`");
$countData = $countResult->fetch_assoc();
$totalCustomers = $countData['total'];
$totalPages = ceil($totalCustomers / $customers_per_page);

// Get customers with pagination
$query = "SELECT c.*, r.route_name 
          FROM `customer` c 
          LEFT JOIN `route` r ON c.route = r.route_id 
          ORDER BY c.cus_id DESC 
          LIMIT " . $customers_per_page . " OFFSET " . $offset;

$rs = Database::search($query);
$num = $rs->num_rows;

if ($num > 0) {
    for ($x = 0; $x < $num; $x++) {
        $data = $rs->fetch_assoc();
        $rowNumber = $offset + $x + 1;
        
        // Determine status (1 = Active, 2 = Inactive)
        $status = $data['status'] == 1 ? "Active" : "Inactive";
        $statusBadge = $data['status'] == 1 ? "badge bg-success" : "badge bg-danger";
?>
        <tr>
            <td><?php echo $rowNumber; ?></td>
            <td><?php echo $data['cus_id']; ?></td>
            <td><?php echo $data['cus_name']; ?></td>
            <td><?php echo $data['address_line1']; ?></td>
            <td><?php echo $data['address_line2']; ?></td>
            <td><?php echo $data['cus_phone']; ?></td>
            <td><?php echo $data['route_name']; ?></td>
            <td><span class="<?php echo $statusBadge; ?>"><?php echo $status; ?></span></td>
            <td>
                <button class="btn btn-sm btn-warning" onclick="openUpdateCustomerModal('<?php echo $data['cus_id']; ?>');">
                    <i class="bi bi-pencil"></i> Edit
                </button>
            </td>
        </tr>
<?php
    }
    
    // Pagination controls
?>
    <tr>
        <td colspan="9">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadCustomers(<?php echo $page - 1; ?>); return false;">Previous</a>
                    </li>
                    
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1) {
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadCustomers(1); return false;">1</a></li>';
                        if ($startPage > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }
                    
                    for ($i = $startPage; $i <= $endPage; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" onclick="loadCustomers(' . $i . '); return false;">' . $i . '</a></li>';
                    }
                    
                    if ($endPage < $totalPages) {
                        if ($endPage < $totalPages - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadCustomers(' . $totalPages . '); return false;">' . $totalPages . '</a></li>';
                    }
                    ?>
                    
                    <li class="page-item <?php if($page >= $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadCustomers(<?php echo $page + 1; ?>); return false;">Next</a>
                    </li>
                </ul>
            </nav>
        </td>
    </tr>
<?php
} else {
?>
    <tr>
        <td colspan="9" class="text-center">No customers found</td>
    </tr>
<?php
}
?>