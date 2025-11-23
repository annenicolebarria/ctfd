<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'Browse Lost Items';

// Get all lost items
try {
    $sql = "SELECT l.*, u.first_name, u.last_name, u.email, loc.location_name, loc.building_name 
            FROM lost_items l
            INNER JOIN users u ON l.user_id = u.user_id
            LEFT JOIN locations loc ON l.location_id = loc.location_id
            WHERE l.status != 'cancelled'
            ORDER BY l.created_at DESC";
    $stmt = $conn->query($sql);
    $lostItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $lostItems = [];
}

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-search"></i> Browse Lost Items</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Browse Lost Items</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Lost Items</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($lostItems)): ?>
                        <p class="text-center">No lost items reported yet.</p>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($lostItems as $item): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        <?php if ($item['image_path']): ?>
                                            <img src="<?php echo SITE_URL . $item['image_path']; ?>" class="card-img-top"
                                                style="height: 200px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-secondary text-center"
                                                style="height: 200px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image fa-4x text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                            <p class="card-text">
                                                <small>
                                                    <i class="fas fa-tag"></i>
                                                    <?php echo htmlspecialchars($item['category']); ?><br>
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    <?php echo htmlspecialchars($item['location_name'] ?? 'N/A'); ?><br>
                                                    <i class="fas fa-calendar"></i>
                                                    <?php echo date('M d, Y', strtotime($item['date_lost'])); ?><br>
                                                    <i class="fas fa-user"></i>
                                                    <?php echo htmlspecialchars($item['first_name'] . ' ' . $item['last_name']); ?>
                                                </small>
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
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>