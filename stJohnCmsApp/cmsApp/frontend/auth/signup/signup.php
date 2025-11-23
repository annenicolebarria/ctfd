<?php
// Disable account creation - only admin/secretary can create accounts
header("Location: ../login/login.php");
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Blessed Saint John Memorial Gardens - Create Account</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <!-- Custom CSS -->
    <link rel="stylesheet" href="signup.css" />
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-warning sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Blessed Saint John Memorial Gardens</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../login/login.php#login">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="../login/login.php#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Join</a></li>
                    <li class="nav-item"><a class="nav-link" href="../login/login.php#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="../login/login.php#appointment">Appointment</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main id="signup">
        <div class="signup-box">
            <h2 class="text-center mb-4">Create a <span class="text-warning">New Account</span></h2>
            
            <!-- The ID "signupForm" is critical -->
            <form id="signupForm">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <input type="text" id="firstName" name="firstName" class="form-control" placeholder="First Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" id="lastName" name="lastName" class="form-control" placeholder="Last Name" required>
                    </div>
                </div>

                <div class="mb-3">
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email Address" required>
                </div>

                <div class="mb-3">
                    <input type="tel" id="contactNumber" name="contactNumber" class="form-control" placeholder="Phone Number (09xxxxxxxxx)" required>
                </div>

                <div class="mb-3 position-relative">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                    <i class="bi bi-eye-slash password-toggle-icon"></i>
                </div>

                <div class="mb-4 position-relative">
                    <input type="password" id="confirmPassword" name="confirmPassword" class="form-control" placeholder="Confirm Password" required>
                    <i class="bi bi-eye-slash password-toggle-icon"></i>
                </div>

                <h5 class="emergency-contact-header">Emergency Contact</h5>
                <div class="mb-3">
                    <input type="text" id="emergencyContactName" name="emergencyContactName" class="form-control" placeholder="Full Name" required>
                </div>

                <div class="mb-4">
                    <input type="tel" id="emergencyContactNumber" name="emergencyContactNumber" class="form-control" placeholder="Phone Number" required>
                </div>
                
                <button type="submit" class="btn btn-warning w-100 fw-bold">Create Account</button>

                <p class="text-center mt-3 small">Already a Member? <a href="../login/login.php">Log In</a></p>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center py-3">
        &copy; 2025 Blessed Saint John Memorial Gardens. All Rights Reserved.
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="signup.js"></script>
</body>
</html>