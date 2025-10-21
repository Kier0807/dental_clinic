<?php
/**
 * Appointment Model
 * Handles appointment data operations
 */

class Appointment {
    private $db;
    private $auditLog;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->auditLog = new AuditLog();
    }
    
    /**
     * Get all appointments with filters
     */
    public function getAll($filters = [], $limit = RECORDS_PER_PAGE, $offset = 0) {
        try {
            $sql = "SELECT a.*, 
                    CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                    p.patient_number,
                    CONCAT(d.first_name, ' ', d.last_name) as doctor_name,
                    d.specialization
                    FROM appointments a
                    INNER JOIN patients p ON a.patient_id = p.id
                    INNER JOIN doctors d ON a.doctor_id = d.id
                    WHERE 1=1";
            
            $params = [];
            
            if (isset($filters['patient_id'])) {
                $sql .= " AND a.patient_id = :patient_id";
                $params['patient_id'] = $filters['patient_id'];
            }
            
            if (isset($filters['doctor_id'])) {
                $sql .= " AND a.doctor_id = :doctor_id";
                $params['doctor_id'] = $filters['doctor_id'];
            }
            
            if (isset($filters['status'])) {
                $sql .= " AND a.status = :status";
                $params['status'] = $filters['status'];
            }
            
            if (isset($filters['date'])) {
                $sql .= " AND a.appointment_date = :date";
                $params['date'] = $filters['date'];
            }
            
            if (isset($filters['date_from'])) {
                $sql .= " AND a.appointment_date >= :date_from";
                $params['date_from'] = $filters['date_from'];
            }
            
            if (isset($filters['date_to'])) {
                $sql .= " AND a.appointment_date <= :date_to";
                $params['date_to'] = $filters['date_to'];
            }
            
            $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC 
                      LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue(':' . $key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get Appointments Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get appointment by ID
     */
    public function getById($id) {
        try {
            $sql = "SELECT a.*, 
                    CONCAT(p.first_name, ' ', p.last_name) as patient_name,
                    p.patient_number, p.phone as patient_phone,
                    CONCAT(d.first_name, ' ', d.last_name) as doctor_name,
                    d.specialization
                    FROM appointments a
                    INNER JOIN patients p ON a.patient_id = p.id
                    INNER JOIN doctors d ON a.doctor_id = d.id
                    WHERE a.id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            error_log("Get Appointment Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Create appointment
     */
    public function create($data) {
        try {
            // Check for scheduling conflicts
            if ($this->hasConflict($data['doctor_id'], $data['appointment_date'], $data['appointment_time'], $data['duration_minutes'] ?? 30)) {
                return [
                    'success' => false,
                    'message' => 'Time slot is already booked'
                ];
            }
            
            // Generate appointment number
            $appointmentNumber = $this->generateAppointmentNumber();
            
            $sql = "INSERT INTO appointments 
                    (appointment_number, patient_id, doctor_id, appointment_date, appointment_time, 
                     duration_minutes, reason, status, notes, created_by) 
                    VALUES 
                    (:appointment_number, :patient_id, :doctor_id, :appointment_date, :appointment_time,
                     :duration_minutes, :reason, :status, :notes, :created_by)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'appointment_number' => $appointmentNumber,
                'patient_id' => $data['patient_id'],
                'doctor_id' => $data['doctor_id'],
                'appointment_date' => $data['appointment_date'],
                'appointment_time' => $data['appointment_time'],
                'duration_minutes' => $data['duration_minutes'] ?? 30,
                'reason' => $data['reason'] ?? null,
                'status' => 'scheduled',
                'notes' => $data['notes'] ?? null,
                'created_by' => $_SESSION['user_id']
            ]);
            
            $appointmentId = $this->db->lastInsertId();
            
            // Log action
            $this->auditLog->log($_SESSION['user_id'], 'CREATE', 'appointments', $appointmentId, null, $data);
            
            return [
                'success' => true,
                'message' => 'Appointment created successfully',
                'appointment_id' => $appointmentId,
                'appointment_number' => $appointmentNumber
            ];
            
        } catch (Exception $e) {
            error_log("Create Appointment Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create appointment'
            ];
        }
    }
    
    /**
     * Update appointment
     */
    public function update($id, $data) {
        try {
            $old = $this->getById($id);
            
            // Check for scheduling conflicts (exclude current appointment)
            if (isset($data['appointment_date']) && isset($data['appointment_time'])) {
                if ($this->hasConflict(
                    $data['doctor_id'] ?? $old['doctor_id'],
                    $data['appointment_date'],
                    $data['appointment_time'],
                    $data['duration_minutes'] ?? $old['duration_minutes'],
                    $id
                )) {
                    return [
                        'success' => false,
                        'message' => 'Time slot is already booked'
                    ];
                }
            }
            
            $sql = "UPDATE appointments SET 
                    patient_id = :patient_id,
                    doctor_id = :doctor_id,
                    appointment_date = :appointment_date,
                    appointment_time = :appointment_time,
                    duration_minutes = :duration_minutes,
                    reason = :reason,
                    status = :status,
                    notes = :notes
                    WHERE id = :id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'patient_id' => $data['patient_id'] ?? $old['patient_id'],
                'doctor_id' => $data['doctor_id'] ?? $old['doctor_id'],
                'appointment_date' => $data['appointment_date'] ?? $old['appointment_date'],
                'appointment_time' => $data['appointment_time'] ?? $old['appointment_time'],
                'duration_minutes' => $data['duration_minutes'] ?? $old['duration_minutes'],
                'reason' => $data['reason'] ?? $old['reason'],
                'status' => $data['status'] ?? $old['status'],
                'notes' => $data['notes'] ?? $old['notes']
            ]);
            
            // Log action
            $this->auditLog->log($_SESSION['user_id'], 'UPDATE', 'appointments', $id, $old, $data);
            
            return [
                'success' => true,
                'message' => 'Appointment updated successfully'
            ];
            
        } catch (Exception $e) {
            error_log("Update Appointment Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update appointment'
            ];
        }
    }
    
    /**
     * Check for scheduling conflicts
     */
    private function hasConflict($doctorId, $date, $time, $duration, $excludeId = null) {
        try {
            $sql = "SELECT COUNT(*) as count FROM appointments 
                    WHERE doctor_id = :doctor_id 
                    AND appointment_date = :date 
                    AND status NOT IN ('cancelled', 'completed')
                    AND (
                        (appointment_time <= :time AND TIME_ADD(appointment_time, INTERVAL duration_minutes MINUTE) > :time)
                        OR (appointment_time < TIME_ADD(:time, INTERVAL :duration MINUTE) AND appointment_time >= :time)
                    )";
            
            if ($excludeId) {
                $sql .= " AND id != :exclude_id";
            }
            
            $stmt = $this->db->prepare($sql);
            $params = [
                'doctor_id' => $doctorId,
                'date' => $date,
                'time' => $time,
                'duration' => $duration
            ];
            
            if ($excludeId) {
                $params['exclude_id'] = $excludeId;
            }
            
            $stmt->execute($params);
            $result = $stmt->fetch();
            
            return $result['count'] > 0;
        } catch (Exception $e) {
            error_log("Check Conflict Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate unique appointment number
     */
    private function generateAppointmentNumber() {
        $prefix = 'APT';
        $year = date('Y');
        $month = date('m');
        
        $sql = "SELECT appointment_number FROM appointments 
                WHERE appointment_number LIKE :pattern 
                ORDER BY id DESC LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pattern' => $prefix . $year . $month . '%']);
        $last = $stmt->fetch();
        
        if ($last) {
            $lastNumber = intval(substr($last['appointment_number'], -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
    
    /**
     * Get today's appointments for a doctor
     */
    public function getTodayByDoctor($doctorId) {
        $filters = [
            'doctor_id' => $doctorId,
            'date' => date('Y-m-d')
        ];
        return $this->getAll($filters, 100, 0);
    }
    
    /**
     * Get upcoming appointments for a patient
     */
    public function getUpcomingByPatient($patientId, $limit = 10) {
        $filters = [
            'patient_id' => $patientId,
            'date_from' => date('Y-m-d')
        ];
        return $this->getAll($filters, $limit, 0);
    }
}
