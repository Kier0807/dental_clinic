<?php
/**
 * Authentication API Endpoint
 * Public access for login/register
 */

header('Content-Type: application/json');
require_once '../config/config.php';

$auth = new Auth();
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST') {
        $action = $_GET['action'] ?? '';
        $data = json_decode(file_get_contents('php://input'), true);
        
        switch ($action) {
            case 'login':
                $email = $data['email'] ?? '';
                $password = $data['password'] ?? '';
                
                if (empty($email) || empty($password)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Email and password required']);
                    exit;
                }
                
                $result = $auth->login($email, $password);
                http_response_code($result['success'] ? 200 : 401);
                echo json_encode($result);
                break;
                
            case 'register':
                $email = $data['email'] ?? '';
                $password = $data['password'] ?? '';
                $roleId = $data['role_id'] ?? ROLE_PATIENT;
                
                if (empty($email) || empty($password)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Email and password required']);
                    exit;
                }
                
                // Only allow patient registration via API
                if ($roleId != ROLE_PATIENT) {
                    http_response_code(403);
                    echo json_encode(['success' => false, 'message' => 'Only patient registration is allowed']);
                    exit;
                }
                
                $result = $auth->register($email, $password, $roleId);
                http_response_code($result['success'] ? 201 : 400);
                echo json_encode($result);
                break;
                
            case 'logout':
                $auth->logout();
                echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
                break;
                
            case 'check':
                if ($auth->isLoggedIn()) {
                    $user = $auth->getCurrentUser();
                    echo json_encode([
                        'success' => true,
                        'authenticated' => true,
                        'user' => $user
                    ]);
                } else {
                    echo json_encode([
                        'success' => true,
                        'authenticated' => false
                    ]);
                }
                break;
                
            default:
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid action']);
                break;
        }
    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    error_log("API Error (Auth): " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}
