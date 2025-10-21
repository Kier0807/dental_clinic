<?php
/**
 * Patients API Endpoint
 * Role-based access: Admin (full), Doctor (read), Patient (own records)
 */

header('Content-Type: application/json');
require_once '../config/config.php';

$auth = new Auth();
$middleware = new RoleMiddleware();
$patientModel = new Patient();

// Require authentication
$middleware->requireAuth();

$method = $_SERVER['REQUEST_METHOD'];
$currentUser = $auth->getCurrentUser();

try {
    switch ($method) {
        case 'GET':
            // Read permission check
            $middleware->requirePermission('patients.read');
            
            if (isset($_GET['id'])) {
                // Get specific patient
                $patient = $patientModel->getById($_GET['id']);
                
                // Patients can only view their own records
                if ($currentUser['role_id'] == ROLE_PATIENT) {
                    $userPatient = $patientModel->getByUserId($currentUser['id']);
                    if (!$userPatient || $userPatient['id'] != $_GET['id']) {
                        http_response_code(403);
                        echo json_encode(['success' => false, 'message' => 'Access denied']);
                        exit;
                    }
                }
                
                echo json_encode(['success' => true, 'data' => $patient]);
            } else {
                // Get all patients (only admin and doctors)
                if ($currentUser['role_id'] == ROLE_PATIENT) {
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Access denied']);
                    exit;
                }
                
                $filters = [
                    'search' => $_GET['search'] ?? null,
                    'status' => $_GET['status'] ?? null
                ];
                
                $page = $_GET['page'] ?? 1;
                $limit = $_GET['limit'] ?? RECORDS_PER_PAGE;
                $offset = ($page - 1) * $limit;
                
                $patients = $patientModel->getAll($filters, $limit, $offset);
                $total = $patientModel->getCount($filters);
                
                echo json_encode([
                    'success' => true,
                    'data' => $patients,
                    'pagination' => [
                        'total' => $total,
                        'page' => $page,
                        'limit' => $limit,
                        'pages' => ceil($total / $limit)
                    ]
                ]);
            }
            break;
            
        case 'POST':
            // Create permission check
            $middleware->checkApiPermission('patients.create');
            
            $data = json_decode(file_get_contents('php://input'), true);
            $result = $patientModel->create($data);
            
            http_response_code($result['success'] ? 201 : 400);
            echo json_encode($result);
            break;
            
        case 'PUT':
            // Update permission check
            $middleware->checkApiPermission('patients.update');
            
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Patient ID required']);
                exit;
            }
            
            // Patients can only update their own records
            if ($currentUser['role_id'] == ROLE_PATIENT) {
                $userPatient = $patientModel->getByUserId($currentUser['id']);
                if (!$userPatient || $userPatient['id'] != $id) {
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Access denied']);
                    exit;
                }
            }
            
            $result = $patientModel->update($id, $data);
            echo json_encode($result);
            break;
            
        case 'DELETE':
            // Delete permission check (Admin only)
            $middleware->checkApiPermission('patients.delete');
            
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Patient ID required']);
                exit;
            }
            
            $result = $patientModel->delete($id);
            echo json_encode($result);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
    }
} catch (Exception $e) {
    error_log("API Error (Patients): " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}
