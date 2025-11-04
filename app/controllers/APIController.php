<?php
/**
 * API Controller
 * Handles AJAX API requests
 */

require_once ROOT_PATH . '/app/controllers/BaseController.php';
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Customer.php';

class APIController extends BaseController {
    
    /**
     * Get products (AJAX with pagination and barcode support)
     */
    public function products() {
        $this->requireAuth();
        
        $search = sanitize(getGet('search', ''));
        $page = (int) getGet('page', 1);
        $limit = (int) getGet('limit', 20);
        $offset = ($page - 1) * $limit;
        
        $productModel = new Product();
        
        if (!empty($search)) {
            // First try exact barcode match (_ywbc_barcode_display_value)
            $product = $productModel->getProductByBarcode($search);
            if ($product) {
                $this->json([
                    'success' => true,
                    'products' => [$product],
                    'is_barcode' => true,
                    'total' => 1
                ]);
                return;
            }
            
            // Then try exact SKU match
            $product = $productModel->getProductBySku($search);
            if ($product) {
                $this->json([
                    'success' => true,
                    'products' => [$product],
                    'is_barcode' => true,
                    'total' => 1
                ]);
                return;
            }
            
            // Otherwise search by name/SKU/barcode (partial match)
            $products = $productModel->searchProducts($search, $limit);
        } else {
            $products = $productModel->getAllProducts($limit, $offset);
        }
        
        $this->json([
            'success' => true,
            'products' => $products,
            'is_barcode' => false,
            'page' => $page,
            'limit' => $limit
        ]);
    }
    
    /**
     * Add to cart (AJAX)
     * Note: Currently unused - POS uses client-side cart management
     */
    public function addToCart() {
        $this->requireAuth();
        
        // Validate CSRF token from JSON body
        $input = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $input['csrf_token'] ?? '';
        if (!verifyCsrfToken($csrfToken)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
        
        $productId = (int) ($input['product_id'] ?? 0);
        $quantity = (int) ($input['quantity'] ?? 1);
        
        if ($productId <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid product'], 400);
        }
        
        $productModel = new Product();
        $product = $productModel->getProduct($productId);
        
        if (!$product) {
            $this->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => floatval($product['price']),
                'quantity' => $quantity,
                'sku' => $product['sku']
            ];
        }
        
        Session::set('cart', $cart);
        
        $this->json([
            'success' => true,
            'cart' => $cart
        ]);
    }
    
    /**
     * Remove from cart (AJAX)
     * Note: Currently unused - POS uses client-side cart management
     */
    public function removeFromCart() {
        $this->requireAuth();
        
        // Validate CSRF token from JSON body
        $input = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $input['csrf_token'] ?? '';
        if (!verifyCsrfToken($csrfToken)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
        
        $productId = (int) ($input['product_id'] ?? 0);
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::set('cart', $cart);
        }
        
        $this->json([
            'success' => true,
            'cart' => $cart
        ]);
    }
    
    /**
     * Get cart (AJAX)
     */
    public function getCart() {
        $this->requireAuth();
        
        $cart = Session::get('cart', []);
        
        $this->json([
            'success' => true,
            'cart' => $cart
        ]);
    }
    
    /**
     * Hold order (save for later)
     */
    public function holdOrder() {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $input['csrf_token'] ?? '';
        if (!verifyCsrfToken($csrfToken)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
        
        $referenceName = sanitize($input['reference_name'] ?? '');
        $cartData = $input['cart'] ?? [];
        $customerId = (int) ($input['customer_id'] ?? 0);
        $discountPercent = (float) ($input['discount_percent'] ?? 0);
        $notes = sanitize($input['notes'] ?? '');
        
        if (empty($referenceName)) {
            $this->json(['success' => false, 'message' => 'Reference name is required'], 400);
        }
        
        if (empty($cartData)) {
            $this->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }
        
        $db = Database::getInstance();
        
        try {
            $stmt = $db->query("
                INSERT INTO pos_held_orders 
                (reference_name, user_id, customer_id, cart_data, discount_percent, notes, held_at, expires_at, status)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY), 'active')
            ", [
                $referenceName,
                Session::get('user_id'),
                $customerId,
                json_encode($cartData),
                $discountPercent,
                $notes
            ]);
            
