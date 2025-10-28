<?php
/**
 * Customer Model
 * Handles customer data from WooCommerce database
 */

require_once __DIR__ . '/BaseModel.php';

class Customer extends BaseModel {
    protected $table = 'users';

    /**
     * Get all customers
     */
    public function getAllCustomers($limit = 50, $offset = 0) {
        $sql = "SELECT 
                    u.ID as id,
                    u.user_email as email,
                    u.user_login as username,
                    u.display_name as name
                FROM {$this->prefix}users u
                INNER JOIN {$this->prefix}usermeta um ON u.ID = um.user_id
                WHERE um.meta_key = '{$this->prefix}capabilities'
                AND um.meta_value LIKE '%customer%'
                ORDER BY u.display_name ASC
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$limit, $offset]);
        return $stmt->fetchAll();
    }

    /**
     * Search customers by name or email
     */
    public function searchCustomers($query, $limit = 20) {
        $searchTerm = "%{$query}%";
        
        $sql = "SELECT 
                    u.ID as id,
                    u.user_email as email,
                    u.user_login as username,
                    u.display_name as name
                FROM {$this->prefix}users u
                WHERE (u.display_name LIKE ? OR u.user_email LIKE ?)
                ORDER BY u.display_name ASC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$searchTerm, $searchTerm, $limit]);
        return $stmt->fetchAll();
    }

    /**
     * Get customer by ID
     */
    public function getCustomer($customerId) {
        $sql = "SELECT 
                    u.ID as id,
                    u.user_email as email,
                    u.user_login as username,
                    u.display_name as name,
                    um1.meta_value as first_name,
                    um2.meta_value as last_name,
                    um3.meta_value as phone
                FROM {$this->prefix}users u
                LEFT JOIN {$this->prefix}usermeta um1 ON u.ID = um1.user_id AND um1.meta_key = 'first_name'
                LEFT JOIN {$this->prefix}usermeta um2 ON u.ID = um2.user_id AND um2.meta_key = 'last_name'
                LEFT JOIN {$this->prefix}usermeta um3 ON u.ID = um3.user_id AND um3.meta_key = 'billing_phone'
                WHERE u.ID = ?
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId]);
        return $stmt->fetch();
    }

    /**
     * Get customer purchase history
     */
    public function getCustomerOrders($customerId, $limit = 10) {
        $sql = "SELECT 
                    p.ID as order_id,
                    p.post_date as order_date,
                    p.post_status as status,
                    pm1.meta_value as total
                FROM {$this->prefix}posts p
                INNER JOIN {$this->prefix}postmeta pm2 ON p.ID = pm2.post_id AND pm2.meta_key = '_customer_user'
                LEFT JOIN {$this->prefix}postmeta pm1 ON p.ID = pm1.post_id AND pm1.meta_key = '_order_total'
                WHERE p.post_type = 'shop_order'
                AND pm2.meta_value = ?
                ORDER BY p.post_date DESC
                LIMIT ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$customerId, $limit]);
        return $stmt->fetchAll();
    }
}
