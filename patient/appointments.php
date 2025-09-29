<?php
/**
 * Patient Appointments Page
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Appointment.php';
require_once '../../app/models/Doctor.php';

// Check if user has patient role
checkRole('patient');

// Get current user ID
$user_id = get_current_user_id();

// Initialize models
$appointment_model = new Appointment();
$doctor_model = new Doctor();

// Get all appointments for the patient
$appointments_result = $appointment_model->getByPatientId($user_id);
$appointments = $appointments_result['success'] ? $appointments_result['appointments'] : [];

$page_title = "My Appointments - Health SaaS";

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
    <?php include '../../partials/navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include '../../partials/sidebar.php'; ?>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">My Appointments</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="book-appointment.php" class="btn btn-primary">
                            <i class="fas fa-calendar-plus me-2"></i>Book New Appointment
                        </a>
                    </div>
                </div>

                <!-- Appointments List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Appointment History</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($appointments)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Doctor</th>
                                                    <th>Specialization</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                    <th>Type</th>
                                                    <th>Status</th>
                                                    <th>Payment</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($appointments as $appointment): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']); ?></td>
                                                        <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                                                        <td><?php echo format_date($appointment['appointment_date']); ?></td>
                                                        <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $appointment['consultation_type'] == 'video' ? 'primary' : 'secondary'; ?>">
                                                                <?php echo ucfirst($appointment['consultation_type']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php 
                                                                echo $appointment['status'] == 'confirmed' ? 'success' : 
                                                                    ($appointment['status'] == 'completed' ? 'info' : 
                                                                        ($appointment['status'] == 'cancelled' ? 'danger' : 'warning')); ?>">
                                                                <?php echo ucfirst($appointment['status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php 
                                                                echo $appointment['payment_status'] == 'paid' ? 'success' : 
                                                                    ($appointment['payment_status'] == 'failed' ? 'danger' : 'warning'); ?>">
                                                                <?php echo ucfirst($appointment['payment_status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if ($appointment['consultation_type'] == 'video' && $appointment['status'] == 'confirmed' && $appointment['meeting_link']): ?>
                                                                <a href="<?php echo $appointment['meeting_link']; ?>" class="btn btn-sm btn-primary" target="_blank">Join Call</a>
                                                            <?php endif; ?>
                                                            <a href="view-appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-calendar fa-3x text-muted mb-3"></i>
                                        <h4>No appointments found</h4>
                                        <p>You haven't booked any appointments yet.</p>
                                        <a href="book-appointment.php" class="btn btn-primary">
                                            <i class="fas fa-calendar-plus me-2"></i>Book Your First Appointment
                                        </a>
                                    </div>
                                <?php endif; ?>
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