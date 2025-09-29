<?php
/**
 * Main Index File
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';

// Check if user is logged in
$is_logged_in = is_logged_in();
$user_role = get_current_user_role();

// Set page title
$page_title = "Health SaaS - Telemedicine & Hospital Management System";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-heartbeat"></i> Health SaaS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="doctors.php">Find Doctors</a>
                    </li>
                    <?php if ($is_logged_in): ?>
                        <?php if ($user_role === 'patient'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="appointments.php">My Appointments</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="prescriptions.php">My Prescriptions</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="pharmacy.php">Pharmacy</a>
                            </li>
                        <?php elseif ($user_role === 'doctor'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="doctor/dashboard.php">Doctor Dashboard</a>
                            </li>
                        <?php elseif ($user_role === 'nurse'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="nurse/dashboard.php">Nurse Dashboard</a>
                            </li>
                        <?php elseif ($user_role === 'pharmacist'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="pharmacy/dashboard.php">Pharmacy Dashboard</a>
                            </li>
                        <?php elseif ($user_role === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">Admin Dashboard</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['first_name']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Your Health, Our Priority</h1>
                    <p class="lead">Access quality healthcare services from the comfort of your home or visit our partner hospitals and clinics.</p>
                    <div class="mt-4">
                        <?php if (!$is_logged_in): ?>
                            <a href="register.php" class="btn btn-primary btn-lg me-2">Get Started</a>
                        <?php else: ?>
                            <?php if ($user_role === 'patient'): ?>
                                <a href="appointments.php" class="btn btn-primary btn-lg me-2">Book Appointment</a>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a href="doctors.php" class="btn btn-outline-primary btn-lg">Find Doctors</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="public/images/hero-image.jpg" alt="Healthcare" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Features</h2>
                <p class="text-muted">Comprehensive healthcare solutions for everyone</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="fas fa-video fa-2x"></i>
                            </div>
                            <h5 class="card-title">Video Consultations</h5>
                            <p class="card-text">Connect with doctors through secure video calls from anywhere.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                            <h5 class="card-title">Appointment Scheduling</h5>
                            <p class="card-text">Book appointments with doctors at your convenience.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="fas fa-prescription fa-2x"></i>
                            </div>
                            <h5 class="card-title">Online Prescriptions</h5>
                            <p class="card-text">Get prescriptions and order medicines online with delivery.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="fas fa-file-medical fa-2x"></i>
                            </div>
                            <h5 class="card-title">Medical Records</h5>
                            <p class="card-text">Access and manage your medical records securely.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="fas fa-robot fa-2x"></i>
                            </div>
                            <h5 class="card-title">AI Chatbot</h5>
                            <p class="card-text">Get instant first aid and symptom checking with our AI assistant.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 text-center">
                        <div class="card-body">
                            <div class="feature-icon bg-primary text-white rounded-circle mx-auto mb-3">
                                <i class="fas fa-hospital fa-2x"></i>
                            </div>
                            <h5 class="card-title">Hospital Management</h5>
                            <p class="card-text">Comprehensive management system for hospitals and clinics.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How It Works</h2>
                <p class="text-muted">Simple steps to access healthcare services</p>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">1</div>
                        <h5>Register</h5>
                        <p>Create your account and complete your profile</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">2</div>
                        <h5>Find Doctor</h5>
                        <p>Browse and select from our verified doctors</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">3</div>
                        <h5>Book Appointment</h5>
                        <p>Schedule a consultation at your convenience</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="text-center">
                        <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3">4</div>
                        <h5>Get Treatment</h5>
                        <p>Receive consultation and follow-up care</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-heartbeat"></i> Health SaaS</h5>
                    <p>Your trusted partner for comprehensive healthcare services.</p>
                    <div class="social-icons">
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="doctors.php" class="text-white">Find Doctors</a></li>
                        <li><a href="about.php" class="text-white">About Us</a></li>
                        <li><a href="contact.php" class="text-white">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Telemedicine</a></li>
                        <li><a href="#" class="text-white">Medical Records</a></li>
                        <li><a href="#" class="text-white">Prescriptions</a></li>
                        <li><a href="#" class="text-white">Lab Tests</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Health St, Medical City</li>
                        <li><i class="fas fa-phone me-2"></i> +234 123 456 7890</li>
                        <li><i class="fas fa-envelope me-2"></i> info@healthsaas.com</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 Health SaaS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom JS -->
    <script src="public/js/main.js"></script>
</body>
</html>