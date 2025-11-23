<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();
$user = getCurrentUser();
$pageTitle = 'Profile';

include 'includes/header.php';
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user"></i> My Profile</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="user-avatar mx-auto mb-3" style="background-color: <?php echo getAvatarColor($_SESSION['full_name']); ?>; 
                                        width: 100px; height: 100px; border-radius: 50%; 
                                        display: flex; align-items: center; justify-content: center; 
                                        font-size: 2rem; font-weight: bold; color: white;">
                                <?php echo getInitialsFromFullName($_SESSION['full_name']); ?>
                            </div>
                            <h4><?php echo htmlspecialchars($_SESSION['full_name']); ?></h4>
                            <p class="text-muted"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                            <span class="badge badge-primary"><?php echo ucfirst($_SESSION['role']); ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Profile Information</h3>
                        </div>
                        <div class="card-body">
                            <p><strong>Full Name:</strong> <?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                            <p><strong>Role:</strong> <?php echo ucfirst($_SESSION['role']); ?></p>
                            <p><strong>User ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>