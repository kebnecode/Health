<?php
/**
 * User Model
 */

require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helpers/functions.php';

class User {
    private $conn;
    private $table = 'users';

    public function __construct() {
        $this->conn = getDBConnection();
    }

    /**
     * Register a new user
     */
    public function register($data) {
        $sql = "INSERT INTO " . $this->table . " (first_name, last_name, email, phone, password, role, date_of_birth, gender, address, city, state, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $hashed_password = hash_password($data['password']);
        
        $stmt->bind_param(
            "ssssssssssss",
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'],
            $hashed_password,
            $data['role'],
            $data['date_of_birth'],
            $data['gender'],
            $data['address'],
            $data['city'],
            $data['state'],
            $data['country']
        );
        
        if ($stmt->execute()) {
            $user_id = $this->conn->insert_id;
            $stmt->close();
            return ['success' => true, 'user_id' => $user_id];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        $sql = "SELECT id, first_name, last_name, email, password, role, status FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Check if account is active
            if ($user['status'] !== 'active') {
                $stmt->close();
                return ['success' => false, 'message' => 'Account is not active. Please contact support.'];
            }
            
            // Verify password
            if (verify_password($password, $user['password'])) {
                unset($user['password']); // Remove password from returned data
                $stmt->close();
                return ['success' => true, 'user' => $user];
            } else {
                $stmt->close();
                return ['success' => false, 'message' => 'Invalid password.'];
            }
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'No user found with this email.'];
        }
    }

    /**
     * Get user by ID
     */
    public function getUserById($id) {
        $sql = "SELECT id, first_name, last_name, email, phone, role, date_of_birth, gender, address, city, state, country, profile_picture, is_verified, status, created_at FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'user' => $user];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'User not found.'];
        }
    }

    /**
     * Get user by email
     */
    public function getUserByEmail($email) {
        $sql = "SELECT id, first_name, last_name, email, phone, role, date_of_birth, gender, address, city, state, country, profile_picture, is_verified, status, created_at FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            $stmt->close();
            return ['success' => true, 'user' => $user];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'User not found.'];
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile($id, $data) {
        $sql = "UPDATE " . $this->table . " SET first_name = ?, last_name = ?, phone = ?, date_of_birth = ?, gender = ?, address = ?, city = ?, state = ?, country = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(
            "sssssssssi",
            $data['first_name'],
            $data['last_name'],
            $data['phone'],
            $data['date_of_birth'],
            $data['gender'],
            $data['address'],
            $data['city'],
            $data['state'],
            $data['country'],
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
     * Update profile picture
     */
    public function updateProfilePicture($id, $profile_picture) {
        $sql = "UPDATE " . $this->table . " SET profile_picture = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("si", $profile_picture, $id);
        
        if ($stmt->execute()) {
            $stmt->close();
            return ['success' => true, 'message' => 'Profile picture updated successfully.'];
        } else {
            $error = $stmt->error;
            $stmt->close();
            return ['success' => false, 'message' => $error];
        }
    }

    /**
     * Get all users by role
     */
    public function getUsersByRole($role) {
        $sql = "SELECT id, first_name, last_name, email, phone, role, date_of_birth, gender, address, city, state, country, profile_picture, is_verified, status, created_at FROM " . $this->table . " WHERE role = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param("s", $role);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'users' => $users];
    }

    /**
     * Search users
     */
    public function searchUsers($search_term, $role = null) {
        $sql = "SELECT id, first_name, last_name, email, phone, role, date_of_birth, gender, address, city, state, country, profile_picture, is_verified, status, created_at FROM " . $this->table . " WHERE (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
        
        $params = ["%$search_term%", "%$search_term%", "%$search_term%"];
        
        if ($role) {
            $sql .= " AND role = ?";
            $params[] = $role;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $this->conn->error];
        }
        
        $stmt->bind_param(str_repeat("s", count($params)), ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        $stmt->close();
        return ['success' => true, 'users' => $users];
    }
}
?>