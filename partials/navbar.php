<?php
// Get current user role
$current_user_role = get_current_user_role();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo base_url('index.php'); ?>">
            <i class="fas fa-heartbeat"></i> Health SaaS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('index.php'); ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo base_url('doctors.php'); ?>">Find Doctors</a>
                </li>
                <?php if ($current_user_role === 'patient'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('patient/dashboard.php'); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('patient/appointments.php'); ?>">My Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('patient/prescriptions.php'); ?>">My Prescriptions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('patient/pharmacy.php'); ?>">Pharmacy</a>
                    </li>
                <?php elseif ($current_user_role === 'doctor'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('doctor/dashboard.php'); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('doctor/appointments.php'); ?>">Appointments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('doctor/patients.php'); ?>">Patients</a>
                    </li>
                <?php elseif ($current_user_role === 'nurse'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('nurse/dashboard.php'); ?>">Dashboard</a>
                    </li>
                <?php elseif ($current_user_role === 'pharmacist'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('pharmacy/dashboard.php'); ?>">Dashboard</a>
                    </li>
                <?php elseif ($current_user_role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo base_url('admin/dashboard.php'); ?>">Dashboard</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo $_SESSION['first_name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo base_url('profile.php'); ?>">My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('logout.php'); ?>">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>