            $this->json([
                'success' => true,
                'message' => 'Order held successfully',
                'order_id' => $db->lastInsertId()
            ]);
        } catch (Exception $e) {
            error_log("Error holding order: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error holding order'], 500);
        }
    }
    
    /**
     * Get held orders list
     */
    public function getHeldOrders() {
        $this->requireAuth();
        
        $db = Database::getInstance();
        $prefix = $db->getPrefix();
        
        try {
            $stmt = $db->query("
                SELECT 
                    h.*,
                    u.display_name as cashier_name,
                    c.display_name as customer_name
                FROM pos_held_orders h
                LEFT JOIN {$prefix}users u ON h.user_id = u.ID
                LEFT JOIN {$prefix}users c ON h.customer_id = c.ID
                WHERE h.status = 'active'
                AND (h.expires_at IS NULL OR h.expires_at > NOW())
                ORDER BY h.held_at DESC
            ");
            
            $orders = $stmt->fetchAll();
            
            // Decode cart_data for each order
            foreach ($orders as &$order) {
                $order['cart_data'] = json_decode($order['cart_data'], true);
            }
            
            $this->json([
                'success' => true,
                'orders' => $orders
            ]);
        } catch (Exception $e) {
            error_log("Error fetching held orders: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error fetching held orders'], 500);
        }
    }
    
    /**
     * Resume held order
     */
    public function resumeHeldOrder($orderId) {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $input['csrf_token'] ?? '';
        if (!verifyCsrfToken($csrfToken)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
        
        $db = Database::getInstance();
        $prefix = $db->getPrefix();
        
        try {
            // Get held order
            $stmt = $db->query("
                SELECT 
                    h.*,
                    c.display_name as customer_name,
                    c.user_email as customer_email
                FROM pos_held_orders h
                LEFT JOIN {$prefix}users c ON h.customer_id = c.ID
                WHERE h.id = ? AND h.status = 'active'
            ", [$orderId]);
            
            $order = $stmt->fetch();
            
            if (!$order) {
                $this->json(['success' => false, 'message' => 'Held order not found'], 404);
            }
            
            // Update status to resumed
            $db->query("
                UPDATE pos_held_orders 
                SET status = 'resumed', updated_at = NOW()
                WHERE id = ?
            ", [$orderId]);
            
            // Return cart data
            $cartData = json_decode($order['cart_data'], true);
            
            $this->json([
                'success' => true,
                'message' => 'Order resumed successfully',
                'cart' => $cartData,
                'customer_id' => $order['customer_id'],
                'customer_name' => $order['customer_name'],
                'customer_email' => $order['customer_email'],
                'discount_percent' => $order['discount_percent']
            ]);
        } catch (Exception $e) {
            error_log("Error resuming order: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error resuming order'], 500);
        }
    }
    
    /**
     * Cancel held order
     */
    public function cancelHeldOrder($orderId) {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        $csrfToken = $input['csrf_token'] ?? '';
        if (!verifyCsrfToken($csrfToken)) {
            $this->json(['success' => false, 'message' => 'Invalid CSRF token'], 403);
        }
        
        $db = Database::getInstance();
        
        try {
            $stmt = $db->query("
                UPDATE pos_held_orders 
                SET status = 'cancelled', updated_at = NOW()
                WHERE id = ? AND status = 'active'
            ", [$orderId]);
            
            $this->json([
                'success' => true,
                'message' => 'Held order cancelled successfully'
            ]);
        } catch (Exception $e) {
            error_log("Error cancelling held order: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error cancelling held order'], 500);
        }
    }
    
    /**
     * Get cashier's order history
     */
    public function getMyOrders() {
        $this->requireAuth();
        
        $db = Database::getInstance();
        $prefix = $db->getPrefix();
        $userId = Session::get('user_id');
        $userRole = Session::get('user_role');
        
        // Get filter parameters
        $date = sanitize(getGet('date', ''));
        $status = sanitize(getGet('status', ''));
        
        try {
            // Build query
            $sql = "
                SELECT 
                    o.id,
                    o.order_number,
                    o.wc_order_id,
                    o.customer_id,
                    o.subtotal,
                    o.discount_amount,
                    o.tax_amount,
                    o.total,
                    o.payment_method,
                    o.order_status,
                    o.created_at,
                    c.display_name as customer_name,
                    (SELECT COUNT(*) FROM pos_order_items WHERE order_id = o.id) as total_items
                FROM pos_orders o
                LEFT JOIN {$prefix}users c ON o.customer_id = c.ID
                WHERE 1=1
            ";
            
            $params = [];
            
            // Cashiers can only see their own orders, admins can see all
            if ($userRole !== 'administrator' && $userRole !== 'shop_manager') {
                $sql .= " AND o.user_id = ?";
                $params[] = $userId;
            }
            
            // Filter by date if provided
            if (!empty($date)) {
                $sql .= " AND DATE(o.created_at) = ?";
                $params[] = $date;
            }
            
            // Filter by status if provided
            if (!empty($status)) {
                $sql .= " AND o.order_status = ?";
                $params[] = $status;
            }
            
            $sql .= " ORDER BY o.created_at DESC LIMIT 100";
            
            $stmt = $db->query($sql, $params);
            $orders = $stmt->fetchAll();
            
            $this->json([
                'success' => true,
                'orders' => $orders
            ]);
        } catch (Exception $e) {
            error_log("Error fetching orders: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error fetching orders'], 500);
        }
    }
    
    /**
     * Get all customers with pagination and filters
     */
    public function customers() {
        $this->requireAuth();
        
        $page = (int) getGet('page', 1);
        $limit = (int) getGet('limit', 20);
        $search = sanitize(getGet('search', ''));
        $status = sanitize(getGet('status', ''));
        $offset = ($page - 1) * $limit;
        
        $customerModel = new Customer();
        
        $customers = $customerModel->getAllCustomers($limit, $offset, $search, $status);
        
        // Format customers for POS Select2 compatibility and add additional data
        $formattedCustomers = [];
        foreach ($customers as $customer) {
            $customerId = $customer['id'];
            $phone = $customer['mobile'] ?? '';
            $email = $customer['email'] ?? '';
            $name = $customer['name'] ?? $customer['display_name'] ?? 'Unknown';
            $firstName = $customer['first_name'] ?? '';
            $lastName = $customer['last_name'] ?? '';
            
            // Get loyalty points
            $loyaltyPoints = $customerModel->getLoyaltyPoints($customerId);
            
            // Get order statistics
            $totalOrders = $customerModel->getCustomerOrderCount($customerId);
            $totalSpent = $customerModel->getCustomerTotalSpent($customerId);
            
            // Determine status (VIP if > 5000 loyalty points or > ₹50000 spent)
            $status = ($loyaltyPoints >= 5000 || $totalSpent >= 50000) ? 'vip' : 'regular';
            
            $formattedCustomers[] = [
                'id' => $customerId,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'mobile' => $phone,
                'label' => $name . ($email ? ' - ' . $email : '') . ($phone ? ' - ' . $phone : ''),
                'username' => $customer['username'] ?? '',
                'first_name' => $firstName,
                'last_name' => $lastName,
                'address' => $customer['address'] ?? '',
                'city' => $customer['city'] ?? '',
                'state' => $customer['state'] ?? '',
                'pincode' => $customer['pincode'] ?? '',
                'created_at' => $customer['created_at'] ?? '',
                'status' => $status,
                'loyalty_points' => $loyaltyPoints,
                'total_orders' => $totalOrders,
                'total_spent' => $totalSpent
            ];
        }
        
        $total = $customerModel->countCustomers($search, $status);
        $totalPages = ceil($total / $limit);
        
        $this->json([
            'success' => true,
            'customers' => $formattedCustomers,  // For POS compatibility
            'data' => $formattedCustomers,        // For admin page compatibility
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $total,
                'per_page' => $limit
            ]
        ]);
    }
    
    /**
     * Get customer statistics
     */
    public function customerStats() {
        $this->requireAuth();
        
        $customerModel = new Customer();
        $stats = $customerModel->getStats();
        
        $this->json([
            'success' => true,
            'data' => $stats
        ]);
    }
    
    /**
     * Get single customer
     */
    public function getCustomer($customerId) {
        $this->requireAuth();
        
        $customerModel = new Customer();
        $customer = $customerModel->getCustomer($customerId);
        
        if (!$customer) {
            $this->json(['success' => false, 'message' => 'Customer not found'], 404);
        }
        
        $this->json([
            'success' => true,
            'data' => $customer
        ]);
    }
    
    /**
     * Get customer with full details including order history
     */
    public function getCustomerDetails($customerId) {
        $this->requireAuth();
        
        $customerModel = new Customer();
        $customer = $customerModel->getCustomer($customerId);
        
        if (!$customer) {
            $this->json(['success' => false, 'message' => 'Customer not found'], 404);
        }
        
        $orders = $customerModel->getCustomerOrders($customerId, 10);
        $loyaltyTransactions = $customerModel->getLoyaltyTransactions($customerId, 10);
        
        $this->json([
            'success' => true,
            'data' => [
                'customer' => $customer,
                'orders' => $orders,
                'loyalty_transactions' => $loyaltyTransactions
            ]
        ]);
    }
    
    /**
     * Create new customer
     */
    public function createCustomer() {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['first_name']) || empty($input['last_name']) || empty($input['mobile'])) {
            $this->json(['success' => false, 'message' => 'First name, last name, and mobile are required'], 400);
        }
        
        $customerModel = new Customer();
        
        $existingCustomer = $customerModel->getByMobile($input['mobile']);
        if ($existingCustomer) {
            $this->json(['success' => false, 'message' => 'Customer with this mobile number already exists'], 400);
        }
        
        try {
            $customerId = $customerModel->createCustomer($input);
            
            $this->json([
                'success' => true,
                'message' => 'Customer created successfully',
                'customer_id' => $customerId
            ]);
        } catch (Exception $e) {
            error_log("Error creating customer: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error creating customer'], 500);
        }
    }
    
    /**
     * Update customer
     */
    public function updateCustomer($customerId) {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['first_name']) || empty($input['last_name']) || empty($input['mobile'])) {
            $this->json(['success' => false, 'message' => 'First name, last name, and mobile are required'], 400);
        }
        
        $customerModel = new Customer();
        
        $customer = $customerModel->getCustomer($customerId);
        if (!$customer) {
            $this->json(['success' => false, 'message' => 'Customer not found'], 404);
        }
        
        $existingCustomer = $customerModel->getByMobile($input['mobile']);
        if ($existingCustomer && $existingCustomer['id'] != $customerId) {
            $this->json(['success' => false, 'message' => 'Another customer with this mobile number already exists'], 400);
        }
        
        try {
            $customerModel->updateCustomer($customerId, $input);
            
            $this->json([
                'success' => true,
                'message' => 'Customer updated successfully'
            ]);
        } catch (Exception $e) {
            error_log("Error updating customer: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error updating customer'], 500);
        }
    }
    
    /**
     * Delete customer
     */
    public function deleteCustomer($customerId) {
        $this->requireAuth();
        
        $customerModel = new Customer();
        
        $customer = $customerModel->getCustomer($customerId);
        if (!$customer) {
            $this->json(['success' => false, 'message' => 'Customer not found'], 404);
        }
        
        try {
            $customerModel->deleteCustomer($customerId);
            
            $this->json([
                'success' => true,
                'message' => 'Customer deleted successfully'
            ]);
        } catch (Exception $e) {
            error_log("Error deleting customer: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error deleting customer'], 500);
        }
    }
    
    /**
     * Get all returns with pagination
     */
    public function returns() {
        $this->requireAuth();
        
        $page = (int) getGet('page', 1);
        $limit = (int) getGet('limit', 20);
        $search = sanitize(getGet('search', ''));
        $status = sanitize(getGet('status', ''));
        $offset = ($page - 1) * $limit;
        
        $returnModel = new ReturnOrder();
        
        $returns = $returnModel->getAllReturns($limit, $offset, $search, $status);
        $total = $returnModel->countReturns($search, $status);
        $totalPages = ceil($total / $limit);
        
        $this->json([
            'success' => true,
            'data' => $returns,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $totalPages,
                'total_records' => $total,
                'per_page' => $limit
            ]
        ]);
    }
    
    /**
     * Get return statistics
     */
    public function returnStats() {
        $this->requireAuth();
        
        $returnModel = new ReturnOrder();
        $stats = $returnModel->getStats();
        
        $this->json([
            'success' => true,
            'data' => $stats
        ]);
    }
    
    /**
     * Get single return with items
     */
    public function getReturn($returnId) {
        $this->requireAuth();
        
        $returnModel = new ReturnOrder();
        $return = $returnModel->getReturn($returnId);
        
        if (!$return) {
            $this->json(['success' => false, 'message' => 'Return not found'], 404);
        }
        
        $this->json([
            'success' => true,
            'data' => $return
        ]);
    }
    
    /**
     * Update return status
     */
    public function updateReturnStatus($returnId) {
        $this->requireAuth();
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['status'])) {
            $this->json(['success' => false, 'message' => 'Status is required'], 400);
        }
        
        $returnModel = new ReturnOrder();
        
        try {
            $returnModel->updateStatus($returnId, $input['status'], $input['notes'] ?? null);
            
            $this->json([
                'success' => true,
                'message' => 'Return status updated successfully'
            ]);
        } catch (Exception $e) {
            error_log("Error updating return status: " . $e->getMessage());
            $this->json(['success' => false, 'message' => 'Error updating return status'], 500);
        }
    }
    
    /**
     * Sales Reports API Endpoints
     */
    
    public function reportsSummary() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        
        $reportModel = new SalesReport();
        $summary = $reportModel->getSalesSummary($startDate, $endDate);
        
        $this->json([
            'success' => true,
            'data' => $summary
        ]);
    }
    
    public function reportsTrend() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        $groupBy = getGet('group_by', 'day');
        
        $reportModel = new SalesReport();
        $trend = $reportModel->getSalesByDate($startDate, $endDate, $groupBy);
        
        $this->json([
            'success' => true,
            'data' => $trend
        ]);
    }
    
    public function reportsPaymentMethods() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        
        $reportModel = new SalesReport();
        $paymentMethods = $reportModel->getSalesByPaymentMethod($startDate, $endDate);
        
        $this->json([
            'success' => true,
            'data' => $paymentMethods
        ]);
    }
    
    public function reportsTopProducts() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        $limit = (int) getGet('limit', 10);
        
        $reportModel = new SalesReport();
        $topProducts = $reportModel->getTopProducts($startDate, $endDate, $limit);
        
        $this->json([
            'success' => true,
            'data' => $topProducts
        ]);
    }
    
    public function reportsHourly() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        
        $reportModel = new SalesReport();
        $hourlySales = $reportModel->getHourlySales($startDate, $endDate);
        
        $this->json([
            'success' => true,
            'data' => $hourlySales
        ]);
    }
    
    public function reportsCategorySales() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        
        $reportModel = new SalesReport();
        $categorySales = $reportModel->getCategorySales($startDate, $endDate);
        
        $this->json([
            'success' => true,
            'data' => $categorySales
        ]);
    }
    
    public function reportsCustomerStats() {
        $this->requireAuth();
        
        $startDate = getGet('start_date', date('Y-m-d') . ' 00:00:00');
        $endDate = getGet('end_date', date('Y-m-d') . ' 23:59:59');
        
        $reportModel = new SalesReport();
        $customerStats = $reportModel->getCustomerStats($startDate, $endDate);
        
        $this->json([
            'success' => true,
            'data' => $customerStats
        ]);
    }
    
    public function reportsDashboard() {
        $this->requireAuth();
        
        $reportModel = new SalesReport();
        $stats = $reportModel->getDashboardStats();
        
        $this->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
