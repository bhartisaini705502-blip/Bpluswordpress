<style>
/* Modern POS Styling */
.pos-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px 20px;
    margin: -20px -20px 20px -20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.pos-company-info h4 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
}

.pos-company-info small {
    opacity: 0.9;
    font-size: 12px;
}

.pos-header-buttons {
    display: flex;
    gap: 10px;
    align-items: center;
}

.pos-header-buttons .btn {
    padding: 6px 15px;
    border-radius: 6px;
    font-size: 13px;
    border: none;
    background: rgba(255,255,255,0.2);
    color: white;
    transition: all 0.3s;
}

.pos-header-buttons .btn:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-1px);
}

.pos-user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 5px 15px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
}

.pos-search-bar {
    background: white;
    padding: 15px 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 20px;
}

.category-filters {
    display: flex;
    gap: 8px;
    overflow-x: auto;
    padding-bottom: 10px;
    margin-top: 15px;
}

.category-filters::-webkit-scrollbar {
    height: 6px;
}

.category-filters::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 3px;
}

.category-btn {
    padding: 8px 20px;
    border: 1px solid #ddd;
    background: white;
    border-radius: 20px;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 13px;
}

.category-btn:hover, .category-btn.active {
    background: #4A90E2;
    color: white;
    border-color: #4A90E2;
}

.product-item {
    background: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 12px;
    border: 1px solid #e8e8e8;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
}

.product-item:hover {
    border-color: #4A90E2;
    box-shadow: 0 3px 12px rgba(74,144,226,0.15);
    transform: translateY(-2px);
}

.product-item.on-sale::before {
    content: 'SALE';
    position: absolute;
    top: 10px;
    right: 10px;
    background: #FF6B6B;
    color: white;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 10px;
    font-weight: 600;
}

.product-name {
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 5px;
    color: #2c3e50;
}

.product-meta {
    display: flex;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 11px;
    color: #7f8c8d;
}

.product-price {
    font-size: 18px;
    font-weight: 700;
    color: #27ae60;
}

.product-price-old {
    text-decoration: line-through;
    color: #95a5a6;
    font-size: 14px;
    margin-left: 8px;
}

.product-stock-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 5px;
}

