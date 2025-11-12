<?php
require_once "connection.php";

$page = $_POST["page"];
$users_per_page = $_POST["users_per_page"];

$offset = ($page - 1) * $users_per_page;

// Get total count
$countResult = Database::search("SELECT COUNT(*) as total FROM `user`");
$countData = $countResult->fetch_assoc();
$totalUsers = $countData['total'];
$totalPages = ceil($totalUsers / $users_per_page);

// Get users with pagination
$query = "SELECT * FROM `user` ORDER BY `user_id` DESC LIMIT " . $users_per_page . " OFFSET " . $offset;

$rs = Database::search($query);
$num = $rs->num_rows;

if ($num > 0) {
    for ($x = 0; $x < $num; $x++) {
        $data = $rs->fetch_assoc();
        $rowNumber = $offset + $x + 1;
        
        // Determine user type name
        $userTypeName = "";
        if ($data['user_type'] == 1) {
            $userTypeName = "Admin";
        } else if ($data['user_type'] == 2) {
            $userTypeName = "Manager";
        } else if ($data['user_type'] == 3) {
            $userTypeName = "Employee";
        }
        
        // Determine status (1 = Active, 2 = Inactive)
        $status = $data['status'] == 1 ? "Active" : "Inactive";
        $statusBadge = $data['status'] == 1 ? "badge bg-success" : "badge bg-danger";
        $toggleBtnClass = $data['status'] == 1 ? "btn-danger" : "btn-success";
        $toggleBtnText = $data['status'] == 1 ? "Deactivate" : "Activate";
?>
        <tr>
            <td><?php echo $rowNumber; ?></td>
            <td><?php echo $data['user_id']; ?></td>
            <td><?php echo $data['first_name']; ?></td>
            <td><?php echo $data['last_name']; ?></td>
            <td><?php echo $data['username']; ?></td>
            <td><?php echo $userTypeName; ?></td>
            <td><span class="<?php echo $statusBadge; ?>"><?php echo $status; ?></span></td>
            <td>
                <button class="btn btn-sm <?php echo $toggleBtnClass; ?>" 
                        onclick="toggleUserStatus('<?php echo $data['user_id']; ?>', <?php echo $data['status']; ?>);">
                    <?php echo $toggleBtnText; ?>
                </button>
            </td>
        </tr>
<?php
    }
    
    // Pagination controls
?>
    <tr>
        <td colspan="8">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadUsers(<?php echo $page - 1; ?>); return false;">Previous</a>
                    </li>
                    
                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    if ($startPage > 1) {
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadUsers(1); return false;">1</a></li>';
                        if ($startPage > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }
                    
                    for ($i = $startPage; $i <= $endPage; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" onclick="loadUsers(' . $i . '); return false;">' . $i . '</a></li>';
                    }
                    
                    if ($endPage < $totalPages) {
                        if ($endPage < $totalPages - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="#" onclick="loadUsers(' . $totalPages . '); return false;">' . $totalPages . '</a></li>';
                    }
                    ?>
                    
                    <li class="page-item <?php if($page >= $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadUsers(<?php echo $page + 1; ?>); return false;">Next</a>
                    </li>
                </ul>
            </nav>
        </td>
    </tr>
<?php
} else {
?>
    <tr>
        <td colspan="8" class="text-center">No users found</td>
    </tr>
<?php
}
?>