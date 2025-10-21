<?php

namespace DentalClinic\Models;

use DentalClinic\Core\Database;
use DentalClinic\Core\AuditLogger;
use DentalClinic\Core\Auth;

/**
 * Base Model with Role-based Access Control
 */
abstract class BaseModel
{
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';
    protected array $fillable = [];
    protected array $hidden = [];
    protected bool $auditEnabled = true;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Find a record by ID
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $result = $this->db->fetch($sql, ['id' => $id]);
        
        return $result ? $this->hideFields($result) : null;
    }

    /**
     * Find all records
     */
    public function findAll(array $conditions = [], string $orderBy = null, int $limit = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "{$field} = :{$field}";
                $params[$field] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }

        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }

        $results = $this->db->fetchAll($sql, $params);
        
        return array_map([$this, 'hideFields'], $results);
    }

    /**
     * Create a new record
     */
    public function create(array $data): int
    {
        $data = $this->filterFillable($data);
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $id = $this->db->insert($this->table, $data);
        
        if ($this->auditEnabled && Auth::check()) {
            AuditLogger::log(
                Auth::id(),
                'create',
                $this->table,
                $id,
                null,
                $data
            );
        }
        
        return $id;
    }

    /**
     * Update a record
     */
    public function update(int $id, array $data): bool
    {
        $oldData = $this->find($id);
        if (!$oldData) {
            return false;
        }

        $data = $this->filterFillable($data);
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $affected = $this->db->update(
            $this->table,
            $data,
            "{$this->primaryKey} = :id",
            ['id' => $id]
        );
        
        if ($affected > 0 && $this->auditEnabled && Auth::check()) {
            AuditLogger::log(
                Auth::id(),
                'update',
                $this->table,
                $id,
                $oldData,
                array_merge($oldData, $data)
            );
        }
        
        return $affected > 0;
    }

    /**
     * Delete a record
     */
    public function delete(int $id): bool
    {
        $oldData = $this->find($id);
        if (!$oldData) {
            return false;
        }

        $affected = $this->db->delete(
            $this->table,
            "{$this->primaryKey} = :id",
            ['id' => $id]
        );
        
        if ($affected > 0 && $this->auditEnabled && Auth::check()) {
            AuditLogger::log(
                Auth::id(),
                'delete',
                $this->table,
                $id,
                $oldData,
                null
            );
        }
        
        return $affected > 0;
    }

    /**
     * Count records
     */
    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "{$field} = :{$field}";
                $params[$field] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $result = $this->db->fetch($sql, $params);
        return (int) $result['count'];
    }

    /**
     * Check if record exists
     */
    public function exists(int $id): bool
    {
        return $this->find($id) !== null;
    }

    /**
     * Filter data to only include fillable fields
     */
    protected function filterFillable(array $data): array
    {
        if (empty($this->fillable)) {
            return $data;
        }

        return array_intersect_key($data, array_flip($this->fillable));
    }

    /**
     * Hide sensitive fields from output
     */
    protected function hideFields(array $data): array
    {
        if (empty($this->hidden)) {
            return $data;
        }

        return array_diff_key($data, array_flip($this->hidden));
    }

    /**
     * Execute raw SQL query
     */
    protected function query(string $sql, array $params = []): \PDOStatement
    {
        return $this->db->query($sql, $params);
    }

    /**
     * Get paginated results
     */
    public function paginate(int $page = 1, int $perPage = 15, array $conditions = [], string $orderBy = null): array
    {
        $offset = ($page - 1) * $perPage;
        
        // Get total count
        $total = $this->count($conditions);
        
        // Build query
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "{$field} = :{$field}";
                $params[$field] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }

        $sql .= " LIMIT {$perPage} OFFSET {$offset}";

        $results = $this->db->fetchAll($sql, $params);
        $data = array_map([$this, 'hideFields'], $results);

        return [
            'data' => $data,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
        ];
    }
}