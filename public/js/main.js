// Custom JavaScript for Health SaaS

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-NG', {
        style: 'currency',
        currency: 'NGN'
    }).format(amount);
}

// Format date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

// Show confirmation dialog
function confirmAction(message, callback) {
    Swal.fire({
        title: 'Are you sure?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, proceed!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            callback();
        }
    });
}

// Show success message
function showSuccessMessage(title, message) {
    Swal.fire({
        icon: 'success',
        title: title,
        text: message,
        timer: 3000,
        timerProgressBar: true
    });
}

// Show error message
function showErrorMessage(title, message) {
    Swal.fire({
        icon: 'error',
        title: title,
        text: message
    });
}

// Show info message
function showInfoMessage(title, message) {
    Swal.fire({
        icon: 'info',
        title: title,
        text: message
    });
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showSuccessMessage('Copied!', 'Text copied to clipboard');
    }).catch(err => {
        showErrorMessage('Error', 'Failed to copy text: ' + err);
    });
}

// Validate email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Validate phone number (Nigerian format)
function validatePhone(phone) {
    const re = /^(\+234|0)[789]\d{9}$/;
    return re.test(phone);
}

// Format phone number
function formatPhone(phone) {
    // Remove all non-digit characters
    phone = phone.replace(/\D/g, '');
    
    // If it starts with 0, replace with +234
    if (phone.startsWith('0')) {
        phone = '+234' + phone.substring(1);
    }
    
    // If it doesn't start with +234, add it
    if (!phone.startsWith('+234')) {
        phone = '+234' + phone;
    }
    
    return phone;
}

// Toggle password visibility
function togglePasswordVisibility(inputId, buttonId) {
    const passwordInput = document.getElementById(inputId);
    const toggleButton = document.getElementById(buttonId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.innerHTML = '<i class="fas fa-eye-slash"></i>';
    } else {
        passwordInput.type = 'password';
        toggleButton.innerHTML = '<i class="fas fa-eye"></i>';
    }
}

// Initialize date pickers
function initializeDatePickers() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        // Set max date to today for date of birth
        if (input.id === 'date_of_birth') {
            const today = new Date().toISOString().split('T')[0];
            input.max = today;
        }
    });
}

// Call initialization functions
document.addEventListener('DOMContentLoaded', function() {
    initializeDatePickers();
});