<?php

namespace DentalClinic\Controllers;

use DentalClinic\Core\Auth;
use DentalClinic\Models\User;
use DentalClinic\Models\Patient;
use DentalClinic\Models\Doctor;
use DentalClinic\Models\Appointment;

/**
 * Dashboard Controller with Role-based Views
 */
class DashboardController extends BaseController
{
    /**
     * Admin Dashboard
     */
    public function admin(): void
    {
        $this->requireRole('admin');
        
        // Get dashboard statistics
        $userModel = new User();
        $patientModel = new Patient();
        $doctorModel = new Doctor();
        $appointmentModel = new Appointment();
        
        $stats = [
            'total_users' => $userModel->count(['status' => 'active']),
            'total_patients' => $patientModel->count(),
            'total_doctors' => $doctorModel->count(['is_available' => 1]),
            'today_appointments' => $appointmentModel->count(['appointment_date' => date('Y-m-d')]),
            'pending_appointments' => $appointmentModel->count(['status' => 'scheduled']),
            'completed_appointments' => $appointmentModel->count(['status' => 'completed']),
        ];
        
        // Get recent appointments
        $recentAppointments = $appointmentModel->getAllWithDetails([], 'created_at DESC');
        $recentAppointments = array_slice($recentAppointments, 0, 10);
        
        // Get user counts by role
        $usersByRole = $userModel->getActiveCountByRole();
        
        // Get today's appointments
        $todayAppointments = $appointmentModel->getToday();
        
        $this->data = [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'recent_appointments' => $recentAppointments,
            'users_by_role' => $usersByRole,
            'today_appointments' => $todayAppointments,
            'content' => __DIR__ . '/../../views/admin/dashboard.php'
        ];
        
        $this->view('admin/dashboard', $this->data);
    }

    /**
     * Doctor Dashboard
     */
    public function doctor(): void
    {
        $this->requireRole('doctor');
        
        $doctorModel = new Doctor();
        $appointmentModel = new Appointment();
        $patientModel = new Patient();
        
        // Get doctor record
        $doctor = $doctorModel->findByUserId(Auth::id());
        if (!$doctor) {
            $this->flash('error', 'Doctor profile not found.');
            $this->redirect('/login');
        }
        
        // Get doctor statistics
        $stats = $doctorModel->getStatistics($doctor['id']);
        
        // Get today's appointments
        $todayAppointments = $appointmentModel->getToday($doctor['id']);
        
        // Get upcoming appointments
        $upcomingAppointments = $appointmentModel->getUpcoming(5, $doctor['id']);
        
        // Get recent patients
        $recentPatients = $patientModel->getByDoctor($doctor['id']);
        $recentPatients = array_slice($recentPatients, 0, 10);
        
        // Get this week's schedule
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $weekSchedule = $appointmentModel->getForCalendar($weekStart, $weekEnd, $doctor['id']);
        
        $this->data = [
            'title' => 'Doctor Dashboard',
            'doctor' => $doctor,
            'stats' => $stats,
            'today_appointments' => $todayAppointments,
            'upcoming_appointments' => $upcomingAppointments,
            'recent_patients' => $recentPatients,
            'week_schedule' => $weekSchedule,
            'content' => __DIR__ . '/../../views/doctor/dashboard.php'
        ];
        
        $this->view('doctor/dashboard', $this->data);
    }

    /**
     * Patient Dashboard
     */
    public function patient(): void
    {
        $this->requireRole('patient');
        
        $patientModel = new Patient();
        $appointmentModel = new Appointment();
        
        // Get patient record
        $patient = $patientModel->findByUserId(Auth::id());
        if (!$patient) {
            $this->flash('error', 'Patient profile not found.');
            $this->redirect('/login');
        }
        
        // Get upcoming appointments
        $upcomingAppointments = $appointmentModel->getUpcoming(5, null, $patient['id']);
        
        // Get appointment history
        $appointmentHistory = $appointmentModel->getAllWithDetails(['patient_id' => $patient['id']], 'appointment_date DESC');
        $appointmentHistory = array_slice($appointmentHistory, 0, 10);
        
        // Get appointment statistics
        $appointmentStats = $appointmentModel->getStatistics(null, $patient['id']);
        
        // Get next appointment
        $nextAppointment = null;
        if (!empty($upcomingAppointments)) {
            $nextAppointment = $upcomingAppointments[0];
        }
        
        $this->data = [
            'title' => 'Patient Dashboard',
            'patient' => $patient,
            'upcoming_appointments' => $upcomingAppointments,
            'appointment_history' => $appointmentHistory,
            'appointment_stats' => $appointmentStats,
            'next_appointment' => $nextAppointment,
            'content' => __DIR__ . '/../../views/patient/dashboard.php'
        ];
        
        $this->view('patient/dashboard', $this->data);
    }

