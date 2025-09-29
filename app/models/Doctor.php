<?php
/**
 * Doctor Model
 */

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/functions.php';

class Doctor {
    private $conn;
    private $table = 'doctor_profiles';

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Create doctor profile
     */
    public function createProfile($data) {
        $sql = "INSERT INTO " . $this->table . " (user_id, specialization, license_number, years_of_experience, education, bio, consultation_fee, available_days) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "ississss",
            $data['user_id'],
            $data['specialization'],
            $data['license_number'],
            $data['years_of_experience'],
            $data['education'],
            $data['bio'],
            $data['consultation_fee'],
            $data['available_days']
        );
        
        if ($stmt->execute()) {
            $profile_id = $this->conn->insert_id;
            $stmt->close();
            return ['success' => true, 'profile_id' => $profile_id];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get doctor profile by user ID
     */
    public function getProfileByUserId($user_id) {
        $sql = "SELECT dp.*, u.first_name, u.last_name, u.email, u.phone, u.profile_picture FROM " . $this->table . " dp JOIN users u ON dp.user_id = u.id WHERE dp.user_id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $profile = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'profile' => $profile];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Doctor profile not found.'];
        }
    }

    /**
     * Get doctor profile by ID
     */
    public function getProfileById($id) {
        $sql = "SELECT dp.*, u.first_name, u.last_name, u.email, u.phone, u.profile_picture FROM " . $this->table . " dp JOIN users u ON dp.user_id = u.id WHERE dp.id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $profile = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'profile' => $profile];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Doctor profile not found.'];
        }
    }

    /**
     * Update doctor profile
     */
    public function updateProfile($id, $data) {
        $sql = "UPDATE " . $this->table . " SET specialization = ?, license_number = ?, years_of_experience = ?, education = ?, bio = ?, consultation_fee = ?, available_days = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "ssissssi",
            $data['specialization'],
            $data['license_number'],
            $data['years_of_experience'],
            $data['education'],
            $data['bio'],
            $data['consultation_fee'],
            $data['available_days'],
            $id
        );
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Profile updated successfully.'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Update doctor rating
     */
    public function updateRating($doctor_id, $rating) {
        // First get current rating info
        $sql = "SELECT rating, total_ratings FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $current_rating = $row['rating'];
            $total_ratings = $row['total_ratings'];
            
            // Calculate new rating
            $new_total_ratings = $total_ratings + 1;
            $new_rating = (($current_rating * $total_ratings) + $rating) / $new_total_ratings;
            
            // Update rating
            $sql = "UPDATE " . $this->table . " SET rating = ?, total_ratings = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            
            if (!$stmt) {
                return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
            }
            
            $stmt->bind_param("dii", $new_rating, $new_total_ratings, $doctor_id);
            
            if ($stmt->execute()) {
                $stmt->close();
                return ['success' => true, 'message' => 'Rating updated successfully.'];
            } else {
                $error = $stmt->error;
                $stmt->close();
                return ['success' => false, 'message' => $error];
            }
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Doctor not found.'];
        }
    }

    /**
     * Get all doctors with profiles
     */
    public function getAllDoctors() {
        $sql = "SELECT dp.*, u.first_name, u.last_name, u.email, u.phone, u.profile_picture FROM " . $this->table . " dp JOIN users u ON dp.user_id = u.id WHERE u.status = 'active' ORDER BY dp.rating DESC";
        $result = $this->conn->query($sql);
        
        $doctors = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $doctors[] = $row;
            }
        }
        
        return ['success' => true, 'doctors' => $doctors];
    }

    /**
     * Search doctors
     */
    public function searchDoctors($search_term) {
        $sql = "SELECT dp.*, u.first_name, u.last_name, u.email, u.phone, u.profile_picture FROM " . $this->table . " dp JOIN users u ON dp.user_id = u.id WHERE u.status = 'active' AND (u.first_name LIKE ? OR u.last_name LIKE ? OR dp.specialization LIKE ?) ORDER BY dp.rating DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $search_param = "%$search_term%";
        $stmt->bind_param("sss", $search_param, $search_param, $search_param);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $doctors = [];
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'doctors' => $doctors];
    }
}
?>