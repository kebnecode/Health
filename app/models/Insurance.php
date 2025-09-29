<?php
/**
 * Insurance Model
 * Handles health insurance providers and patient insurance policies
 */

class Insurance {
    private $conn;
    private $table_providers = 'insurance_providers';
    private $table_patient_insurance = 'patient_insurance';

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    /**
     * Get all insurance providers
     */
    public function getAllProviders() {
        $sql = "SELECT * FROM {$this->table_providers} ORDER BY name ASC";
        $result = $this->conn->query($sql);
        
        $providers = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $providers[] = $row;
            }
        }
        
        return ['success' => true, 'providers' => $providers];
    }

    /**
     * Get insurance provider by ID
     */
    public function getProviderById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_providers} WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            return ['success' => true, 'provider' => $result->fetch_assoc()];
        }
        
        return ['success' => false, 'message' => 'Insurance provider not found'];
    }

    /**
     * Add a new insurance provider
     */
    public function addProvider($data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table_providers} (name, description, logo) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['name'], $data['description'], $data['logo']);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Insurance provider added successfully', 'id' => $this->conn->insert_id];
        }
        
        return ['success' => false, 'message' => 'Failed to add insurance provider: ' . $stmt->error];
    }

    /**
     * Update insurance provider
     */
    public function updateProvider($id, $data) {
        $stmt = $this->conn->prepare("UPDATE {$this->table_providers} SET name = ?, description = ?, logo = ? WHERE id = ?");
        $stmt->bind_param("sssi", $data['name'], $data['description'], $data['logo'], $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Insurance provider updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update insurance provider: ' . $stmt->error];
    }

    /**
     * Delete insurance provider
     */
    public function deleteProvider($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table_providers} WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Insurance provider deleted successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to delete insurance provider: ' . $stmt->error];
    }

    /**
     * Get patient insurance policies
     */
    public function getPatientPolicies($patient_id) {
        $stmt = $this->conn->prepare("SELECT pi.*, ip.name as provider_name FROM {$this->table_patient_insurance} pi 
                                      JOIN {$this->table_providers} ip ON pi.provider_id = ip.id 
                                      WHERE pi.patient_id = ? ORDER BY pi.created_at DESC");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $policies = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $policies[] = $row;
            }
        }
        
        return ['success' => true, 'policies' => $policies];
    }

    /**
     * Get patient policy by ID
     */
    public function getPatientPolicyById($policy_id, $patient_id) {
        $stmt = $this->conn->prepare("SELECT pi.*, ip.name as provider_name FROM {$this->table_patient_insurance} pi 
                                      JOIN {$this->table_providers} ip ON pi.provider_id = ip.id 
                                      WHERE pi.id = ? AND pi.patient_id = ?");
        $stmt->bind_param("ii", $policy_id, $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            return ['success' => true, 'policy' => $result->fetch_assoc()];
        }
        
        return ['success' => false, 'message' => 'Insurance policy not found'];
    }

    /**
     * Add patient insurance policy
     */
    public function addPatientPolicy($data) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table_patient_insurance} 
                                      (patient_id, provider_id, policy_number, coverage_details, expiry_date, is_active) 
                                      VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssi", 
            $data['patient_id'], 
            $data['provider_id'], 
            $data['policy_number'], 
            $data['coverage_details'], 
            $data['expiry_date'], 
            $data['is_active']
        );
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Insurance policy added successfully', 'id' => $this->conn->insert_id];
        }
        
        return ['success' => false, 'message' => 'Failed to add insurance policy: ' . $stmt->error];
    }

    /**
     * Update patient insurance policy
     */
    public function updatePatientPolicy($policy_id, $data) {
        $stmt = $this->conn->prepare("UPDATE {$this->table_patient_insurance} 
                                      SET provider_id = ?, policy_number = ?, coverage_details = ?, expiry_date = ?, is_active = ? 
                                      WHERE id = ?");
        $stmt->bind_param("isssii", 
            $data['provider_id'], 
            $data['policy_number'], 
            $data['coverage_details'], 
            $data['expiry_date'], 
            $data['is_active'], 
            $policy_id
        );
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Insurance policy updated successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to update insurance policy: ' . $stmt->error];
    }

    /**
     * Delete patient insurance policy
     */
    public function deletePatientPolicy($policy_id, $patient_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table_patient_insurance} WHERE id = ? AND patient_id = ?");
        $stmt->bind_param("ii", $policy_id, $patient_id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Insurance policy deleted successfully'];
        }
        
        return ['success' => false, 'message' => 'Failed to delete insurance policy: ' . $stmt->error];
    }

    /**
     * Check if patient policy is valid (not expired and active)
     */
    public function isPolicyValid($policy_id, $patient_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_patient_insurance} 
                                      WHERE id = ? AND patient_id = ? AND is_active = 1 AND expiry_date >= CURDATE()");
        $stmt->bind_param("ii", $policy_id, $patient_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result && $result->num_rows > 0;
    }

    /**
     * Get coverage details for a policy
     */
    public function getCoverageDetails($policy_id, $patient_id) {
        $result = $this->getPatientPolicyById($policy_id, $patient_id);
        
        if ($result['success']) {
            return ['success' => true, 'coverage' => $result['policy']['coverage_details']];
        }
        
        return ['success' => false, 'message' => 'Coverage details not found'];
    }
}
?>