<?php

namespace DentalClinic\Models;

/**
 * User Model with Role-based Access Control
 */
class User extends BaseModel
{
    protected string $table = 'users';
    protected array $fillable = [
        'email', 'password', 'role_id', 'first_name', 'last_name',
        'phone', 'address', 'date_of_birth', 'gender', 'profile_image', 'status'
    ];
    protected array $hidden = ['password', 'remember_token'];

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        $sql = "
            SELECT u.*, r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email
        ";
        
        $result = $this->db->fetch($sql, ['email' => $email]);
        return $result ? $this->hideFields($result) : null;
    }

    /**
     * Find user with role information
     */
    public function findWithRole(int $id): ?array
    {
        $sql = "
            SELECT u.*, r.name as role_name, r.description as role_description
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.id = :id
        ";
        
        $result = $this->db->fetch($sql, ['id' => $id]);
        return $result ? $this->hideFields($result) : null;
    }

    /**
     * Get all users with role information
     */
    public function getAllWithRoles(array $conditions = []): array
    {
        $sql = "
            SELECT u.*, r.name as role_name, r.description as role_description
            FROM users u
            JOIN roles r ON u.role_id = r.id
        ";
        
        $params = [];
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "u.{$field} = :{$field}";
                $params[$field] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY u.created_at DESC";
        
        $results = $this->db->fetchAll($sql, $params);
        return array_map([$this, 'hideFields'], $results);
    }

    /**
     * Create user with password hashing
     */
    public function create(array $data): int
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        return parent::create($data);
    }

    /**
     * Update user with password hashing
     */
    public function update(int $id, array $data): bool
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']); // Don't update password if empty
        }
        
        return parent::update($id, $data);
    }

    /**
     * Get users by role
     */
    public function getByRole(string $roleName): array
    {
        $sql = "
            SELECT u.*, r.name as role_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE r.name = :role_name AND u.status = 'active'
            ORDER BY u.first_name, u.last_name
        ";
        
        $results = $this->db->fetchAll($sql, ['role_name' => $roleName]);
        return array_map([$this, 'hideFields'], $results);
    }

    /**
     * Check if email exists
     */
    public function emailExists(string $email, int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = :email";
        $params = ['email' => $email];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return (int) $result['count'] > 0;
    }

    /**
     * Get user permissions
     */
    public function getPermissions(int $userId): array
    {
        // Get role permissions
        $rolePermissions = $this->db->fetchAll("
            SELECT p.name
            FROM permissions p
            JOIN role_permissions rp ON p.id = rp.permission_id
            JOIN users u ON rp.role_id = u.role_id
            WHERE u.id = :user_id
        ", ['user_id' => $userId]);

        // Get user-specific permissions
        $userPermissions = $this->db->fetchAll("
            SELECT p.name, up.granted
            FROM permissions p
            JOIN user_permissions up ON p.id = up.permission_id
            WHERE up.user_id = :user_id
        ", ['user_id' => $userId]);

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

        return $permissions;
    }

    /**
     * Grant permission to user
     */
    public function grantPermission(int $userId, int $permissionId, int $grantedBy): bool
    {
        try {
            $this->db->query("
                INSERT INTO user_permissions (user_id, permission_id, granted, granted_by)
                VALUES (:user_id, :permission_id, 1, :granted_by)
                ON DUPLICATE KEY UPDATE granted = 1, granted_by = :granted_by
            ", [
                'user_id' => $userId,
                'permission_id' => $permissionId,
                'granted_by' => $grantedBy
            ]);
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Revoke permission from user
     */
    public function revokePermission(int $userId, int $permissionId, int $grantedBy): bool
    {
        try {
            $this->db->query("
                INSERT INTO user_permissions (user_id, permission_id, granted, granted_by)
                VALUES (:user_id, :permission_id, 0, :granted_by)
                ON DUPLICATE KEY UPDATE granted = 0, granted_by = :granted_by
            ", [
                'user_id' => $userId,
                'permission_id' => $permissionId,
                'granted_by' => $grantedBy
            ]);
            
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get active users count by role
     */
    public function getActiveCountByRole(): array
    {
        $sql = "
            SELECT r.name as role_name, COUNT(u.id) as count
            FROM roles r
            LEFT JOIN users u ON r.id = u.role_id AND u.status = 'active'
            GROUP BY r.id, r.name
            ORDER BY r.name
        ";
        
        return $this->db->fetchAll($sql);
    }
}