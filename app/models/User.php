<?php
/**
 * User Model
 * Handles POS user authentication and management
 */

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    protected $table = 'users';

    /**
     * Get user by username
     */
    public function getUserByUsername($username) {
        $sql = "SELECT 
                    u.ID as id,
                    u.user_login as username,
                    u.user_pass as password,
                    u.user_email as email,
                    u.display_name as name,
                    um.meta_value as role
                FROM {$this->prefix}users u
                LEFT JOIN {$this->prefix}usermeta um ON u.ID = um.user_id AND um.meta_key = 'pos_role'
                WHERE u.user_login = ?
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    /**
     * Verify password
     * Note: WooCommerce uses WordPress password hashing (PHPass)
     */
    public function verifyPassword($password, $hashedPassword) {
        // For simplicity, we'll use a basic check
        // In production, you should use WordPress's wp_check_password equivalent
        require_once __DIR__ . '/../helpers/PasswordHash.php';
        $hasher = new PasswordHash(8, true);
        return $hasher->CheckPassword($password, $hashedPassword);
    }

    /**
     * Get all POS users
     */
    public function getPOSUsers() {
        $sql = "SELECT 
                    u.ID as id,
                    u.user_login as username,
                    u.user_email as email,
                    u.display_name as name,
                    um.meta_value as role
                FROM {$this->prefix}users u
                INNER JOIN {$this->prefix}usermeta um ON u.ID = um.user_id AND um.meta_key = 'pos_role'
                WHERE um.meta_value IN ('admin', 'cashier', 'stock_manager')
                ORDER BY u.display_name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
