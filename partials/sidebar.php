<?php
// Get current user role
$current_user_role = get_current_user_role();
?>
<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <?php if ($current_user_role === 'patient'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/dashboard.php'); ?>">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/appointments.php'); ?>">
                        <i class="fas fa-calendar-check me-2"></i>Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/prescriptions.php'); ?>">
                        <i class="fas fa-prescription me-2"></i>Prescriptions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/medical-records.php'); ?>">
                        <i class="fas fa-file-medical me-2"></i>Medical Records
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/pharmacy.php'); ?>">
                        <i class="fas fa-pills me-2"></i>Pharmacy
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/lab-tests.php'); ?>">
                        <i class="fas fa-vial me-2"></i>Lab Tests
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('patient/insurance.php'); ?>">
                        <i class="fas fa-shield-alt me-2"></i>Insurance
                    </a>
                </li>
            <?php elseif ($current_user_role === 'doctor'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('doctor/dashboard.php'); ?>">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('doctor/appointments.php'); ?>">
                        <i class="fas fa-calendar-check me-2"></i>Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('doctor/patients.php'); ?>">
                        <i class="fas fa-user-injured me-2"></i>Patients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('doctor/prescriptions.php'); ?>">
                        <i class="fas fa-prescription me-2"></i>Prescriptions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('doctor/schedule.php'); ?>">
                        <i class="fas fa-calendar-alt me-2"></i>Schedule
                    </a>
                </li>
            <?php elseif ($current_user_role === 'nurse'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('nurse/dashboard.php'); ?>">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('nurse/patients.php'); ?>">
                        <i class="fas fa-user-injured me-2"></i>Patients
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('nurse/appointments.php'); ?>">
                        <i class="fas fa-calendar-check me-2"></i>Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('nurse/reports.php'); ?>">
                        <i class="fas fa-file-medical me-2"></i>Reports
                    </a>
                </li>
            <?php elseif ($current_user_role === 'pharmacist'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('pharmacy/dashboard.php'); ?>">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('pharmacy/orders.php'); ?>">
                        <i class="fas fa-list me-2"></i>Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('pharmacy/prescriptions.php'); ?>">
                        <i class="fas fa-prescription me-2"></i>Prescriptions
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('pharmacy/inventory.php'); ?>">
                        <i class="fas fa-boxes me-2"></i>Inventory
                    </a>
                </li>
            <?php elseif ($current_user_role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/dashboard.php'); ?>">
                        <i class="fas fa-home me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/users.php'); ?>">
                        <i class="fas fa-users me-2"></i>Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/doctors.php'); ?>">
                        <i class="fas fa-user-md me-2"></i>Manage Doctors
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/appointments.php'); ?>">
                        <i class="fas fa-calendar-check me-2"></i>Appointments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/payments.php'); ?>">
                        <i class="fas fa-credit-card me-2"></i>Payments
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/reports.php'); ?>">
                        <i class="fas fa-chart-bar me-2"></i>Reports
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('admin/insurance.php'); ?>">
                        <i class="fas fa-shield-alt me-2"></i>Insurance
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>