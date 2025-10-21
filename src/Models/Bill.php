<?php

namespace DentalClinic\Models;

use DentalClinic\Core\Auth;

/**
 * Bill Model with Role-based Access Control
 */
class Bill extends BaseModel
{
    protected string $table = 'bills';
    protected array $fillable = [
        'bill_number', 'patient_id', 'appointment_id', 'treatment_plan_id',
        'bill_date', 'due_date', 'subtotal', 'tax_amount', 'discount_amount',
        'total_amount', 'paid_amount', 'balance_amount', 'status', 'notes', 'created_by'
    ];

    /**
     * Find bill with patient and creator information
     */
    public function findWithDetails(int $id): ?array
    {
        $sql = "
            SELECT b.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name, pu.email as patient_email,
                   cu.first_name as created_by_first_name,
                   cu.last_name as created_by_last_name,
                   a.appointment_number, a.appointment_date,
                   tp.treatment_name
            FROM bills b
            JOIN patients p ON b.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN users cu ON b.created_by = cu.id
            LEFT JOIN appointments a ON b.appointment_id = a.id
            LEFT JOIN treatment_plans tp ON b.treatment_plan_id = tp.id
            WHERE b.id = :id
        ";
        
        return $this->db->fetch($sql, ['id' => $id]);
    }

