<?php
/**
 * Video Call Page
 */

// Include configuration and middleware
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';
require_once 'app/middleware/auth.php';
require_once 'app/models/Appointment.php';

// Get appointment ID from URL parameter
$appointment_id = isset($_GET['appointment']) ? (int)$_GET['appointment'] : null;

// Validate appointment
if (!$appointment_id) {
    redirect('index.php');
}

// Initialize model
$appointment_model = new Appointment();

// Get appointment details
$appointment_result = $appointment_model->getById($appointment_id);
if (!$appointment_result['success']) {
    redirect('index.php');
}

$appointment = $appointment_result['appointment'];

// Check if user is authorized to join this call
$user_id = get_current_user_id();
$user_role = get_current_user_role();

if ($user_role === 'patient' && $appointment['patient_id'] != $user_id) {
    redirect('index.php');
}

if ($user_role === 'doctor' && $appointment['doctor_id'] != $user_id) {
    redirect('index.php');
}

// Check if appointment is confirmed
if ($appointment['status'] != 'confirmed') {
    redirect('index.php');
}

// Check if it's a video consultation
if ($appointment['consultation_type'] != 'video') {
    redirect('index.php');
}

$page_title = "Video Consultation - Health SaaS";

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
    <style>
        #video-container {
            height: 70vh;
            background-color: #000;
            border-radius: 10px;
            overflow: hidden;
        }
        
        #local-video, #remote-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        #remote-video {
            display: none;
        }
        
        .video-controls {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
        }
        
        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        
        .control-btn:hover {
            background-color: rgba(0, 0, 0, 0.7);
        }
        
        .control-btn.end-call {
            background-color: #dc3545;
        }
        
        .control-btn.end-call:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'partials/navbar.php'; ?>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3">Video Consultation</h1>
                    <div>
                        <span class="badge bg-primary">Video Call</span>
                        <span class="badge bg-success">Connected</span>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-1">
                                    <?php if ($user_role === 'patient'): ?>
                                        Dr. <?php echo htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']); ?>
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?>
                                    <?php endif; ?>
                                </h5>
                                <p class="mb-0 text-muted">
                                    <i class="fas fa-calendar me-1"></i> <?php echo format_date($appointment['appointment_date']); ?> at <?php echo $appointment['appointment_time']; ?>
                                </p>
                            </div>
                            <div>
                                <span class="badge bg-info">00:12:45</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0 position-relative">
                        <div id="video-container" class="position-relative">
                            <video id="local-video" autoplay muted></video>
                            <video id="remote-video" autoplay></video>
                            
                            <div class="video-controls">
                                <button id="toggle-mic" class="control-btn" title="Mute/Unmute">
                                    <i class="fas fa-microphone"></i>
                                </button>
                                <button id="toggle-camera" class="control-btn" title="Turn Camera On/Off">
                                    <i class="fas fa-video"></i>
                                </button>
                                <button id="end-call" class="control-btn end-call" title="End Call">
                                    <i class="fas fa-phone"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Consultation Notes</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control" id="notes" rows="4" placeholder="Add consultation notes here..."></textarea>
                                </div>
                                <button class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Notes
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Patient Information</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($user_role === 'doctor'): ?>
                                    <p><strong>Name:</strong> <?php echo htmlspecialchars($appointment['patient_first_name'] . ' ' . $appointment['patient_last_name']); ?></p>
                                    <p><strong>Age:</strong> <?php echo calculate_age($appointment['patient_date_of_birth']); ?> years</p>
                                    <p><strong>Gender:</strong> <?php echo ucfirst($appointment['patient_gender']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($appointment['patient_email']); ?></p>
                                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($appointment['patient_phone']); ?></p>
                                <?php else: ?>
                                    <p><strong>Doctor:</strong> Dr. <?php echo htmlspecialchars($appointment['doctor_first_name'] . ' ' . $appointment['doctor_last_name']); ?></p>
                                    <p><strong>Specialization:</strong> <?php echo htmlspecialchars($appointment['doctor_specialization']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($appointment['doctor_email']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom JS -->
    <script src="public/js/main.js"></script>
    
    <script>
        // Video call functionality (simplified for demo purposes)
        document.addEventListener('DOMContentLoaded', function() {
            const localVideo = document.getElementById('local-video');
            const remoteVideo = document.getElementById('remote-video');
            const toggleMicBtn = document.getElementById('toggle-mic');
            const toggleCameraBtn = document.getElementById('toggle-camera');
            const endCallBtn = document.getElementById('end-call');
            
            let isMicMuted = false;
            let isCameraOff = false;
            
            // Get user media
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true, audio: true })
                    .then(function(stream) {
                        localVideo.srcObject = stream;
                        
                        // Simulate remote video (in a real app, this would come from the remote peer)
                        setTimeout(() => {
                            remoteVideo.srcObject = stream;
                            remoteVideo.style.display = 'block';
                        }, 2000);
                    })
                    .catch(function(error) {
                        console.error('Error accessing media devices:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Camera/Microphone Access',
                            text: 'Please allow access to your camera and microphone to use video calls.'
                        });
                    });
            }
            
            // Toggle microphone
            toggleMicBtn.addEventListener('click', function() {
                isMicMuted = !isMicMuted;
                const icon = toggleMicBtn.querySelector('i');
                
                if (isMicMuted) {
                    icon.className = 'fas fa-microphone-slash';
                    toggleMicBtn.title = 'Unmute';
                } else {
                    icon.className = 'fas fa-microphone';
                    toggleMicBtn.title = 'Mute';
                }
                
                // In a real app, you would mute/unmute the audio track
                // const audioTracks = localVideo.srcObject.getAudioTracks();
                // audioTracks.forEach(track => track.enabled = !isMicMuted);
            });
            
            // Toggle camera
            toggleCameraBtn.addEventListener('click', function() {
                isCameraOff = !isCameraOff;
                const icon = toggleCameraBtn.querySelector('i');
                
                if (isCameraOff) {
                    icon.className = 'fas fa-video-slash';
                    toggleCameraBtn.title = 'Turn Camera On';
                } else {
                    icon.className = 'fas fa-video';
                    toggleCameraBtn.title = 'Turn Camera Off';
                }
                
                // In a real app, you would enable/disable the video track
                // const videoTracks = localVideo.srcObject.getVideoTracks();
                // videoTracks.forEach(track => track.enabled = !isCameraOff);
            });
            
            // End call
            endCallBtn.addEventListener('click', function() {
                Swal.fire({
                    title: 'End Call',
                    text: 'Are you sure you want to end this video consultation?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, End Call',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // In a real app, you would close the peer connection
                        window.location.href = 'index.php';
                    }
                });
            });
        });
    </script>
</body>
</html>