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

// Get statistics
try {
    $stmt = $conn->query("SELECT COUNT(*) as total FROM lost_items");
    $totalLost = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM found_items");
    $totalFound = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM matches WHERE status = 'pending'");
    $pendingMatches = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM matches WHERE status = 'claimed'");
    $totalClaimed = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_active = 1");
    $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Recent items
    $stmt = $conn->query("SELECT l.*, u.first_name, u.last_name, u.email 
                         FROM lost_items l 
                         INNER JOIN users u ON l.user_id = u.user_id 
                         ORDER BY l.created_at DESC LIMIT 10");
    $recentLost = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $conn->query("SELECT f.*, u.first_name, u.last_name, u.email 
                         FROM found_items f 
                         INNER JOIN users u ON f.user_id = u.user_id 
                         ORDER BY f.created_at DESC LIMIT 10");
    $recentFound = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Pending matches for review
    $stmt = $conn->query("SELECT m.*, l.item_name as lost_name, l.user_id as lost_user_id,
                         f.item_name as found_name, f.user_id as found_user_id,
                         u1.first_name as lost_user_first, u1.last_name as lost_user_last,
                         u2.first_name as found_user_first, u2.last_name as found_user_last
                         FROM matches m
                         INNER JOIN lost_items l ON m.lost_item_id = l.item_id
                         INNER JOIN found_items f ON m.found_item_id = f.item_id
                         INNER JOIN users u1 ON l.user_id = u1.user_id
                         INNER JOIN users u2 ON f.user_id = u2.user_id
                         WHERE m.status = 'pending'
                         ORDER BY m.matched_at DESC LIMIT 10");
    $pendingMatchList = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log("Admin dashboard error: " . $e->getMessage());
    $totalLost = $totalFound = $pendingMatches = $totalClaimed = $totalUsers = 0;
    $recentLost = $recentFound = $pendingMatchList = [];
}

$pageTitle = 'Admin Dashboard';
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Admin Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php $flash = getFlashMessage();
            if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <?php echo $flash['message']; ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo $totalLost; ?></h3>
                            <p>Total Lost Items</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <a href="lost-items.php" class="small-box-footer">
                            Manage <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo $totalFound; ?></h3>
                            <p>Total Found Items</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <a href="found-items.php" class="small-box-footer">
                            Manage <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo $pendingMatches; ?></h3>
                            <p>Pending Matches</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <a href="matches.php" class="small-box-footer">
                            Review <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3><?php echo $totalClaimed; ?></h3>
                            <p>Successfully Claimed</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-gift"></i>
                        </div>
                        <a href="matches.php?status=claimed" class="small-box-footer">
                            View <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <?php if (count($pendingMatchList) > 0): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> <?php echo count($pendingMatchList); ?>
                                pending match(es) require your review!</h5>
                            <a href="matches.php" class="btn btn-sm btn-warning">Review Matches</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <!-- Recent Lost Items -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Lost Items</h3>
                            <div class="card-tools">
                                <a href="lost-items.php" class="btn btn-tool">View All</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Reporter</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentLost as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                            <td><?php echo htmlspecialchars($item['first_name'] . ' ' . $item['last_name']); ?>
                                            </td>
                                            <td><?php echo formatDate($item['lost_date']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php
                                                echo $item['status'] === 'matched' ? 'warning' :
                                                    ($item['status'] === 'claimed' ? 'success' : 'info');
                                                ?>">
                                                    <?php echo ucfirst($item['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Found Items -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Found Items</h3>
                            <div class="card-tools">
                                <a href="found-items.php" class="btn btn-tool">View All</a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Finder</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentFound as $item): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                            <td><?php echo htmlspecialchars($item['first_name'] . ' ' . $item['last_name']); ?>
                                            </td>
                                            <td><?php echo formatDate($item['found_date']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php
                                                echo $item['status'] === 'matched' ? 'warning' :
                                                    ($item['status'] === 'claimed' ? 'success' : 'info');
                                                ?>">
                                                    <?php echo ucfirst($item['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box bg-gradient-info">
                        <span class="info-box-icon"><i class="fas fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Active Users</span>
                            <span class="info-box-number"><?php echo $totalUsers; ?></span>
                            <a href="users.php" class="text-white">Manage Users →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box bg-gradient-success">
                        <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Success Rate</span>
                            <span class="info-box-number">
                                <?php
                                $rate = $totalLost > 0 ? round(($totalClaimed / $totalLost) * 100, 1) : 0;
                                echo $rate . '%';
                                ?>
                            </span>
                            <a href="reports.php" class="text-white">View Reports →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>