    /**
     * Get bills with role-based filtering
     */
    public function getAllWithDetails(array $conditions = []): array
    {
        $sql = "
            SELECT b.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name,
                   cu.first_name as created_by_first_name,
                   cu.last_name as created_by_last_name
            FROM bills b
            JOIN patients p ON b.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN users cu ON b.created_by = cu.id
        ";
        
        $params = [];
        $whereClauses = [];
        
        // Role-based filtering
        if (Auth::hasRole('patient')) {
            $whereClauses[] = "pu.id = :current_user_id";
            $params['current_user_id'] = Auth::id();
        }
        
        // Additional conditions
        foreach ($conditions as $field => $value) {
            $whereClauses[] = "b.{$field} = :{$field}";
            $params[$field] = $value;
        }
        
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        $sql .= " ORDER BY b.bill_date DESC, b.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }

    /**
     * Create bill with auto-generated number
     */
    public function create(array $data): int
    {
        $data['bill_number'] = $this->generateBillNumber();
        $data['created_by'] = Auth::id();
        $data['bill_date'] = $data['bill_date'] ?? date('Y-m-d');
        
        return parent::create($data);
    }

    /**
     * Generate unique bill number
     */
    private function generateBillNumber(): string
    {
        $prefix = 'INV';
        $date = date('Ymd');
        
        // Get the last bill number for today
        $sql = "
            SELECT bill_number 
            FROM bills 
            WHERE bill_number LIKE :pattern 
            ORDER BY bill_number DESC 
            LIMIT 1
        ";
        
        $pattern = $prefix . $date . '%';
        $result = $this->db->fetch($sql, ['pattern' => $pattern]);
        
        if ($result) {
            // Extract number and increment
            $lastNumber = (int) substr($result['bill_number'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Add bill item
     */
    public function addItem(int $billId, array $itemData): int
    {
        $itemData['bill_id'] = $billId;
        $itemData['total_price'] = $itemData['quantity'] * $itemData['unit_price'];
        
        $itemId = $this->db->insert('bill_items', $itemData);
        
        // Update bill totals
        $this->updateTotals($billId);
        
        return $itemId;
    }

    /**
     * Update bill item
     */
    public function updateItem(int $itemId, array $itemData): bool
    {
        $item = $this->db->fetch("SELECT bill_id FROM bill_items WHERE id = :id", ['id' => $itemId]);
        if (!$item) {
            return false;
        }
        
        $itemData['total_price'] = $itemData['quantity'] * $itemData['unit_price'];
        
        $updated = $this->db->update('bill_items', $itemData, 'id = :id', ['id' => $itemId]);
        
        if ($updated) {
            // Update bill totals
            $this->updateTotals($item['bill_id']);
        }
        
        return $updated > 0;
    }

    /**
     * Remove bill item
     */
    public function removeItem(int $itemId): bool
    {
        $item = $this->db->fetch("SELECT bill_id FROM bill_items WHERE id = :id", ['id' => $itemId]);
        if (!$item) {
            return false;
        }
        
        $deleted = $this->db->delete('bill_items', 'id = :id', ['id' => $itemId]);
        
        if ($deleted) {
            // Update bill totals
            $this->updateTotals($item['bill_id']);
        }
        
        return $deleted > 0;
    }

    /**
     * Get bill items
     */
    public function getItems(int $billId): array
    {
        $sql = "SELECT * FROM bill_items WHERE bill_id = :bill_id ORDER BY id ASC";
        return $this->db->fetchAll($sql, ['bill_id' => $billId]);
    }

    /**
     * Update bill totals
     */
    public function updateTotals(int $billId): bool
    {
        // Calculate subtotal from items
        $sql = "SELECT SUM(total_price) as subtotal FROM bill_items WHERE bill_id = :bill_id";
        $result = $this->db->fetch($sql, ['bill_id' => $billId]);
        $subtotal = (float) ($result['subtotal'] ?? 0);
        
        // Get current bill data
        $bill = $this->find($billId);
        if (!$bill) {
            return false;
        }
        
        $taxAmount = $bill['tax_amount'] ?? 0;
        $discountAmount = $bill['discount_amount'] ?? 0;
        
        $totalAmount = $subtotal + $taxAmount - $discountAmount;
        $balanceAmount = $totalAmount - ($bill['paid_amount'] ?? 0);
        
        return $this->update($billId, [
            'subtotal' => $subtotal,
            'total_amount' => $totalAmount,
            'balance_amount' => $balanceAmount
        ]);
    }

    /**
     * Add payment
     */
    public function addPayment(int $billId, array $paymentData): int
    {
        $bill = $this->find($billId);
        if (!$bill) {
            throw new \Exception('Bill not found');
        }
        
        $this->db->beginTransaction();
        
        try {
            // Generate payment number
            $paymentData['payment_number'] = $this->generatePaymentNumber();
            $paymentData['bill_id'] = $billId;
            $paymentData['received_by'] = Auth::id();
            $paymentData['payment_date'] = $paymentData['payment_date'] ?? date('Y-m-d');
            
            // Insert payment
            $paymentId = $this->db->insert('payments', $paymentData);
            
            // Update bill paid amount
            $newPaidAmount = $bill['paid_amount'] + $paymentData['amount'];
            $newBalanceAmount = $bill['total_amount'] - $newPaidAmount;
            
            // Update bill status
            $status = $bill['status'];
            if ($newBalanceAmount <= 0) {
                $status = 'paid';
            } elseif ($newPaidAmount > 0) {
                $status = 'partially_paid';
            }
            
            $this->update($billId, [
                'paid_amount' => $newPaidAmount,
                'balance_amount' => $newBalanceAmount,
                'status' => $status
            ]);
            
            $this->db->commit();
            return $paymentId;
            
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Generate unique payment number
     */
    private function generatePaymentNumber(): string
    {
        $prefix = 'PAY';
        $date = date('Ymd');
        
        // Get the last payment number for today
        $sql = "
            SELECT payment_number 
            FROM payments 
            WHERE payment_number LIKE :pattern 
            ORDER BY payment_number DESC 
            LIMIT 1
        ";
        
        $pattern = $prefix . $date . '%';
        $result = $this->db->fetch($sql, ['pattern' => $pattern]);
        
        if ($result) {
            // Extract number and increment
            $lastNumber = (int) substr($result['payment_number'], -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get bill payments
     */
    public function getPayments(int $billId): array
    {
        $sql = "
            SELECT p.*, u.first_name, u.last_name
            FROM payments p
            JOIN users u ON p.received_by = u.id
            WHERE p.bill_id = :bill_id
            ORDER BY p.payment_date DESC, p.created_at DESC
        ";
        
        return $this->db->fetchAll($sql, ['bill_id' => $billId]);
    }

    /**
     * Get overdue bills
     */
    public function getOverdue(): array
    {
        $sql = "
            SELECT b.*, 
                   p.patient_id, pu.first_name as patient_first_name, 
                   pu.last_name as patient_last_name
            FROM bills b
            JOIN patients p ON b.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            WHERE b.due_date < CURDATE() 
            AND b.balance_amount > 0 
            AND b.status NOT IN ('paid', 'cancelled')
            ORDER BY b.due_date ASC
        ";
        
        return $this->db->fetchAll($sql);
    }

    /**
     * Get billing statistics
     */
    public function getStatistics(): array
    {
        $stats = [];
        
        // Total bills
        $stats['total_bills'] = $this->count();
        
        // Bills by status
        $sql = "
            SELECT status, COUNT(*) as count, SUM(total_amount) as amount
            FROM bills
            GROUP BY status
        ";
        $results = $this->db->fetchAll($sql);
        $stats['by_status'] = [];
        foreach ($results as $result) {
            $stats['by_status'][$result['status']] = [
                'count' => (int) $result['count'],
                'amount' => (float) $result['amount']
            ];
        }
        
        // Outstanding amount
        $sql = "SELECT SUM(balance_amount) as amount FROM bills WHERE status != 'paid'";
        $result = $this->db->fetch($sql);
        $stats['outstanding_amount'] = (float) ($result['amount'] ?? 0);
        
        // This month's revenue
        $sql = "
            SELECT SUM(paid_amount) as amount 
            FROM bills 
            WHERE MONTH(bill_date) = MONTH(CURDATE()) 
            AND YEAR(bill_date) = YEAR(CURDATE())
        ";
        $result = $this->db->fetch($sql);
        $stats['monthly_revenue'] = (float) ($result['amount'] ?? 0);
        
        // Overdue bills
        $stats['overdue_count'] = count($this->getOverdue());
        
        return $stats;
    }

    /**
     * Check if user can access bill
     */
    public function canAccess(int $billId, int $userId): bool
    {
        // Admin can access all
        if (Auth::hasRole('admin')) {
            return true;
        }
        
        $bill = $this->findWithDetails($billId);
        if (!$bill) {
            return false;
        }
        
        // Patient can access own bills
        if (Auth::hasRole('patient')) {
            $patient = new Patient();
            $patientRecord = $patient->findByUserId($userId);
            return $patientRecord && $patientRecord['id'] === $bill['patient_id'];
        }
        
        // Doctor can access bills for their patients
        if (Auth::hasRole('doctor')) {
            $doctor = new Doctor();
            $doctorRecord = $doctor->findByUserId($userId);
            if (!$doctorRecord) {
                return false;
            }
            
            // Check if doctor has treated this patient
            $sql = "
                SELECT COUNT(*) as count
                FROM appointments a
                WHERE a.patient_id = :patient_id AND a.doctor_id = :doctor_id
            ";
            
            $result = $this->db->fetch($sql, [
                'patient_id' => $bill['patient_id'],
                'doctor_id' => $doctorRecord['id']
            ]);
            
            return (int) $result['count'] > 0;
        }
        
        return false;
    }
}