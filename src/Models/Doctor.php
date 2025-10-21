<?php

namespace DentalClinic\Models;

/**
 * Doctor Model with Role-based Access Control
 */
class Doctor extends BaseModel
{
    protected string $table = 'doctors';
    protected array $fillable = [
        'user_id', 'license_number', 'specialization', 'qualification',
        'experience_years', 'consultation_fee', 'available_from', 'available_to',
        'working_days', 'bio', 'is_available'
    ];

    /**
     * Find doctor with user information
     */
    public function findWithUser(int $id): ?array
    {
        $sql = "
            SELECT d.*, u.first_name, u.last_name, u.email, u.phone, u.address,
                   u.date_of_birth, u.gender, u.status, u.profile_image
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            WHERE d.id = :id
        ";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Find doctor by user ID
     */
    public function findByUserId(int $userId): ?array
    {
        $sql = "
            SELECT d.*, u.first_name, u.last_name, u.email, u.phone
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            WHERE d.user_id = :user_id
        ";
        
        return $this->db->fetch($sql, ['user_id' => $userId]);
    }

    /**
     * Get all doctors with user information
     */
    public function getAllWithUsers(array $conditions = []): array
    {
        $sql = "
            SELECT d.*, u.first_name, u.last_name, u.email, u.phone, u.address,
                   u.date_of_birth, u.gender, u.status, u.profile_image
            FROM doctors d
            JOIN users u ON d.user_id = u.id
        ";
        
        $params = [];
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                if (strpos($field, 'u.') === 0) {
                    $whereClauses[] = "{$field} = :{$field}";
                    $params[str_replace('u.', '', $field)] = $value;
                } else {
                    $whereClauses[] = "d.{$field} = :{$field}";
                    $params[$field] = $value;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY u.first_name, u.last_name";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get available doctors
     */
    public function getAvailable(): array
    {
        return $this->getAllWithUsers(['is_available' => 1, 'u.status' => 'active']);
    }

    /**
     * Create doctor with user
     */
    public function createWithUser(array $userData, array $doctorData): int
    {
        $this->db->beginTransaction();
        
        try {
            // Create user first
            $userModel = new User();
            $userId = $userModel->create($userData);
            
            $doctorData['user_id'] = $userId;
            
            // Create doctor
            $doctorId = $this->create($doctorData);
            
            $this->db->commit();
            return $doctorId;
            
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Update doctor with user information
     */
    public function updateWithUser(int $doctorId, array $userData, array $doctorData): bool
    {
        $doctor = $this->find($doctorId);
        if (!$doctor) {
            return false;
        }

        $this->db->beginTransaction();
        
        try {
            // Update user
            $userModel = new User();
            $userModel->update($doctor['user_id'], $userData);
            
            // Update doctor
            $this->update($doctorId, $doctorData);
            
            $this->db->commit();
            return true;
            
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Check if license number exists
     */
    public function licenseExists(string $licenseNumber, int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM doctors WHERE license_number = :license";
        $params = ['license' => $licenseNumber];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return (int) $result['count'] > 0;
    }

    /**
     * Get doctor statistics
     */
    public function getStatistics(int $doctorId = null): array
    {
        $stats = [];
        $params = [];
        
        // If doctor ID provided, get stats for specific doctor
        $whereClause = $doctorId ? "WHERE d.id = :doctor_id" : "";
        if ($doctorId) {
            $params['doctor_id'] = $doctorId;
        }
        
        // Total appointments
        $sql = "
            SELECT COUNT(*) as count
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            {$whereClause}
        ";
        $result = $this->db->fetch($sql, $params);
        $stats['total_appointments'] = (int) $result['count'];
        
        // Today's appointments
        $sql = "
            SELECT COUNT(*) as count
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            WHERE a.appointment_date = CURDATE()
            " . ($doctorId ? "AND d.id = :doctor_id" : "");
        $result = $this->db->fetch($sql, $params);
        $stats['today_appointments'] = (int) $result['count'];
        
        // This month's appointments
        $sql = "
            SELECT COUNT(*) as count
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            WHERE MONTH(a.appointment_date) = MONTH(CURDATE()) 
            AND YEAR(a.appointment_date) = YEAR(CURDATE())
            " . ($doctorId ? "AND d.id = :doctor_id" : "");
        $result = $this->db->fetch($sql, $params);
        $stats['month_appointments'] = (int) $result['count'];
        
        // Total patients treated
        $sql = "
            SELECT COUNT(DISTINCT a.patient_id) as count
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            {$whereClause}
        ";
        $result = $this->db->fetch($sql, $params);
        $stats['total_patients'] = (int) $result['count'];
        
        return $stats;
    }

    /**
     * Get doctor's schedule for a date
     */
    public function getSchedule(int $doctorId, string $date): array
    {
        $sql = "
            SELECT a.*, p.patient_id, u.first_name, u.last_name, u.phone
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users u ON p.user_id = u.id
            WHERE a.doctor_id = :doctor_id AND a.appointment_date = :date
            ORDER BY a.appointment_time
        ";
        
        return $this->db->fetchAll($sql, [
            'doctor_id' => $doctorId,
            'date' => $date
        ]);
    }

    /**
     * Check doctor availability
     */
    public function isAvailable(int $doctorId, string $date, string $time): bool
    {
        // Check if doctor works on this day
        $doctor = $this->find($doctorId);
        if (!$doctor || !$doctor['is_available']) {
            return false;
        }
        
        $dayOfWeek = strtolower(date('l', strtotime($date)));
        $workingDays = explode(',', $doctor['working_days']);
        
        if (!in_array($dayOfWeek, $workingDays)) {
            return false;
        }
        
        // Check working hours
        if ($time < $doctor['available_from'] || $time > $doctor['available_to']) {
            return false;
        }
        
        // Check for existing appointments
        $sql = "
            SELECT COUNT(*) as count
            FROM appointments
            WHERE doctor_id = :doctor_id 
            AND appointment_date = :date 
            AND appointment_time = :time
            AND status NOT IN ('cancelled', 'no_show')
        ";
        
        $result = $this->db->fetch($sql, [
            'doctor_id' => $doctorId,
            'date' => $date,
            'time' => $time
        ]);
        
        return (int) $result['count'] === 0;
    }

    /**
     * Get available time slots for a doctor on a date
     */
    public function getAvailableSlots(int $doctorId, string $date): array
    {
        $doctor = $this->find($doctorId);
        if (!$doctor || !$doctor['is_available']) {
            return [];
        }
        
        // Check if doctor works on this day
        $dayOfWeek = strtolower(date('l', strtotime($date)));
        $workingDays = explode(',', $doctor['working_days']);
        
        if (!in_array($dayOfWeek, $workingDays)) {
            return [];
        }
        
        // Get existing appointments
        $sql = "
            SELECT appointment_time
            FROM appointments
            WHERE doctor_id = :doctor_id 
            AND appointment_date = :date
            AND status NOT IN ('cancelled', 'no_show')
        ";
        
        $bookedSlots = $this->db->fetchAll($sql, [
            'doctor_id' => $doctorId,
            'date' => $date
        ]);
        
        $bookedTimes = array_column($bookedSlots, 'appointment_time');
        
        // Generate available slots
        $availableSlots = [];
        $startTime = strtotime($doctor['available_from']);
        $endTime = strtotime($doctor['available_to']);
        $slotDuration = 30 * 60; // 30 minutes
        
        for ($time = $startTime; $time < $endTime; $time += $slotDuration) {
            $timeSlot = date('H:i:s', $time);
            if (!in_array($timeSlot, $bookedTimes)) {
                $availableSlots[] = [
                    'time' => $timeSlot,
                    'formatted' => date('g:i A', $time)
                ];
            }
        }
        
        return $availableSlots;
    }

    /**
     * Get doctors by specialization
     */
    public function getBySpecialization(string $specialization): array
    {
        return $this->getAllWithUsers(['specialization' => $specialization, 'is_available' => 1]);
    }
}