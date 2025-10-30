<?php
/**
 * Admin Controller
 * Handles admin dashboard, settings, and system management
 */

require_once ROOT_PATH . '/app/controllers/BaseController.php';
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/Order.php';
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Customer.php';

class AdminController extends BaseController {
    
    /**
     * Admin Dashboard - Main overview
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('manage_system');
        
        // Get dashboard statistics
        $stats = $this->getDashboardStats();
        
        $this->view('admin/dashboard', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
            'user' => getCurrentUser()
        ]);
    }
    
    /**
     * Get dashboard statistics
     */
    private function getDashboardStats() {
        $db = Database::getInstance();
        $prefix = $db->getPrefix();
        
        $stats = [
            'today_sales' => 0,
            'today_orders' => 0,
            'month_sales' => 0,
            'month_orders' => 0,
            'total_customers' => 0,
            'total_products' => 0,
            'low_stock_count' => 0,
            'active_sessions' => 0,
            'recent_orders' => [],
            'top_products' => [],
            'sales_chart_data' => []
        ];
        
        try {
            // Today's sales
            $stmt = $db->query("
                SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as total
                FROM pos_orders
                WHERE DATE(created_at) = CURDATE()
                AND order_status = 'completed'
            ");
            $result = $stmt->fetch();
            $stats['today_orders'] = $result['count'] ?? 0;
            $stats['today_sales'] = $result['total'] ?? 0;
            
            // This month's sales
            $stmt = $db->query("
                SELECT COUNT(*) as count, COALESCE(SUM(total), 0) as total
                FROM pos_orders
                WHERE MONTH(created_at) = MONTH(CURDATE())
                AND YEAR(created_at) = YEAR(CURDATE())
                AND order_status = 'completed'
            ");
            $result = $stmt->fetch();
            $stats['month_orders'] = $result['count'] ?? 0;
            $stats['month_sales'] = $result['total'] ?? 0;
            
            // Total customers (from WooCommerce users)
            $stmt = $db->query("
                SELECT COUNT(*) as count
                FROM {$prefix}users u
                INNER JOIN {$prefix}usermeta um ON u.ID = um.user_id
                WHERE um.meta_key = '{$prefix}capabilities'
                AND um.meta_value LIKE '%customer%'
            ");
            $result = $stmt->fetch();
            $stats['total_customers'] = $result['count'] ?? 0;
            
            // Total products
            $productModel = new Product();
            $stats['total_products'] = $productModel->getTotalProducts();
            
            // Low stock products
            $lowStockProducts = $productModel->getLowStockProducts(10);
            $stats['low_stock_count'] = count($lowStockProducts);
            
            // Active cashier sessions
            $stmt = $db->query("
                SELECT COUNT(*) as count
                FROM pos_sessions
                WHERE status = 'open'
            ");
            $result = $stmt->fetch();
            $stats['active_sessions'] = $result['count'] ?? 0;
            
            // Recent orders (last 10)
            $stmt = $db->query("
                SELECT 
                    o.*,
                    u.display_name as cashier_name
                FROM pos_orders o
                LEFT JOIN {$prefix}users u ON o.user_id = u.ID
                ORDER BY o.created_at DESC
                LIMIT 10
            ");
            $stats['recent_orders'] = $stmt->fetchAll();
            
            // Top selling products (this month)
            $stmt = $db->query("
                SELECT 
                    oi.product_name,
                    SUM(oi.quantity) as total_sold,
                    SUM(oi.line_total) as revenue
                FROM pos_order_items oi
                INNER JOIN pos_orders o ON oi.order_id = o.id
                WHERE MONTH(o.created_at) = MONTH(CURDATE())
                AND YEAR(o.created_at) = YEAR(CURDATE())
                AND o.order_status = 'completed'
                GROUP BY oi.product_id, oi.product_name
                ORDER BY total_sold DESC
                LIMIT 5
            ");
            $stats['top_products'] = $stmt->fetchAll();
            
            // Sales chart data (last 7 days)
            $stmt = $db->query("
                SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as orders,
                    COALESCE(SUM(total), 0) as sales
                FROM pos_orders
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                AND order_status = 'completed'
                GROUP BY DATE(created_at)
                ORDER BY date ASC
            ");
            $stats['sales_chart_data'] = $stmt->fetchAll();
            
        } catch (Exception $e) {
            error_log("Error fetching dashboard stats: " . $e->getMessage());
        }
        
        return $stats;
    }
    
    /**
     * Users Management
     */
    public function users() {
        $this->requireAuth();
        $this->requirePermission('manage_users');
        
        $userModel = new User();
        $users = $userModel->getAllUsers();
        
        $this->view('admin/users', [
            'title' => 'User Management',
            'users' => $users
        ]);
    }
    
    /**
     * Add/Edit User
     */
    public function saveUser() {
        $this->requireAuth();
        $this->requirePermission('manage_users');
        
        if (!isPost()) {
            redirect('/admin/users');
        }
        
        $this->validateCsrf();
        
        $userId = (int) getPost('user_id', 0);
        $username = sanitize(getPost('username'));
        $email = sanitize(getPost('email'));
        $displayName = sanitize(getPost('display_name'));
        $role = sanitize(getPost('role'));
        $password = getPost('password');
        
        // Validate
        if (empty($username) || empty($email) || empty($role)) {
            Session::setFlash('error', 'Username, email, and role are required');
            redirect('/admin/users');
        }
        
        $userModel = new User();
        
        try {
            if ($userId > 0) {
                // Update existing user
                $success = $userModel->updateUser($userId, [
                    'email' => $email,
                    'display_name' => $displayName,
                    'role' => $role
                ]);
                
                // Update password if provided
                if (!empty($password)) {
                    $userModel->updatePassword($userId, $password);
                }
                
                $message = 'User updated successfully';
            } else {
                // Create new user
                if (empty($password)) {
                    Session::setFlash('error', 'Password is required for new user');
                    redirect('/admin/users');
                }
                
                $userId = $userModel->createUser([
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'display_name' => $displayName,
                    'role' => $role
                ]);
                
                $message = 'User created successfully';
            }
            
            Session::setFlash('success', $message);
        } catch (Exception $e) {
            Session::setFlash('error', 'Error saving user: ' . $e->getMessage());
        }
        
        redirect('/admin/users');
    }
    
    /**
     * Delete User
     */
    public function deleteUser($userId) {
        $this->requireAuth();
        $this->requirePermission('manage_users');
        
        if (!isPost()) {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        $this->validateCsrf();
        
        // Prevent deleting yourself
        if ($userId == Session::get('user_id')) {
            $this->json(['success' => false, 'message' => 'Cannot delete your own account'], 400);
        }
        
        $userModel = new User();
        
        try {
            $userModel->deleteUser($userId);
            $this->json(['success' => true, 'message' => 'User deleted successfully']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'message' => 'Error deleting user'], 500);
        }
    }
    
    /**
     * System Settings
     */
    public function settings() {
        $this->requireAuth();
        $this->requirePermission('manage_system');
        
        // Get all settings
        $settings = $this->getSettings();
        
        $this->view('admin/settings', [
            'title' => 'System Settings',
            'settings' => $settings
        ]);
    }
    
    /**
     * Get all settings
     */
    private function getSettings() {
        $db = Database::getInstance();
        
        $stmt = $db->query("SELECT * FROM pos_settings");
        $rows = $stmt->fetchAll();
        
        $settings = [];
        foreach ($rows as $row) {
            $value = $row['setting_value'];
            
            // Convert based on type
            if ($row['setting_type'] === 'number') {
                $value = (float) $value;
            } elseif ($row['setting_type'] === 'boolean') {
                $value = ($value === 'true' || $value === '1');
            } elseif ($row['setting_type'] === 'json') {
                $value = json_decode($value, true);
            }
            
            $settings[$row['setting_key']] = [
                'value' => $value,
                'type' => $row['setting_type'],
                'description' => $row['description']
            ];
        }
        
        return $settings;
    }
    
    /**
     * Save Settings
     */
    public function saveSettings() {
        $this->requireAuth();
        $this->requirePermission('manage_system');
        
        if (!isPost()) {
            redirect('/admin/settings');
        }
        
        $this->validateCsrf();
        
        $db = Database::getInstance();
        
        try {
            $db->beginTransaction();
            
            $settingsToUpdate = [
                'tax_rate' => getPost('tax_rate'),
                'low_stock_threshold' => getPost('low_stock_threshold'),
                'receipt_print_auto' => getPost('receipt_print_auto', 'false'),
                'session_timeout' => getPost('session_timeout'),
                'offline_mode_enabled' => getPost('offline_mode_enabled', 'false'),
                'loyalty_points_per_rupee' => getPost('loyalty_points_per_rupee')
            ];
            
            foreach ($settingsToUpdate as $key => $value) {
                if ($value !== null) {
                    $stmt = $db->query(
                        "UPDATE pos_settings SET setting_value = ? WHERE setting_key = ?",
                        [$value, $key]
                    );
                }
            }
            
            $db->commit();
            Session::setFlash('success', 'Settings saved successfully');
        } catch (Exception $e) {
            $db->rollback();
            Session::setFlash('error', 'Error saving settings: ' . $e->getMessage());
        }
        
        redirect('/admin/settings');
    }
    
    /**
     * Reports Dashboard
     */
    public function reports() {
        $this->requireAuth();
        $this->requirePermission('view_reports');
        
        $this->view('admin/reports', [
            'title' => 'Sales Reports'
        ]);
    }
    
    /**
     * Product Management
     */
    public function products() {
        $this->requireAuth();
        $this->requirePermission('manage_products');
        
        $productModel = new Product();
        $products = $productModel->getAllProducts(50, 0);
        
        $this->view('admin/products', [
            'title' => 'Product Management',
            'products' => $products
        ]);
    }
    
    /**
     * Customer Management
     */
    public function customers() {
        $this->requireAuth();
        $this->requirePermission('manage_customers');
        
        $customerModel = new Customer();
        $customers = $customerModel->getAllCustomers(50, 0);
        
        $this->view('admin/customers', [
            'title' => 'Customer Management',
            'customers' => $customers
        ]);
    }
    
    /**
     * Order Management
     */
    public function orders() {
        $this->requireAuth();
        $this->requirePermission('view_orders');
        
        $db = Database::getInstance();
        $prefix = $db->getPrefix();
        
        // Get recent orders
        $stmt = $db->query("
            SELECT 
                o.*,
                u.display_name as cashier_name,
                c.display_name as customer_name
            FROM pos_orders o
            LEFT JOIN {$prefix}users u ON o.user_id = u.ID
            LEFT JOIN {$prefix}users c ON o.customer_id = c.ID
            ORDER BY o.created_at DESC
            LIMIT 100
        ");
        $orders = $stmt->fetchAll();
        
        $this->view('admin/orders', [
            'title' => 'Order Management',
            'orders' => $orders
        ]);
    }
    
    /**
     * Cashier Sessions
     */
    public function sessions() {
        $this->requireAuth();
        $this->requirePermission('manage_system');
        
        $db = Database::getInstance();
        $prefix = $db->getPrefix();
        
        // Get all sessions
        $stmt = $db->query("
            SELECT 
                s.*,
                u.display_name as cashier_name
            FROM pos_sessions s
            LEFT JOIN {$prefix}users u ON s.user_id = u.ID
            ORDER BY s.session_start DESC
            LIMIT 50
        ");
        $sessions = $stmt->fetchAll();
        
        $this->view('admin/sessions', [
            'title' => 'Cashier Sessions',
            'sessions' => $sessions
        ]);
    }
    
    /**
     * Stores Management
     */
    public function stores() {
        $this->requireAuth();
        $this->requirePermission('manage_system');
        
        $db = Database::getInstance();
        
        $stmt = $db->query("SELECT * FROM pos_stores ORDER BY id ASC");
        $stores = $stmt->fetchAll();
        
        $this->view('admin/stores', [
            'title' => 'Store Management',
            'stores' => $stores
        ]);
    }
}
