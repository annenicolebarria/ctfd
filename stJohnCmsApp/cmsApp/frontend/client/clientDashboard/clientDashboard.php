<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --gold: #EFBF04;
            --dark-gold: #ac8f1d;
            --black: #000;
            --white: #fff;
            --light-bg: #f8f9fa;
            --shadow-light: rgba(0, 0, 0, 0.05);
            --shadow-medium: rgba(0, 0, 0, 0.1);
            --text-muted: #6c757d;
            --border-color: #e9ecef;
            --card-bg: #fff;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background-color: var(--light-bg);
            color: #333;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-top: 70px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex-grow: 1;
        }

        /* Navbar */
        .navbar {
            background-color: var(--gold) !important;
            border-bottom: none;
        }

        .navbar-brand,
        .navbar .nav-link {
            color: var(--black) !important;
        }

        .navbar .nav-link.active {
            font-weight: bold;
        }

        /* Mobile Logout Styles */
        .mobile-logout-link {
            display: block;
            padding: 0.5rem;
            color: #000;
            text-decoration: none;
            font-weight: 500;
            text-align: center;
            margin-top: 0.5rem;
            border-radius: 0.25rem;
        }

        .mobile-logout-link:hover {
            background-color: var(--dark-gold);
            color: var(--white);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--dark-gold) 0%, var(--gold) 100%);
            color: var(--white);
            padding: 60px 0;
            margin-bottom: 2rem;
            border-radius: 0.75rem;
        }

        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero-section p {
            font-size: 1.15rem;
            opacity: 0.95;
        }

        /* Section Title */
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 10px;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--gold);
        }

        .section-subtitle {
            font-size: 1rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        /* Cards */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 0.75rem;
            box-shadow: 0 4px 15px var(--shadow-light);
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px var(--shadow-medium);
        }

        .feature-card {
            background: var(--card-bg);
            border-radius: 0.75rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px var(--shadow-light);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .feature-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px var(--shadow-medium);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--dark-gold) 0%, var(--gold) 100%);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .feature-icon i {
            font-size: 1.75rem;
            color: var(--white);
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        /* Info Section */
        .info-section {
            background: var(--card-bg);
            border-radius: 0.75rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px var(--shadow-light);
            border: 1px solid var(--border-color);
        }

        .info-section h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 1rem;
        }

        .info-section ul {
            list-style: none;
            padding-left: 0;
        }

        .info-section ul li {
            padding: 0.75rem 0;
            color: #495057;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
        }

        .info-section ul li:last-child {
            border-bottom: none;
        }

        .info-section ul li i {
            color: var(--gold);
            margin-right: 0.75rem;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--dark-gold) 0%, var(--gold) 100%);
            color: var(--white);
            padding: 3rem 2rem;
            border-radius: 0.75rem;
            margin: 2rem 0;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            opacity: 0.95;
        }

        .btn-custom {
            background: var(--white);
            color: var(--dark-gold);
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
            font-size: 1rem;
        }

        .btn-custom:hover {
            background: var(--light-bg);
            transform: scale(1.05);
            color: var(--dark-gold);
        }

        /* Footer */
        .footer {
            background-color: var(--gold);
            color: var(--black);
            padding: 1rem;
            margin-top: 1.5rem;
        }

        .footer a {
            color: var(--black);
            text-decoration: none;
            font-weight: 500;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 1.75rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .feature-card {
                padding: 1.25rem;
            }

            .info-section {
                padding: 1.5rem;
            }

            .cta-section {
                padding: 2rem 1.5rem;
            }

            .cta-section h2 {
                font-size: 1.5rem;
            }
        }

        @media (min-width: 992px) {
            .main-content {
                padding-top: 2rem;
                padding-bottom: 2rem;
            }

            .feature-card {
                padding: 2rem;
            }

            .info-section {
                padding: 2.5rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <span class="fw-bold">Cemetery Management System</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="#">Home</a></li>

                    <li class="nav-item"><a class="nav-link" href="../cemeteryMap/cemeteryMap.php">Reservation</a></li>
                    <li class="nav-item"><a class="nav-link" href="../lotReservation/lotReservation.php">History</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="../payment/payment.php">Payment</a></li>
                    <li class="nav-item"><a class="nav-link" href="../burialRecord/burialRecord.php">Burial Record</a>
                    </li>
                    <li class="nav-item"><a class="nav-link"
                            href="../maintenanceServiceRequest/maintenanceServiceRequest.php">Maintenance Request</a>
                    </li>
                </ul>

                <div class="d-lg-none mt-3 pt-3 border-top border-dark-subtle">
                    <div class="d-flex align-items-center mb-2">
                        <span id="user-name-display-mobile" class="fw-bold">User Name</span>
                    </div>
                    <a href="../../auth/login/login.php" id="logoutLinkMobile" class="mobile-logout-link">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>

            <div class="dropdown d-none d-lg-block">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" id="userDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span id="user-name-display-desktop">User Name</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li><a class="dropdown-item" href="../settings/settings.php">
                            <i class="fas fa-cog me-2"></i>Settings
                        </a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="../../auth/login/login.php" id="logoutLinkDesktop">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <!-- Hero Section -->
            <section class="hero-section">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h1>Welcome to Blessed Saint John Memorial</h1>
                        <p class="lead">A peaceful resting place with dignified memorial services and comprehensive lot
                            reservation options for your loved ones.</p>
                    </div>
                </div>
            </section>

            <!-- About Section -->
            <section class="mb-4">
                <h2 class="section-title">About Cemetery Lot Acquisition</h2>
                <p class="section-subtitle">Secure a final resting place with peace of mind</p>

                <div class="info-section">
                    <h2><i class="fas fa-info-circle me-2"></i>What is Cemetery Lot Acquisition?</h2>
                    <p>Cemetery lot acquisition is the process of selecting and acquiring a burial plot for future
                        needs. It provides peace of mind and assurance to your family that there is a designated place
                        prepared for your loved ones.</p>
                </div>
            </section>

            <!-- Features Section -->
            <section class="mb-4">
                <h2 class="section-title">Services and Features</h2>
                <p class="section-subtitle">Comprehensive services for all your needs</p>

                <div class="row">
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <h3>Interactive Cemetery Map</h3>
                            <p>Easily select lot locations using our interactive map. View available lots, pricing, and
                                exact cemetery locations.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <h3>Online Reservation</h3>
                            <p>Reserve a lot anytime, anywhere. The online reservation process is convenient,
                                hassle-free, and secure.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <h3>Flexible Payment</h3>
                            <p>Multiple payment options and installment plans available. We offer flexible payment terms
                                that fit your budget.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <h3>Burial Records</h3>
                            <p>Secure and organized burial records management system. Access information easily at any
                                time.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-tools"></i>
                            </div>
                            <h3>Maintenance Services</h3>
                            <p>Regular maintenance and upkeep of burial lots. Request maintenance services online for
                                your convenience.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3>24/7 Support</h3>
                            <p>We're always ready to help. Our dedicated support team is available for all your
                                questions and needs.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Benefits Section -->
            <section class="mb-4">
                <div class="info-section">
                    <h2><i class="fas fa-star me-2"></i>Benefits of Reservation</h2>
                    <ul>
                        <li><i class="fas fa-check-circle"></i> <strong>Peace of Mind</strong> - Ensure a designated
                            place is ready for your family</li>
                        <li><i class="fas fa-check-circle"></i> <strong>Price Lock</strong> - Lock in today's prices, no
                            future increases</li>
                        <li><i class="fas fa-check-circle"></i> <strong>Prime Location</strong> - Choose the best
                            cemetery locations</li>
                        <li><i class="fas fa-check-circle"></i> <strong>Family Planning</strong> - Reserve multiple lots
                            for the entire family</li>
                        <li><i class="fas fa-check-circle"></i> <strong>No Rush Decisions</strong> - No need to make
                            rushed decisions during difficult times</li>
                    </ul>
                </div>
            </section>

            <!-- How It Works Section -->
            <section class="mb-4">
                <h2 class="section-title">How to Reserve?</h2>
                <p class="section-subtitle">Simple and easy process</p>

                <div class="row">
                    <div class="col-md-3">
                        <div class="feature-card text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h3>1. Register</h3>
                            <p>Create an account in our system</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="feature-card text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-search-location"></i>
                            </div>
                            <h3>2. Choose a Lot</h3>
                            <p>Browse the cemetery map and select a lot</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="feature-card text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-file-signature"></i>
                            </div>
                            <h3>3. Fill Details</h3>
                            <p>Complete the reservation form</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="feature-card text-center">
                            <div class="feature-icon mx-auto">
                                <i class="fas fa-money-check-alt"></i>
                            </div>
                            <h3>4. Payment</h3>
                            <p>Pay and confirm your reservation</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="cta-section">
                <h2>Ready to Reserve?</h2>
                <p>Start now and ensure a dignified resting place for your loved ones</p>
                <a href="../cemeteryMap/cemeteryMap.php" class="btn btn-custom btn-lg">
                    <i class="fas fa-calendar-alt me-2"></i>Reserve a Lot Now
                </a>
            </section>

            <!-- Contact Section -->
            <section class="mb-4">
                <div class="info-section">
                    <h2><i class="fas fa-phone-alt me-2"></i>Have Questions?</h2>
                    <p>Don't hesitate to contact us. We're ready to help and answer all your questions about lot
                        reservation and our services.</p>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <h5><i class="fas fa-envelope me-2"></i>Email</h5>
                            <p><a href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a></p>
                        </div>
                        <div class="col-md-4">
                            <h5><i class="fas fa-phone me-2"></i>Phone</h5>
                            <p><a href="tel:+639978442421">+63 997 844 2421</a></p>
                        </div>
                        <div class="col-md-4">
                            <h5><i class="fas fa-clock me-2"></i>Office Hours</h5>
                            <p>Monday - Sunday<br>7:00 AM - 4:00 PM</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer class="footer text-center">
        <div class="container-fluid">
            <p class="m-0">
                <strong>Blessed Saint John Memorial</strong> | <a
                    href="mailto:saintjohnmp123@gmail.com">saintjohnmp123@gmail.com</a> | <a
                    href="tel:+639978442421">+63 997 844 2421</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>