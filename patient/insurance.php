<?php
/**
 * Patient Insurance Management Page
 */

// Include configuration and middleware
require_once '../app/config/config.php';
require_once '../app/helpers/functions.php';
require_once '../app/middleware/auth.php';
require_once '../app/middleware/role.php';
require_once '../app/models/Insurance.php';
require_once '../app/models/User.php';

// Check if user has patient role
checkRole('patient');

// Get current user ID
$user_id = get_current_user_id();

// Initialize models
$insurance_model = new Insurance();
$user_model = new User();

// Get all insurance providers
$providers_result = $insurance_model->getAllProviders();
$providers = $providers_result['success'] ? $providers_result['providers'] : [];

// Get patient's insurance policies
$policies_result = $insurance_model->getPatientPolicies($user_id);
$policies = $policies_result['success'] ? $policies_result['policies'] : [];

// Handle form submission for adding/updating policy
$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $provider_id = (int)$_POST['provider_id'];
        $policy_number = sanitize_input($_POST['policy_number']);
        $coverage_details = sanitize_input($_POST['coverage_details']);
        $expiry_date = sanitize_input($_POST['expiry_date']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Validation
        if (empty($provider_id)) {
            $errors[] = 'Please select an insurance provider.';
        }
        
        if (empty($policy_number)) {
            $errors[] = 'Policy number is required.';
        }
        
        if (empty($expiry_date)) {
            $errors[] = 'Expiry date is required.';
        } elseif (strtotime($expiry_date) < time()) {
            $errors[] = 'Expiry date must be in the future.';
        }
        
        // If no validation errors
        if (empty($errors)) {
            // Prepare policy data
            $policy_data = [
                'patient_id' => $user_id,
                'provider_id' => $provider_id,
                'policy_number' => $policy_number,
                'coverage_details' => $coverage_details,
                'expiry_date' => $expiry_date,
                'is_active' => $is_active
            ];
            
            // Check if updating existing policy or adding new
            if (isset($_POST['policy_id']) && !empty($_POST['policy_id'])) {
                // Update existing policy
                $policy_id = (int)$_POST['policy_id'];
                $result = $insurance_model->updatePatientPolicy($policy_id, $policy_data);
            } else {
                // Add new policy
                $result = $insurance_model->addPatientPolicy($policy_data);
            }
            
            if ($result['success']) {
                $success_message = $result['message'];
                // Refresh policies list
                $policies_result = $insurance_model->getPatientPolicies($user_id);
                $policies = $policies_result['success'] ? $policies_result['policies'] : [];
            } else {
                $errors[] = $result['message'];
            }
        }
    }
}

// Generate CSRF token
$csrf_token = generate_csrf_token();

$page_title = "My Insurance - Health SaaS";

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
    <link rel="stylesheet" href="../public/css/style.css">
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
                    <h1 class="h2">My Insurance</h1>
                </div>

                <!-- Success Message -->
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Error Messages -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo $error; ?></div>
                        <?php endforeach; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <!-- Add/Edit Insurance Policy Form -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add/Edit Insurance Policy</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="policy_id" id="policy_id">
                                    
                                    <div class="mb-3">
                                        <label for="provider_id" class="form-label">Insurance Provider</label>
                                        <select class="form-select" id="provider_id" name="provider_id" required>
                                            <option value="">Select Provider</option>
                                            <?php foreach ($providers as $provider): ?>
                                                <option value="<?php echo $provider['id']; ?>">
                                                    <?php echo htmlspecialchars($provider['name']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="policy_number" class="form-label">Policy Number</label>
                                        <input type="text" class="form-control" id="policy_number" name="policy_number" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="coverage_details" class="form-label">Coverage Details</label>
                                        <textarea class="form-control" id="coverage_details" name="coverage_details" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="expiry_date" class="form-label">Expiry Date</label>
                                        <input type="date" class="form-control" id="expiry_date" name="expiry_date" required>
                                    </div>
                                    
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                                        <label class="form-check-label" for="is_active">Active Policy</label>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Policy
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Insurance Policies List -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">My Insurance Policies</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($policies)): ?>
                                    <?php foreach ($policies as $policy): ?>
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h5 class="card-title"><?php echo htmlspecialchars($policy['provider_name']); ?></h5>
                                                        <p class="card-text">
                                                            <strong>Policy Number:</strong> <?php echo htmlspecialchars($policy['policy_number']); ?><br>
                                                            <strong>Expiry Date:</strong> <?php echo format_date($policy['expiry_date']); ?><br>
                                                        </p>
                                                    </div>
                                                    <div>
                                                        <?php if ($policy['is_active']): ?>
                                                            <span class="badge bg-success">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Inactive</span>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (strtotime($policy['expiry_date']) < time()): ?>
                                                            <span class="badge bg-danger">Expired</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                
                                                <?php if (!empty($policy['coverage_details'])): ?>
                                                    <div class="mb-3">
                                                        <strong>Coverage Details:</strong>
                                                        <p><?php echo htmlspecialchars($policy['coverage_details']); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <div class="d-flex justify-content-end">
                                                    <button class="btn btn-sm btn-outline-primary me-2" 
                                                            onclick="editPolicy(<?php echo $policy['id']; ?>)">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="deletePolicy(<?php echo $policy['id']; ?>)">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-shield-alt fa-3x text-muted mb-3"></i>
                                        <h4>No insurance policies found</h4>
                                        <p>You haven't added any insurance policies yet.</p>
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
    <script src="../public/js/main.js"></script>
    
    <script>
        // Edit policy function
        function editPolicy(policyId) {
            // In a real implementation, you would fetch the policy details via AJAX
            // and populate the form fields
            Swal.fire({
                icon: 'info',
                title: 'Edit Policy',
                text: 'In a full implementation, this would load the policy details into the form for editing.'
            });
        }
        
        // Delete policy function
        function deletePolicy(policyId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // In a real implementation, you would send an AJAX request to delete the policy
                    Swal.fire(
                        'Deleted!',
                        'Your policy has been deleted.',
                        'success'
                    );
                }
            });
        }
        
        // Set minimum date for expiry date input
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('expiry_date').min = today;
        });
    </script>
</body>
</html>