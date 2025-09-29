<?php
/**
 * Pharmacy Dashboard
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Pharmacy.php';
require_once '../../app/models/Prescription.php';

// Check if user has pharmacist role
checkRole('pharmacist');

// Initialize models
$pharmacy_model = new Pharmacy();
$prescription_model = new Prescription();

// Get pending orders
$pending_orders = $pharmacy_model->getPendingOrders();

// Get undelivered prescriptions
$undelivered_prescriptions = $prescription_model->getUndeliveredPrescriptions();

$page_title = "Pharmacy Dashboard - Health SaaS";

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
                    <h1 class="h2">Pharmacy Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Pending Orders</h5>
                                <h2><?php echo count($pending_orders['orders']); ?></h2>
                                <i class="fas fa-hourglass-half fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Processing Orders</h5>
                                <h2>8</h2>
                                <i class="fas fa-sync fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Delivered Today</h5>
                                <h2>15</h2>
                                <i class="fas fa-truck fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Undelivered Prescriptions</h5>
                                <h2><?php echo count($undelivered_prescriptions['prescriptions']); ?></h2>
                                <i class="fas fa-prescription fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Orders -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Pending Orders</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($pending_orders['orders'])): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Patient</th>
                                                    <th>Order Date</th>
                                                    <th>Total Amount</th>
                                                    <th>Delivery Method</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pending_orders['orders'] as $order): ?>
                                                    <tr>
                                                        <td><?php echo $order['id']; ?></td>
                                                        <td><?php echo htmlspecialchars($order['patient_first_name'] . ' ' . $order['patient_last_name']); ?></td>
                                                        <td><?php echo format_date($order['created_at'], DATETIME_FORMAT); ?></td>
                                                        <td><?php echo format_currency($order['total_amount']); ?></td>
                                                        <td><?php echo ucfirst($order['delivery_method']); ?></td>
                                                        <td>
                                                            <a href="view-order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">Process</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p>No pending orders.</p>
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
                                        <a href="orders.php" class="btn btn-primary w-100">
                                            <i class="fas fa-list me-2"></i>All Orders
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="prescriptions.php" class="btn btn-success w-100">
                                            <i class="fas fa-prescription me-2"></i>Prescriptions
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="inventory.php" class="btn btn-info w-100">
                                            <i class="fas fa-boxes me-2"></i>Inventory
                                        </a>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <a href="reports.php" class="btn btn-warning w-100">
                                            <i class="fas fa-chart-bar me-2"></i>Reports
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