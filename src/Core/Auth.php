<?php

namespace DentalClinic\Core;

use DentalClinic\Models\User;

/**
 * Authentication and Authorization Manager
 */
class Auth
{
    private static $user = null;
    private static $permissions = null;

    /**
     * Attempt to log in a user
     */
    public static function attempt(string $email, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password']) && $user['status'] === 'active') {
            self::login($user);
            
            // Update last login
            $userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
            
            // Log audit trail
            AuditLogger::log($user['id'], 'user_login', 'users', $user['id']);
            
            return true;
        }

        return false;
    }

    /**
     * Log in a user
     */
    public static function login(array $user): void
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role_name'];
        $_SESSION['user_role_id'] = $user['role_id'];
        $_SESSION['logged_in'] = true;
        
        self::$user = $user;
        self::loadPermissions();
    }

    /**
     * Log out the current user
     */
    public static function logout(): void
    {
        if (self::check()) {
            AuditLogger::log(self::id(), 'user_logout', 'users', self::id());
        }
        
        session_destroy();
        self::$user = null;
        self::$permissions = null;
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Get current user
     */
    public static function user(): ?array
    {
        if (self::$user === null && self::check()) {
            $userModel = new User();
            self::$user = $userModel->findWithRole($_SESSION['user_id']);
            self::loadPermissions();
        }
        
        return self::$user;
    }

    /**
     * Get current user ID
     */
    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['user_id'] : null;
    }

    /**
     * Get current user role
     */
    public static function role(): ?string
    {
        return self::check() ? $_SESSION['user_role'] : null;
    }

    /**
     * Get current user role ID
     */
    public static function roleId(): ?int
    {
        return self::check() ? (int) $_SESSION['user_role_id'] : null;
    }

    /**
     * Check if user has a specific role
     */
    public static function hasRole(string $role): bool
    {
        return self::role() === $role;
    }

    /**
     * Check if user has any of the specified roles
     */
    public static function hasAnyRole(array $roles): bool
    {
        return in_array(self::role(), $roles);
    }

    /**
     * Check if user has a specific permission
     */
    public static function can(string $permission): bool
    {
        if (!self::check()) {
            return false;
        }

        // Admin has all permissions
        if (self::hasRole('admin')) {
            return true;
        }

        if (self::$permissions === null) {
            self::loadPermissions();
        }

        return in_array($permission, self::$permissions);
    }

    /**
     * Check if user can access own resource
     */
    public static function canAccessOwn(string $permission, int $resourceUserId): bool
    {
        if (!self::check()) {
            return false;
        }

        // Admin can access everything
        if (self::hasRole('admin')) {
            return true;
        }

        // Check if user owns the resource
        if (self::id() === $resourceUserId) {
            return self::can($permission);
        }

        return false;
    }

    /**
     * Load user permissions
     */
    private static function loadPermissions(): void
    {
        if (!self::check()) {
            return;
        }

        $db = Database::getInstance();
        
        // Get role permissions
        $rolePermissions = $db->fetchAll("
            SELECT p.name 
            FROM permissions p
            JOIN role_permissions rp ON p.id = rp.permission_id
            WHERE rp.role_id = :role_id
        ", ['role_id' => self::roleId()]);

        // Get user-specific permissions
        $userPermissions = $db->fetchAll("
            SELECT p.name, up.granted
            FROM permissions p
            JOIN user_permissions up ON p.id = up.permission_id
            WHERE up.user_id = :user_id
        ", ['user_id' => self::id()]);

        $permissions = [];
        
        // Add role permissions
        foreach ($rolePermissions as $perm) {
            $permissions[] = $perm['name'];
        }

        // Apply user-specific permission overrides
        foreach ($userPermissions as $perm) {
            if ($perm['granted']) {
                if (!in_array($perm['name'], $permissions)) {
                    $permissions[] = $perm['name'];
                }
            } else {
                $permissions = array_filter($permissions, function($p) use ($perm) {
                    return $p !== $perm['name'];
                });
            }
        }

        self::$permissions = $permissions;
    }

    /**
     * Require authentication
     */
    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    /**
     * Require specific role
     */
    public static function requireRole(string $role): void
    {
        self::requireAuth();
        
        if (!self::hasRole($role)) {
            http_response_code(403);
            include __DIR__ . '/../../views/errors/403.php';
            exit;
        }
    }

    /**
     * Require any of the specified roles
     */
    public static function requireAnyRole(array $roles): void
    {
        self::requireAuth();
        
        if (!self::hasAnyRole($roles)) {
            http_response_code(403);
            include __DIR__ . '/../../views/errors/403.php';
            exit;
        }
    }

    /**
     * Require specific permission
     */
    public static function requirePermission(string $permission): void
    {
        self::requireAuth();
        
        if (!self::can($permission)) {
            http_response_code(403);
            include __DIR__ . '/../../views/errors/403.php';
            exit;
        }
    }
}