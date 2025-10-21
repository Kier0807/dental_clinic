<?php
/**
 * Appointments API Endpoint
 * Role-based access: Admin (full), Doctor (own appointments), Patient (own appointments)
 */

header('Content-Type: application/json');
require_once '../config/config.php';

$auth = new Auth();
$middleware = new RoleMiddleware();
$appointmentModel = new Appointment();

// Require authentication
$middleware->requireAuth();

$method = $_SERVER['REQUEST_METHOD'];
$currentUser = $auth->getCurrentUser();

try {
    switch ($method) {
        case 'GET':
            // Read permission check
            $middleware->requirePermission('appointments.read');
            
            if (isset($_GET['id'])) {
                // Get specific appointment
                $appointment = $appointmentModel->getById($_GET['id']);
                
                if (!$appointment) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Appointment not found']);
                    exit;
                }
                
                // Role-based access control
                if ($currentUser['role_id'] == ROLE_DOCTOR) {
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT id FROM doctors WHERE user_id = :user_id");
                    $stmt->execute(['user_id' => $currentUser['id']]);
                    $doctor = $stmt->fetch();
                    
                    if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Access denied']);
                        exit;
                    }
                } elseif ($currentUser['role_id'] == ROLE_PATIENT) {
                    $patientModel = new Patient();
                    $patient = $patientModel->getByUserId($currentUser['id']);
                    
                    if (!$patient || $appointment['patient_id'] != $patient['id']) {
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Access denied']);
                        exit;
                    }
                }
                
                echo json_encode(['success' => true, 'data' => $appointment]);
            } else {
                // Get appointments with filters
                $filters = [];
                
                // Apply role-based filters
                if ($currentUser['role_id'] == ROLE_DOCTOR) {
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT id FROM doctors WHERE user_id = :user_id");
                    $stmt->execute(['user_id' => $currentUser['id']]);
                    $doctor = $stmt->fetch();
                    
                    if ($doctor) {
                        $filters['doctor_id'] = $doctor['id'];
                    }
                } elseif ($currentUser['role_id'] == ROLE_PATIENT) {
                    $patientModel = new Patient();
                    $patient = $patientModel->getByUserId($currentUser['id']);
                    
                    if ($patient) {
                        $filters['patient_id'] = $patient['id'];
                    }
                }
                
                // Add query filters
                if (isset($_GET['date'])) $filters['date'] = $_GET['date'];
                if (isset($_GET['status'])) $filters['status'] = $_GET['status'];
                if (isset($_GET['date_from'])) $filters['date_from'] = $_GET['date_from'];
                if (isset($_GET['date_to'])) $filters['date_to'] = $_GET['date_to'];
                
                $page = $_GET['page'] ?? 1;
                $limit = $_GET['limit'] ?? RECORDS_PER_PAGE;
                $offset = ($page - 1) * $limit;
                
                $appointments = $appointmentModel->getAll($filters, $limit, $offset);
                
                echo json_encode([
                    'success' => true,
                    'data' => $appointments,
                    'pagination' => [
                        'page' => $page,
                        'limit' => $limit
                    ]
                ]);
            }
            break;
            
        case 'POST':
            // Create permission check
            $middleware->checkApiPermission('appointments.create');
            
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Patients can only create appointments for themselves
            if ($currentUser['role_id'] == ROLE_PATIENT) {
                $patientModel = new Patient();
                $patient = $patientModel->getByUserId($currentUser['id']);
                
                if (!$patient) {
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Patient profile not found']);
                    exit;
                }
                
                $data['patient_id'] = $patient['id'];
            }
            
            $result = $appointmentModel->create($data);
            
            http_response_code($result['success'] ? 201 : 400);
            echo json_encode($result);
            break;
            
        case 'PUT':
            // Update permission check
            $middleware->checkApiPermission('appointments.update');
            
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Appointment ID required']);
                exit;
            }
            
            $appointment = $appointmentModel->getById($id);
            
            // Role-based update restrictions
            if ($currentUser['role_id'] == ROLE_DOCTOR) {
                $db = Database::getInstance()->getConnection();
                $stmt = $db->prepare("SELECT id FROM doctors WHERE user_id = :user_id");
                $stmt->execute(['user_id' => $currentUser['id']]);
                $doctor = $stmt->fetch();
                
                if (!$doctor || $appointment['doctor_id'] != $doctor['id']) {
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Access denied']);
                    exit;
                }
            } elseif ($currentUser['role_id'] == ROLE_PATIENT) {
                http_response_code(403);
                echo json_encode(['success' => false, 'message' => 'Patients cannot update appointments']);
                exit;
            }
            
            $result = $appointmentModel->update($id, $data);
            echo json_encode($result);
            break;
            
        case 'DELETE':
            // Delete permission check (Admin only)
            $middleware->checkApiPermission('appointments.delete');
            
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Appointment ID required']);
                exit;
            }
            
            // Cancel instead of delete
            $result = $appointmentModel->update($id, ['status' => 'cancelled']);
            echo json_encode($result);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
    }
} catch (Exception $e) {
    error_log("API Error (Appointments): " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}
