<?php
require_once "connection.php";

$page = $_POST["page"];
$subcategories_per_page = $_POST["subcategories_per_page"];

Database::setUpConnection();

$offset = ($page - 1) * $subcategories_per_page;

// Get total count
$countResult = Database::search("SELECT COUNT(*) as total FROM `sub_category`");
$countData = $countResult->fetch_assoc();
$totalSubCategories = $countData['total'];
$totalPages = ceil($totalSubCategories / $subcategories_per_page);

// Get sub categories with pagination
$query = "SELECT sc.*, c.category_name 
          FROM `sub_category` sc 
          INNER JOIN `category` c ON sc.category_id = c.category_id 
          ORDER BY sc.sub_category_id DESC 
          LIMIT " . $subcategories_per_page . " OFFSET " . $offset;

$rs = Database::search($query);
$num = $rs->num_rows;

if ($num > 0) {
    for ($x = 0; $x < $num; $x++) {
        $data = $rs->fetch_assoc();
        $rowNumber = $offset + $x + 1;
?>
        <tr>
            <td><?php echo $rowNumber; ?></td>
            <td><?php echo $data['sub_category_id']; ?></td>
            <td><?php echo $data['sub_category_name']; ?></td>
            <td><?php echo $data['category_name']; ?></td>
            <td>
                <span class="badge bg-success">Active</span>
            </td>
        </tr>
<?php
    }
    
    // Pagination controls
    if ($totalPages > 1) {
?>
    <tr>
        <td colspan="6">
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm justify-content-center mb-0">
                    <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadSubCategories(<?php echo $page - 1; ?>); return false;">Previous</a>
                    </li>
                    
                    <?php
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" onclick="loadSubCategories(' . $i . '); return false;">' . $i . '</a></li>';
                    }
                    ?>
                    
                    <li class="page-item <?php if($page >= $totalPages) echo 'disabled'; ?>">
                        <a class="page-link" href="#" onclick="loadSubCategories(<?php echo $page + 1; ?>); return false;">Next</a>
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
        <td colspan="6" class="text-center">No sub categories found</td>
    </tr>
<?php
}
?>