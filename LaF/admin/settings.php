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

$pageTitle = 'Settings';

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-cog"></i> Settings</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Settings</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">AI Matching Thresholds</h3>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <label>Image Similarity Threshold (%)</label>
                                    <input type="number" class="form-control" value="75" min="0" max="100">
                                    <small class="text-muted">Minimum similarity for image matching</small>
                                </div>
                                <div class="form-group">
                                    <label>Text Similarity Threshold (%)</label>
                                    <input type="number" class="form-control" value="60" min="0" max="100">
                                    <small class="text-muted">Minimum similarity for text matching</small>
                                </div>
                                <div class="form-group">
                                    <label>Combined Match Threshold (%)</label>
                                    <input type="number" class="form-control" value="60" min="0" max="100">
                                    <small class="text-muted">Minimum combined score to create match</small>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Thresholds</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Email Settings</h3>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <label>SMTP Host</label>
                                    <input type="text" class="form-control" placeholder="smtp.gmail.com">
                                </div>
                                <div class="form-group">
                                    <label>SMTP Port</label>
                                    <input type="number" class="form-control" value="587">
                                </div>
                                <div class="form-group">
                                    <label>SMTP Username</label>
                                    <input type="email" class="form-control" placeholder="your-email@plmun.edu.ph">
                                </div>
                                <div class="form-group">
                                    <label>SMTP Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-primary">Save Email Settings</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">System Settings</h3>
                </div>
                <div class="card-body">
                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Items Per Page</label>
                                    <input type="number" class="form-control" value="10">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Session Timeout (minutes)</label>
                                    <input type="number" class="form-control" value="60">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Max Upload Size (MB)</label>
                                    <input type="number" class="form-control" value="5">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Auto-Match Items</label>
                                    <select class="form-control">
                                        <option value="1">Enabled</option>
                                        <option value="0">Disabled</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>