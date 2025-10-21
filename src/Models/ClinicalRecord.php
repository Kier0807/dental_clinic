<?php

namespace DentalClinic\Models;

use DentalClinic\Core\Auth;

/**
 * Clinical Record Model with Role-based Access Control
 */
class ClinicalRecord extends BaseModel
{
    protected string $table = 'clinical_records';
    protected array $fillable = [
        'patient_id', 'doctor_id', 'appointment_id', 'visit_date',
        'chief_complaint', 'history_of_present_illness', 'examination_findings',
        'diagnosis', 'treatment_plan', 'notes', 'follow_up_date'
    ];

    /**
     * Find clinical record with patient and doctor information
     */
    public function findWithDetails(int $id): ?array
    {
        $sql = "
            SELECT cr.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name,
                   d.license_number, du.first_name as doctor_first_name,
                   du.last_name as doctor_last_name, d.specialization,
                   a.appointment_number, a.appointment_date, a.appointment_time
            FROM clinical_records cr
            JOIN patients p ON cr.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON cr.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            LEFT JOIN appointments a ON cr.appointment_id = a.id
            WHERE cr.id = :id
        ";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Get clinical records with role-based filtering
     */
    public function getAllWithDetails(array $conditions = []): array
    {
        $sql = "
            SELECT cr.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name,
                   d.license_number, du.first_name as doctor_first_name,
                   du.last_name as doctor_last_name, d.specialization
            FROM clinical_records cr
            JOIN patients p ON cr.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON cr.doctor_id = d.id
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
            $whereClauses[] = "cr.{$field} = :{$field}";
            $params[$field] = $value;
        }
        
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY cr.visit_date DESC, cr.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get clinical records for a patient
     */
    public function getByPatient(int $patientId): array
    {
        return $this->getAllWithDetails(['patient_id' => $patientId]);
    }

    /**
     * Get clinical records for a doctor
     */
    public function getByDoctor(int $doctorId): array
    {
        return $this->getAllWithDetails(['doctor_id' => $doctorId]);
    }

    /**
     * Check if user can access clinical record
     */
    public function canAccess(int $recordId, int $userId): bool
    {
        // Admin can access all
        if (Auth::hasRole('admin')) {
            return true;
        }
        
        $record = $this->findWithDetails($recordId);
        if (!$record) {
            return false;
        }
        
        // Patient can access own records
        if (Auth::hasRole('patient')) {
            $patient = new Patient();
            $patientRecord = $patient->findByUserId($userId);
            return $patientRecord && $patientRecord['id'] === $record['patient_id'];
        }
        
        // Doctor can access their records
        if (Auth::hasRole('doctor')) {
            $doctor = new Doctor();
            $doctorRecord = $doctor->findByUserId($userId);
            return $doctorRecord && $doctorRecord['id'] === $record['doctor_id'];
        }
        
        return false;
    }
}