    /**
     * Get dashboard data via AJAX
     */
    public function getData(): void
    {
        $this->requireAuth();
        
        $type = $this->input('type');
        $role = Auth::role();
        
        switch ($type) {
            case 'stats':
                $data = $this->getStatsData($role);
                break;
            case 'appointments':
                $data = $this->getAppointmentsData($role);
                break;
            case 'calendar':
                $data = $this->getCalendarData($role);
                break;
            default:
                $data = ['error' => 'Invalid data type'];
        }
        
        $this->json($data);
    }

    /**
     * Get statistics data based on role
     */
    private function getStatsData(string $role): array
    {
        switch ($role) {
            case 'admin':
                return $this->getAdminStats();
            case 'doctor':
                return $this->getDoctorStats();
            case 'patient':
                return $this->getPatientStats();
            default:
                return [];
        }
    }

    /**
     * Get admin statistics
     */
    private function getAdminStats(): array
    {
        $userModel = new User();
        $patientModel = new Patient();
        $doctorModel = new Doctor();
        $appointmentModel = new Appointment();
        
        return [
            'total_users' => $userModel->count(['status' => 'active']),
            'total_patients' => $patientModel->count(),
            'total_doctors' => $doctorModel->count(['is_available' => 1]),
            'today_appointments' => $appointmentModel->count(['appointment_date' => date('Y-m-d')]),
            'this_month_appointments' => $appointmentModel->count([
                'appointment_date >=' => date('Y-m-01'),
                'appointment_date <=' => date('Y-m-t')
            ]),
        ];
    }

    /**
     * Get doctor statistics
     */
    private function getDoctorStats(): array
    {
        $doctorModel = new Doctor();
        $doctor = $doctorModel->findByUserId(Auth::id());
        
        if (!$doctor) {
            return [];
        }
        
        return $doctorModel->getStatistics($doctor['id']);
    }

    /**
     * Get patient statistics
     */
    private function getPatientStats(): array
    {
        $patientModel = new Patient();
        $appointmentModel = new Appointment();
        
        $patient = $patientModel->findByUserId(Auth::id());
        if (!$patient) {
            return [];
        }
        
        return $appointmentModel->getStatistics(null, $patient['id']);
    }

    /**
     * Get appointments data based on role
     */
    private function getAppointmentsData(string $role): array
    {
        $appointmentModel = new Appointment();
        
        switch ($role) {
            case 'admin':
                return $appointmentModel->getAllWithDetails([], 'appointment_date DESC, appointment_time DESC');
            case 'doctor':
                $doctorModel = new Doctor();
                $doctor = $doctorModel->findByUserId(Auth::id());
                return $doctor ? $appointmentModel->getAllWithDetails(['doctor_id' => $doctor['id']]) : [];
            case 'patient':
                $patientModel = new Patient();
                $patient = $patientModel->findByUserId(Auth::id());
                return $patient ? $appointmentModel->getAllWithDetails(['patient_id' => $patient['id']]) : [];
            default:
                return [];
        }
    }

    /**
     * Get calendar data based on role
     */
    private function getCalendarData(string $role): array
    {
        $start = $this->input('start', date('Y-m-01'));
        $end = $this->input('end', date('Y-m-t'));
        
        $appointmentModel = new Appointment();
        
        switch ($role) {
            case 'admin':
                return $appointmentModel->getForCalendar($start, $end);
            case 'doctor':
                $doctorModel = new Doctor();
                $doctor = $doctorModel->findByUserId(Auth::id());
                return $doctor ? $appointmentModel->getForCalendar($start, $end, $doctor['id']) : [];
            case 'patient':
                // Patients see their own appointments
                return $appointmentModel->getForCalendar($start, $end);
            default:
                return [];
        }
    }
}