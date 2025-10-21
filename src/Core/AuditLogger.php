<?php

namespace DentalClinic\Core;

/**
 * Audit Logger for tracking role-based actions
 */
class AuditLogger
{
    /**
     * Log an audit event
     */
    public static function log(
        int $userId,
        string $action,
        string $tableName = null,
        int $recordId = null,
        array $oldValues = null,
        array $newValues = null
    ): void {
        $db = Database::getInstance();
        
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => self::getClientIp(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ];

        try {
            $db->insert('audit_logs', $data);
        } catch (\Exception $e) {
            // Log to error log if audit logging fails
            error_log("Audit logging failed: " . $e->getMessage());
        }
    }

    /**
     * Get client IP address
     */
    private static function getClientIp(): string
    {
        $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    /**
     * Get audit logs for a user
     */
    public static function getUserLogs(int $userId, int $limit = 50): array
    {
        $db = Database::getInstance();
        
        return $db->fetchAll("
            SELECT al.*, u.first_name, u.last_name
            FROM audit_logs al
            JOIN users u ON al.user_id = u.id
            WHERE al.user_id = :user_id
            ORDER BY al.created_at DESC
            LIMIT :limit
        ", ['user_id' => $userId, 'limit' => $limit]);
    }

    /**
     * Get audit logs for a specific table/record
     */
    public static function getRecordLogs(string $tableName, int $recordId, int $limit = 50): array
    {
        $db = Database::getInstance();
        
        return $db->fetchAll("
            SELECT al.*, u.first_name, u.last_name
            FROM audit_logs al
            JOIN users u ON al.user_id = u.id
            WHERE al.table_name = :table_name AND al.record_id = :record_id
            ORDER BY al.created_at DESC
            LIMIT :limit
        ", [
            'table_name' => $tableName,
            'record_id' => $recordId,
            'limit' => $limit
        ]);
    }

    /**
     * Get system-wide audit logs (admin only)
     */
    public static function getSystemLogs(int $limit = 100, string $action = null): array
    {
        $db = Database::getInstance();
        
        $sql = "
            SELECT al.*, u.first_name, u.last_name
            FROM audit_logs al
            JOIN users u ON al.user_id = u.id
        ";
        
        $params = ['limit' => $limit];
        
        if ($action) {
            $sql .= " WHERE al.action = :action";
            $params['action'] = $action;
        }
        
        $sql .= " ORDER BY al.created_at DESC LIMIT :limit";
        
        return $db->fetchAll($sql, $params);
    }
}