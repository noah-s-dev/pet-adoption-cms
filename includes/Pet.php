<?php
/**
 * Pet Model Class
 * Pet Adoption CMS
 */

class Pet {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Get all pets with optional filters and pagination
     */
    public function getAll($filters = [], $page = 1, $perPage = 12) {
        try {
            $where = ["1=1"];
            $params = [];

            // Apply filters
            if (!empty($filters['type_id'])) {
                $where[] = "p.type_id = ?";
                $params[] = $filters['type_id'];
            }

            if (!empty($filters['gender'])) {
                $where[] = "p.gender = ?";
                $params[] = $filters['gender'];
            }

            if (!empty($filters['size'])) {
                $where[] = "p.size = ?";
                $params[] = $filters['size'];
            }

            if (!empty($filters['age_range'])) {
                switch ($filters['age_range']) {
                    case 'young':
                        $where[] = "(p.age_years = 0 OR (p.age_years = 1 AND p.age_months <= 6))";
                        break;
                    case 'adult':
                        $where[] = "(p.age_years > 1 OR (p.age_years = 1 AND p.age_months > 6)) AND p.age_years < 7";
                        break;
                    case 'senior':
                        $where[] = "p.age_years >= 7";
                        break;
                }
            }

            if (!empty($filters['search'])) {
                $where[] = "(p.name LIKE ? OR p.breed LIKE ? OR p.description LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }

            if (isset($filters['is_adopted'])) {
                $where[] = "p.is_adopted = ?";
                $params[] = $filters['is_adopted'] ? 1 : 0;
            }

            if (isset($filters['is_featured'])) {
                $where[] = "p.is_featured = ?";
                $params[] = $filters['is_featured'] ? 1 : 0;
            }

            $whereClause = implode(' AND ', $where);

            // Count total records
            $countSql = "SELECT COUNT(*) as total FROM pets p 
                        JOIN pet_types pt ON p.type_id = pt.id 
                        WHERE $whereClause";
            $totalRecords = $this->db->fetch($countSql, $params)['total'];

            // Calculate pagination
            $offset = ($page - 1) * $perPage;
            $totalPages = ceil($totalRecords / $perPage);

            // Get pets with pagination
            $sql = "SELECT p.*, pt.name as type_name 
                   FROM pets p 
                   JOIN pet_types pt ON p.type_id = pt.id 
                   WHERE $whereClause 
                   ORDER BY p.is_featured DESC, p.created_at DESC 
                   LIMIT ? OFFSET ?";
            
            $params[] = $perPage;
            $params[] = $offset;
            
            $pets = $this->db->fetchAll($sql, $params);

            return [
                'pets' => $pets,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total_pages' => $totalPages,
                    'total_records' => $totalRecords
                ]
            ];
        } catch (Exception $e) {
            error_log("Get all pets error: " . $e->getMessage());
            return ['pets' => [], 'pagination' => []];
        }
    }

