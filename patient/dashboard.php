<?php
/**
 * Patient Dashboard
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Appointment.php';
require_once '../../app/models/User.php';

// Check if user has patient role
checkRole('patient');

// Get current user ID
$user_id = get_current_user_id();

// Initialize models
$appointment_model = new Appointment();
$user_model = new User();

// Get upcoming appointments
$upcoming_appointments = $appointment_model->getUpcomingPatientAppointments($user_id);

// Get user profile
$user_profile = $user_model->getUserById($user_id);

$page_title = "Patient Dashboard - Health SaaS";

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
    <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <?php include '../partials/navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../partials/sidebar.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Patient Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Upcoming Appointments</h5>
                                <h2><?php echo count($upcoming_appointments['appointments']); ?></h2>
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Prescriptions</h5>
                                <h2>5</h2>
                                <i class="fas fa-prescription fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Medical Records</h5>
                                <h2>12</h2>
                                <i class="fas fa-file-medical fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Lab Tests</h5>
                                <h2>3</h2>
                                <i class="fas fa-vial fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Appointments -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Upcoming Appointments</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($upcoming_appointments['appointments'])): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Doctor</th>
                                                    <th>Specialization</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($upcoming_appointments['appointments'] as $appointment): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                                                        <td><?php echo format_date($appointment['appointment_date']); ?></td>
                                                        <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php 
                                                                echo $appointment['status'] == 'confirmed' ? 'success' : 
                                                                    ($appointment['status'] == 'pending' ? 'warning' : 'secondary'); ?>">
                                                                <?php echo ucfirst($appointment['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if ($appointment['consultation_type'] == 'video' && $appointment['status'] == 'confirmed' && $appointment['meeting_link']): ?>
                                                                <a href="<?php echo $appointment['meeting_link']; ?>" class="btn btn-sm btn-primary">Join Call</a>
                                                            <?php endif; ?>
                                                            <a href="view-appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p>No upcoming appointments. <a href="book-appointment.php">Book one now</a>.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <a href="book-appointment.php" class="btn btn-primary w-100">
                                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="prescriptions.php" class="btn btn-success w-100">
                                            <i class="fas fa-prescription me-2"></i>View Prescriptions
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="medical-records.php" class="btn btn-info w-100">
                                            <i class="fas fa-file-medical me-2"></i>Medical Records
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="pharmacy.php" class="btn btn-warning w-100">
                                            <i class="fas fa-pills me-2"></i>Pharmacy
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="insurance.php" class="btn btn-secondary w-100">
                                            <i class="fas fa-shield-alt me-2"></i>Insurance
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom JS -->
    <script src="../../public/js/main.js"></script>
</body>
</html>