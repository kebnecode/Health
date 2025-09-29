<?php
/**
 * Patient Prescriptions Page
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Prescription.php';

// Check if user has patient role
checkRole('patient');

// Get current user ID
$user_id = get_current_user_id();

// Initialize model
$prescription_model = new Prescription();

// Get all prescriptions for the patient
$prescriptions_result = $prescription_model->getByPatientId($user_id);
$prescriptions = $prescriptions_result['success'] ? $prescriptions_result['prescriptions'] : [];

$page_title = "My Prescriptions - Health SaaS";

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
                    <h1 class="h2">My Prescriptions</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="pharmacy.php" class="btn btn-primary">
                            <i class="fas fa-pills me-2"></i>Order Medications
                        </a>
                    </div>
                </div>

                <!-- Prescriptions List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Prescription History</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($prescriptions)): ?>
                                    <?php foreach ($prescriptions as $prescription): ?>
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h5 class="card-title">Prescription #<?php echo $prescription['id']; ?></h5>
                                                        <p class="card-text">
                                                            <strong>Doctor:</strong> <?php echo htmlspecialchars($prescription['doctor_first_name'] . ' ' . $prescription['doctor_last_name']); ?><br>
                                                            <strong>Date:</strong> <?php echo format_date($prescription['appointment_date']); ?><br>
                                                            <strong>Issued:</strong> <?php echo format_date($prescription['issued_date']); ?>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <?php if ($prescription['is_delivered']): ?>
                                                            <span class="badge bg-success">Delivered</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-warning">Pending Delivery</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>Medication</th>
                                                                <th>Dosage</th>
                                                                <th>Frequency</th>
                                                                <th>Duration</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td><?php echo htmlspecialchars($prescription['medication']); ?></td>
                                                                <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                                                                <td><?php echo htmlspecialchars($prescription['frequency']); ?></td>
                                                                <td><?php echo htmlspecialchars($prescription['duration']); ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                
                                                <?php if (!empty($prescription['instructions'])): ?>
                                                    <div class="mb-3">
                                                        <strong>Instructions:</strong>
                                                        <p><?php echo htmlspecialchars($prescription['instructions']); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <div class="d-flex justify-content-between">
                                                    <a href="print-prescription.php?id=<?php echo $prescription['id']; ?>" class="btn btn-outline-primary" target="_blank">
                                                        <i class="fas fa-print me-2"></i>Print
                                                    </a>
                                                    <?php if (!$prescription['is_delivered']): ?>
                                                        <a href="pharmacy/order.php?prescription=<?php echo $prescription['id']; ?>" class="btn btn-primary">
                                                            <i class="fas fa-truck me-2"></i>Order Medication
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-prescription fa-3x text-muted mb-3"></i>
                                        <h4>No prescriptions found</h4>
                                        <p>You don't have any prescriptions yet.</p>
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