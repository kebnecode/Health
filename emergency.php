<?php
/**
 * Emergency Contact Page
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';

$page_title = "Emergency Services - Health SaaS";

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
                        <a class="nav-link active" href="emergency.php">Emergency</a>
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
                <h1 class="mb-4">Emergency Services</h1>
                
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h4 class="alert-heading">Medical Emergency?</h4>
                        <p class="mb-0">If you are experiencing a medical emergency, please call your local emergency number immediately.</p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-ambulance fa-3x text-danger"></i>
                                </div>
                                <h5 class="card-title">Emergency Ambulance</h5>
                                <p class="card-text">Call for immediate medical assistance and transportation to the nearest hospital.</p>
                                <a href="tel:112" class="btn btn-danger btn-lg">
                                    <i class="fas fa-phone-alt me-2"></i>Call 112
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-hospital fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title">Nearest Hospital</h5>
                                <p class="card-text">Find the closest hospital with emergency services in your area.</p>
                                <button class="btn btn-primary btn-lg" onclick="findNearestHospital()">
                                    <i class="fas fa-map-marker-alt me-2"></i>Find Hospital
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Emergency Contacts</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>Phone Number</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="fas fa-ambulance me-2 text-danger"></i> Emergency Services</td>
                                        <td><a href="tel:112" class="btn btn-danger btn-sm">112</a></td>
                                        <td>National emergency number for police, fire, and medical emergencies</td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-hospital me-2 text-primary"></i> General Hospital</td>
                                        <td><a href="tel:+23412345678" class="btn btn-outline-primary btn-sm">+234 123 456 78</a></td>
                                        <td>24/7 emergency medical care</td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-heartbeat me-2 text-success"></i> Cardiac Emergency</td>
                                        <td><a href="tel:+23412345679" class="btn btn-outline-success btn-sm">+234 123 456 79</a></td>
                                        <td>Specialized cardiac care center</td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-baby me-2 text-info"></i> Maternity Emergency</td>
                                        <td><a href="tel:+23412345680" class="btn btn-outline-info btn-sm">+234 123 456 80</a></td>
                                        <td>Emergency obstetrics and gynecology services</td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-pills me-2 text-warning"></i> Poison Control</td>
                                        <td><a href="tel:+23412345681" class="btn btn-outline-warning btn-sm">+234 123 456 81</a></td>
                                        <td>24/7 poison information and treatment advice</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Emergency Preparedness Tips</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <h6><i class="fas fa-first-aid me-2 text-danger"></i> First Aid Kit</h6>
                                <p>Keep a well-stocked first aid kit accessible at home and in your car.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6><i class="fas fa-user-md me-2 text-primary"></i> Emergency Contacts</h6>
                                <p>Keep a list of emergency contacts and medical information easily accessible.</p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <h6><i class="fas fa-map-marked-alt me-2 text-success"></i> Know Your Location</h6>
                                <p>Be aware of your exact address and the nearest hospital location.</p>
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
    
    <script>
        function findNearestHospital() {
            Swal.fire({
                title: 'Find Nearest Hospital',
                html: '<p>Enter your location to find the nearest hospital:</p>' +
                      '<input type="text" id="location" class="swal2-input" placeholder="Your address or landmark">',
                showCancelButton: true,
                confirmButtonText: 'Find Hospital',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    const location = document.getElementById('location').value;
                    if (!location) {
                        Swal.showValidationMessage('Please enter your location');
                    }
                    return location;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Nearest Hospital',
                        html: '<p>The nearest hospital to "' + result.value + '" is:</p>' +
                              '<h5>General Hospital</h5>' +
                              '<p>123 Medical Avenue, Health City</p>' +
                              '<p>Distance: 2.5 km | ETA: 10 minutes</p>' +
                              '<a href="https://maps.google.com" target="_blank" class="btn btn-primary">View on Map</a>',
                        icon: 'info'
                    });
                }
            });
        }
    </script>
</body>
</html>