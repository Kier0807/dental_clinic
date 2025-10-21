<?php
/**
 * Audit Log Class
 * Handles audit logging for security and tracking
 */

class AuditLog {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Log an action
     */
    public function log($userId, $action, $tableName = null, $recordId = null, $oldValues = null, $newValues = null) {
        try {
            $sql = "INSERT INTO audit_logs 
                    (user_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent) 
                    VALUES 
                    (:user_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'user_id' => $userId,
                'action' => $action,
                'table_name' => $tableName,
                'record_id' => $recordId,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
            return true;
        } catch (Exception $e) {
            error_log("Audit Log Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get logs with filters
     */
    public function getLogs($filters = [], $limit = 100, $offset = 0) {
        try {
            $sql = "SELECT al.*, u.email 
                    FROM audit_logs al 
                    LEFT JOIN users u ON al.user_id = u.id 
                    WHERE 1=1";
            
            $params = [];
            
            if (isset($filters['user_id'])) {
                $sql .= " AND al.user_id = :user_id";
                $params['user_id'] = $filters['user_id'];
            }
            
            if (isset($filters['action'])) {
                $sql .= " AND al.action = :action";
                $params['action'] = $filters['action'];
            }
            
            if (isset($filters['table_name'])) {
                $sql .= " AND al.table_name = :table_name";
                $params['table_name'] = $filters['table_name'];
            }
            
            if (isset($filters['date_from'])) {
                $sql .= " AND DATE(al.created_at) >= :date_from";
                $params['date_from'] = $filters['date_from'];
            }
            
            if (isset($filters['date_to'])) {
                $sql .= " AND DATE(al.created_at) <= :date_to";
                $params['date_to'] = $filters['date_to'];
            }
            
            $sql .= " ORDER BY al.created_at DESC LIMIT :limit OFFSET :offset";
            
            $stmt = $this->db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue(':' . $key, $value);
            }
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Get Audit Logs Error: " . $e->getMessage());
            return [];
        }
    }
}
