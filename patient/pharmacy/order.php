<?php
/**
 * Pharmacy Order Page
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Prescription.php';
require_once '../../app/models/Pharmacy.php';
require_once '../../app/models/User.php';

// Check if user has patient role
checkRole('patient');

// Get current user ID
$user_id = get_current_user_id();

// Initialize models
$prescription_model = new Prescription();
$pharmacy_model = new Pharmacy();
$user_model = new User();

// Get prescription ID from URL parameter
$prescription_id = isset($_GET['prescription']) ? (int)$_GET['prescription'] : null;

// Validate prescription
if (!$prescription_id) {
    redirect('prescriptions.php');
}

// Get prescription details
$prescription_result = $prescription_model->getById($prescription_id);
if (!$prescription_result['success'] || $prescription_result['prescription']['patient_id'] != $user_id) {
    redirect('prescriptions.php');
}

$prescription = $prescription_result['prescription'];

// Get user profile for delivery address
$user_profile = $user_model->getUserById($user_id);
$delivery_address = '';
if ($user_profile['success']) {
    $user = $user_profile['user'];
    $delivery_address = $user['address'] . ', ' . $user['city'] . ', ' . $user['state'] . ', ' . $user['country'];
}

// Initialize form variables
$delivery_method = 'delivery';
$delivery_fee = 500.00; // Default delivery fee

// Handle form submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $delivery_method = sanitize_input($_POST['delivery_method']);
        $delivery_address = sanitize_input($_POST['delivery_address']);
        
        // Validation
        if (empty($delivery_address)) {
            $errors[] = 'Delivery address is required.';
        }
        
        // If no validation errors
        if (empty($errors)) {
            // Calculate total amount (prescription fee + delivery fee)
            $prescription_fee = 1000.00; // Default prescription fee
            $total_amount = $prescription_fee + ($delivery_method == 'delivery' ? $delivery_fee : 0);
            
            // Prepare order data
            $order_data = [
                'prescription_id' => $prescription_id,
                'patient_id' => $user_id,
                'delivery_address' => $delivery_address,
                'delivery_method' => $delivery_method,
                'delivery_fee' => $delivery_method == 'delivery' ? $delivery_fee : 0,
                'total_amount' => $total_amount
            ];
            
            // Create pharmacy order
            $result = $pharmacy_model->createOrder($order_data);
            
            if ($result['success']) {
                // Order created successfully
                // Log activity
                log_activity("Patient placed pharmacy order: User ID {$user_id}, Prescription ID {$prescription_id}");
                
                // Show success message and redirect
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Placed',
                        text: 'Your pharmacy order has been placed successfully. You will be notified once it is processed.',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'pharmacy.php';
                        }
                    });
                </script>";
            } else {
                // Order creation failed
                $errors[] = $result['message'];
            }
        }
    }
}

// Generate CSRF token
$csrf_token = generate_csrf_token();

$page_title = "Order Medication - Health SaaS";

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
                    <h1 class="h2">Order Medication</h1>
                </div>

                <!-- Order Form -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Order Details</h5>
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
                                        <label for="prescription_id" class="form-label">Prescription</label>
                                        <input type="text" class="form-control" id="prescription_id" value="Prescription #<?php echo $prescription['id']; ?>" disabled>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="medication" class="form-label">Medication</label>
                                        <input type="text" class="form-control" id="medication" value="<?php echo htmlspecialchars($prescription['medication']); ?>" disabled>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="delivery_method" class="form-label">Delivery Method</label>
                                        <select class="form-select" id="delivery_method" name="delivery_method" required>
                                            <option value="delivery" <?php echo ($delivery_method == 'delivery') ? 'selected' : ''; ?>>Home Delivery (₦<?php echo number_format($delivery_fee, 2); ?>)</option>
                                            <option value="pickup" <?php echo ($delivery_method == 'pickup') ? 'selected' : ''; ?>>Pickup from Pharmacy</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="delivery_address" class="form-label">Delivery Address</label>
                                        <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" required><?php echo htmlspecialchars($delivery_address); ?></textarea>
                                    </div>
                                    
                                    <div class="card bg-light mb-3">
                                        <div class="card-body">
                                            <h5 class="card-title">Order Summary</h5>
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>Prescription Fee:</span>
                                                    <span>₦1,000.00</span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between">
                                                    <span>Delivery Fee:</span>
                                                    <span id="delivery-fee">₦<?php echo number_format($delivery_fee, 2); ?></span>
                                                </li>
                                                <li class="list-group-item d-flex justify-content-between fw-bold">
                                                    <span>Total Amount:</span>
                                                    <span id="total-amount">₦1,500.00</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-shopping-cart me-2"></i>Place Order
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Prescription Preview -->
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Prescription Preview</h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <i class="fas fa-prescription fa-3x text-primary"></i>
                                </div>
                                <h5>Prescription #<?php echo $prescription['id']; ?></h5>
                                <p>
                                    <strong>Doctor:</strong> <?php echo htmlspecialchars($prescription['doctor_first_name'] . ' ' . $prescription['doctor_last_name']); ?><br>
                                    <strong>Date:</strong> <?php echo format_date($prescription['issued_date']); ?><br>
                                </p>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Medication</th>
                                                <th>Dosage</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?php echo htmlspecialchars($prescription['medication']); ?></td>
                                                <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <?php if (!empty($prescription['instructions'])): ?>
                                    <div>
                                        <strong>Instructions:</strong>
                                        <p><?php echo htmlspecialchars($prescription['instructions']); ?></p>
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
    
    <script>
        // Update delivery fee and total amount when delivery method changes
        document.getElementById('delivery_method').addEventListener('change', function() {
            const deliveryMethod = this.value;
            const deliveryFeeElement = document.getElementById('delivery-fee');
            const totalAmountElement = document.getElementById('total-amount');
            
            let deliveryFee = 0;
            if (deliveryMethod === 'delivery') {
                deliveryFee = 500;
            }
            
            const totalAmount = 1000 + deliveryFee;
            
            deliveryFeeElement.textContent = '₦' + deliveryFee.toLocaleString('en-NG', { minimumFractionDigits: 2 });
            totalAmountElement.textContent = '₦' + totalAmount.toLocaleString('en-NG', { minimumFractionDigits: 2 });
        });
    </script>
    
    <?php if (!empty($errors)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Order Failed',
                html: '<?php echo implode('<br>', $errors); ?>'
            });
        </script>
    <?php endif; ?>
</body>
</html>