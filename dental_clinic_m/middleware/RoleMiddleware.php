<?php
/**
 * Role-Based Access Control Middleware
 * Handles authorization and permission checks
 */

class RoleMiddleware {
    private $auth;
    
    public function __construct() {
        $this->auth = new Auth();
    }
    
    /**
     * Check if user is authenticated
     */
    public function requireAuth() {
        if (!$this->auth->isLoggedIn()) {
            $this->redirectToLogin();
            exit;
        }
    }
    
    /**
     * Require specific role(s)
     */
    public function requireRole($roles) {
        $this->requireAuth();
        
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        if (!$this->auth->hasRole($roles)) {
            $this->unauthorized();
            exit;
        }
    }
    
    /**
     * Require specific permission
     */
    public function requirePermission($permission) {
        $this->requireAuth();
        
        if (!$this->auth->hasPermission($permission)) {
            $this->unauthorized();
            exit;
        }
    }
    
    /**
     * Admin only access
     */
    public function adminOnly() {
        $this->requireRole(ROLE_ADMIN);
    }
    
    /**
     * Doctor or Admin access
     */
    public function doctorOrAdmin() {
        $this->requireRole([ROLE_ADMIN, ROLE_DOCTOR]);
    }
    
    /**
     * Patient access (own records only)
     */
    public function patientAccess($resourceOwnerId = null) {
        $this->requireAuth();
        
        $currentUser = $this->auth->getCurrentUser();
        
        // Admin and doctors can access any patient record
        if ($this->auth->hasRole([ROLE_ADMIN, ROLE_DOCTOR])) {
            return true;
        }
        
        // Patients can only access their own records
        if ($this->auth->hasRole(ROLE_PATIENT)) {
            if ($resourceOwnerId && $resourceOwnerId != $currentUser['id']) {
                $this->unauthorized();
                exit;
            }
            return true;
        }
        
        $this->unauthorized();
        exit;
    }
    
    /**
     * Check API permission
     */
    public function checkApiPermission($permission) {
        $this->requireAuth();
        
        if (!$this->auth->hasPermission($permission)) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Insufficient permissions'
            ], 403);
            exit;
        }
    }
    
    /**
     * Redirect to login
     */
    private function redirectToLogin() {
        header('Location: ' . APP_URL . '/login.php');
    }
    
    /**
     * Show unauthorized page
     */
    private function unauthorized() {
        http_response_code(403);
        include BASE_PATH . '/views/errors/403.php';
    }
    
    /**
     * JSON response for API
     */
    private function jsonResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
    
    /**
     * Get current user role
     */
    public function getCurrentRole() {
        if (!$this->auth->isLoggedIn()) {
            return null;
        }
        
        $user = $this->auth->getCurrentUser();
        return $user['role_name'];
    }
    
    /**
     * Check if current user can access resource
     */
    public function canAccess($resource, $action, $ownerId = null) {
        if (!$this->auth->isLoggedIn()) {
            return false;
        }
        
        $permission = $resource . '.' . $action;
        
        // Check if user has the permission
        if ($this->auth->hasPermission($permission)) {
            return true;
        }
        
        // For patients, check if accessing own records
        if ($this->auth->hasRole(ROLE_PATIENT) && $ownerId) {
            $currentUser = $this->auth->getCurrentUser();
            $ownPermission = 'own.' . $resource . '.' . $action;
            
            if ($currentUser['id'] == $ownerId && $this->auth->hasPermission($ownPermission)) {
                return true;
            }
        }
        
        return false;
    }
}
