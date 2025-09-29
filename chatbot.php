<?php
/**
 * AI Chatbot Page
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';
require_once 'app/models/User.php';

// Initialize user model
$user_model = new User();

// Check if user is logged in
$is_logged_in = is_logged_in();
$current_user = null;

if ($is_logged_in) {
    $user_id = get_current_user_id();
    $user_result = $user_model->getUserById($user_id);
    if ($user_result['success']) {
        $current_user = $user_result['user'];
    }
}

$page_title = "AI Health Assistant - Health SaaS";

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
        .chat-container {
            height: 70vh;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        
        .message {
            margin-bottom: 15px;
            max-width: 80%;
        }
        
        .user-message {
            margin-left: auto;
        }
        
        .bot-message {
            margin-right: auto;
        }
        
        .message-content {
            padding: 10px 15px;
            border-radius: 10px;
            display: inline-block;
        }
        
        .user-message .message-content {
            background-color: #007bff;
            color: white;
        }
        
        .bot-message .message-content {
            background-color: #e9ecef;
            color: #212529;
        }
        
        .chat-input {
            padding: 15px;
            border-top: 1px solid #dee2e6;
            background-color: white;
        }
        
        .quick-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }
        
        .quick-action-btn {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-heartbeat"></i> Health SaaS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="doctors.php">Find Doctors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="chatbot.php">AI Health Assistant</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo $current_user ? $current_user['first_name'] : 'User'; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                                <?php if ($current_user && $current_user['role'] === 'patient'): ?>
                                    <li><a class="dropdown-item" href="patient/dashboard.php">Dashboard</a></li>
                                <?php elseif ($current_user && $current_user['role'] === 'doctor'): ?>
                                    <li><a class="dropdown-item" href="doctor/dashboard.php">Dashboard</a></li>
                                <?php elseif ($current_user && $current_user['role'] === 'admin'): ?>
                                    <li><a class="dropdown-item" href="admin/dashboard.php">Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h1 class="mb-4">AI Health Assistant</h1>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="card chat-container">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-robot me-2"></i>Health Assistant
                                </h5>
                            </div>
                            <div class="chat-messages" id="chat-messages">
                                <div class="message bot-message">
                                    <div class="message-content">
                                        Hello! I'm your AI Health Assistant. I can help you with symptom checking, first aid advice, and general health information. How can I help you today?
                                    </div>
                                </div>
                                <div class="message bot-message">
                                    <div class="message-content">
                                        You can ask me questions like:
                                        <ul class="mb-0 mt-2">
                                            <li>"What should I do for a headache?"</li>
                                            <li>"How to treat a minor cut?"</li>
                                            <li>"What are the symptoms of flu?"</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="chat-input">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="user-input" placeholder="Type your health question here...">
                                    <button class="btn btn-primary" type="button" id="send-btn">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </div>
                                <div class="quick-actions">
                                    <button class="btn btn-outline-primary btn-sm quick-action-btn" data-message="What should I do for a headache?">Headache</button>
                                    <button class="btn btn-outline-primary btn-sm quick-action-btn" data-message="How to treat a fever?">Fever</button>
                                    <button class="btn btn-outline-primary btn-sm quick-action-btn" data-message="What are the symptoms of COVID-19?">COVID-19 Symptoms</button>
                                    <button class="btn btn-outline-primary btn-sm quick-action-btn" data-message="How to treat a minor cut?">Minor Cut</button>
                                    <button class="btn btn-outline-primary btn-sm quick-action-btn" data-message="First aid for burns">Burns</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Health Resources</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="doctors.php" class="btn btn-primary">
                                        <i class="fas fa-user-md me-2"></i>Find Doctors
                                    </a>
                                    <a href="<?php echo $is_logged_in ? 'patient/appointments.php' : 'login.php'; ?>" class="btn btn-success">
                                        <i class="fas fa-calendar-check me-2"></i>Book Appointment
                                    </a>
                                    <a href="emergency.php" class="btn btn-danger">
                                        <i class="fas fa-ambulance me-2"></i>Emergency Services
                                    </a>
                                </div>
                                
                                <div class="mt-4">
                                    <h6>Common Health Topics</h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-chevron-right me-2 text-primary"></i> <a href="#" class="text-decoration-none">Cold & Flu</a></li>
                                        <li><i class="fas fa-chevron-right me-2 text-primary"></i> <a href="#" class="text-decoration-none">Allergies</a></li>
                                        <li><i class="fas fa-chevron-right me-2 text-primary"></i> <a href="#" class="text-decoration-none">Skin Conditions</a></li>
                                        <li><i class="fas fa-chevron-right me-2 text-primary"></i> <a href="#" class="text-decoration-none">Digestive Issues</a></li>
                                        <li><i class="fas fa-chevron-right me-2 text-primary"></i> <a href="#" class="text-decoration-none">Mental Health</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Disclaimer</h5>
                            </div>
                            <div class="card-body">
                                <p class="mb-0">
                                    This AI assistant provides general health information only and is not a substitute for professional medical advice, diagnosis, or treatment. Always seek the advice of your physician or other qualified health provider with any questions you may have regarding a medical condition.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2025 Health SaaS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom JS -->
    <script src="public/js/main.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatMessages = document.getElementById('chat-messages');
            const userInput = document.getElementById('user-input');
            const sendBtn = document.getElementById('send-btn');
            const quickActionBtns = document.querySelectorAll('.quick-action-btn');
            
            // Function to add a message to the chat
            function addMessage(text, isUser = false) {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
                
                const contentDiv = document.createElement('div');
                contentDiv.className = 'message-content';
                contentDiv.textContent = text;
                
                messageDiv.appendChild(contentDiv);
                chatMessages.appendChild(messageDiv);
                
                // Scroll to bottom
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
            
            // Function to get bot response
            function getBotResponse(userMessage) {
                userMessage = userMessage.toLowerCase();
                
                // Simple rule-based responses
                if (userMessage.includes('headache')) {
                    return "For a headache, you can try:\n\n1. Rest in a quiet, dark room\n2. Apply a cold or warm compress to your head\n3. Stay hydrated\n4. Consider over-the-counter pain relievers like paracetamol\n\nIf headaches are severe or persistent, consult a doctor.";
                } else if (userMessage.includes('fever')) {
                    return "For a fever:\n\n1. Rest and stay hydrated\n2. Take fever-reducing medications like paracetamol\n3. Use a cool, damp cloth on your forehead\n4. Wear light clothing\n\nSeek medical attention if:\n- Fever is above 39.5°C (103°F)\n- Fever lasts more than 3 days\n- You experience severe symptoms";
                } else if (userMessage.includes('covid') || userMessage.includes('coronavirus')) {
                    return "Common symptoms of COVID-19 include:\n\n- Fever or chills\n- Cough\n- Shortness of breath or difficulty breathing\n- Fatigue\n- Muscle or body aches\n- Headache\n- New loss of taste or smell\n- Sore throat\n- Congestion or runny nose\n- Nausea or vomiting\n- Diarrhea\n\nIf you suspect you have COVID-19, get tested and follow local health guidelines. Isolate yourself to prevent spreading the virus.";
                } else if (userMessage.includes('cut') || userMessage.includes('wound')) {
                    return "For a minor cut:\n\n1. Clean your hands thoroughly\n2. Apply direct pressure to stop bleeding\n3. Clean the wound gently with clean water\n4. Apply an antibiotic ointment\n5. Cover with a sterile bandage\n\nSeek medical attention if:\n- The cut is deep or longer than 1/2 inch\n- Bleeding won't stop after 10 minutes of pressure\n- The wound shows signs of infection";
                } else if (userMessage.includes('burn')) {
                    return "For minor burns:\n\n1. Cool the burn immediately with cool (not cold) running water for 10-20 minutes\n2. Remove any jewelry or tight clothing near the burn before swelling starts\n3. Cover the burn with a clean, dry cloth\n4. Take over-the-counter pain medication if needed\n\nSeek immediate medical attention for:\n- Severe burns (white or charred skin)\n- Burns larger than 3 inches\n- Burns on face, hands, feet, or genitals";
                } else if (userMessage.includes('hello') || userMessage.includes('hi')) {
                    return "Hello! How can I help you with your health concerns today?";
                } else {
                    return "I'm here to help with general health information. You can ask me about symptoms, first aid, or general health topics. For example:\n\n- 'What should I do for a headache?'\n- 'How to treat a fever?'\n- 'What are the symptoms of flu?'\n\nFor serious medical conditions, please consult a healthcare professional.";
                }
            }
            
            // Send message function
            function sendMessage() {
                const message = userInput.value.trim();
                if (message) {
                    // Add user message
                    addMessage(message, true);
                    
                    // Clear input
                    userInput.value = '';
                    
                    // Simulate bot thinking
                    setTimeout(() => {
                        const botResponse = getBotResponse(message);
                        addMessage(botResponse);
                    }, 1000);
                }
            }
            
            // Event listeners
            sendBtn.addEventListener('click', sendMessage);
            
            userInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
            
            quickActionBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const message = this.getAttribute('data-message');
                    userInput.value = message;
                    sendMessage();
                });
            });
        });
    </script>
</body>
</html>