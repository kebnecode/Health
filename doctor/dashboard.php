<?php
/**
 * Doctor Dashboard
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Appointment.php';
require_once '../../app/models/Doctor.php';

// Check if user has doctor role
checkRole('doctor');

// Get current user ID
$user_id = get_current_user_id();

// Initialize models
$appointment_model = new Appointment();
$doctor_model = new Doctor();

// Get doctor profile
$doctor_profile = $doctor_model->getProfileByUserId($user_id);

// Get upcoming appointments
$upcoming_appointments = $appointment_model->getUpcomingAppointments($user_id);

$page_title = "Doctor Dashboard - Health SaaS";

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
                    <h1 class="h2">Doctor Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Today's Appointments</h5>
                                <h2><?php echo count($upcoming_appointments['appointments']); ?></h2>
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Patients</h5>
                                <h2>124</h2>
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Prescriptions</h5>
                                <h2>42</h2>
                                <i class="fas fa-prescription fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Rating</h5>
                                <h2><?php echo $doctor_profile['success'] ? round($doctor_profile['profile']['rating'], 1) : 'N/A'; ?>/5</h2>
                                <i class="fas fa-star fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Appointments -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Today's Appointments</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($upcoming_appointments['appointments'])): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Patient</th>
                                                    <th>Date</th>
                                                    <th>Time</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($upcoming_appointments['appointments'] as $appointment): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?></td>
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
                                                            <?php if ($appointment['consultation_type'] == 'video' && $appointment['status'] == 'confirmed'): ?>
                                                                <a href="javascript:void(0);" class="btn btn-sm btn-primary" onclick="generateMeeting(<?php echo $appointment['id']; ?>)">Start Call</a>
                                                            <?php endif; ?>
                                                            <a href="view-appointment.php?id=<?php echo $appointment['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p>No upcoming appointments for today.</p>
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
                                        <a href="schedule.php" class="btn btn-primary w-100">
                                            <i class="fas fa-calendar-alt me-2"></i>My Schedule
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="patients.php" class="btn btn-success w-100">
                                            <i class="fas fa-users me-2"></i>My Patients
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="prescriptions.php" class="btn btn-info w-100">
                                            <i class="fas fa-prescription me-2"></i>Prescriptions
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="profile.php" class="btn btn-warning w-100">
                                            <i class="fas fa-user-md me-2"></i>My Profile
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
    
    <script>
        function generateMeeting(appointmentId) {
            Swal.fire({
                title: 'Generate Meeting Link',
                text: 'Would you like to generate a meeting link for this appointment?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Generate',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // In a real application, you would integrate with a video service API
                    // For now, we'll generate a simple link
                    const meetingLink = '<?php echo base_url(); ?>/video-call.php?appointment=' + appointmentId;
                    
                    Swal.fire({
                        title: 'Meeting Link Generated',
                        html: 'Share this link with your patient:<br><br>' +
                              '<a href="' + meetingLink + '" target="_blank">' + meetingLink + '</a><br><br>' +
                              '<button class="btn btn-primary" onclick="copyToClipboard(\'' + meetingLink + '\')">Copy Link</button>',
                        icon: 'success'
                    });
                }
            });
        }
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire('Copied!', 'Meeting link copied to clipboard', 'success');
            });
        }
    </script>
</body>
</html>