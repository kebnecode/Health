<?php
/**
 * Admin Dashboard
 */

// Include configuration and middleware
require_once '../../app/config/config.php';
require_once '../../app/helpers/functions.php';
require_once '../../app/middleware/auth.php';
require_once '../../app/middleware/role.php';
require_once '../../app/models/User.php';
require_once '../../app/models/Payment.php';

// Check if user has admin role
checkRole('admin');

// Initialize models
$user_model = new User();
$payment_model = new Payment();

// Get statistics
$patients = $user_model->getUsersByRole('patient');
$doctors = $user_model->getUsersByRole('doctor');
$payments_summary = $payment_model->getPaymentsSummary();

$page_title = "Admin Dashboard - Health SaaS";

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
                    <h1 class="h2">Admin Dashboard</h1>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Patients</h5>
                                <h2><?php echo $patients['success'] ? count($patients['users']) : 0; ?></h2>
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Doctors</h5>
                                <h2><?php echo $doctors['success'] ? count($doctors['users']) : 0; ?></h2>
                                <i class="fas fa-user-md fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Total Revenue</h5>
                                <h2><?php echo $payments_summary['success'] ? format_currency($payments_summary['summary']['total_revenue']) : format_currency(0); ?></h2>
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">Pending Payments</h5>
                                <h2><?php echo $payments_summary['success'] ? $payments_summary['summary']['pending_payments'] : 0; ?></h2>
                                <i class="fas fa-hourglass-half fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Action</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>John Doe</td>
                                                <td>Booked appointment with Dr. Smith</td>
                                                <td>2025-09-12 10:30</td>
                                            </tr>
                                            <tr>
                                                <td>Dr. Jane Smith</td>
                                                <td>Added prescription for patient</td>
                                                <td>2025-09-12 09:15</td>
                                            </tr>
                                            <tr>
                                                <td>Mary Johnson</td>
                                                <td>Registered as new patient</td>
                                                <td>2025-09-11 16:45</td>
                                            </tr>
                                            <tr>
                                                <td>Pharmacist Mike</td>
                                                <td>Processed pharmacy order</td>
                                                <td>2025-09-11 14:20</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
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
                                    <div class="col-md-2 mb-3">
                                        <a href="users.php" class="btn btn-primary w-100">
                                            <i class="fas fa-users me-2"></i>Manage Users
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <a href="doctors.php" class="btn btn-success w-100">
                                            <i class="fas fa-user-md me-2"></i>Manage Doctors
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <a href="appointments.php" class="btn btn-info w-100">
                                            <i class="fas fa-calendar-check me-2"></i>Appointments
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <a href="payments.php" class="btn btn-warning w-100">
                                            <i class="fas fa-credit-card me-2"></i>Payments
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <a href="reports.php" class="btn btn-danger w-100">
                                            <i class="fas fa-chart-bar me-2"></i>Reports
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <a href="settings.php" class="btn btn-secondary w-100">
                                            <i class="fas fa-cog me-2"></i>Settings
                                        </a>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <a href="insurance.php" class="btn btn-dark w-100">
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