<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'My Lost Items';

// Get user's lost items
try {
    $sql = "SELECT l.*, loc.location_name, loc.building_name 
            FROM lost_items l
            LEFT JOIN locations loc ON l.location_id = loc.location_id
            WHERE l.user_id = :user_id
            ORDER BY l.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $lostItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $lostItems = [];
    error_log("My Lost Items Error: " . $e->getMessage());
}

// Success modal logic
$showSuccessModal = false;
$successMsg = '';
if (isset($_GET['success']) && $_GET['success'] === '1' && isset($_GET['msg'])) {
    $showSuccessModal = true;
    $successMsg = htmlspecialchars($_GET['msg']);
}

include 'includes/header.php';
?>
<?php if ($showSuccessModal): ?>
<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel"><i class="fas fa-check-circle"></i> Success</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <?php echo $successMsg; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#successModal').modal('show');
    });
</script>
<?php endif; ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-search"></i> My Lost Items</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Lost Items</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Items I Reported as Lost</h3>
                    <a href="report-lost.php" class="btn btn-primary btn-sm float-right">
                        <i class="fas fa-plus"></i> Report New Lost Item
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($lostItems)): ?>
                        <p class="text-center">You haven't reported any lost items yet.</p>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($lostItems as $item): ?>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-4">
                                                    <?php if ($item['image_path']): ?>
                                                        <img src="<?php echo SITE_URL . $item['image_path']; ?>" class="img-fluid"
                                                            alt="Item">
                                                    <?php else: ?>
                                                        <div class="bg-secondary text-center p-4">
                                                            <i class="fas fa-image fa-3x text-white"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-8">
                                                    <h5><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                                    <p class="text-muted mb-1">
                                                        <i class="fas fa-tag"></i>
                                                        <?php echo htmlspecialchars($item['category']); ?>
                                                    </p>
                                                    <p class="text-muted mb-1">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                        <?php echo htmlspecialchars($item['location_name'] ?? 'Unknown'); ?>
                                                    </p>
                                                    <p class="text-muted mb-1">
                                                        <i class="fas fa-calendar"></i>
                                                        <?php echo date('M d, Y', strtotime($item['date_lost'])); ?>
                                                    </p>
                                                    <span class="badge badge-<?php
                                                    echo $item['status'] == 'claimed' ? 'success' :
                                                        ($item['status'] == 'matched' ? 'info' : 'warning');
                                                    ?>">
                                                        <?php echo ucfirst($item['status']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>