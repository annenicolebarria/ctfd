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

$pageTitle = 'Matches';

// Get all matches with related data
try {
    $sql = "SELECT m.*, 
            l.item_name as lost_item_name, l.category as lost_category, l.image_path as lost_image,
            f.item_name as found_item_name, f.category as found_category, f.image_path as found_image,
            u1.first_name as lost_user_first, u1.last_name as lost_user_last, u1.email as lost_user_email,
            u2.first_name as found_user_first, u2.last_name as found_user_last, u2.email as found_user_email
            FROM matches m
            INNER JOIN lost_items l ON m.lost_item_id = l.item_id
            INNER JOIN found_items f ON m.found_item_id = f.item_id
            INNER JOIN users u1 ON l.user_id = u1.user_id
            INNER JOIN users u2 ON f.user_id = u2.user_id
            ORDER BY m.created_at DESC";
    $stmt = $conn->query($sql);
    $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $matches = [];
    error_log("Error fetching matches: " . $e->getMessage());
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
                    <h1><i class="fas fa-link"></i> Matches</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Matches</li>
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
                    <h3 class="card-title">All Item Matches</h3>
                </div>
                <div class="card-body">
                    <table id="matchesTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Lost Item</th>
                                <th>Found Item</th>
                                <th>Lost By</th>
                                <th>Found By</th>
                                <th>Similarity</th>
                                <th>Status</th>
                                <th>Match Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matches as $match): ?>
                                <tr>
                                    <td><?php echo $match['match_id']; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($match['lost_image'])): ?>
                                                <img src="<?php echo SITE_URL . $match['lost_image']; ?>" alt="Lost"
                                                    style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo htmlspecialchars($match['lost_item_name']); ?></strong><br>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($match['lost_category']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if (!empty($match['found_image'])): ?>
                                                <img src="<?php echo SITE_URL . $match['found_image']; ?>" alt="Found"
                                                    style="width: 40px; height: 40px; object-fit: cover; margin-right: 10px;">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo htmlspecialchars($match['found_item_name']); ?></strong><br>
                                                <small
                                                    class="text-muted"><?php echo htmlspecialchars($match['found_category']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($match['lost_user_first'] . ' ' . $match['lost_user_last']); ?><br>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($match['lost_user_email']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($match['found_user_first'] . ' ' . $match['found_user_last']); ?><br>
                                        <small
                                            class="text-muted"><?php echo htmlspecialchars($match['found_user_email']); ?></small>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <?php
                                            $similarity = round($match['similarity_score'] * 100);
                                            $progressClass = $similarity >= 80 ? 'bg-success' : ($similarity >= 60 ? 'bg-warning' : 'bg-info');
                                            ?>
                                            <div class="progress-bar <?php echo $progressClass; ?>"
                                                style="width: <?php echo $similarity; ?>%">
                                                <?php echo $similarity; ?>%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'claimed' => 'primary',
                                            'rejected' => 'danger'
                                        ];
                                        $class = $statusClass[$match['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge badge-<?php echo $class; ?>">
                                            <?php echo ucfirst($match['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($match['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info"
                                            onclick="viewMatch(<?php echo $match['match_id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if ($match['status'] == 'pending'): ?>
                                            <button class="btn btn-sm btn-success"
                                                onclick="approveMatch(<?php echo $match['match_id']; ?>)">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger"
                                                onclick="rejectMatch(<?php echo $match['match_id']; ?>)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        <?php endif; ?>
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

<!-- View Match Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Match Details</h5>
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
        $('#matchesTable').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "order": [[7, "desc"]],
            "buttons": ["copy", "csv", "excel", "pdf", "print"]
        }).buttons().container().appendTo('#matchesTable_wrapper .col-md-6:eq(0)');
    });

    function viewMatch(id) {
        $.ajax({
            url: 'api/get-match.php',
            type: 'GET',
            data: { id: id },
            success: function (response) {
                $('#modalContent').html(response);
                $('#viewModal').modal('show');
            },
            error: function () {
                alert('Error loading match details');
            }
        });
    }

    function approveMatch(id) {
        if (confirm('Are you sure you want to approve this match?')) {
            $.ajax({
                url: 'api/update-match-status.php',
                type: 'POST',
                data: { id: id, status: 'approved' },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function () {
                    alert('Error approving match');
                }
            });
        }
    }

    function rejectMatch(id) {
        if (confirm('Are you sure you want to reject this match?')) {
            $.ajax({
                url: 'api/update-match-status.php',
                type: 'POST',
                data: { id: id, status: 'rejected' },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function () {
                    alert('Error rejecting match');
                }
            });
        }
    }
</script>