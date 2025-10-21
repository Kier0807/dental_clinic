<?php

namespace DentalClinic\Models;

use DentalClinic\Core\Auth;

/**
 * Inventory Item Model with Role-based Access Control
 */
class InventoryItem extends BaseModel
{
    protected string $table = 'inventory_items';
    protected array $fillable = [
        'category_id', 'item_code', 'name', 'description', 'unit',
        'current_stock', 'minimum_stock', 'maximum_stock', 'unit_price',
        'supplier', 'expiry_date', 'status'
    ];

    /**
     * Find inventory item with category information
     */
    public function findWithCategory(int $id): ?array
    {
        $sql = "
            SELECT ii.*, ic.name as category_name
            FROM inventory_items ii
            JOIN inventory_categories ic ON ii.category_id = ic.id
            WHERE ii.id = :id
        ";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Get all inventory items with category information
     */
    public function getAllWithCategories(array $conditions = []): array
    {
        $sql = "
            SELECT ii.*, ic.name as category_name
            FROM inventory_items ii
            JOIN inventory_categories ic ON ii.category_id = ic.id
        ";
        
        $params = [];
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $field => $value) {
                $whereClauses[] = "ii.{$field} = :{$field}";
                $params[$field] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY ii.name ASC";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Get low stock items
     */
    public function getLowStock(): array
    {
        $sql = "
            SELECT ii.*, ic.name as category_name
            FROM inventory_items ii
            JOIN inventory_categories ic ON ii.category_id = ic.id
            WHERE ii.current_stock <= ii.minimum_stock AND ii.status = 'active'
            ORDER BY (ii.current_stock / ii.minimum_stock) ASC
        ";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Get expired items
     */
    public function getExpired(): array
    {
        $sql = "
            SELECT ii.*, ic.name as category_name
            FROM inventory_items ii
            JOIN inventory_categories ic ON ii.category_id = ic.id
            WHERE ii.expiry_date <= CURDATE() AND ii.status = 'active'
            ORDER BY ii.expiry_date ASC
        ";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Get items expiring soon (within 30 days)
     */
    public function getExpiringSoon(): array
    {
        $sql = "
            SELECT ii.*, ic.name as category_name
            FROM inventory_items ii
            JOIN inventory_categories ic ON ii.category_id = ic.id
            WHERE ii.expiry_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)
            AND ii.status = 'active'
            ORDER BY ii.expiry_date ASC
        ";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Update stock level
     */
    public function updateStock(int $id, int $quantity, string $type = 'in', string $reference = 'adjustment', int $referenceId = null, string $notes = null): bool
    {
        $this->db->beginTransaction();
        
        try {
            $item = $this->find($id);
            if (!$item) {
                throw new \Exception('Item not found');
            }
            
            $newStock = $item['current_stock'];
            if ($type === 'in') {
                $newStock += $quantity;
            } else {
                $newStock -= $quantity;
                if ($newStock < 0) {
                    throw new \Exception('Insufficient stock');
                }
            }
            
            // Update item stock
            $this->update($id, ['current_stock' => $newStock]);
            
            // Record stock movement
            $stockMovement = [
                'item_id' => $id,
                'movement_type' => $type,
                'quantity' => $quantity,
                'reference_type' => $reference,
                'reference_id' => $referenceId,
                'notes' => $notes,
                'moved_by' => Auth::id()
            ];
            
            $this->db->insert('stock_movements', $stockMovement);
            
            $this->db->commit();
            return true;
            
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Get stock movements for an item
     */
    public function getStockMovements(int $itemId, int $limit = 50): array
    {
        $sql = "
            SELECT sm.*, u.first_name, u.last_name
            FROM stock_movements sm
            JOIN users u ON sm.moved_by = u.id
            WHERE sm.item_id = :item_id
            ORDER BY sm.movement_date DESC
            LIMIT :limit
        ";
        
        return $this->db->fetchAll($sql, ['item_id' => $itemId, 'limit' => $limit]);
    }

    /**
     * Generate unique item code
     */
    public function generateItemCode(int $categoryId): string
    {
        // Get category
        $category = $this->db->fetch("SELECT name FROM inventory_categories WHERE id = :id", ['id' => $categoryId]);
        if (!$category) {
            throw new \Exception('Category not found');
        }
        
        $prefix = strtoupper(substr($category['name'], 0, 3));
        
        // Get the last item code for this category
        $sql = "
            SELECT item_code 
            FROM inventory_items 
            WHERE item_code LIKE :pattern 
            ORDER BY item_code DESC 
            LIMIT 1
        ";
        
        $pattern = $prefix . '%';
        $result = $this->db->fetch($sql, ['pattern' => $pattern]);
        
        if ($result) {
            // Extract number and increment
            $lastNumber = (int) substr($result['item_code'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Check if item code exists
     */
    public function itemCodeExists(string $itemCode, int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) as count FROM inventory_items WHERE item_code = :code";
        $params = ['code' => $itemCode];
        
        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        
        $result = $this->db->fetch($sql, $params);
        return (int) $result['count'] > 0;
    }

    /**
     * Get inventory statistics
     */
    public function getStatistics(): array
    {
        $stats = [];
        
        // Total items
        $stats['total_items'] = $this->count(['status' => 'active']);
        
        // Low stock items
        $stats['low_stock'] = count($this->getLowStock());
        
        // Expired items
        $stats['expired'] = count($this->getExpired());
        
        // Expiring soon
        $stats['expiring_soon'] = count($this->getExpiringSoon());
        
        // Total value
        $sql = "SELECT SUM(current_stock * unit_price) as total_value FROM inventory_items WHERE status = 'active'";
        $result = $this->db->fetch($sql);
        $stats['total_value'] = (float) ($result['total_value'] ?? 0);
        
        // Items by category
        $sql = "
            SELECT ic.name as category, COUNT(ii.id) as count
            FROM inventory_categories ic
            LEFT JOIN inventory_items ii ON ic.id = ii.category_id AND ii.status = 'active'
            GROUP BY ic.id, ic.name
            ORDER BY count DESC
        ";
        $stats['by_category'] = $this->db->fetchAll($sql);
        
        return $stats;
    }

    /**
     * Search inventory items
     */
    public function search(string $query, int $limit = 20): array
    {
        $sql = "
            SELECT ii.*, ic.name as category_name
            FROM inventory_items ii
            JOIN inventory_categories ic ON ii.category_id = ic.id
            WHERE (
                ii.name LIKE :query OR 
                ii.item_code LIKE :query OR 
                ii.description LIKE :query OR
                ic.name LIKE :query
            ) AND ii.status = 'active'
            ORDER BY ii.name ASC
            LIMIT :limit
        ";
        
        return $this->db->fetchAll($sql, [
            'query' => "%{$query}%",
            'limit' => $limit
        ]);
    }
}