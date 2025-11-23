<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'My Matches';

// Get user's matches
try {
    $sql = "SELECT m.*, 
            l.item_name as lost_name, l.image_path as lost_image, l.user_id as lost_user_id,
            f.item_name as found_name, f.image_path as found_image, f.user_id as found_user_id
            FROM matches m
            INNER JOIN lost_items l ON m.lost_item_id = l.item_id
            INNER JOIN found_items f ON m.found_item_id = f.item_id
            WHERE l.user_id = :user_id OR f.user_id = :user_id
            ORDER BY m.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $matches = [];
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
                    <h1><i class="fas fa-link"></i> My Matches</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Matches</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Matched Items</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($matches)): ?>
                        <p class="text-center">No matches found yet.</p>
                    <?php else: ?>
                        <?php foreach ($matches as $match): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <h6>Lost Item</h6>
                                            <div class="d-flex">
                                                <?php if ($match['lost_image']): ?>
                                                    <img src="<?php echo SITE_URL . $match['lost_image']; ?>"
                                                        style="width: 80px; height: 80px; object-fit: cover;" class="mr-3">
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($match['lost_name']); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 text-center">
                                            <i class="fas fa-arrows-alt-h fa-2x text-muted"></i>
                                            <br>
                                            <span class="badge badge-info">
                                                <?php echo round($match['similarity_score'] * 100); ?>% Match
                                            </span>
                                        </div>
                                        <div class="col-md-5">
                                            <h6>Found Item</h6>
                                            <div class="d-flex">
                                                <?php if ($match['found_image']): ?>
                                                    <img src="<?php echo SITE_URL . $match['found_image']; ?>"
                                                        style="width: 80px; height: 80px; object-fit: cover;" class="mr-3">
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($match['found_name']); ?></strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <span class="badge badge-<?php
                                        echo $match['status'] == 'claimed' ? 'success' :
                                            ($match['status'] == 'approved' ? 'primary' : 'warning');
                                        ?>">
                                            <?php echo ucfirst($match['status']); ?>
                                        </span>
                                        <small class="text-muted ml-3">
                                            Matched on <?php echo date('M d, Y', strtotime($match['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>