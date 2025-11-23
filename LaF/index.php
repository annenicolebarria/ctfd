<?php
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'includes/session.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}

// Get statistics
$database = new Database();
$conn = $database->getConnection();

try {
    $stmt = $conn->query("SELECT COUNT(*) as total FROM lost_items WHERE status != 'cancelled'");
    $totalLost = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM found_items WHERE status != 'disposed'");
    $totalFound = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM matches WHERE status = 'claimed'");
    $totalClaimed = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM users WHERE is_active = 1");
    $totalUsers = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
} catch (Exception $e) {
    $totalLost = 0;
    $totalFound = 0;
    $totalClaimed = 0;
    $totalUsers = 0;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .navbar {
            background-color: #1e3a8a !important;
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            color: white !important;
            font-weight: 600;
        }

        .navbar-brand img {
            height: 50px;
            margin-right: 15px;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
        }

        .btn-login {
            background-color: #10b981;
            color: white !important;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            margin-left: 10px;
        }

        .btn-login:hover {
            background-color: #059669;
        }

        .hero-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .hero-section .logo {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero-section h2 {
            font-size: 1.8rem;
            font-weight: 400;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.95);
        }

        .hero-section p {
            font-size: 1.1rem;
            margin-bottom: 40px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            color: rgba(255, 255, 255, 0.9);
        }

        .btn-hero {
            font-size: 1.1rem;
            padding: 12px 35px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-hero-primary {
            background-color: #10b981;
            color: white;
            border: 2px solid #10b981;
        }

        .btn-hero-primary:hover {
            background-color: #059669;
            border-color: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .how-it-works {
            padding: 80px 0;
            background-color: #f9fafb;
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 60px;
            color: #1e3a8a;
        }

        .work-step {
            background: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            transition: all 0.3s;
        }

        .work-step:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        .work-step i {
            font-size: 3.5rem;
            margin-bottom: 20px;
            display: block;
        }

        .work-step.search i {
            color: #3b82f6;
        }

        .work-step.report i {
            color: #10b981;
        }

        .work-step.claim i {
            color: #f59e0b;
        }

        .work-step h4 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #1f2937;
        }

        .work-step p {
            color: #6b7280;
            font-size: 1rem;
            line-height: 1.8;
        }

        footer {
            background-color: #1f2937;
            color: white;
            padding: 40px 0;
            text-align: center;
        }

        footer p {
            margin: 5px 0;
            color: rgba(255, 255, 255, 0.8);
        }

        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-section h2 {
                font-size: 1.3rem;
            }

            .how-it-works h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="https://upload.wikimedia.org/wikipedia/en/b/b1/Pamantasan_ng_Lungsod_ng_Muntinlupa_logo.png"
                    alt="PLMUN Logo" onerror="this.style.display='none'">
                PLMUN Lost and Found
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-login" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <img src="https://upload.wikimedia.org/wikipedia/en/b/b1/Pamantasan_ng_Lungsod_ng_Muntinlupa_logo.png"
                alt="University Logo" class="logo" onerror="this.style.display='none'">
            <h1>PLMUN Lost and Found</h1>
            <h2>Find What You've Lost</h2>
            <p>Our university's lost and found system helps students and faculty recover lost items quickly and
                efficiently.</p>
            <a href="register.php" class="btn btn-hero btn-hero-primary">Report or Claim an Item</a>
        </div>
    </section>

    <section class="how-it-works" id="about">
        <div class="container">
            <h2>How It Works</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="work-step search">
                        <i class="fas fa-search"></i>
                        <h4>Search Lost Items</h4>
                        <p>Browse through our database of found items to see if your lost item has been turned in.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-step report">
                        <i class="fas fa-hand-holding"></i>
                        <h4>Report Found Items</h4>
                        <p>Found something that doesn't belong to you? Report it to help reunite it with its owner.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="work-step claim">
                        <i class="fas fa-check-circle"></i>
                        <h4>Claim Your Item</h4>
                        <p>Identify and claim your lost items with proper verification.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> An Intelligent Lost and Found Platform with Automated Item Identification
                and Location Mapping In PLMUN. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>