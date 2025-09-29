<?php
/**
 * Doctors Listing Page
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';
require_once 'app/models/Doctor.php';

// Initialize doctor model
$doctor_model = new Doctor();

// Get all doctors
$doctors_result = $doctor_model->getAllDoctors();
$doctors = $doctors_result['success'] ? $doctors_result['doctors'] : [];

// Handle search
$search_term = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = sanitize_input($_GET['search']);
    $search_result = $doctor_model->searchDoctors($search_term);
    $doctors = $search_result['success'] ? $search_result['doctors'] : [];
}

$page_title = "Find Doctors - Health SaaS";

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
                        <a class="nav-link active" href="doctors.php">Find Doctors</a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <?php if (get_current_user_role() === 'patient'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="patient/dashboard.php">Dashboard</a>
                            </li>
                        <?php elseif (get_current_user_role() === 'doctor'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="doctor/dashboard.php">Dashboard</a>
                            </li>
                        <?php elseif (get_current_user_role() === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">Dashboard</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (is_logged_in()): ?>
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

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h1 class="mb-4">Find Doctors</h1>
                
                <!-- Search Form -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="doctors.php">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="text" class="form-control" name="search" placeholder="Search doctors by name or specialization..." value="<?php echo htmlspecialchars($search_term); ?>">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-2"></i>Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Doctors List -->
                <div class="row">
                    <?php if (!empty($doctors)): ?>
                        <?php foreach ($doctors as $doctor): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <?php if (!empty($doctor['profile_picture'])): ?>
                                                <img src="<?php echo htmlspecialchars($doctor['profile_picture']); ?>" alt="<?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?>" class="rounded-circle" width="100" height="100">
                                            <?php else: ?>
                                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px;">
                                                    <i class="fas fa-user-md fa-3x text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <h5 class="card-title"><?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></h5>
                                        <p class="text-muted"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
                                        
                                        <div class="d-flex justify-content-center align-items-center mb-2">
                                            <i class="fas fa-star text-warning me-1"></i>
                                            <span><?php echo round($doctor['rating'], 1); ?></span>
                                            <span class="text-muted ms-1">(<?php echo $doctor['total_ratings']; ?> ratings)</span>
                                        </div>
                                        
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="fas fa-graduation-cap me-1"></i>
                                                <?php echo htmlspecialchars($doctor['years_of_experience']); ?> years experience
                                            </small>
                                        </p>
                                        
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <i class="fas fa-money-bill-wave me-1"></i>
                                                Consultation fee: <?php echo format_currency($doctor['consultation_fee']); ?>
                                            </small>
                                        </p>
                                        
                                        <?php if (is_logged_in() && get_current_user_role() === 'patient'): ?>
                                            <a href="patient/book-appointment.php?doctor=<?php echo $doctor['user_id']; ?>" class="btn btn-primary w-100">
                                                <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                                            </a>
                                        <?php else: ?>
                                            <a href="login.php" class="btn btn-outline-primary w-100">
                                                <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-md-12">
                            <div class="alert alert-info text-center">
                                <i class="fas fa-info-circle fa-2x mb-3"></i>
                                <h4>No doctors found</h4>
                                <p><?php echo !empty($search_term) ? 'No doctors match your search criteria. Try different keywords.' : 'There are currently no doctors available.'; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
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