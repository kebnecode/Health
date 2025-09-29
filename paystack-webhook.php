<?php
/**
 * Paystack Webhook Handler
 */

// Include configuration
require_once 'app/config/config.php';
require_once 'app/helpers/functions.php';
require_once 'app/models/Payment.php';
require_once 'app/models/Appointment.php';

// Disable CSRF protection for webhooks
// Webhooks are server-to-server requests, not user requests

// Get the request body
$input = @file_get_contents("php://input");

// Get the signature from the header
$signature = isset($_SERVER['HTTP_X_PAYSTACK_SIGNATURE']) ? $_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] : '';

// Verify the signature (in a real application, you would verify it properly)
// For demo purposes, we'll skip this step

// Decode the JSON
$event = json_decode($input, true);

// Log the event for debugging
log_activity("Paystack webhook received: " . print_r($event, true));

// Handle different event types
if (isset($event['event'])) {
    switch ($event['event']) {
        case 'charge.success':
            // Payment was successful
            $data = $event['data'];
            $transaction_id = $data['reference'];
            $amount = $data['amount'] / 100; // Convert from kobo to naira
            $email = $data['customer']['email'];
            $status = $data['status'];
            
            // Find payment by transaction ID
            $payment_model = new Payment();
            $payment_result = $payment_model->getByTransactionId($transaction_id);
            
            if ($payment_result['success']) {
                $payment = $payment_result['payment'];
                
                // Update payment status
                $payment_model->updateStatus($payment['id'], 'success');
                
                // Update appointment payment status
                $appointment_model = new Appointment();
                $appointment_model->updatePaymentStatus($payment['appointment_id'], 'paid');
                
                // Log activity
                log_activity("Paystack payment successful: Transaction ID {$transaction_id}, Amount {$amount}, Email {$email}");
            }
            break;
            
        case 'charge.failed':
            // Payment failed
            $data = $event['data'];
            $transaction_id = $data['reference'];
            $amount = $data['amount'] / 100; // Convert from kobo to naira
            $email = $data['customer']['email'];
            $status = $data['status'];
            
            // Find payment by transaction ID
            $payment_model = new Payment();
            $payment_result = $payment_model->getByTransactionId($transaction_id);
            
            if ($payment_result['success']) {
                $payment = $payment_result['payment'];
                
                // Update payment status
                $payment_model->updateStatus($payment['id'], 'failed');
                
                // Update appointment payment status
                $appointment_model = new Appointment();
                $appointment_model->updatePaymentStatus($payment['appointment_id'], 'failed');
                
                // Log activity
                log_activity("Paystack payment failed: Transaction ID {$transaction_id}, Amount {$amount}, Email {$email}");
            }
            break;
            
        default:
            // Handle other events if needed
            log_activity("Paystack webhook event: " . $event['event']);
            break;
    }
}

// Return a 200 response to acknowledge receipt of the webhook
http_response_code(200);
echo "OK";
?>