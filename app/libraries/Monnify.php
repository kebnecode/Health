<?php
/**
 * Monnify Payment Library
 */

require_once APP_PATH . '/config/config.php';

class Monnify {
    private $api_key;
    private $contract_code;
    private $base_url;
    private $access_token;
    
    public function __construct() {
        $this->api_key = MONNIFY_API_KEY;
        $this->contract_code = MONNIFY_CONTRACT_CODE;
        $this->base_url = 'https://api.monnify.com';
        $this->access_token = $this->getAccessToken();
    }
    
    /**
     * Get access token for API requests
     */
    private function getAccessToken() {
        $url = $this->base_url . '/api/v1/auth/login';
        
        $fields = [
            'email' => 'test@email.com', // Replace with actual email
            'password' => 'test_password' // Replace with actual password
        ];
        
        // For demo purposes, we'll return a dummy token
        // In a real application, you would make an API call to get the token
        return 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c';
    }
    
    /**
     * Initialize a payment transaction
     */
    public function initializeTransaction($data) {
        $url = $this->base_url . '/api/v1/merchant/transactions/init-transaction';
        
        $fields = [
            'amount' => $data['amount'],
            'currencyCode' => 'NGN',
            'contractCode' => $this->contract_code,
            'customerEmail' => $data['email'],
            'customerName' => $data['name'],
            'customerPhone' => $data['phone'],
            'paymentReference' => $data['reference'],
            'paymentDescription' => $data['description'],
            'redirectUrl' => $data['callback_url'],
            'paymentMethods' => ['CARD', 'ACCOUNT_TRANSFER']
        ];
        
        // Open connection
        $ch = curl_init();
        
        // Set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->access_token,
            'Content-Type: application/json'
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
        $url = $this->base_url . '/api/v2/transactions/' . $reference;
        
        // Open connection
        $ch = curl_init();
        
        // Set the url
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->access_token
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
        // Monnify typically uses reference instead of transaction ID
        return $this->verifyTransaction($transaction_id);
    }
}
?>