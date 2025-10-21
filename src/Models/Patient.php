<?php

namespace DentalClinic\Models;

use DentalClinic\Core\Auth;

/**
 * Patient Model with Role-based Access Control
 */
class Patient extends BaseModel
{
    protected string $table = 'patients';
    protected array $fillable = [
        'user_id', 'patient_id', 'emergency_contact_name', 'emergency_contact_phone',
        'blood_group', 'allergies', 'medical_history', 'insurance_provider',
        'insurance_number', 'preferred_doctor_id'
    ];

    /**
     * Find patient with user information
     */
    public function findWithUser(int $id): ?array
    {
        $sql = "
            SELECT p.*, u.first_name, u.last_name, u.email, u.phone, u.address,
                   u.date_of_birth, u.gender, u.status, u.created_at as user_created_at,
                   d.id as doctor_id, du.first_name as doctor_first_name, 
                   du.last_name as doctor_last_name
            FROM patients p
            JOIN users u ON p.user_id = u.id
            LEFT JOIN doctors d ON p.preferred_doctor_id = d.id
            LEFT JOIN users du ON d.user_id = du.id
            WHERE p.id = :id
        ";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Find patient by user ID
     */
    public function findByUserId(int $userId): ?array
    {
        $sql = "
            SELECT p.*, u.first_name, u.last_name, u.email, u.phone, u.address,
                   u.date_of_birth, u.gender, u.status
            FROM patients p
            JOIN users u ON p.user_id = u.id
            WHERE p.user_id = :user_id
        ";
        
        return $this->db->fetch($sql, ['user_id' => $userId]);
    }

    /**
     * Get all patients with user information (role-based access)
     */
    public function getAllWithUsers(array $conditions = [], int $limit = null): array
    {
        $sql = "
            SELECT p.*, u.first_name, u.last_name, u.email, u.phone, u.address,
                   u.date_of_birth, u.gender, u.status,
                   d.id as doctor_id, du.first_name as doctor_first_name, 
                   du.last_name as doctor_last_name
            FROM patients p
            JOIN users u ON p.user_id = u.id
            LEFT JOIN doctors d ON p.preferred_doctor_id = d.id
            LEFT JOIN users du ON d.user_id = du.id
        ";
        
        $params = [];
        
        // Role-based filtering
        if (Auth::hasRole('doctor')) {
            // Doctors can only see their own patients
            $sql .= " WHERE EXISTS (
                SELECT 1 FROM appointments a 
                JOIN doctors doc ON a.doctor_id = doc.id 
                WHERE a.patient_id = p.id AND doc.user_id = :current_user_id
            )";
            $params['current_user_id'] = Auth::id();
        }
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "p.{$field} = :{$field}";
                $params[$field] = $value;
            }
            
