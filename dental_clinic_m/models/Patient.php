<?php
/**
 * Patient Model
 * Handles patient data operations
 */

class Patient {
    private $db;
    private $auditLog;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->auditLog = new AuditLog();
    }
    
    /**
     * Get all patients
     */
    public function getAll($filters = [], $limit = RECORDS_PER_PAGE, $offset = 0) {
        try {
            $sql = "SELECT * FROM v_patient_summary WHERE 1=1";
            $params = [];
            
            if (isset($filters['search'])) {
                $sql .= " AND (patient_name LIKE :search OR patient_number LIKE :search OR email LIKE :search)";
                $params['search'] = '%' . $filters['search'] . '%';
            }
            
            if (isset($filters['status'])) {
                $sql .= " AND status = :status";
                $params['status'] = $filters['status'];
            }
            
            $sql .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue(':' . $key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get Patients Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get patient by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT * FROM patients WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get Patient Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get patient by user ID
     */
    public function getByUserId($userId) {
        try {
            $sql = "SELECT * FROM patients WHERE user_id = :user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['user_id' => $userId]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get Patient By User ID Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Create patient
     */
    public function create($data) {
        try {
            // Generate patient number
            $patientNumber = $this->generatePatientNumber();
            
            $sql = "INSERT INTO patients 
                    (user_id, patient_number, first_name, last_name, date_of_birth, gender, 
                     phone, email, address, city, state, zip_code, 
                     emergency_contact_name, emergency_contact_phone, blood_type, 
                     allergies, medical_history, insurance_provider, insurance_number, status) 
                    VALUES 
                    (:user_id, :patient_number, :first_name, :last_name, :date_of_birth, :gender,
                     :phone, :email, :address, :city, :state, :zip_code,
                     :emergency_contact_name, :emergency_contact_phone, :blood_type,
                     :allergies, :medical_history, :insurance_provider, :insurance_number, :status)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'user_id' => $data['user_id'] ?? null,
                'patient_number' => $patientNumber,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'zip_code' => $data['zip_code'] ?? null,
                'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                'blood_type' => $data['blood_type'] ?? null,
                'allergies' => $data['allergies'] ?? null,
                'medical_history' => $data['medical_history'] ?? null,
                'insurance_provider' => $data['insurance_provider'] ?? null,
                'insurance_number' => $data['insurance_number'] ?? null,
                'status' => 'active'
            ]);
            
            $patientId = $this->db->lastInsertId();
            
            // Log action
            if (isset($_SESSION['user_id'])) {
                $this->auditLog->log($_SESSION['user_id'], 'CREATE', 'patients', $patientId, null, $data);
            }
            
            return [
                'success' => true,
                'message' => 'Patient created successfully',
                'patient_id' => $patientId,
                'patient_number' => $patientNumber
            ];
            
        } catch (Exception $e) {
            error_log("Create Patient Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create patient'
            ];
        }
    }
    
    /**
     * Update patient
     */
    public function update($id, $data) {
        try {
            $old = $this->getById($id);
            
            $sql = "UPDATE patients SET 
                    first_name = :first_name,
                    last_name = :last_name,
                    date_of_birth = :date_of_birth,
                    gender = :gender,
                    phone = :phone,
                    email = :email,
                    address = :address,
                    city = :city,
                    state = :state,
                    zip_code = :zip_code,
                    emergency_contact_name = :emergency_contact_name,
                    emergency_contact_phone = :emergency_contact_phone,
                    blood_type = :blood_type,
                    allergies = :allergies,
                    medical_history = :medical_history,
                    insurance_provider = :insurance_provider,
                    insurance_number = :insurance_number,
                    status = :status
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'],
                'gender' => $data['gender'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'state' => $data['state'] ?? null,
                'zip_code' => $data['zip_code'] ?? null,
                'emergency_contact_name' => $data['emergency_contact_name'] ?? null,
                'emergency_contact_phone' => $data['emergency_contact_phone'] ?? null,
                'blood_type' => $data['blood_type'] ?? null,
                'allergies' => $data['allergies'] ?? null,
                'medical_history' => $data['medical_history'] ?? null,
                'insurance_provider' => $data['insurance_provider'] ?? null,
                'insurance_number' => $data['insurance_number'] ?? null,
                'status' => $data['status'] ?? 'active'
            ]);
            
            // Log action
            if (isset($_SESSION['user_id'])) {
                $this->auditLog->log($_SESSION['user_id'], 'UPDATE', 'patients', $id, $old, $data);
            }
            
            return [
                'success' => true,
                'message' => 'Patient updated successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Update Patient Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update patient'
            ];
        }
    }
    
    /**
     * Delete patient
     */
    public function delete($id) {
        try {
            $old = $this->getById($id);
            
            $sql = "DELETE FROM patients WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            
            // Log action
            if (isset($_SESSION['user_id'])) {
                $this->auditLog->log($_SESSION['user_id'], 'DELETE', 'patients', $id, $old, null);
            }
            
            return [
                'success' => true,
                'message' => 'Patient deleted successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Delete Patient Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to delete patient'
            ];
        }
    }
    
    /**
     * Generate unique patient number
     */
    private function generatePatientNumber() {
        $prefix = 'PAT';
        $year = date('Y');
        
        // Get the last patient number for this year
        $sql = "SELECT patient_number FROM patients 
                WHERE patient_number LIKE :pattern 
                ORDER BY id DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pattern' => $prefix . $year . '%']);
        $last = $stmt->fetch();
        
        if ($last) {
            $lastNumber = intval(substr($last['patient_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $year . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get patient count
     */
    public function getCount($filters = []) {
        try {
            $sql = "SELECT COUNT(*) as count FROM patients WHERE 1=1";
            $params = [];
            
            if (isset($filters['status'])) {
                $sql .= " AND status = :status";
                $params['status'] = $filters['status'];
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $result = $stmt->fetch();
            
            return $result['count'];
        } catch (Exception $e) {
            error_log("Get Patient Count Error: " . $e->getMessage());
            return 0;
        }
    }
}
