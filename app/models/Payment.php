<?php
/**
 * Payment Model
 */

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/functions.php';

class Payment {
    private $conn;
    private $table = 'payments';

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Create payment record
     */
    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " (user_id, appointment_id, amount, currency, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "iidssss",
            $data['user_id'],
            $data['appointment_id'],
            $data['amount'],
            $data['currency'],
            $data['payment_method'],
            $data['transaction_id'],
            $data['status']
        );
        
        if ($stmt->execute()) {
            $payment_id = $this->conn->insert_id;
            $stmt->close();
            return ['success' => true, 'payment_id' => $payment_id];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get payment by ID
     */
    public function getById($id) {
        $sql = "SELECT p.*, u.first_name, u.last_name, u.email FROM " . $this->table . " p JOIN users u ON p.user_id = u.id WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $payment = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'payment' => $payment];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Payment not found.'];
        }
    }

    /**
     * Get payments by user ID
     */
    public function getByUserId($user_id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $payments = [];
        while ($row = $result->fetch_assoc()) {
            $payments[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'payments' => $payments];
    }

    /**
     * Update payment status
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE " . $this->table . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Payment status updated successfully.'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get payment by transaction ID
     */
    public function getByTransactionId($transaction_id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE transaction_id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("s", $transaction_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $payment = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'payment' => $payment];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Payment not found.'];
        }
    }

    /**
     * Get total revenue
     */
    public function getTotalRevenue($start_date = null, $end_date = null) {
        $sql = "SELECT SUM(amount) as total_revenue FROM " . $this->table . " WHERE status = 'success'";
        
        $params = [];
        if ($start_date) {
            $sql .= " AND created_at >= ?";
            $params[] = $start_date;
        }
        
        if ($end_date) {
            $sql .= " AND created_at <= ?";
            $params[] = $end_date;
        }
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        if (!empty($params)) {
            $stmt->bind_param(str_repeat("s", count($params)), ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'total_revenue' => $row['total_revenue'] ?: 0];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Error calculating revenue.'];
        }
    }

    /**
     * Get payments summary
     */
    public function getPaymentsSummary() {
        $sql = "SELECT 
                    COUNT(*) as total_payments,
                    SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) as successful_payments,
                    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_payments,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_payments,
                    SUM(CASE WHEN status = 'success' THEN amount ELSE 0 END) as total_revenue
                FROM " . $this->table;
        
        $result = $this->conn->query($sql);
        
        if ($result->num_rows == 1) {
            $summary = $result->fetch_assoc();
            return ['success' => true, 'summary' => $summary];
        } else {
            return ['success' => false, 'message' => 'Error getting payments summary.'];
        }
    }
}
?>