.stock-good { background: #27ae60; }
.stock-low { background: #f39c12; }
.stock-out { background: #e74c3c; }

.cart-section {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    height: calc(100vh - 200px);
    display: flex;
    flex-direction: column;
}

.cart-header {
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
    margin-bottom: 15px;
}

.cart-items-container {
    flex: 1;
    overflow-y: auto;
    margin-bottom: 20px;
}

.cart-item {
    background: #f8f9fa;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 10px;
    border: 1px solid #e9ecef;
}

.cart-item-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 8px;
}

.cart-item-name {
    font-weight: 600;
    font-size: 13px;
    color: #2c3e50;
}

.cart-item-remove {
    color: #e74c3c;
    cursor: pointer;
    font-size: 16px;
}

.cart-item-details {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 8px;
}

.cart-quantity-controls {
    display: flex;
    align-items: center;
    gap: 10px;
    background: white;
    padding: 4px 8px;
    border-radius: 20px;
    border: 1px solid #ddd;
}

.cart-quantity-controls button {
    width: 24px;
    height: 24px;
    border: none;
    background: #4A90E2;
    color: white;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.cart-quantity-controls span {
    min-width: 30px;
    text-align: center;
    font-weight: 600;
}

.cart-item-price {
    font-weight: 700;
    color: #27ae60;
    font-size: 14px;
}

.cart-totals {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.cart-totals-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 14px;
}

.cart-totals-row.total {
    border-top: 2px solid #dee2e6;
    padding-top: 12px;
    margin-top: 8px;
    font-size: 20px;
    font-weight: 700;
}

.cart-total-amount {
    color: #4A90E2;
    font-size: 24px;
}

.btn-process-payment {
    background: #4A90E2;
    color: white;
    border: none;
    padding: 15px;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    width: 100%;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-process-payment:hover:not(:disabled) {
    background: #357ABD;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(74,144,226,0.3);
}

.btn-process-payment:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.cart-action-buttons {
    display: flex;
    gap: 10px;
}

.cart-action-buttons button {
    flex: 1;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ddd;
    background: white;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s;
}

.cart-action-buttons button:hover {
    background: #f8f9fa;
    border-color: #4A90E2;
    color: #4A90E2;
}

.product-list-container {
    max-height: calc(100vh - 350px);
    overflow-y: auto;
    padding-right: 10px;
}

.product-list-container::-webkit-scrollbar {
    width: 8px;
}

.product-list-container::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 4px;
}

.coupon-input-group {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

.coupon-input-group input {
    flex: 1;
}
</style>

<!-- POS Header -->
<div class="pos-header">
    <div class="row align-items-center">
        <div class="col-md-4">
            <div class="pos-company-info">
                <h4><?php echo $config['app']['name'] ?? 'B-Plus POS'; ?></h4>
                <small>Point of Sale System</small>
            </div>
        </div>
        <div class="col-md-5">
            <div class="pos-header-buttons">
                <button class="btn" onclick="location.href='/dashboard'">
                    <i class="fas fa-chart-line"></i> Dashboard
                </button>
                <button class="btn" onclick="location.href='/dashboard'">
                    <i class="fas fa-receipt"></i> Orders
                </button>
                <button class="btn" onclick="alert('WooCommerce integration active')">
                    <i class="fab fa-wordpress"></i> WooCommerce
                </button>
            </div>
        </div>
        <div class="col-md-3 text-end">
            <div class="d-flex justify-content-end align-items-center gap-3">
                <div class="pos-user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo Session::get('username', 'User'); ?></span>
                </div>
                <a href="/logout" class="btn btn-sm" style="background: rgba(255,255,255,0.2);">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Search Bar and Filters -->
<div class="pos-search-bar">
    <div class="row align-items-center">
        <div class="col-md-4">
            <input type="text" id="productSearch" class="form-control form-control-lg" placeholder="🔍 Search or scan barcode...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary btn-lg w-100" onclick="searchProducts()">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
        <div class="col-md-3">
            <select id="customerSelect" class="form-select form-select-lg">
                <option value="0">Select Customer</option>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?php echo $customer['id']; ?>">
                            <?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" id="couponCode" class="form-control form-control-lg" placeholder="Coupon code">
        </div>
        <div class="col-md-1">
            <button class="btn btn-success btn-lg w-100" onclick="applyCoupon()">Apply</button>
        </div>
    </div>
    
    <!-- Category Filters -->
    <div class="category-filters">
        <button class="category-btn active" data-category="all">All Products</button>
        <!-- Note: Category filtering can be added when needed by querying WooCommerce categories -->
    </div>
</div>

<!-- Main POS Layout -->
<div class="row">
    <!-- Products Section (Left) -->
    <div class="col-md-8">
        <div class="product-list-container" id="productList">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): 
                    $stock = $product['stock_quantity'] ?? 0;
                    $stockClass = $stock > 10 ? 'stock-good' : ($stock > 0 ? 'stock-low' : 'stock-out');
                    $onSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                ?>
                <div class="product-item <?php echo $onSale ? 'on-sale' : ''; ?>" 
                     data-id="<?php echo $product['id']; ?>"
                     data-name="<?php echo htmlspecialchars($product['name']); ?>"
                     data-price="<?php echo $product['price']; ?>"
                     data-sku="<?php echo htmlspecialchars($product['sku'] ?? 'N/A'); ?>"
                     data-stock="<?php echo $stock; ?>">
                    <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                    <div class="product-meta">
                        <span><strong>SKU:</strong> <?php echo htmlspecialchars($product['sku'] ?? 'N/A'); ?></span>
                        <span>
                            <span class="product-stock-indicator <?php echo $stockClass; ?>"></span>
                            <strong>Stock:</strong> <?php echo $stock; ?>
                        </span>
                    </div>
                    <div class="product-price">
                        <?php echo formatCurrency($product['price']); ?>
                        <?php if ($onSale): ?>
                            <span class="product-price-old"><?php echo formatCurrency($product['regular_price']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted text-center">No products found</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Cart Section (Right) -->
    <div class="col-md-4">
        <div class="cart-section">
            <div class="cart-header">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Cart (<span id="cartCount">0</span> items)</h5>
            </div>
            
            <div class="cart-items-container" id="cartItems">
                <p class="text-muted text-center">Cart is empty</p>
            </div>
            
            <!-- Payment Method & Discount -->
            <div class="mb-3">
                <label class="form-label small">Payment Method</label>
                <select id="paymentMethod" class="form-select">
                    <option value="cash">💵 Cash</option>
                    <option value="card">💳 Card</option>
                    <option value="upi">📱 UPI</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label small">Discount (%)</label>
                <input type="number" id="discount" class="form-control" value="0" min="0" max="100" placeholder="Enter discount %">
            </div>
            
            <!-- Totals -->
            <div class="cart-totals">
                <div class="cart-totals-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">₹0.00</span>
                </div>
                <div class="cart-totals-row">
                    <span>Tax (18%):</span>
                    <span id="tax">₹0.00</span>
                </div>
                <div class="cart-totals-row total">
                    <span>Total:</span>
                    <span class="cart-total-amount" id="total">₹0.00</span>
                </div>
            </div>
            
            <!-- Checkout Buttons -->
            <button id="checkoutBtn" class="btn-process-payment" disabled>
                <i class="fas fa-credit-card"></i> Process Payment
            </button>
            
            <div class="cart-action-buttons">
                <button onclick="holdOrder()">
                    <i class="fas fa-pause"></i> Hold
                </button>
                <button onclick="printReceipt()">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="clearCart()">
                    <i class="fas fa-trash"></i> Clear
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};
const csrfToken = '<?php echo generateCsrfToken(); ?>';

// Cache initial products for search clear functionality (safely escaped)
const initialProducts = <?php echo json_encode($products ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

// Add to cart when clicking product
$(document).on('click', '.product-item', function() {
    const productId = $(this).data('id');
    const productName = $(this).data('name');
    const productPrice = parseFloat($(this).data('price'));
    const productSku = $(this).data('sku');
    const productStock = $(this).data('stock');
    
    if (productStock <= 0) {
        alert('Product is out of stock!');
        return;
    }
    
    if (cart[productId]) {
        if (cart[productId].quantity >= productStock) {
            alert('Cannot add more than available stock!');
            return;
        }
        cart[productId].quantity++;
    } else {
        cart[productId] = {
            id: productId,
            name: productName,
            price: productPrice,
            sku: productSku,
            stock: productStock,
            quantity: 1
        };
    }
    
    updateCart();
    
    // Visual feedback
    $(this).css('transform', 'scale(0.95)');
    setTimeout(() => $(this).css('transform', ''), 200);
});

// Update cart display
function updateCart() {
    let cartHtml = '';
    let subtotal = 0;
    let itemCount = 0;
    
    if (Object.keys(cart).length === 0) {
        cartHtml = '<p class="text-muted text-center">Cart is empty</p>';
        $('#checkoutBtn').prop('disabled', true);
    } else {
        for (let id in cart) {
            const item = cart[id];
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            itemCount += item.quantity;
            
            // Escape HTML to prevent XSS
            const safeName = escapeHtml(item.name);
            const safeSku = escapeHtml(item.sku);
            
            cartHtml += `
                <div class="cart-item">
                    <div class="cart-item-header">
                        <div class="cart-item-name">${safeName}</div>
                        <i class="fas fa-times cart-item-remove" onclick="removeFromCart(${parseInt(id)})"></i>
                    </div>
                    <div class="text-muted small mb-2">SKU: ${safeSku} | Stock: ${parseInt(item.stock)}</div>
                    <div class="cart-item-details">
                        <div class="cart-quantity-controls">
                            <button onclick="decreaseQuantity(${parseInt(id)})">−</button>
                            <span>${parseInt(item.quantity)}</span>
                            <button onclick="increaseQuantity(${parseInt(id)})">+</button>
                        </div>
                        <div class="cart-item-price">₹${formatPrice(itemTotal)}</div>
                    </div>
                    <div class="text-muted small mt-1">${parseInt(item.quantity)} × ₹${formatPrice(item.price)}</div>
                </div>
            `;
        }
        $('#checkoutBtn').prop('disabled', false);
    }
    
    $('#cartItems').html(cartHtml);
    $('#cartCount').text(itemCount);
    
    // Calculate totals
    const discount = parseFloat($('#discount').val()) || 0;
    const discountAmount = subtotal * (discount / 100);
    const taxableAmount = subtotal - discountAmount;
    const tax = taxableAmount * 0.18;
    const total = taxableAmount + tax;
    
    $('#subtotal').text('₹' + formatPrice(subtotal));
    $('#tax').text('₹' + formatPrice(tax));
    $('#total').text('₹' + formatPrice(total));
}

function increaseQuantity(productId) {
    const item = cart[productId];
    if (item.quantity >= item.stock) {
        alert('Cannot exceed available stock!');
        return;
    }
    cart[productId].quantity++;
    updateCart();
}

function decreaseQuantity(productId) {
    if (cart[productId].quantity > 1) {
        cart[productId].quantity--;
    } else {
        removeFromCart(productId);
    }
    updateCart();
}

function removeFromCart(productId) {
    delete cart[productId];
    updateCart();
}

function clearCart() {
    if (confirm('Clear all items from cart?')) {
        cart = {};
        updateCart();
    }
}

function holdOrder() {
    if (Object.keys(cart).length === 0) {
        alert('Cart is empty!');
        return;
    }
    // Save cart to localStorage
    localStorage.setItem('heldOrder', JSON.stringify(cart));
    alert('Order held successfully!');
    cart = {};
    updateCart();
}

function printReceipt() {
    alert('Print functionality - opens receipt in new window');
}

// Checkout
$('#checkoutBtn').click(function() {
    if (Object.keys(cart).length === 0) {
        alert('Cart is empty!');
        return;
    }
    
    const customerId = $('#customerSelect').val();
    const paymentMethod = $('#paymentMethod').val();
    const discount = $('#discount').val();
    
    $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    
    $.ajax({
        url: '/pos/checkout',
        method: 'POST',
        data: {
            csrf_token: csrfToken,
            customer_id: customerId,
            payment_method: paymentMethod,
            discount: discount,
            cart_data: JSON.stringify(cart)
        },
        success: function(response) {
            $('#checkoutBtn').prop('disabled', false).html('<i class="fas fa-credit-card"></i> Process Payment');
            
            if (response.success) {
                alert('✅ Order created successfully!\n\nOrder ID: #' + response.order_id + '\n\nOpening receipt...');
                cart = {};
                updateCart();
                if (response.receipt_url) {
                    window.open(response.receipt_url, '_blank');
                }
            } else {
                alert('❌ Error: ' + (response.message || 'Failed to create order'));
            }
        },
        error: function(xhr) {
            $('#checkoutBtn').prop('disabled', false).html('<i class="fas fa-credit-card"></i> Process Payment');
            alert('❌ Failed to process payment. Please try again.');
            console.error('Checkout error:', xhr);
        }
    });
});

// Product search
let searchTimeout;
$('#productSearch').on('keyup', function() {
    clearTimeout(searchTimeout);
    const query = $(this).val();
    
    searchTimeout = setTimeout(function() {
        searchProducts();
    }, 500);
});

function searchProducts() {
    const query = $('#productSearch').val();
    
    if (query.length < 2) {
        // Restore initially loaded products (preserves cart!)
        displayProducts(initialProducts);
        return;
    }
    
    // Search for products via API
    $.ajax({
        url: '/api/products?search=' + encodeURIComponent(query),
        method: 'GET',
        success: function(response) {
            if (response.success && response.products) {
                displayProducts(response.products);
            } else {
                // Fallback to initial products if search fails
                displayProducts(initialProducts);
            }
        },
        error: function() {
            // Fallback to initial products on error
            displayProducts(initialProducts);
        }
    });
}

// HTML escape function to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function displayProducts(products) {
    let html = '';
    products.forEach(function(product) {
        const stock = product.stock_quantity || 0;
        const stockClass = stock > 10 ? 'stock-good' : (stock > 0 ? 'stock-low' : 'stock-out');
        const onSale = product.sale_price && product.sale_price < product.price;
        
        // Escape all text fields to prevent XSS
        const safeName = escapeHtml(product.name || '');
        const safeSku = escapeHtml(product.sku || 'N/A');
        
        html += `
            <div class="product-item ${onSale ? 'on-sale' : ''}" 
                 data-id="${parseInt(product.id)}"
                 data-name="${safeName}"
                 data-price="${parseFloat(product.price)}"
                 data-sku="${safeSku}"
                 data-stock="${parseInt(stock)}">
                <div class="product-name">${safeName}</div>
                <div class="product-meta">
                    <span><strong>SKU:</strong> ${safeSku}</span>
                    <span>
                        <span class="product-stock-indicator ${stockClass}"></span>
                        <strong>Stock:</strong> ${parseInt(stock)}
                    </span>
                </div>
                <div class="product-price">
                    ₹${formatPrice(product.price)}
                    ${onSale ? `<span class="product-price-old">₹${formatPrice(product.regular_price)}</span>` : ''}
                </div>
            </div>
        `;
    });
    $('#productList').html(html);
}

function formatPrice(amount) {
    return parseFloat(amount).toFixed(2);
}

function applyCoupon() {
    const code = $('#couponCode').val();
    if (!code) {
        alert('Please enter a coupon code');
        return;
    }
    alert('Coupon functionality - will validate code: ' + code);
}

// Category filter (placeholder for future implementation)
$('.category-btn').click(function() {
    $('.category-btn').removeClass('active');
    $(this).addClass('active');
    const category = $(this).data('category');
    
    if (category === 'all') {
        // Restore all initially loaded products
        displayProducts(initialProducts);
        $('#productSearch').val(''); // Clear search box
    }
    // Future: Add category filtering when categories are properly queried
});

// Update totals when discount changes
$('#discount').on('input', updateCart);

// Load held order if exists
$(document).ready(function() {
    const heldOrder = localStorage.getItem('heldOrder');
    if (heldOrder) {
        if (confirm('Restore previously held order?')) {
            cart = JSON.parse(heldOrder);
            localStorage.removeItem('heldOrder');
            updateCart();
        }
    }
});
</script>
