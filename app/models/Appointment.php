<?php
/**
 * Appointment Model
 */

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/functions.php';

class Appointment {
    private $conn;
    private $table = 'appointments';

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Create appointment
     */
    public function create($data) {
        $sql = "INSERT INTO " . $this->table . " (patient_id, doctor_id, appointment_date, appointment_time, reason, consultation_type) VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "iissss",
            $data['patient_id'],
            $data['doctor_id'],
            $data['appointment_date'],
            $data['appointment_time'],
            $data['reason'],
            $data['consultation_type']
        );
        
        if ($stmt->execute()) {
            $appointment_id = $this->conn->insert_id;
            $stmt->close();
            return ['success' => true, 'appointment_id' => $appointment_id];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get appointment by ID
     */
    public function getById($id) {
        $sql = "SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name, p.email as patient_email, d.first_name as doctor_first_name, d.last_name as doctor_last_name, d.email as doctor_email FROM " . $this->table . " a JOIN users p ON a.patient_id = p.id JOIN users d ON a.doctor_id = d.id WHERE a.id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $appointment = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'appointment' => $appointment];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Appointment not found.'];
        }
    }

    /**
     * Get appointments by patient ID
     */
    public function getByPatientId($patient_id) {
        $sql = "SELECT a.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, dp.specialization FROM " . $this->table . " a JOIN users d ON a.doctor_id = d.id JOIN doctor_profiles dp ON d.id = dp.user_id WHERE a.patient_id = ? ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'appointments' => $appointments];
    }

    /**
     * Get appointments by doctor ID
     */
    public function getByDoctorId($doctor_id) {
        $sql = "SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name FROM " . $this->table . " a JOIN users p ON a.patient_id = p.id WHERE a.doctor_id = ? ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'appointments' => $appointments];
    }

    /**
     * Update appointment status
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
            return ['success' => true, 'message' => 'Appointment status updated successfully.'];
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
     * Generate video meeting link
     */
    public function generateMeetingLink($appointment_id) {
        // In a real application, you would integrate with a video service API
        // For now, we'll generate a simple link
        $meeting_link = base_url("video-call.php?appointment=" . $appointment_id);
        
        $sql = "UPDATE " . $this->table . " SET meeting_link = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("si", $meeting_link, $appointment_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'meeting_link' => $meeting_link];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get upcoming appointments for a doctor
     */
    public function getUpcomingAppointments($doctor_id, $date = null) {
        $date = $date ?: date('Y-m-d');
        
        $sql = "SELECT a.*, p.first_name as patient_first_name, p.last_name as patient_last_name FROM " . $this->table . " a JOIN users p ON a.patient_id = p.id WHERE a.doctor_id = ? AND a.appointment_date >= ? AND a.status IN ('pending', 'confirmed') ORDER BY a.appointment_date ASC, a.appointment_time ASC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("is", $doctor_id, $date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'appointments' => $appointments];
    }

    /**
     * Get upcoming appointments for a patient
     */
    public function getUpcomingPatientAppointments($patient_id, $date = null) {
        $date = $date ?: date('Y-m-d');
        
        $sql = "SELECT a.*, d.first_name as doctor_first_name, d.last_name as doctor_last_name, dp.specialization FROM " . $this->table . " a JOIN users d ON a.doctor_id = d.id JOIN doctor_profiles dp ON d.id = dp.user_id WHERE a.patient_id = ? AND a.appointment_date >= ? AND a.status IN ('pending', 'confirmed') ORDER BY a.appointment_date ASC, a.appointment_time ASC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("is", $patient_id, $date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $appointments = [];
        while ($row = $result->fetch_assoc()) {
            $appointments[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'appointments' => $appointments];
    }
}
?>