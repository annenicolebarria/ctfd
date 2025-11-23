<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'My Found Items';

// Get user's found items
try {
    $sql = "SELECT f.*, loc.location_name, loc.building_name 
            FROM found_items f
            LEFT JOIN locations loc ON f.location_id = loc.location_id
            WHERE f.user_id = :user_id
            ORDER BY f.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $foundItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $foundItems = [];
}

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-hand-holding"></i> My Found Items</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">My Found Items</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Items I Found</h3>
                    <a href="submit-found.php" class="btn btn-success btn-sm float-right">
                        <i class="fas fa-plus"></i> Submit New Found Item
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($foundItems)): ?>
                        <p class="text-center">You haven't submitted any found items yet.</p>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($foundItems as $item): ?>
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
                                                        <?php echo date('M d, Y', strtotime($item['date_found'])); ?>
                                                    </p>
                                                    <span class="badge badge-<?php
                                                    echo $item['status'] == 'claimed' ? 'primary' :
                                                        ($item['status'] == 'matched' ? 'info' : 'success');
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