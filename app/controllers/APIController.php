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
     * Get customers (AJAX with autocomplete)
     */
    public function customers() {
        $this->requireAuth();
        
        $search = sanitize(getGet('search', ''));
        $limit = (int) getGet('limit', 20);
        
        $customerModel = new Customer();
        
        if (!empty($search)) {
            $customers = $customerModel->searchCustomers($search, $limit);
        } else {
            $customers = $customerModel->getAllCustomers($limit, 0);
        }
        
        // Format for autocomplete
        $formatted = [];
        foreach ($customers as $customer) {
            $formatted[] = [
                'id' => $customer['id'],
                'name' => ($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? ''),
                'email' => $customer['email'] ?? '',
                'phone' => $customer['billing']['phone'] ?? '',
                'label' => ($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? '') . 
                          (!empty($customer['email']) ? ' (' . $customer['email'] . ')' : '')
            ];
        }
        
        $this->json([
            'success' => true,
            'customers' => $formatted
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
}
