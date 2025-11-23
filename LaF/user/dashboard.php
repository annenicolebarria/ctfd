<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
requireRole(['student', 'faculty', 'staff']);

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();

// Get user statistics
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM lost_items WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user['user_id']]);
    $totalLost = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM found_items WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user['user_id']]);
    $totalFound = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM matches m 
                           INNER JOIN lost_items l ON m.lost_item_id = l.item_id 
                           WHERE l.user_id = :user_id AND m.status IN ('pending', 'approved')");
    $stmt->execute([':user_id' => $user['user_id']]);
    $totalMatches = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM matches m 
                           INNER JOIN lost_items l ON m.lost_item_id = l.item_id 
                           WHERE l.user_id = :user_id AND m.status = 'claimed'");
    $stmt->execute([':user_id' => $user['user_id']]);
    $totalClaimed = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get recent lost items
    $stmt = $conn->prepare("SELECT * FROM lost_items WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 5");
    $stmt->execute([':user_id' => $user['user_id']]);
    $recentLost = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get recent found items
    $stmt = $conn->prepare("SELECT * FROM found_items WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 5");
    $stmt->execute([':user_id' => $user['user_id']]);
    $recentFound = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get pending matches
    $stmt = $conn->prepare("SELECT m.*, l.item_name as lost_name, f.item_name as found_name, 
                           f.image_path, m.match_score 
                           FROM matches m
                           INNER JOIN lost_items l ON m.lost_item_id = l.item_id
                           INNER JOIN found_items f ON m.found_item_id = f.item_id
                           WHERE l.user_id = :user_id AND m.status = 'pending'
                           ORDER BY m.matched_at DESC LIMIT 5");
    $stmt->execute([':user_id' => $user['user_id']]);
    $pendingMatches = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $totalLost = $totalFound = $totalMatches = $totalClaimed = 0;
    $recentLost = $recentFound = $pendingMatches = [];
}

$pageTitle = 'Dashboard';
include 'includes/header.php';
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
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
                            <p>Lost Items Reported</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <a href="lost-items.php" class="small-box-footer">
                            View Details <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo $totalFound; ?></h3>
                            <p>Found Items Submitted</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <a href="found-items.php" class="small-box-footer">
                            View Details <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo $totalMatches; ?></h3>
                            <p>Pending Matches</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-link"></i>
                        </div>
                        <a href="matches.php" class="small-box-footer">
                            View Details <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h3><?php echo $totalClaimed; ?></h3>
                            <p>Items Claimed</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-gift"></i>
                        </div>
                        <a href="matches.php?status=claimed" class="small-box-footer">
                            View Details <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Pending Matches Alert -->
            <?php if (count($pendingMatches) > 0): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <h5><i class="icon fas fa-exclamation-triangle"></i> You have
                                <?php echo count($pendingMatches); ?> pending match(es)!</h5>
                            Please review and confirm if the matched items belong to you.
                            <a href="matches.php" class="btn btn-sm btn-warning ml-2">View Matches</a>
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
                                <a href="report-lost.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus"></i> Report Lost Item
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if (count($recentLost) > 0): ?>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Date Lost</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentLost as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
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
                            <?php else: ?>
                                <div class="p-3 text-center text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>No lost items reported yet.</p>
                                    <a href="report-lost.php" class="btn btn-primary">Report Lost Item</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Found Items -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Found Items</h3>
                            <div class="card-tools">
                                <a href="submit-found.php" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus"></i> Submit Found Item
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if (count($recentFound) > 0): ?>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Date Found</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentFound as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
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
                            <?php else: ?>
                                <div class="p-3 text-center text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>No found items submitted yet.</p>
                                    <a href="submit-found.php" class="btn btn-success">Submit Found Item</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>