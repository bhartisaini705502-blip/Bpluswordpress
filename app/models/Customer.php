<?php
/**
 * Customer Model
 * Handles customer data from local POS database and WooCommerce
 */

require_once __DIR__ . '/BaseModel.php';

class Customer extends BaseModel {
    protected $table = 'pos_customers';

    /**
     * Get all POS customers with pagination and filters
     */
    public function getAllCustomers($limit = 20, $offset = 0, $search = '', $status = '') {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR mobile LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($status)) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Count total customers with filters
     */
    public function countCustomers($search = '', $status = '') {
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR mobile LIKE ?)";
            $searchTerm = "%{$search}%";
            $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        }
        
        if (!empty($status)) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }

    /**
     * Search customers for POS (quick search)
     */
    public function searchCustomers($query, $limit = 20) {
        $searchTerm = "%{$query}%";
        
        $sql = "SELECT * FROM {$this->table}
                WHERE (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR mobile LIKE ?)
                AND status IN ('active', 'vip')
                ORDER BY first_name ASC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm, $limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get customer by ID
     */
    public function getCustomer($customerId) {
        $sql = "SELECT * FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId]);
        return $stmt->fetch();
    }

    /**
     * Get customer by mobile number
     */
    public function getByMobile($mobile) {
        $sql = "SELECT * FROM {$this->table} WHERE mobile = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$mobile]);
        return $stmt->fetch();
    }

    /**
     * Create new customer
     */
    public function createCustomer($data) {
        $sql = "INSERT INTO {$this->table} 
                (first_name, last_name, email, mobile, address, city, state, pincode, 
                dob, anniversary, loyalty_points, status, notes, wc_customer_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?? null,
            $data['mobile'],
            $data['address'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['pincode'] ?? null,
            $data['dob'] ?? null,
            $data['anniversary'] ?? null,
            $data['loyalty_points'] ?? 0,
            $data['status'] ?? 'active',
            $data['notes'] ?? null,
            $data['wc_customer_id'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }

    /**
     * Update customer
     */
    public function updateCustomer($customerId, $data) {
        $sql = "UPDATE {$this->table} SET
                first_name = ?, last_name = ?, email = ?, mobile = ?,
                address = ?, city = ?, state = ?, pincode = ?,
                dob = ?, anniversary = ?, loyalty_points = ?, status = ?, notes = ?
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['first_name'],
            $data['last_name'],
            $data['email'] ?? null,
            $data['mobile'],
            $data['address'] ?? null,
            $data['city'] ?? null,
            $data['state'] ?? null,
            $data['pincode'] ?? null,
            $data['dob'] ?? null,
            $data['anniversary'] ?? null,
            $data['loyalty_points'] ?? 0,
            $data['status'] ?? 'active',
            $data['notes'] ?? null,
            $customerId
        ]);
    }

    /**
     * Delete customer
     */
    public function deleteCustomer($customerId) {
        $sql = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$customerId]);
    }

    /**
     * Update customer statistics after order
     */
    public function updateCustomerStats($customerId, $orderTotal) {
        $sql = "UPDATE {$this->table} SET
                total_spent = total_spent + ?,
                total_orders = total_orders + 1
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$orderTotal, $customerId]);
    }

    /**
     * Add loyalty points
     */
    public function addLoyaltyPoints($customerId, $points, $orderId = null, $description = '') {
        $customer = $this->getCustomer($customerId);
        if (!$customer) return false;
        
        $newBalance = $customer['loyalty_points'] + $points;
        
        $sql = "UPDATE {$this->table} SET loyalty_points = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$newBalance, $customerId]);
        
        $logSql = "INSERT INTO pos_loyalty_transactions 
                   (customer_id, order_id, points_change, balance_after, transaction_type, description)
                   VALUES (?, ?, ?, ?, ?, ?)";
        $logStmt = $this->db->prepare($logSql);
        $logStmt->execute([
            $customerId,
            $orderId,
            $points,
            $newBalance,
            $points > 0 ? 'earn' : 'redeem',
            $description
        ]);
        
        return true;
    }

    /**
     * Get customer statistics
     */
    public function getStats() {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'vip' THEN 1 ELSE 0 END) as vip,
                SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH) THEN 1 ELSE 0 END) as new_this_month,
                SUM(loyalty_points) as total_points
                FROM {$this->table}";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

    /**
     * Get customer order history from pos_orders
     */
    public function getCustomerOrders($customerId, $limit = 10) {
        $sql = "SELECT * FROM pos_orders
                WHERE customer_id = ?
                ORDER BY order_date DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId, $limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get customer loyalty transactions
     */
    public function getLoyaltyTransactions($customerId, $limit = 20) {
        $sql = "SELECT * FROM pos_loyalty_transactions
                WHERE customer_id = ?
                ORDER BY created_at DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId, $limit]);
        return $stmt->fetchAll();
    }
}
