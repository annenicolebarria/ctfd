<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo SITE_NAME; ?></title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        .user-panel .image img {
            width: 2.1rem;
            height: 2.1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="dashboard.php" class="nav-link">Home</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Notifications -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge" id="notification-count">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">Notifications</span>
                        <div class="dropdown-divider"></div>
                        <div id="notification-list">
                            <a href="#" class="dropdown-item text-center text-muted">No new notifications</a>
                        </div>
                    </div>
                </li>

                <!-- User Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                        <a href="profile.php" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="../logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="dashboard.php" class="brand-link">
                <img src="../assets/images/plmun-logo.png" alt="PLMUN Logo" class="brand-image img-circle elevation-3"
                    style="opacity: .8" onerror="this.style.display='none'">
                <span class="brand-text font-weight-light">PLMUN L&F</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- User Panel -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <?php if (isset($_SESSION['profile_image']) && $_SESSION['profile_image']): ?>
                            <img src="<?php echo $_SESSION['profile_image']; ?>" class="img-circle elevation-2"
                                alt="User Image">
                        <?php else: ?>
                            <div class="user-avatar"
                                style="background-color: <?php echo getAvatarColor($_SESSION['full_name'] ?? 'User'); ?>">
                                <?php echo getInitialsFromFullName($_SESSION['full_name'] ?? 'User'); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="info">
                        <a href="profile.php" class="d-block">
                            <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?>
                        </a>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="dashboard.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">LOST & FOUND</li>

                        <li class="nav-item">
                            <a href="report-lost.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'report-lost.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-search"></i>
                                <p>Report Lost Item</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="lost-items.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'lost-items.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-list"></i>
                                <p>My Lost Items</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="submit-found.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'submit-found.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-check-circle"></i>
                                <p>Submit Found Item</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="found-items.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'found-items.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-list-alt"></i>
                                <p>My Found Items</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="matches.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'matches.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-link"></i>
                                <p>Matches</p>
                                <span class="badge badge-warning right" id="sidebar-match-count">0</span>
                            </a>
                        </li>

                        <li class="nav-header">OTHER</li>

                        <li class="nav-item">
                            <a href="browse.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'browse.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-search-location"></i>
                                <p>Browse Items</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="profile.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'profile.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-user"></i>
                                <p>My Profile</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>