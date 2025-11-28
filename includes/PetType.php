<?php
/**
 * Pet Type Model Class
 * Pet Adoption CMS
 */

class PetType {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all pet types
     */
    public function getAll() {
        try {
            $sql = "SELECT * FROM pet_types ORDER BY name ASC";
            return $this->db->fetchAll($sql);
        } catch (Exception $e) {
            error_log("Get all pet types error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get pet type by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT * FROM pet_types WHERE id = ?";
            return $this->db->fetch($sql, [$id]);
        } catch (Exception $e) {
            error_log("Get pet type by ID error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get pet type by name
     */
    public function getByName($name) {
        try {
            $sql = "SELECT * FROM pet_types WHERE name = ?";
            return $this->db->fetch($sql, [$name]);
        } catch (Exception $e) {
            error_log("Get pet type by name error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new pet type
     */
    public function create($name, $description = '') {
        try {
            // Check if name already exists
            if ($this->getByName($name)) {
                throw new Exception("Pet type name already exists");
            }

            $sql = "INSERT INTO pet_types (name, description) VALUES (?, ?)";
            $this->db->query($sql, [sanitize($name), sanitize($description)]);
            
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Create pet type error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update pet type
     */
    public function update($id, $name, $description = '') {
        try {
            // Check if name already exists for another type
            $existing = $this->db->fetch("SELECT id FROM pet_types WHERE name = ? AND id != ?", [$name, $id]);
            if ($existing) {
                throw new Exception("Pet type name already exists");
            }

            $sql = "UPDATE pet_types SET name = ?, description = ? WHERE id = ?";
            $this->db->query($sql, [sanitize($name), sanitize($description), $id]);
            
            return true;
        } catch (Exception $e) {
            error_log("Update pet type error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete pet type
     */
    public function delete($id) {
        try {
            // Check if any pets are using this type
            $petCount = $this->db->fetch("SELECT COUNT(*) as count FROM pets WHERE type_id = ?", [$id])['count'];
            if ($petCount > 0) {
                throw new Exception("Cannot delete pet type that is being used by pets");
            }

            $sql = "DELETE FROM pet_types WHERE id = ?";
            $this->db->query($sql, [$id]);
            
            return true;
        } catch (Exception $e) {
            error_log("Delete pet type error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get pet types with pet counts
     */
    public function getAllWithCounts() {
        try {
            $sql = "SELECT pt.*, COUNT(p.id) as pet_count 
                   FROM pet_types pt 
                   LEFT JOIN pets p ON pt.id = p.type_id 
                   GROUP BY pt.id, pt.name, pt.description, pt.created_at 
                   ORDER BY pt.name ASC";
            return $this->db->fetchAll($sql);
        } catch (Exception $e) {
            error_log("Get pet types with counts error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get pet types for dropdown/select options
     */
    public function getForSelect() {
        try {
            $sql = "SELECT id, name FROM pet_types ORDER BY name ASC";
            return $this->db->fetchAll($sql);
        } catch (Exception $e) {
            error_log("Get pet types for select error: " . $e->getMessage());
            return [];
        }
    }
}
?>

