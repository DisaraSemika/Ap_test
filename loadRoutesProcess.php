<?php
require_once "connection.php";

$page = $_POST["page"];
$routes_per_page = $_POST["routes_per_page"];

$offset = ($page - 1) * $routes_per_page;

// Get total count
$countResult = Database::search("SELECT COUNT(*) as total FROM `route`");
$countData = $countResult->fetch_assoc();
$totalRoutes = $countData['total'];
$totalPages = ceil($totalRoutes / $routes_per_page);

// Get routes with pagination
$query = "SELECT * FROM `route` ORDER BY `route_id` DESC LIMIT " . $routes_per_page . " OFFSET " . $offset;

$rs = Database::search($query);
$num = $rs->num_rows;

if ($num > 0) {
    for ($x = 0; $x < $num; $x++) {
        $data = $rs->fetch_assoc();
        $rowNumber = $offset + $x + 1;
        
        // Determine status (1 = Active, 2 = Inactive)
        $status = $data['status'] == 1 ? "Active" : "Inactive";
        $statusBadge = $data['status'] == 1 ? "badge bg-success" : "badge bg-danger";
        $toggleBtnClass = $data['status'] == 1 ? "btn-danger" : "btn-success";
        $toggleBtnText = $data['status'] == 1 ? "Deactivate" : "Activate";
?>
        <tr>
            <td><?php echo $rowNumber; ?></td>
            <td><?php echo $data['route_id']; ?></td>
            <td><?php echo $data['route_name']; ?></td>
            <td><span class="<?php echo $statusBadge; ?>"><?php echo $status; ?></span></td>
            <td>
                <button class="btn btn-sm <?php echo $toggleBtnClass; ?>" 
                        onclick="toggleRouteStatus('<?php echo $data['route_id']; ?>', <?php echo $data['status']; ?>);">
                    <?php echo $toggleBtnText; ?>
                </button>
            </td>
        </tr>
<?php
    }
    
    // Pagination controls
?>
    <tr>
        <td colspan="5">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadRoutes(<?php echo $page - 1; ?>); return false;">Previous</a>
                    </li>
                    
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1) {
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadRoutes(1); return false;">1</a></li>';
                        if ($startPage > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }
                    
                    for ($i = $startPage; $i <= $endPage; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" onclick="loadRoutes(' . $i . '); return false;">' . $i . '</a></li>';
                    }
                    
                    if ($endPage < $totalPages) {
                        if ($endPage < $totalPages - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadRoutes(' . $totalPages . '); return false;">' . $totalPages . '</a></li>';
                    }
                    ?>
                    
                    <li class="page-item <?php if($page >= $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadRoutes(<?php echo $page + 1; ?>); return false;">Next</a>
                    </li>
                </ul>
            </nav>
        </td>
    </tr>
<?php
} else {
?>
    <tr>
        <td colspan="5" class="text-center">No routes found</td>
    </tr>
<?php
}
?>