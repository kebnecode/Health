<?php
/**
 * About Page
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';

$page_title = "About Us - Health SaaS";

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
                    <li class="nav-item">
                        <a class="nav-link" href="chatbot.php">AI Health Assistant</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="emergency.php">Emergency</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['first_name']; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <?php if (get_current_user_role() === 'patient'): ?>
                                    <li><a class="dropdown-item" href="patient/dashboard.php">Dashboard</a></li>
                                <?php elseif (get_current_user_role() === 'doctor'): ?>
                                    <li><a class="dropdown-item" href="doctor/dashboard.php">Dashboard</a></li>
                                <?php elseif (get_current_user_role() === 'admin'): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Dashboard</a></li>
                                <?php endif; ?>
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

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h1 class="mb-4">About Health SaaS</h1>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h3>Our Mission</h3>
                                <p>Health SaaS is dedicated to revolutionizing healthcare delivery by providing accessible, affordable, and quality healthcare services to everyone, everywhere. We believe that technology can bridge the gap between patients and healthcare providers, making healthcare more efficient and effective.</p>
                                
                                <h3>Our Vision</h3>
                                <p>We envision a world where quality healthcare is just a click away. Our platform aims to connect patients with healthcare professionals seamlessly, providing tools and resources that empower individuals to take control of their health and well-being.</p>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light p-4 rounded">
                                    <h3>Why Choose Health SaaS?</h3>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Comprehensive Care:</strong> From telemedicine to hospital management</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Expert Doctors:</strong> Verified healthcare professionals</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Secure Platform:</strong> HIPAA-compliant data protection</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>24/7 Support:</strong> Round-the-clock customer service</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Affordable:</strong> Competitive pricing for all services</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> <strong>Convenient:</strong> Access healthcare from anywhere</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-user-md fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title">Expert Doctors</h5>
                                <p class="card-text">Our platform connects you with verified, experienced healthcare professionals across various specialties.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-video fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title">Telemedicine</h5>
                                <p class="card-text">Access quality healthcare from the comfort of your home through secure video consultations.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-hospital fa-3x text-info"></i>
                                </div>
                                <h5 class="card-title">Hospital Management</h5>
                                <p class="card-text">Streamlined hospital operations with our comprehensive management system.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Our Team</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                        <i class="fas fa-user-md fa-3x text-muted"></i>
                                    </div>
                                    <h6>Dr. Jane Smith</h6>
                                    <p class="text-muted">Chief Medical Officer</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                        <i class="fas fa-laptop-code fa-3x text-muted"></i>
                                    </div>
                                    <h6>John Doe</h6>
                                    <p class="text-muted">CTO</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                        <i class="fas fa-user-tie fa-3x text-muted"></i>
                                    </div>
                                    <h6>Sarah Johnson</h6>
                                    <p class="text-muted">COO</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="text-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                        <i class="fas fa-headset fa-3x text-muted"></i>
                                    </div>
                                    <h6>Michael Brown</h6>
                                    <p class="text-muted">Customer Success</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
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