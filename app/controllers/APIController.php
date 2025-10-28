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
     * Get products (AJAX)
     */
    public function products() {
        $this->requireAuth();
        
        $search = sanitize(getGet('search', ''));
        
        $productModel = new Product();
        
        if (!empty($search)) {
            $products = $productModel->searchProducts($search, 20);
        } else {
            $products = $productModel->getAllProducts(20, 0);
        }
        
        $this->json([
            'success' => true,
            'products' => $products
        ]);
    }
    
    /**
     * Get customers (AJAX)
     */
    public function customers() {
        $this->requireAuth();
        
        $search = sanitize(getGet('search', ''));
        
        $customerModel = new Customer();
        
        if (!empty($search)) {
            $customers = $customerModel->searchCustomers($search, 20);
        } else {
            $customers = $customerModel->getAllCustomers(20, 0);
        }
        
        $this->json([
            'success' => true,
            'customers' => $customers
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
