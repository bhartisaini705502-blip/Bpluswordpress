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
                    u.display_name as name
                FROM {$this->prefix}users u
                WHERE u.user_login = ?
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Get user's POS role (custom meta if exists, otherwise map from WordPress role)
            $role = $this->getUserRole($user['id']);
            $user['role'] = $role;
        }
        
        return $user;
    }
    
    /**
     * Determine user's POS role based on WordPress capabilities or custom pos_role meta
     */
    private function getUserRole($userId) {
        // First check for custom pos_role meta field
        $sql = "SELECT meta_value FROM {$this->prefix}usermeta 
                WHERE user_id = ? AND meta_key = 'pos_role' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $posRole = $stmt->fetchColumn();
        
        if ($posRole && in_array($posRole, ['admin', 'cashier', 'stock_manager'])) {
            return $posRole;
        }
        
        // If no custom pos_role, map from WordPress capabilities
        $sql = "SELECT meta_value FROM {$this->prefix}usermeta 
                WHERE user_id = ? AND meta_key = 'wp_capabilities' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        $capabilities = $stmt->fetchColumn();
        
        if ($capabilities) {
            $caps = @unserialize($capabilities);
            if (is_array($caps)) {
                // Map WordPress roles to POS roles
                if (isset($caps['administrator']) || isset($caps['yith_pos_manager'])) {
                    return 'admin';
                } elseif (isset($caps['shop_manager']) || isset($caps['editor'])) {
                    return 'stock_manager';
                } elseif (isset($caps['cashier']) || isset($caps['shop_worker'])) {
                    return 'cashier';
                }
            }
        }
        
        // Default: no role
        return null;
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
