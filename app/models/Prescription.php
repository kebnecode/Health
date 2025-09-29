<?php
/**
 * Prescription Model
 */

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/functions.php';

class Prescription {
    private $conn;
    private $table = 'prescriptions';

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Create prescription
     */
    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " (appointment_id, doctor_id, patient_id, medication, dosage, frequency, duration, instructions) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "iiisssss",
            $data['appointment_id'],
            $data['doctor_id'],
            $data['patient_id'],
            $data['medication'],
            $data['dosage'],
            $data['frequency'],
            $data['duration'],
            $data['instructions']
        );
        
        if ($stmt->execute()) {
            $prescription_id = $this->conn->insert_id;
            $stmt->close();
            return ['success' => true, 'prescription_id' => $prescription_id];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get prescription by ID
     */
    public function getById($id) {
        $sql = "SELECT p.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, pat.first_name as patient_first_name, pat.last_name as patient_last_name, a.appointment_date FROM " . $this->table . " p JOIN users d ON p.doctor_id = d.id JOIN users pat ON p.patient_id = pat.id JOIN appointments a ON p.appointment_id = a.id WHERE p.id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $prescription = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'prescription' => $prescription];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Prescription not found.'];
        }
    }

    /**
     * Get prescriptions by patient ID
     */
    public function getByPatientId($patient_id) {
        $sql = "SELECT p.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, a.appointment_date FROM " . $this->table . " p JOIN users d ON p.doctor_id = d.id JOIN appointments a ON p.appointment_id = a.id WHERE p.patient_id = ? ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $prescriptions = [];
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'prescriptions' => $prescriptions];
    }

    /**
     * Get prescriptions by doctor ID
     */
    public function getByDoctorId($doctor_id) {
        $sql = "SELECT p.*, pat.first_name as patient_first_name, pat.last_name as patient_last_name, a.appointment_date FROM " . $this->table . " p JOIN users pat ON p.patient_id = pat.id JOIN appointments a ON p.appointment_id = a.id WHERE p.doctor_id = ? ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $prescriptions = [];
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'prescriptions' => $prescriptions];
    }

    /**
     * Get prescriptions by appointment ID
     */
    public function getByAppointmentId($appointment_id) {
        $sql = "SELECT p.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, pat.first_name as patient_first_name, pat.last_name as patient_last_name FROM " . $this->table . " p JOIN users d ON p.doctor_id = d.id JOIN users pat ON p.patient_id = pat.id WHERE p.appointment_id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $appointment_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $prescriptions = [];
        while ($row = $result->fetch_assoc()) {
            $prescriptions[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'prescriptions' => $prescriptions];
    }

    /**
     * Update prescription delivery status
     */
    public function updateDeliveryStatus($id, $is_delivered) {
        $sql = "UPDATE " . $this->table . " SET is_delivered = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("ii", $is_delivered, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Prescription delivery status updated successfully.'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get undelivered prescriptions for pharmacy
     */
    public function getUndeliveredPrescriptions() {
        $sql = "SELECT p.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, pat.first_name as patient_first_name, pat.last_name as patient_last_name FROM " . $this->table . " p JOIN users d ON p.doctor_id = d.id JOIN users pat ON p.patient_id = pat.id WHERE p.is_delivered = 0 ORDER BY p.created_at DESC";
        $result = $this->conn->query($sql);
        
        $prescriptions = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $prescriptions[] = $row;
            }
        }
        
        return ['success' => true, 'prescriptions' => $prescriptions];
    }
}
?>