            if (Auth::hasRole('doctor')) {
                $sql .= " AND " . implode(' AND ', $whereClauses);
            } else {
                $sql .= " WHERE " . implode(' AND ', $whereClauses);
            }
        }
        
        $sql .= " ORDER BY u.first_name, u.last_name";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Create patient with user
     */
    public function createWithUser(array $userData, array $patientData): int
    {
        $this->db->beginTransaction();
        
        try {
            // Create user first
            $userModel = new User();
            $userId = $userModel->create($userData);
            
            // Generate patient ID
            $patientData['patient_id'] = $this->generatePatientId();
            $patientData['user_id'] = $userId;
            
            // Create patient
            $patientId = $this->create($patientData);
            
            $this->db->commit();
            return $patientId;
            
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Update patient with user information
     */
    public function updateWithUser(int $patientId, array $userData, array $patientData): bool
    {
        $patient = $this->find($patientId);
        if (!$patient) {
            return false;
        }

        $this->db->beginTransaction();
        
        try {
            // Update user
            $userModel = new User();
            $userModel->update($patient['user_id'], $userData);
            
            // Update patient
            $this->update($patientId, $patientData);
            
            $this->db->commit();
            return true;
            
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Generate unique patient ID
     */
    private function generatePatientId(): string
    {
        $prefix = 'P';
        $year = date('Y');
        
        // Get the last patient ID for this year
        $sql = "
            SELECT patient_id 
            FROM patients 
            WHERE patient_id LIKE :pattern 
            ORDER BY patient_id DESC 
            LIMIT 1
        ";
        
        $pattern = $prefix . $year . '%';
        $result = $this->db->fetch($sql, ['pattern' => $pattern]);
        
        if ($result) {
            // Extract number and increment
            $lastNumber = (int) substr($result['patient_id'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $year . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get patient statistics
     */
    public function getStatistics(): array
    {
        $stats = [];
        
        // Total patients
        $stats['total'] = $this->count();
        
        // Active patients (those with appointments in last 6 months)
        $sql = "
            SELECT COUNT(DISTINCT p.id) as count
            FROM patients p
            JOIN appointments a ON p.id = a.patient_id
            WHERE a.appointment_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        ";
        $result = $this->db->fetch($sql);
        $stats['active'] = (int) $result['count'];
        
        // New patients this month
        $sql = "
            SELECT COUNT(*) as count
            FROM patients p
            JOIN users u ON p.user_id = u.id
            WHERE MONTH(u.created_at) = MONTH(CURDATE()) 
            AND YEAR(u.created_at) = YEAR(CURDATE())
        ";
        $result = $this->db->fetch($sql);
        $stats['new_this_month'] = (int) $result['count'];
        
        // Patients by gender
        $sql = "
            SELECT u.gender, COUNT(*) as count
            FROM patients p
            JOIN users u ON p.user_id = u.id
            WHERE u.gender IS NOT NULL
            GROUP BY u.gender
        ";
        $stats['by_gender'] = $this->db->fetchAll($sql);
        
        return $stats;
    }

    /**
     * Search patients (role-based)
     */
    public function search(string $query, int $limit = 20): array
    {
        $sql = "
            SELECT p.*, u.first_name, u.last_name, u.email, u.phone
            FROM patients p
            JOIN users u ON p.user_id = u.id
            WHERE (
                u.first_name LIKE :query OR 
                u.last_name LIKE :query OR 
                u.email LIKE :query OR 
                u.phone LIKE :query OR 
                p.patient_id LIKE :query
            )
        ";
        
        $params = ['query' => "%{$query}%"];
        
        // Role-based filtering for doctors
        if (Auth::hasRole('doctor')) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                WHERE a.patient_id = p.id AND d.user_id = :current_user_id
            )";
            $params['current_user_id'] = Auth::id();
        }
        
        $sql .= " ORDER BY u.first_name, u.last_name LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get patients for a specific doctor
     */
    public function getByDoctor(int $doctorId): array
    {
        $sql = "
            SELECT DISTINCT p.*, u.first_name, u.last_name, u.email, u.phone
            FROM patients p
            JOIN users u ON p.user_id = u.id
            JOIN appointments a ON p.id = a.patient_id
            WHERE a.doctor_id = :doctor_id
            ORDER BY u.first_name, u.last_name
        ";
        
        return $this->db->fetchAll($sql, ['doctor_id' => $doctorId]);
    }

    /**
     * Check if user can access patient record
     */
    public function canAccess(int $patientId, int $userId): bool
    {
        // Admin can access all
        if (Auth::hasRole('admin')) {
            return true;
        }
        
        // Patient can access own record
        if (Auth::hasRole('patient')) {
            $patient = $this->find($patientId);
            return $patient && $patient['user_id'] === $userId;
        }
        
        // Doctor can access if they have treated the patient
        if (Auth::hasRole('doctor')) {
            $sql = "
                SELECT COUNT(*) as count
                FROM appointments a
                JOIN doctors d ON a.doctor_id = d.id
                WHERE a.patient_id = :patient_id AND d.user_id = :user_id
            ";
            
            $result = $this->db->fetch($sql, [
                'patient_id' => $patientId,
                'user_id' => $userId
            ]);
            
            return (int) $result['count'] > 0;
        }
        
        return false;
    }
}