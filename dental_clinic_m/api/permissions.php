<?php
/**
 * Permissions Check API Endpoint
 * For checking user permissions from frontend
 */

header('Content-Type: application/json');
require_once '../config/config.php';

$auth = new Auth();
$middleware = new RoleMiddleware();

// Require authentication
$middleware->requireAuth();

$method = $_SERVER['REQUEST_METHOD'];
$currentUser = $auth->getCurrentUser();

try {
    if ($method === 'GET') {
        // Get user permissions
        $db = Database::getInstance()->getConnection();
        
        $sql = "SELECT p.name, p.description, p.module 
                FROM user_permissions up
                INNER JOIN permissions p ON up.permission_id = p.id
                WHERE up.role_id = :role_id
                ORDER BY p.module, p.name";
        
        $stmt = $db->prepare($sql);
        $stmt->execute(['role_id' => $currentUser['role_id']]);
        $permissions = $stmt->fetchAll();
        
        // Group by module
        $grouped = [];
        foreach ($permissions as $perm) {
            $module = $perm['module'];
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            $grouped[$module][] = [
                'name' => $perm['name'],
                'description' => $perm['description']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'user' => $currentUser,
                'permissions' => $permissions,
                'grouped_permissions' => $grouped
            ]
        ]);
        
    } elseif ($method === 'POST') {
        // Check specific permission
        $data = json_decode(file_get_contents('php://input'), true);
        $permission = $data['permission'] ?? '';
        
        if (empty($permission)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Permission name required']);
            exit;
        }
        
        $hasPermission = $auth->hasPermission($permission);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'permission' => $permission,
                'has_permission' => $hasPermission
            ]
        ]);
        
    } else {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    error_log("API Error (Permissions): " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Internal server error']);
}