    /**
     * Get pet by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT p.*, pt.name as type_name 
                   FROM pets p 
                   JOIN pet_types pt ON p.type_id = pt.id 
                   WHERE p.id = ?";
            return $this->db->fetch($sql, [$id]);
        } catch (Exception $e) {
            error_log("Get pet by ID error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create new pet
     */
    public function create($data) {
        try {
            $sql = "INSERT INTO pets (name, type_id, breed, age_years, age_months, gender, size, color, 
                   description, medical_notes, adoption_fee, photo_filename, is_featured) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $params = [
                sanitize($data['name']),
                (int)$data['type_id'],
                sanitize($data['breed']),
                (int)$data['age_years'],
                (int)$data['age_months'],
                sanitize($data['gender']),
                sanitize($data['size']),
                sanitize($data['color']),
                sanitize($data['description']),
                sanitize($data['medical_notes']),
                (float)$data['adoption_fee'],
                $data['photo_filename'] ?? null,
                isset($data['is_featured']) ? 1 : 0
            ];

            $this->db->query($sql, $params);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            error_log("Create pet error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update pet
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE pets SET name = ?, type_id = ?, breed = ?, age_years = ?, age_months = ?, 
                   gender = ?, size = ?, color = ?, description = ?, medical_notes = ?, 
                   adoption_fee = ?, is_featured = ?, updated_at = CURRENT_TIMESTAMP";
            
            $params = [
                sanitize($data['name']),
                (int)$data['type_id'],
                sanitize($data['breed']),
                (int)$data['age_years'],
                (int)$data['age_months'],
                sanitize($data['gender']),
                sanitize($data['size']),
                sanitize($data['color']),
                sanitize($data['description']),
                sanitize($data['medical_notes']),
                (float)$data['adoption_fee'],
                isset($data['is_featured']) ? 1 : 0
            ];

            // Update photo if provided
            if (isset($data['photo_filename'])) {
                $sql .= ", photo_filename = ?";
                $params[] = $data['photo_filename'];
            }

            $sql .= " WHERE id = ?";
            $params[] = $id;

            $this->db->query($sql, $params);
            return true;
        } catch (Exception $e) {
            error_log("Update pet error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Mark pet as adopted
     */
    public function markAsAdopted($id) {
        try {
            $sql = "UPDATE pets SET is_adopted = 1, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $this->db->query($sql, [$id]);
            return true;
        } catch (Exception $e) {
            error_log("Mark pet as adopted error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark pet as available
     */
    public function markAsAvailable($id) {
        try {
            $sql = "UPDATE pets SET is_adopted = 0, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $this->db->query($sql, [$id]);
            return true;
        } catch (Exception $e) {
            error_log("Mark pet as available error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete pet
     */
    public function delete($id) {
        try {
            // Get pet info to delete photo file
            $pet = $this->getById($id);
            
            // Delete pet record
            $sql = "DELETE FROM pets WHERE id = ?";
            $this->db->query($sql, [$id]);

            // Delete photo file if exists
            if ($pet && !empty($pet['photo_filename'])) {
                deleteFile($pet['photo_filename']);
            }

            return true;
        } catch (Exception $e) {
            error_log("Delete pet error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get featured pets
     */
    public function getFeatured($limit = 6) {
        try {
            $sql = "SELECT p.*, pt.name as type_name 
                   FROM pets p 
                   JOIN pet_types pt ON p.type_id = pt.id 
                   WHERE p.is_featured = 1 AND p.is_adopted = 0 
                   ORDER BY p.created_at DESC 
                   LIMIT ?";
            return $this->db->fetchAll($sql, [$limit]);
        } catch (Exception $e) {
            error_log("Get featured pets error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get recent pets
     */
    public function getRecent($limit = 8) {
        try {
            $sql = "SELECT p.*, pt.name as type_name 
                   FROM pets p 
                   JOIN pet_types pt ON p.type_id = pt.id 
                   WHERE p.is_adopted = 0 
                   ORDER BY p.created_at DESC 
                   LIMIT ?";
            return $this->db->fetchAll($sql, [$limit]);
        } catch (Exception $e) {
            error_log("Get recent pets error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get statistics
     */
    public function getStatistics() {
        try {
            $stats = [];
            
            // Total pets
            $stats['total'] = $this->db->fetch("SELECT COUNT(*) as count FROM pets")['count'];
            
            // Available pets
            $stats['available'] = $this->db->fetch("SELECT COUNT(*) as count FROM pets WHERE is_adopted = 0")['count'];
            
            // Adopted pets
            $stats['adopted'] = $this->db->fetch("SELECT COUNT(*) as count FROM pets WHERE is_adopted = 1")['count'];
            
            // Featured pets
            $stats['featured'] = $this->db->fetch("SELECT COUNT(*) as count FROM pets WHERE is_featured = 1")['count'];
            
            // Pets by type
            $stats['by_type'] = $this->db->fetchAll("
                SELECT pt.name, COUNT(p.id) as count 
                FROM pet_types pt 
                LEFT JOIN pets p ON pt.id = p.type_id 
                GROUP BY pt.id, pt.name 
                ORDER BY count DESC
            ");

            return $stats;
        } catch (Exception $e) {
            error_log("Get pet statistics error: " . $e->getMessage());
            return [];
        }
    }
}
?>

