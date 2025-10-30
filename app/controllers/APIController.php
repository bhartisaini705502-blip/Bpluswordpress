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
        
        // Check if search is a barcode/SKU (numeric or specific format)
        if (!empty($search)) {
            // First try exact SKU match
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
            
            // Otherwise search by name/SKU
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
}
