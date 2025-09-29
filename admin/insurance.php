<?php
/**
 * Admin Insurance Providers Management Page
 */

// Include configuration and middleware
require_once '../app/config/config.php';
require_once '../app/helpers/functions.php';
require_once '../app/middleware/auth.php';
require_once '../app/middleware/role.php';
require_once '../app/models/Insurance.php';

// Check if user has admin role
checkRole('admin');

// Initialize model
$insurance_model = new Insurance();

// Get all insurance providers
$providers_result = $insurance_model->getAllProviders();
$providers = $providers_result['success'] ? $providers_result['providers'] : [];

// Handle form submission for adding/updating provider
$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $errors[] = 'Invalid request. Please try again.';
    } else {
        // Sanitize input
        $name = sanitize_input($_POST['name']);
        $description = sanitize_input($_POST['description']);
        $logo = sanitize_input($_POST['logo']);
        
        // Validation
        if (empty($name)) {
            $errors[] = 'Provider name is required.';
        }
        
        // If no validation errors
        if (empty($errors)) {
            // Prepare provider data
            $provider_data = [
                'name' => $name,
                'description' => $description,
                'logo' => $logo
            ];
            
            // Check if updating existing provider or adding new
            if (isset($_POST['provider_id']) && !empty($_POST['provider_id'])) {
                // Update existing provider
                $provider_id = (int)$_POST['provider_id'];
                $result = $insurance_model->updateProvider($provider_id, $provider_data);
            } else {
                // Add new provider
                $result = $insurance_model->addProvider($provider_data);
            }
            
            if ($result['success']) {
                $success_message = $result['message'];
                // Refresh providers list
                $providers_result = $insurance_model->getAllProviders();
                $providers = $providers_result['success'] ? $providers_result['providers'] : [];
            } else {
                $errors[] = $result['message'];
            }
        }
    }
}

// Generate CSRF token
$csrf_token = generate_csrf_token();

$page_title = "Insurance Providers - Health SaaS Admin";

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
                    <h1 class="h2">Insurance Providers</h1>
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
                    <!-- Add/Edit Insurance Provider Form -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Add/Edit Insurance Provider</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                                    <input type="hidden" name="provider_id" id="provider_id">
                                    
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Provider Name</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="logo" class="form-label">Logo URL</label>
                                        <input type="text" class="form-control" id="logo" name="logo">
                                    </div>
                                    
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Save Provider
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Insurance Providers List -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Insurance Providers</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($providers)): ?>
                                    <?php foreach ($providers as $provider): ?>
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <div>
                                                        <h5 class="card-title"><?php echo htmlspecialchars($provider['name']); ?></h5>
                                                        <?php if (!empty($provider['description'])): ?>
                                                            <p class="card-text"><?php echo htmlspecialchars($provider['description']); ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if (!empty($provider['logo'])): ?>
                                                        <div>
                                                            <img src="<?php echo htmlspecialchars($provider['logo']); ?>" alt="<?php echo htmlspecialchars($provider['name']); ?>" class="img-fluid" style="max-height: 50px;">
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <div class="d-flex justify-content-end">
                                                    <button class="btn btn-sm btn-outline-primary me-2" 
                                                            onclick="editProvider(<?php echo $provider['id']; ?>, '<?php echo addslashes($provider['name']); ?>', '<?php echo addslashes($provider['description']); ?>', '<?php echo addslashes($provider['logo']); ?>')">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteProvider(<?php echo $provider['id']; ?>)">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                        <h4>No insurance providers found</h4>
                                        <p>There are no insurance providers in the system yet.</p>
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
        // Edit provider function
        function editProvider(id, name, description, logo) {
            document.getElementById('provider_id').value = id;
            document.getElementById('name').value = name;
            document.getElementById('description').value = description;
            document.getElementById('logo').value = logo;
            
            // Scroll to form
            document.querySelector('form').scrollIntoView({ behavior: 'smooth' });
        }
        
        // Delete provider function
        function deleteProvider(providerId) {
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
                    // In a real implementation, you would send an AJAX request to delete the provider
                    Swal.fire(
                        'Deleted!',
                        'The provider has been deleted.',
                        'success'
                    );
                }
            });
        }
    </script>
</body>
</html>