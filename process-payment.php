<?php
/**
 * Payment Processing Page
 */

// Include configuration and middleware
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';
require_once 'app/middleware/auth.php';
require_once 'app/models/Appointment.php';
require_once 'app/models/Payment.php';
require_once 'app/models/Doctor.php';
require_once 'app/models/User.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Get appointment ID from URL parameter
$appointment_id = isset($_GET['appointment']) ? (int)$_GET['appointment'] : null;

// Validate appointment
if (!$appointment_id) {
    redirect('index.php');
}

// Initialize models
$appointment_model = new Appointment();
$payment_model = new Payment();
$doctor_model = new Doctor();
$user_model = new User();

// Get appointment details
$appointment_result = $appointment_model->getById($appointment_id);
if (!$appointment_result['success']) {
    redirect('index.php');
}

$appointment = $appointment_result['appointment'];

// Check if user is authorized to pay for this appointment
$user_id = get_current_user_id();
if ($appointment['patient_id'] != $user_id) {
    redirect('index.php');
}

// Check if appointment is already paid
if ($appointment['payment_status'] == 'paid') {
    redirect('patient/appointments.php');
}

// Get doctor profile for consultation fee
$doctor_profile_result = $doctor_model->getProfileByUserId($appointment['doctor_id']);
$consultation_fee = 5000.00; // Default fee
if ($doctor_profile_result['success']) {
    $consultation_fee = $doctor_profile_result['profile']['consultation_fee'];
}

// Get user details
$user_result = $user_model->getUserById($user_id);
$user = null;
if ($user_result['success']) {
    $user = $user_result['user'];
}

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $payment_method = sanitize_input($_POST['payment_method']);
        
        // Validation
        if (empty($payment_method)) {
            $errors[] = 'Please select a payment method.';
        }
        
        // If no validation errors
        if (empty($errors)) {
            // Generate a random transaction ID
            $transaction_id = 'txn_' . generate_random_string(10);
            
            // Prepare payment data
            $payment_data = [
                'user_id' => $user_id,
                'appointment_id' => $appointment_id,
                'amount' => $consultation_fee,
                'currency' => 'NGN',
                'payment_method' => $payment_method,
                'transaction_id' => $transaction_id,
                'status' => 'pending'
            ];
            
            // Create payment record
            $payment_result = $payment_model->create($payment_data);
            
            if ($payment_result['success']) {
                // Log activity
                log_activity("Patient initiated payment: User ID {$user_id}, Appointment ID {$appointment_id}, Amount {$consultation_fee}, Method {$payment_method}");
                
                // Redirect to payment gateway
                if ($payment_method == 'paystack') {
                    // Include Paystack library
                    require_once 'app/libraries/Paystack.php';
                    
                    $paystack = new Paystack();
                    
                    $data = [
                        'email' => $user['email'],
                        'name' => $user['first_name'] . ' ' . $user['last_name'],
                        'amount' => $consultation_fee,
                        'reference' => $transaction_id,
                        'callback_url' => base_url('paystack-webhook.php')
                    ];
                    
                    $response = $paystack->initializeTransaction($data);
                    
                    if ($response['status']) {
                        // Redirect to Paystack payment page
                        redirect($response['data']['authorization_url']);
                    } else {
                        $errors[] = 'Failed to initialize Paystack payment. Please try again.';
                    }
                } elseif ($payment_method == 'monnify') {
                    // Include Monnify library
                    require_once 'app/libraries/Monnify.php';
                    
                    $monnify = new Monnify();
                    
                    $data = [
                        'email' => $user['email'],
                        'name' => $user['first_name'] . ' ' . $user['last_name'],
                        'phone' => $user['phone'],
                        'amount' => $consultation_fee,
                        'reference' => $transaction_id,
                        'description' => 'Health SaaS Consultation Fee',
                        'callback_url' => base_url('monnify-webhook.php')
                    ];
                    
                    $response = $monnify->initializeTransaction($data);
                    
                    if ($response['requestSuccessful']) {
                        // Redirect to Monnify payment page
                        redirect($response['responseBody']['checkoutUrl']);
                    } else {
                        $errors[] = 'Failed to initialize Monnify payment. Please try again.';
                    }
                } else {
                    $errors[] = 'Invalid payment method selected.';
                }
            } else {
                // Payment creation failed
                $errors[] = $payment_result['message'];
            }
        }
    }
}

// Generate CSRF token
$csrf_token = generate_csrf_token();

$page_title = "Process Payment - Health SaaS";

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
    <?php include 'partials/navbar.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="mb-4">Process Payment</h1>
                
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Payment Details</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <div><?php echo $error; ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6>Appointment Details</h6>
                                <p>
                                    <strong>Doctor:</strong> <?php echo htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']); ?><br>
                                    <strong>Date:</strong> <?php echo format_date($appointment['appointment_date']); ?><br>
                                    <strong>Time:</strong> <?php echo htmlspecialchars($appointment['appointment_time']); ?><br>
                                    <strong>Type:</strong> <?php echo ucfirst($appointment['consultation_type']); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6>Payment Summary</h6>
                                <table class="table">
                                    <tr>
                                        <td>Consultation Fee:</td>
                                        <td class="text-end"><?php echo format_currency($consultation_fee); ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Amount:</strong></td>
                                        <td class="text-end"><strong><?php echo format_currency($consultation_fee); ?></strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Select Payment Method</label>
                                <select class="form-select" id="payment_method" name="payment_method" required>
                                    <option value="">Choose a payment method</option>
                                    <option value="paystack">Paystack</option>
                                    <option value="monnify">Monnify</option>
                                </select>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-credit-card me-2"></i>Pay Now
                                </button>
                            </div>
                        </form>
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
    
    <?php if (!empty($errors)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Payment Failed',
                html: '<?php echo implode('<br>', $errors); ?>'
            });
        </script>
    <?php endif; ?>
</body>
</html>