<?php
/**
 * Patient Pharmacy Page
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/Pharmacy.php';

// Check if user has patient role
checkRole('patient');

// Get current user ID
$user_id = get_current_user_id();

// Initialize model
$pharmacy_model = new Pharmacy();

// Get all pharmacy orders for the patient
$orders_result = $pharmacy_model->getOrdersByPatientId($user_id);
$orders = $orders_result['success'] ? $orders_result['orders'] : [];

$page_title = "Pharmacy - Health SaaS";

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
                    <h1 class="h2">Pharmacy</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="../prescriptions.php" class="btn btn-primary">
                            <i class="fas fa-prescription me-2"></i>View Prescriptions
                        </a>
                    </div>
                </div>

                <!-- Orders List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Pharmacy Orders</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($orders)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Order ID</th>
                                                    <th>Prescription</th>
                                                    <th>Order Date</th>
                                                    <th>Total Amount</th>
                                                    <th>Delivery Method</th>
                                                    <th>Status</th>
                                                    <th>Payment</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($orders as $order): ?>
                                                    <tr>
                                                        <td><?php echo $order['id']; ?></td>
                                                        <td>Prescription #<?php echo $order['prescription_id']; ?></td>
                                                        <td><?php echo format_date($order['created_at'], DATETIME_FORMAT); ?></td>
                                                        <td><?php echo format_currency($order['total_amount']); ?></td>
                                                        <td><?php echo ucfirst($order['delivery_method']); ?></td>
                                                        <td>
                                                            <span class="badge bg-<?php 
                                                                echo $order['order_status'] == 'delivered' ? 'success' : 
                                                                    ($order['order_status'] == 'processing' ? 'info' : 
                                                                        ($order['order_status'] == 'shipped' ? 'primary' : 'warning')); ?>">
                                                                <?php echo ucfirst($order['order_status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php 
                                                                echo $order['payment_status'] == 'paid' ? 'success' : 
                                                                    ($order['payment_status'] == 'failed' ? 'danger' : 'warning'); ?>">
                                                                <?php echo ucfirst($order['payment_status']); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <a href="view-order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                                        <h4>No pharmacy orders found</h4>
                                        <p>You haven't placed any pharmacy orders yet.</p>
                                        <a href="../prescriptions.php" class="btn btn-primary">
                                            <i class="fas fa-prescription me-2"></i>View Prescriptions
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pharmacy Services -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Pharmacy Services</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                                                <h5>Home Delivery</h5>
                                                <p>Get your medications delivered to your doorstep within 24-48 hours.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-prescription-bottle-alt fa-3x text-success mb-3"></i>
                                                <h5>Prescription Management</h5>
                                                <p>Digital storage and management of all your prescriptions.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-pills fa-3x text-info mb-3"></i>
                                                <h5>Medication Refills</h5>
                                                <p>Easily reorder your regular medications with just a few clicks.</p>
                                            </div>
                                        </div>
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