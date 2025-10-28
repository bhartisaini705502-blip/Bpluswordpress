<?php
/**
 * POS Controller
 * Handles main POS interface and operations
 */

require_once ROOT_PATH . '/app/controllers/BaseController.php';
require_once ROOT_PATH . '/app/models/Product.php';
require_once ROOT_PATH . '/app/models/Customer.php';
require_once ROOT_PATH . '/app/helpers/WooCommerceAPI.php';

class POSController extends BaseController {
    
    /**
     * Show POS interface
     */
    public function index() {
        $this->requireAuth();
        $this->requirePermission('create_orders');
        
        $productModel = new Product();
        $products = $productModel->getAllProducts(20, 0);
        
        // Get cart from session
        $cart = Session::get('cart', []);
        
        $this->view('pos/index', [
            'title' => 'POS - ' . $this->config['app']['name'],
            'products' => $products,
            'cart' => $cart,
            'user' => getCurrentUser()
        ]);
    }
    
    /**
     * Add product to cart
     */
    public function addToCart() {
        $this->requireAuth();
        
        if (!isPost()) {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        // Validate CSRF token
        $this->validateCsrf();
        
        $productId = (int) getPost('product_id');
        $quantity = (int) getPost('quantity', 1);
        
        if ($productId <= 0 || $quantity <= 0) {
            $this->json(['success' => false, 'message' => 'Invalid product or quantity'], 400);
        }
        
        $productModel = new Product();
        $product = $productModel->getProduct($productId);
        
        if (!$product) {
            $this->json(['success' => false, 'message' => 'Product not found'], 404);
        }
        
        // Get current cart
        $cart = Session::get('cart', []);
        
        // Add or update product in cart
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
            'message' => 'Product added to cart',
            'cart' => $cart,
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }
    
    /**
     * Remove product from cart
     */
    public function removeFromCart() {
        $this->requireAuth();
        
        if (!isPost()) {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        // Validate CSRF token
        $this->validateCsrf();
        
        $productId = (int) getPost('product_id');
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::set('cart', $cart);
        }
        
        $this->json([
            'success' => true,
            'message' => 'Product removed from cart',
            'cart' => $cart,
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }
    
    /**
     * Update cart item quantity
     */
    public function updateCart() {
        $this->requireAuth();
        
        if (!isPost()) {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        // Validate CSRF token
        $this->validateCsrf();
        
        $productId = (int) getPost('product_id');
        $quantity = (int) getPost('quantity');
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            Session::set('cart', $cart);
        }
        
        $this->json([
            'success' => true,
            'message' => 'Cart updated',
            'cart' => $cart,
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }
    
    /**
     * Checkout and create order
     */
    public function checkout() {
        $this->requireAuth();
        
        if (!isPost()) {
            $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }
        
        // Validate CSRF token
        $this->validateCsrf();
        
        // Get cart from POST data (sent by JavaScript)
        $cartData = getPost('cart_data');
        if (!empty($cartData)) {
            $cart = json_decode($cartData, true);
        } else {
            // Fallback to session cart for backward compatibility
            $cart = Session::get('cart', []);
        }
        
        if (empty($cart)) {
            $this->json(['success' => false, 'message' => 'Cart is empty'], 400);
        }
        
        // Validate input data
        $customerId = (int) getPost('customer_id', 0);
        $paymentMethodUI = sanitize(getPost('payment_method', 'cash'));
        $discountPercent = floatval(getPost('discount', 0));
        
        // Validate and map payment method to WooCommerce gateway ID
        if (!in_array($paymentMethodUI, ['cash', 'card', 'upi'])) {
            $this->json(['success' => false, 'message' => 'Invalid payment method'], 400);
        }
        
        // Map POS payment method to WooCommerce gateway ID
        $paymentGateways = $this->config['pos']['payment_gateways'] ?? [
            'cash' => 'cod',
            'card' => 'bacs',
            'upi' => 'cod'
        ];
        $paymentMethod = $paymentGateways[$paymentMethodUI] ?? 'cod';
        
        // Validate discount
        if ($discountPercent < 0 || $discountPercent > 100) {
            $this->json(['success' => false, 'message' => 'Invalid discount percentage'], 400);
        }
        
        // Validate cart items and rebuild pricing from database
        $productModel = new Product();
        $subtotal = 0;
        $lineItems = [];
        
        foreach ($cart as $item) {
            // Validate cart item structure
            if (!isset($item['id']) || !isset($item['quantity'])) {
                $this->json(['success' => false, 'message' => 'Invalid cart item data'], 400);
            }
            
            $productId = (int) $item['id'];
            $quantity = (int) $item['quantity'];
            
            if ($quantity <= 0) {
                $this->json(['success' => false, 'message' => 'Invalid quantity'], 400);
            }
            
            // Fetch authoritative price from database
            $product = $productModel->getProduct($productId);
            if (!$product) {
                $this->json(['success' => false, 'message' => "Product {$productId} not found"], 404);
            }
            
            // Use database price, not client-submitted price
            $price = floatval($product['price']);
            if ($price < 0) {
                $this->json(['success' => false, 'message' => 'Invalid product price'], 400);
            }
            
            $itemTotal = $price * $quantity;
            $subtotal += $itemTotal;
            
            $lineItems[] = [
                'product_id' => $productId,
                'quantity' => $quantity
            ];
        }
        
        $discount = ($discountPercent > 0) ? calculateDiscount($subtotal, $discountPercent) : 0;
        $taxableAmount = $subtotal - $discount;
        $tax = calculateTax($taxableAmount, $this->config['pos']['default_tax_rate']);
        $total = $taxableAmount + $tax;
        
        // Create order via WooCommerce API
        $wcApi = new WooCommerceAPI();
        
        $orderData = [
            'payment_method' => $paymentMethod, // WooCommerce gateway ID
            'payment_method_title' => ucfirst($paymentMethodUI) . ' Payment', // Friendly title
            'set_paid' => true,
            'customer_id' => $customerId,
            'line_items' => $lineItems,
            'meta_data' => [
                [
                    'key' => '_pos_order',
                    'value' => 'yes'
                ],
                [
                    'key' => '_pos_payment_method',
                    'value' => $paymentMethodUI
                ],
                [
                    'key' => '_cashier_id',
                    'value' => Session::get('user_id')
                ],
                [
                    'key' => '_cashier_name',
                    'value' => Session::get('username')
                ],
                [
                    'key' => '_pos_discount_percent',
                    'value' => $discountPercent
                ]
            ]
        ];
        
        // Add discount as a fee line (negative amount)  
        if ($discount > 0) {
            $orderData['fee_lines'] = [
                [
                    'name' => "POS Discount ({$discountPercent}%)",
                    'total' => strval(-$discount),  // WooCommerce expects string
                    'tax_class' => '',
                    'tax_status' => 'none',
                    'total_tax' => '0'
                ]
            ];
        }
        
        $order = $wcApi->createOrder($orderData);
        
        if (!$order || !isset($order['id'])) {
            // Preserve cart on failure
            logMessage("Failed to create order via WooCommerce API. Cart preserved.", 'error');
            $this->json([
                'success' => false, 
                'message' => 'Failed to create order. Please check your WooCommerce API connection and try again.',
                'error_details' => 'Could not communicate with WooCommerce. Please verify your API credentials.'
            ], 500);
        }
        
        // Clear cart only after successful order creation
        Session::remove('cart');
        
        // Log transaction
        logMessage("Order #{$order['id']} created by " . Session::get('username') . " - Total: " . formatCurrency($total), 'info');
        
        $this->json([
            'success' => true,
            'message' => 'Order created successfully',
            'order_id' => $order['id'],
            'total' => $total,
            'receipt_url' => '/pos/receipt/' . $order['id']
        ]);
    }
    
    /**
     * Show receipt
     */
    public function receipt($orderId) {
        $this->requireAuth();
        
        $orderModel = new Order();
        $order = $orderModel->getOrder($orderId);
        
        if (!$order) {
            http_response_code(404);
            echo "Order not found";
            exit;
        }
        
        $orderItems = $orderModel->getOrderItems($orderId);
        
        $this->view('pos/receipt', [
            'title' => 'Receipt - Order #' . $orderId,
            'order' => $order,
            'items' => $orderItems,
            'config' => $this->config
        ]);
    }
}
