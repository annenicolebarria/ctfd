<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole('admin');

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();

$pageTitle = 'Found Items';

// Get all found items with user info
try {
    $sql = "SELECT f.*, u.first_name, u.last_name, u.email, u.contact_number,
            loc.location_name, loc.building, loc.floor_level
            FROM found_items f
            INNER JOIN users u ON f.user_id = u.user_id
            LEFT JOIN locations loc ON f.location_id = loc.location_id
            ORDER BY f.created_at DESC";
    $stmt = $conn->query($sql);
    $foundItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $foundItems = [];
    error_log("Error fetching found items: " . $e->getMessage());
}

include 'includes/header.php';
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-hand-holding"></i> Found Items</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Found Items</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Found Items</h3>
                </div>
                <div class="card-body">
                    <table id="foundItemsTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Date Found</th>
                                <th>Reported By</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($foundItems as $item): ?>
                                <tr>
                                    <td><?php echo $item['item_id']; ?></td>
                                    <td>
                                        <?php if (!empty($item['image_path'])): ?>
                                            <img src="<?php echo SITE_URL . $item['image_path']; ?>" alt="Item"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        <?php else: ?>
                                            <i class="fas fa-image text-muted" style="font-size: 30px;"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                                    <td>
                                        <?php
                                        if ($item['location_name']) {
                                            echo htmlspecialchars($item['location_name']);
                                            if ($item['building'])
                                                echo ' - ' . htmlspecialchars($item['building']);
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($item['date_found'])); ?></td>
                                    <td><?php echo htmlspecialchars($item['first_name'] . ' ' . $item['last_name']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($item['email']); ?><br>
                                        <small><?php echo htmlspecialchars($item['contact_number'] ?? 'N/A'); ?></small>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'available' => 'success',
                                            'matched' => 'info',
                                            'claimed' => 'primary',
                                            'disposed' => 'secondary'
                                        ];
                                        $class = $statusClass[$item['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?php echo $class; ?>">
                                            <?php echo ucfirst($item['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info"
                                            onclick="viewItem(<?php echo $item['item_id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger"
                                            onclick="deleteItem(<?php echo $item['item_id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- View Item Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Found Item Details</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    $(document).ready(function () {
        $('#foundItemsTable').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#foundItemsTable_wrapper .col-md-6:eq(0)');
    });

    function viewItem(id) {
        $.ajax({
            url: 'api/get-found-item.php',
            type: 'GET',
            data: { id: id },
            success: function (response) {
                $('#modalContent').html(response);
                $('#viewModal').modal('show');
            },
            error: function () {
                alert('Error loading item details');
            }
        });
    }

    function deleteItem(id) {
        if (confirm('Are you sure you want to delete this item?')) {
            $.ajax({
                url: 'api/delete-found-item.php',
                type: 'POST',
                data: { id: id },
                success: function (response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function () {
                    alert('Error deleting item');
                }
            });
        }
    }
</script>