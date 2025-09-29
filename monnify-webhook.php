<?php
/**
 * Monnify Webhook Handler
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

// Decode the JSON
$event = json_decode($input, true);

// Log the event for debugging
log_activity("Monnify webhook received: " . print_r($event, true));

// Handle different event types
if (isset($event['eventType'])) {
    switch ($event['eventType']) {
        case 'SUCCESSFUL_TRANSACTION':
            // Payment was successful
            $data = $event['data'];
            $transaction_id = $data['transactionReference'];
            $amount = $data['amount'];
            $customer_email = $data['customer']['email'];
            $payment_status = $data['paymentStatus'];
            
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
                log_activity("Monnify payment successful: Transaction ID {$transaction_id}, Amount {$amount}, Email {$customer_email}");
            }
            break;
            
        case 'FAILED_TRANSACTION':
            // Payment failed
            $data = $event['data'];
            $transaction_id = $data['transactionReference'];
            $amount = $data['amount'];
            $customer_email = $data['customer']['email'];
            $payment_status = $data['paymentStatus'];
            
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
                log_activity("Monnify payment failed: Transaction ID {$transaction_id}, Amount {$amount}, Email {$customer_email}");
            }
            break;
            
        default:
            // Handle other events if needed
            log_activity("Monnify webhook event: " . $event['eventType']);
            break;
    }
}

// Return a 200 response to acknowledge receipt of the webhook
http_response_code(200);
echo "OK";
?>