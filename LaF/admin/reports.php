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

$pageTitle = 'Reports';

// Get statistics for reports
try {
    $stmt = $conn->query("SELECT COUNT(*) as total FROM lost_items");
    $totalLost = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM found_items");
    $totalFound = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM matches WHERE status = 'claimed'");
    $totalClaimed = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $successRate = $totalLost > 0 ? round(($totalClaimed / $totalLost) * 100, 2) : 0;
} catch (PDOException $e) {
    $totalLost = $totalFound = $totalClaimed = 0;
    $successRate = 0;
}

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-chart-bar"></i> Reports</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Reports</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo $totalLost; ?></h3>
                            <p>Total Lost Items</p>
                        </div>
                        <div class="icon"><i class="fas fa-search"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo $totalFound; ?></h3>
                            <p>Total Found Items</p>
                        </div>
                        <div class="icon"><i class="fas fa-hand-holding"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo $totalClaimed; ?></h3>
                            <p>Items Claimed</p>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?php echo $successRate; ?>%</h3>
                            <p>Success Rate</p>
                        </div>
                        <div class="icon"><i class="fas fa-percentage"></i></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Generate Reports</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <button class="btn btn-primary btn-block" onclick="generateReport('lost')">
                                <i class="fas fa-file-pdf"></i> Lost Items Report
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-success btn-block" onclick="generateReport('found')">
                                <i class="fas fa-file-pdf"></i> Found Items Report
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-info btn-block" onclick="generateReport('matches')">
                                <i class="fas fa-file-pdf"></i> Matches Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    function generateReport(type) {
        alert('Generate ' + type + ' report - feature coming soon');
    }
</script>