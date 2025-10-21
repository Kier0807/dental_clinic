<?php
/**
 * Authentication Class
 * Handles user authentication and session management
 */

class Auth {
    private $db;
    private $auditLog;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        $this->auditLog = new AuditLog();
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        try {
            // Check login attempts
            if ($this->isAccountLocked($email)) {
                return [
                    'success' => false,
                    'message' => 'Account is temporarily locked. Please try again later.'
                ];
            }
            
            // Get user
            $sql = "SELECT u.*, r.name as role_name 
                    FROM users u 
                    INNER JOIN roles r ON u.role_id = r.id 
                    WHERE u.email = :email";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();
            
            if (!$user) {
                $this->recordFailedAttempt($email);
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }
            
            // Verify password
            if (!password_verify($password, $user['password'])) {
                $this->recordFailedAttempt($email);
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }
            
            // Check if account is active
            if ($user['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Account is not active'
                ];
            }
            
            // Update last login
            $updateSql = "UPDATE users SET last_login = NOW() WHERE id = :id";
            $updateStmt = $this->db->prepare($updateSql);
            $updateStmt->execute(['id' => $user['id']]);
            
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            $_SESSION['logged_in'] = true;
            
            // Clear failed attempts
            $this->clearFailedAttempts($email);
            
            // Log successful login
            $this->auditLog->log($user['id'], 'LOGIN', 'users', $user['id'], null, null);
            
            return [
                'success' => true,
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'role' => $user['role_name']
                ]
            ];
            
        } catch (Exception $e) {
            error_log("Login Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during login'
            ];
        }
    }
    
    /**
     * Logout user
     */
    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->auditLog->log($_SESSION['user_id'], 'LOGOUT', 'users', $_SESSION['user_id'], null, null);
        }
        
        session_destroy();
        return true;
    }
    
    /**
     * Check if user is logged in
     */
    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    /**
     * Get current user
     */
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'email' => $_SESSION['email'],
            'role_id' => $_SESSION['role_id'],
            'role_name' => $_SESSION['role_name']
        ];
    }
    
    /**
     * Check if user has role
     */
    public function hasRole($role) {
        if (!$this->isLoggedIn()) {
            return false;
        }
        
        if (is_array($role)) {
            return in_array($_SESSION['role_id'], $role);
        }
        
        return $_SESSION['role_id'] == $role;
    }
    
    /**
     * Check if user has permission
     */
    public function hasPermission($permission) {
        if (!$this->isLoggedIn()) {
            return false;
        }
        
        $sql = "SELECT COUNT(*) as count 
                FROM user_permissions up
                INNER JOIN permissions p ON up.permission_id = p.id
                WHERE up.role_id = :role_id AND p.name = :permission";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'role_id' => $_SESSION['role_id'],
            'permission' => $permission
        ]);
        
        $result = $stmt->fetch();
        return $result['count'] > 0;
    }
    
    /**
     * Register new user
     */
    public function register($email, $password, $role_id = ROLE_PATIENT) {
        try {
            // Check if email exists
            $checkSql = "SELECT id FROM users WHERE email = :email";
            $checkStmt = $this->db->prepare($checkSql);
            $checkStmt->execute(['email' => $email]);
            
            if ($checkStmt->fetch()) {
                return [
                    'success' => false,
                    'message' => 'Email already exists'
                ];
            }
            
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user
            $sql = "INSERT INTO users (email, password, role_id, status) 
                    VALUES (:email, :password, :role_id, 'active')";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'email' => $email,
                'password' => $hashedPassword,
                'role_id' => $role_id
            ]);
            
            $userId = $this->db->lastInsertId();
            
            // Log registration
            $this->auditLog->log($userId, 'REGISTER', 'users', $userId, null, null);
            
            return [
                'success' => true,
                'message' => 'Registration successful',
                'user_id' => $userId
            ];
            
        } catch (Exception $e) {
            error_log("Registration Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred during registration'
            ];
        }
    }
    
    /**
     * Record failed login attempt
     */
    private function recordFailedAttempt($email) {
        if (!isset($_SESSION['failed_attempts'])) {
            $_SESSION['failed_attempts'] = [];
        }
        
        $_SESSION['failed_attempts'][$email] = [
            'count' => ($_SESSION['failed_attempts'][$email]['count'] ?? 0) + 1,
            'last_attempt' => time()
        ];
    }
    
    /**
     * Clear failed login attempts
     */
    private function clearFailedAttempts($email) {
        if (isset($_SESSION['failed_attempts'][$email])) {
            unset($_SESSION['failed_attempts'][$email]);
        }
    }
    
    /**
     * Check if account is locked
     */
    private function isAccountLocked($email) {
        if (!isset($_SESSION['failed_attempts'][$email])) {
            return false;
        }
        
        $attempts = $_SESSION['failed_attempts'][$email];
        
        if ($attempts['count'] >= MAX_LOGIN_ATTEMPTS) {
            $timeSinceLastAttempt = time() - $attempts['last_attempt'];
            if ($timeSinceLastAttempt < LOCKOUT_TIME) {
                return true;
            } else {
                // Lockout period expired, clear attempts
                $this->clearFailedAttempts($email);
                return false;
            }
        }
        
        return false;
    }
}
