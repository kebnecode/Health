<?php
/**
 * Paystack Payment Library
 */

require_once APP_PATH . '/config/config.php';

class Paystack {
    private $public_key;
    private $secret_key;
    private $base_url;
    
    public function __construct() {
        $this->public_key = PAYSTACK_PUBLIC_KEY;
        $this->secret_key = PAYSTACK_SECRET_KEY;
        $this->base_url = 'https://api.paystack.co';
    }
    
    /**
     * Initialize a payment transaction
     */
    public function initializeTransaction($data) {
        $url = $this->base_url . '/transaction/initialize';
        
        $fields = [
            'email' => $data['email'],
            'amount' => $data['amount'] * 100, // Convert to kobo
            'currency' => 'NGN',
            'reference' => $data['reference'],
            'callback_url' => $data['callback_url'],
            'metadata' => [
                'custom_fields' => [
                    [
                        'display_name' => 'Customer Name',
                        'variable_name' => 'customer_name',
                        'value' => $data['name']
                    ]
                ]
            ]
        ];
        
        $fields_string = http_build_query($fields);
        
        // Open connection
        $ch = curl_init();
        
        // Set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->secret_key,
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Execute post
        $result = curl_exec($ch);
        
        // Close connection
        curl_close($ch);
        
        return json_decode($result, true);
    }
    
    /**
     * Verify a payment transaction
     */
    public function verifyTransaction($reference) {
        $url = $this->base_url . '/transaction/verify/' . $reference;
        
        // Open connection
        $ch = curl_init();
        
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->secret_key
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Execute get
        $result = curl_exec($ch);
        
        // Close connection
        curl_close($ch);
        
        return json_decode($result, true);
    }
    
    /**
     * Get transaction details
     */
    public function getTransaction($transaction_id) {
        $url = $this->base_url . '/transaction/' . $transaction_id;
        
        // Open connection
        $ch = curl_init();
        
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->secret_key
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // Execute get
        $result = curl_exec($ch);
        
        // Close connection
        curl_close($ch);
        
        return json_decode($result, true);
    }
}
?>