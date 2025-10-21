<?php

namespace DentalClinic\Models;

use DentalClinic\Core\Auth;

/**
 * Appointment Model with Role-based Access Control
 */
class Appointment extends BaseModel
{
    protected string $table = 'appointments';
    protected array $fillable = [
        'appointment_number', 'patient_id', 'doctor_id', 'appointment_date',
        'appointment_time', 'duration_minutes', 'status', 'appointment_type',
        'chief_complaint', 'notes', 'created_by', 'cancelled_by', 'cancellation_reason'
    ];

    /**
     * Find appointment with patient and doctor information
     */
    public function findWithDetails(int $id): ?array
    {
        $sql = "
            SELECT a.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name, pu.phone as patient_phone,
                   d.license_number, du.first_name as doctor_first_name,
                   du.last_name as doctor_last_name, d.specialization,
                   cu.first_name as created_by_first_name,
                   cu.last_name as created_by_last_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            JOIN users cu ON a.created_by = cu.id
            WHERE a.id = :id
        ";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Get appointments with role-based filtering
     */
    public function getAllWithDetails(array $conditions = [], string $orderBy = 'appointment_date DESC, appointment_time DESC'): array
    {
        $sql = "
            SELECT a.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name, pu.phone as patient_phone,
                   d.license_number, du.first_name as doctor_first_name,
                   du.last_name as doctor_last_name, d.specialization
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
        ";
        
        $params = [];
        $whereClauses = [];
        
        // Role-based filtering
        if (Auth::hasRole('doctor')) {
            $whereClauses[] = "d.user_id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        } elseif (Auth::hasRole('patient')) {
            $whereClauses[] = "pu.id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        }
        
        // Additional conditions
        foreach ($conditions as $field => $value) {
            $whereClauses[] = "a.{$field} = :{$field}";
            $params[$field] = $value;
        }
        
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY {$orderBy}";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Create appointment with auto-generated number
     */
    public function create(array $data): int
    {
        $data['appointment_number'] = $this->generateAppointmentNumber();
        $data['created_by'] = Auth::id();
        
        return parent::create($data);
    }

    /**
     * Generate unique appointment number
     */
    private function generateAppointmentNumber(): string
    {
        $prefix = 'APT';
        $date = date('Ymd');
        
        // Get the last appointment number for today
        $sql = "
            SELECT appointment_number 
            FROM appointments 
            WHERE appointment_number LIKE :pattern 
            ORDER BY appointment_number DESC 
            LIMIT 1
        ";
        
        $pattern = $prefix . $date . '%';
        $result = $this->db->fetch($sql, ['pattern' => $pattern]);
        
        if ($result) {
            // Extract number and increment
            $lastNumber = (int) substr($result['appointment_number'], -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $date . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get appointments for a specific date
     */
    public function getByDate(string $date, int $doctorId = null): array
    {
        $conditions = ['appointment_date' => $date];
        
        if ($doctorId) {
            $conditions['doctor_id'] = $doctorId;
        }
        
        return $this->getAllWithDetails($conditions, 'appointment_time ASC');
    }

    /**
     * Get upcoming appointments
     */
    public function getUpcoming(int $limit = 10, int $doctorId = null, int $patientId = null): array
    {
        $sql = "
            SELECT a.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name, pu.phone as patient_phone,
                   d.license_number, du.first_name as doctor_first_name,
                   du.last_name as doctor_last_name, d.specialization
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            WHERE a.appointment_date >= CURDATE()
            AND a.status IN ('scheduled', 'confirmed')
        ";
        
        $params = [];
        
        if ($doctorId) {
            $sql .= " AND a.doctor_id = :doctor_id";
            $params['doctor_id'] = $doctorId;
        }
        
        if ($patientId) {
            $sql .= " AND a.patient_id = :patient_id";
            $params['patient_id'] = $patientId;
        }
        
        // Role-based filtering
        if (Auth::hasRole('doctor')) {
            $sql .= " AND d.user_id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        } elseif (Auth::hasRole('patient')) {
            $sql .= " AND pu.id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        }
        
        $sql .= " ORDER BY a.appointment_date ASC, a.appointment_time ASC LIMIT {$limit}";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get today's appointments
     */
    public function getToday(int $doctorId = null): array
    {
        return $this->getByDate(date('Y-m-d'), $doctorId);
    }

    /**
     * Cancel appointment
     */
    public function cancel(int $id, string $reason = null): bool
    {
        $data = [
            'status' => 'cancelled',
            'cancelled_by' => Auth::id(),
            'cancellation_reason' => $reason
        ];
        
        return $this->update($id, $data);
    }

    /**
     * Confirm appointment
     */
    public function confirm(int $id): bool
    {
        return $this->update($id, ['status' => 'confirmed']);
    }

    /**
     * Mark appointment as completed
     */
    public function complete(int $id): bool
    {
        return $this->update($id, ['status' => 'completed']);
    }

    /**
     * Mark appointment as no-show
     */
    public function markNoShow(int $id): bool
    {
        return $this->update($id, ['status' => 'no_show']);
    }

    /**
     * Check if appointment slot is available
     */
    public function isSlotAvailable(int $doctorId, string $date, string $time, int $excludeId = null): bool
    {
        $sql = "
            SELECT COUNT(*) as count
            FROM appointments
            WHERE doctor_id = :doctor_id 
            AND appointment_date = :date 
            AND appointment_time = :time
            AND status NOT IN ('cancelled', 'no_show')
        ";
        
        $params = [
            'doctor_id' => $doctorId,
            'date' => $date,
            'time' => $time
        ];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return (int) $result['count'] === 0;
    }

    /**
     * Get appointment statistics
     */
    public function getStatistics(int $doctorId = null, int $patientId = null): array
    {
        $stats = [];
        $params = [];
        $whereConditions = [];
        
        if ($doctorId) {
            $whereConditions[] = "doctor_id = :doctor_id";
            $params['doctor_id'] = $doctorId;
        }
        
        if ($patientId) {
            $whereConditions[] = "patient_id = :patient_id";
            $params['patient_id'] = $patientId;
        }
        
        $whereClause = !empty($whereConditions) ? "WHERE " . implode(' AND ', $whereConditions) : "";
        
        // Total appointments
        $sql = "SELECT COUNT(*) as count FROM appointments {$whereClause}";
        $result = $this->db->fetch($sql, $params);
        $stats['total'] = (int) $result['count'];
        
        // Appointments by status
        $sql = "
            SELECT status, COUNT(*) as count
            FROM appointments
            {$whereClause}
            GROUP BY status
        ";
        $results = $this->db->fetchAll($sql, $params);
        $stats['by_status'] = array_column($results, 'count', 'status');
        
        // This month's appointments
        $monthConditions = $whereConditions;
        $monthConditions[] = "MONTH(appointment_date) = MONTH(CURDATE())";
        $monthConditions[] = "YEAR(appointment_date) = YEAR(CURDATE())";
        $monthWhereClause = "WHERE " . implode(' AND ', $monthConditions);
        
        $sql = "SELECT COUNT(*) as count FROM appointments {$monthWhereClause}";
        $result = $this->db->fetch($sql, $params);
        $stats['this_month'] = (int) $result['count'];
        
        // Today's appointments
        $todayConditions = $whereConditions;
        $todayConditions[] = "appointment_date = CURDATE()";
        $todayWhereClause = "WHERE " . implode(' AND ', $todayConditions);
        
        $sql = "SELECT COUNT(*) as count FROM appointments {$todayWhereClause}";
        $result = $this->db->fetch($sql, $params);
        $stats['today'] = (int) $result['count'];
        
        return $stats;
    }

    /**
     * Get appointments for calendar view
     */
    public function getForCalendar(string $startDate, string $endDate, int $doctorId = null): array
    {
        $sql = "
            SELECT a.id, a.appointment_date, a.appointment_time, a.status,
                   a.appointment_type, a.duration_minutes,
                   CONCAT(pu.first_name, ' ', pu.last_name) as patient_name,
                   CONCAT(du.first_name, ' ', du.last_name) as doctor_name
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            WHERE a.appointment_date BETWEEN :start_date AND :end_date
        ";
        
        $params = [
            'start_date' => $startDate,
            'end_date' => $endDate
        ];
        
        if ($doctorId) {
            $sql .= " AND a.doctor_id = :doctor_id";
            $params['doctor_id'] = $doctorId;
        }
        
        // Role-based filtering
        if (Auth::hasRole('doctor')) {
            $sql .= " AND d.user_id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        } elseif (Auth::hasRole('patient')) {
            $sql .= " AND pu.id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        }
        
        $sql .= " ORDER BY a.appointment_date, a.appointment_time";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Check if user can access appointment
     */
    public function canAccess(int $appointmentId, int $userId): bool
    {
        // Admin can access all
        if (Auth::hasRole('admin')) {
            return true;
        }
        
        $appointment = $this->findWithDetails($appointmentId);
        if (!$appointment) {
            return false;
        }
        
        // Patient can access own appointments
        if (Auth::hasRole('patient')) {
            $patient = new Patient();
            $patientRecord = $patient->findByUserId($userId);
            return $patientRecord && $patientRecord['id'] === $appointment['patient_id'];
        }
        
        // Doctor can access their appointments
        if (Auth::hasRole('doctor')) {
            $doctor = new Doctor();
            $doctorRecord = $doctor->findByUserId($userId);
            return $doctorRecord && $doctorRecord['id'] === $appointment['doctor_id'];
        }
        
        return false;
    }
}