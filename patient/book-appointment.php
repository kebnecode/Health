<?php
/**
 * Book Appointment Page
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

// Get doctor ID from URL parameter if provided
$selected_doctor_id = isset($_GET['doctor']) ? (int)$_GET['doctor'] : null;

// Get all doctors
$doctors_result = $doctor_model->getAllDoctors();
$doctors = $doctors_result['success'] ? $doctors_result['doctors'] : [];

// Initialize form variables
$doctor_id = $selected_doctor_id;
$appointment_date = '';
$appointment_time = '';
$reason = '';
$consultation_type = 'in-person';

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $doctor_id = (int)$_POST['doctor_id'];
        $appointment_date = sanitize_input($_POST['appointment_date']);
        $appointment_time = sanitize_input($_POST['appointment_time']);
        $reason = sanitize_input($_POST['reason']);
        $consultation_type = sanitize_input($_POST['consultation_type']);
        
        // Validation
        if (empty($doctor_id)) {
            $errors[] = 'Please select a doctor.';
        }
        
        if (empty($appointment_date)) {
            $errors[] = 'Appointment date is required.';
        } elseif (strtotime($appointment_date) < strtotime(date('Y-m-d'))) {
            $errors[] = 'Appointment date cannot be in the past.';
        }
        
        if (empty($appointment_time)) {
            $errors[] = 'Appointment time is required.';
        }
        
        if (empty($reason)) {
            $errors[] = 'Reason for appointment is required.';
        }
        
        // If no validation errors
        if (empty($errors)) {
            // Prepare appointment data
            $appointment_data = [
                'patient_id' => $user_id,
                'doctor_id' => $doctor_id,
                'appointment_date' => $appointment_date,
                'appointment_time' => $appointment_time,
                'reason' => $reason,
                'consultation_type' => $consultation_type
            ];
            
            // Create appointment
            $result = $appointment_model->create($appointment_data);
            
            if ($result['success']) {
                // Appointment created successfully
                // Log activity
                log_activity("Patient booked appointment: User ID {$user_id}, Doctor ID {$doctor_id}");
                
                // Show success message and redirect to payment page
                $appointment_id = $result['appointment_id'];
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Appointment Booked',
                        text: 'Your appointment has been booked successfully. You will now be redirected to the payment page.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '../process-payment.php?appointment=' + {$appointment_id};
                        }
                    });
                </script>";
            } else {
                // Appointment creation failed
                $errors[] = $result['message'];
            }
        }
    }
}

// Generate CSRF token
$csrf_token = generate_csrf_token();

$page_title = "Book Appointment - Health SaaS";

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
                    <h1 class="h2">Book Appointment</h1>
                </div>

                <!-- Booking Form -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Appointment Details</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($errors)): ?>
                                    <div class="alert alert-danger">
                                        <?php foreach ($errors as $error): ?>
                                            <div><?php echo $error; ?></div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    
                                    <div class="mb-3">
                                        <label for="doctor_id" class="form-label">Select Doctor</label>
                                        <select class="form-select" id="doctor_id" name="doctor_id" required>
                                            <option value="">Choose a doctor</option>
                                            <?php foreach ($doctors as $doctor): ?>
                                                <option value="<?php echo $doctor['user_id']; ?>" <?php echo ($doctor_id == $doctor['user_id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name'] . ' - ' . $doctor['specialization']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="appointment_date" class="form-label">Appointment Date</label>
                                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" value="<?php echo htmlspecialchars($appointment_date); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="appointment_time" class="form-label">Appointment Time</label>
                                                <input type="time" class="form-control" id="appointment_time" name="appointment_time" value="<?php echo htmlspecialchars($appointment_time); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="consultation_type" class="form-label">Consultation Type</label>
                                        <select class="form-select" id="consultation_type" name="consultation_type" required>
                                            <option value="in-person" <?php echo ($consultation_type == 'in-person') ? 'selected' : ''; ?>>In-Person</option>
                                            <option value="video" <?php echo ($consultation_type == 'video') ? 'selected' : ''; ?>>Video Call</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="reason" class="form-label">Reason for Appointment</label>
                                        <textarea class="form-control" id="reason" name="reason" rows="4" required><?php echo htmlspecialchars($reason); ?></textarea>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Doctor Info -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Doctor Information</h5>
                            </div>
                            <div class="card-body">
                                <div id="doctor-info">
                                    <?php if ($selected_doctor_id): ?>
                                        <?php 
                                        $doctor_info = $doctor_model->getProfileByUserId($selected_doctor_id);
                                        if ($doctor_info['success']):
                                            $doctor = $doctor_info['profile'];
                                        ?>
                                            <div class="text-center">
                                                <?php if (!empty($doctor['profile_picture'])): ?>
                                                    <img src="<?php echo htmlspecialchars($doctor['profile_picture']); ?>" alt="<?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?>" class="rounded-circle mb-3" width="100" height="100">
                                                <?php else: ?>
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                                                        <i class="fas fa-user-md fa-3x text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <h5><?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></h5>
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
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-center text-muted">Select a doctor to see their information.</p>
                                    <?php endif; ?>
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
    
    <?php if (!empty($errors)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Booking Failed',
                html: '<?php echo implode('<br>', $errors); ?>'
            });
        </script>
    <?php endif; ?>
</body>
</html>