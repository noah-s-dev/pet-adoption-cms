<?php
/**
 * Admin Model Class
 * Pet Adoption CMS
 */

class Admin {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Authenticate admin user
     */
    public function authenticate($username, $password) {
        try {
            $sql = "SELECT id, username, email, password_hash FROM admins WHERE username = ? OR email = ?";
            $admin = $this->db->fetch($sql, [$username, $username]);

            if ($admin && verifyPassword($password, $admin['password_hash'])) {
                // Set session variables
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_email'] = $admin['email'];
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log("Admin authentication error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Logout admin user
     */
    public function logout() {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_username']);
        unset($_SESSION['admin_email']);
        session_destroy();
    }

    /**
     * Get admin by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT id, username, email, created_at FROM admins WHERE id = ?";
            return $this->db->fetch($sql, [$id]);
        } catch (Exception $e) {
            error_log("Get admin by ID error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get admin by username
     */
    public function getByUsername($username) {
        try {
            $sql = "SELECT id, username, email, created_at FROM admins WHERE username = ?";
            return $this->db->fetch($sql, [$username]);
        } catch (Exception $e) {
            error_log("Get admin by username error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new admin
     */
    public function create($username, $email, $password) {
        try {
            // Check if username or email already exists
            if ($this->getByUsername($username)) {
                throw new Exception("Username already exists");
            }

            $existingEmail = $this->db->fetch("SELECT id FROM admins WHERE email = ?", [$email]);
            if ($existingEmail) {
                throw new Exception("Email already exists");
            }

            // Validate email
            if (!isValidEmail($email)) {
                throw new Exception("Invalid email address");
            }

            // Hash password
            $passwordHash = hashPassword($password);

            // Insert new admin
            $sql = "INSERT INTO admins (username, email, password_hash) VALUES (?, ?, ?)";
            $this->db->query($sql, [$username, $email, $passwordHash]);

            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Create admin error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update admin password
     */
    public function updatePassword($adminId, $newPassword) {
        try {
            $passwordHash = hashPassword($newPassword);
            $sql = "UPDATE admins SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $this->db->query($sql, [$passwordHash, $adminId]);
            return true;
        } catch (Exception $e) {
            error_log("Update admin password error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Update admin profile
     */
    public function updateProfile($adminId, $email) {
        try {
            // Validate email
            if (!isValidEmail($email)) {
                throw new Exception("Invalid email address");
            }

            // Check if email already exists for another admin
            $existingEmail = $this->db->fetch("SELECT id FROM admins WHERE email = ? AND id != ?", [$email, $adminId]);
            if ($existingEmail) {
                throw new Exception("Email already exists");
            }

            $sql = "UPDATE admins SET email = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $this->db->query($sql, [$email, $adminId]);
            return true;
        } catch (Exception $e) {
            error_log("Update admin profile error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get all admins
     */
    public function getAll() {
        try {
            $sql = "SELECT id, username, email, created_at FROM admins ORDER BY created_at DESC";
            return $this->db->fetchAll($sql);
        } catch (Exception $e) {
            error_log("Get all admins error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Delete admin
     */
    public function delete($adminId) {
        try {
            // Don't allow deletion if it's the last admin
            $adminCount = $this->db->fetch("SELECT COUNT(*) as count FROM admins")['count'];
            if ($adminCount <= 1) {
                throw new Exception("Cannot delete the last admin user");
            }

            $sql = "DELETE FROM admins WHERE id = ?";
            $this->db->query($sql, [$adminId]);
            return true;
        } catch (Exception $e) {
            error_log("Delete admin error: " . $e->getMessage());
            throw $e;
        }
    }
}
?>

