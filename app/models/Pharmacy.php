<?php
/**
 * Pharmacy Model
 */

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/functions.php';

class Pharmacy {
    private $conn;
    private $table = 'pharmacy_orders';

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Create pharmacy order
     */
    public function createOrder($data) {
        $sql = "INSERT INTO " . $this->table . " (prescription_id, patient_id, delivery_address, delivery_method, delivery_fee, total_amount) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "iissdd",
            $data['prescription_id'],
            $data['patient_id'],
            $data['delivery_address'],
            $data['delivery_method'],
            $data['delivery_fee'],
            $data['total_amount']
        );
        
        if ($stmt->execute()) {
            $order_id = $this->conn->insert_id;
            $stmt->close();
            return ['success' => true, 'order_id' => $order_id];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get order by ID
     */
    public function getOrderById($id) {
        $sql = "SELECT po.*, p.first_name as patient_first_name, p.last_name as patient_last_name, ph.first_name as pharmacist_first_name, ph.last_name as pharmacist_last_name FROM " . $this->table . " po JOIN users p ON po.patient_id = p.id LEFT JOIN users ph ON po.pharmacist_id = ph.id WHERE po.id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $order = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'order' => $order];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Order not found.'];
        }
    }

    /**
     * Get orders by patient ID
     */
    public function getOrdersByPatientId($patient_id) {
        $sql = "SELECT po.*, p.first_name as patient_first_name, p.last_name as patient_last_name FROM " . $this->table . " po JOIN users p ON po.patient_id = p.id WHERE po.patient_id = ? ORDER BY po.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'orders' => $orders];
    }

    /**
     * Update order status
     */
    public function updateOrderStatus($id, $status) {
        $sql = "UPDATE " . $this->table . " SET order_status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Order status updated successfully.'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Assign pharmacist to order
     */
    public function assignPharmacist($order_id, $pharmacist_id) {
        $sql = "UPDATE " . $this->table . " SET pharmacist_id = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("ii", $pharmacist_id, $order_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Pharmacist assigned successfully.'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus($id, $status) {
        $sql = "UPDATE " . $this->table . " SET payment_status = ? WHERE id = ?";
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
     * Get pending orders for pharmacy
     */
    public function getPendingOrders() {
        $sql = "SELECT po.*, p.first_name as patient_first_name, p.last_name as patient_last_name FROM " . $this->table . " po JOIN users p ON po.patient_id = p.id WHERE po.order_status = 'pending' ORDER BY po.created_at ASC";
        $result = $this->conn->query($sql);
        
        $orders = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
        }
        
        return ['success' => true, 'orders' => $orders];
    }
}
?>