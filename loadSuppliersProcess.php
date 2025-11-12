<?php
require_once "connection.php";

$page = $_POST["page"];
$suppliers_per_page = $_POST["suppliers_per_page"];

Database::setUpConnection();

$offset = ($page - 1) * $suppliers_per_page;

// Get total count
$countResult = Database::search("SELECT COUNT(*) as total FROM `supplier`");
$countData = $countResult->fetch_assoc();
$totalSuppliers = $countData['total'];
$totalPages = ceil($totalSuppliers / $suppliers_per_page);

// Get suppliers with pagination
$query = "SELECT * FROM `supplier` ORDER BY `supplier_id` DESC LIMIT " . $suppliers_per_page . " OFFSET " . $offset;

$rs = Database::search($query);
$num = $rs->num_rows;

if ($num > 0) {
    for ($x = 0; $x < $num; $x++) {
        $data = $rs->fetch_assoc();
        $rowNumber = $offset + $x + 1;
        
        // Determine status
        $status = $data['status'] == 1 ? "Active" : "Inactive";
        $statusBadge = $data['status'] == 1 ? "badge bg-success" : "badge bg-danger";
        $toggleBtnClass = $data['status'] == 1 ? "btn-danger" : "btn-success";
        $toggleBtnText = $data['status'] == 1 ? "Deactivate" : "Activate";
?>
        <tr>
            <td><?php echo $rowNumber; ?></td>
            <td><?php echo $data['supplier_id']; ?></td>
            <td><?php echo $data['supplier_name']; ?></td>
            <td><?php echo $data['contact_person'] ? $data['contact_person'] : '-'; ?></td>
            <td><?php echo $data['phone']; ?></td>
            <td><?php echo $data['address'] ? substr($data['address'], 0, 50) . '...' : '-'; ?></td>
            <td><span class="<?php echo $statusBadge; ?>"><?php echo $status; ?></span></td>
            <td>
                <button class="btn btn-sm btn-warning" onclick="openEditSupplierModal('<?php echo $data['supplier_id']; ?>');">
                    <i class="bi bi-pencil"></i> Edit
                </button>
                <button class="btn btn-sm <?php echo $toggleBtnClass; ?>" 
                        onclick="toggleSupplierStatus('<?php echo $data['supplier_id']; ?>', <?php echo $data['status']; ?>);">
                    <?php echo $toggleBtnText; ?>
                </button>
            </td>
        </tr>
<?php
    }
    
    // Pagination controls
    if ($totalPages > 1) {
?>
    <tr>
        <td colspan="8">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadSuppliers(<?php echo $page - 1; ?>); return false;">Previous</a>
                    </li>
                    
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1) {
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadSuppliers(1); return false;">1</a></li>';
                        if ($startPage > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }
                    
                    for ($i = $startPage; $i <= $endPage; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" onclick="loadSuppliers(' . $i . '); return false;">' . $i . '</a></li>';
                    }
                    
                    if ($endPage < $totalPages) {
                        if ($endPage < $totalPages - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadSuppliers(' . $totalPages . '); return false;">' . $totalPages . '</a></li>';
                    }
                    ?>
                    
                    <li class="page-item <?php if($page >= $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadSuppliers(<?php echo $page + 1; ?>); return false;">Next</a>
                    </li>
                </ul>
            </nav>
        </td>
    </tr>
<?php
    }
} else {
?>
    <tr>
        <td colspan="8" class="text-center">No suppliers found</td>
    </tr>
<?php
}
?>