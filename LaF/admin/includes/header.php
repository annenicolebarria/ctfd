<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Admin - <?php echo SITE_NAME; ?></title>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="dashboard.php" class="nav-link">Admin Dashboard</a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php" target="_blank">
                        <i class="fas fa-home"></i> View Site
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                        <a href="../logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="dashboard.php" class="brand-link">
                <img src="../assets/images/plmun-logo.png" alt="PLMUN Logo" class="brand-image img-circle elevation-3"
                    style="opacity: .8" onerror="this.style.display='none'">
                <span class="brand-text font-weight-light">Admin Panel</span>
            </a>

            <div class="sidebar">
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <div class="user-avatar"
                            style="background-color: <?php echo getAvatarColor($_SESSION['full_name'] ?? 'A'); ?>; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white;">
                            <?php echo getInitialsFromFullName($_SESSION['full_name'] ?? 'Admin User'); ?>
                        </div>
                    </div>
                    <div class="info">
                        <a href="#" class="d-block">
                            <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Admin'); ?>
                        </a>
                    </div>
                </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="dashboard.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-header">ITEMS MANAGEMENT</li>

                        <li class="nav-item">
                            <a href="lost-items.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'lost-items.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-search"></i>
                                <p>Lost Items</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="found-items.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'found-items.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-check-circle"></i>
                                <p>Found Items</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="matches.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'matches.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-link"></i>
                                <p>Matches</p>
                                <span class="badge badge-warning right">New</span>
                            </a>
                        </li>

                        <li class="nav-header">USER MANAGEMENT</li>

                        <li class="nav-item">
                            <a href="users.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'users.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Manage Users</p>
                            </a>
                        </li>

                        <li class="nav-header">SYSTEM</li>

                        <li class="nav-item">
                            <a href="locations.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'locations.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-map-marker-alt"></i>
                                <p>Locations</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="chatbot.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'chatbot.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-robot"></i>
                                <p>Chatbot FAQs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="reports.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-chart-bar"></i>
                                <p>Reports</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="audit-logs.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'audit-logs.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-history"></i>
                                <p>Audit Logs</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="settings.php"
                                class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : ''; ?>">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>Settings</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>