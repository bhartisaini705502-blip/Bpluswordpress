<div class="row">
    <div class="col-md-12">
        <h2><i class="fas fa-cash-register"></i> Point of Sale</h2>
        <hr>
    </div>
</div>

<div class="row">
    <!-- Products Section -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-search"></i> Search Products</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="productSearch" class="form-control form-control-lg" placeholder="Search by product name, SKU, or scan barcode...">
                </div>
                
                <div id="productList" class="row">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 product-card" style="cursor: pointer;" data-id="<?php echo $product['id']; ?>" data-name="<?php echo htmlspecialchars($product['name']); ?>" data-price="<?php echo $product['price']; ?>">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h6>
                                    <p class="card-text">
                                        <strong class="text-success"><?php echo formatCurrency($product['price']); ?></strong><br>
                                        <small class="text-muted">Stock: <?php echo $product['stock_quantity'] ?? 'N/A'; ?></small>
                                    </p>
                                    <button class="btn btn-sm btn-primary w-100 add-to-cart-btn">
                                        <i class="fas fa-plus"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No products found. Please configure your database connection.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cart Section -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Cart (<span id="cartCount">0</span>)</h5>
            </div>
            <div class="card-body">
                <div id="cartItems" style="max-height: 400px; overflow-y: auto;">
                    <p class="text-muted text-center">Cart is empty</p>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <label>Customer (Optional)</label>
                    <input type="text" id="customerSearch" class="form-control" placeholder="Search customer...">
                    <input type="hidden" id="selectedCustomerId" value="0">
                </div>
                
                <div class="mb-3">
                    <label>Payment Method</label>
                    <select id="paymentMethod" class="form-select">
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="upi">UPI</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label>Discount (%)</label>
                    <input type="number" id="discount" class="form-control" value="0" min="0" max="100">
                </div>
                
                <div class="bg-light p-3 rounded mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <strong><span id="subtotal"><?php echo formatCurrency(0); ?></span></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (18%):</span>
                        <strong><span id="tax"><?php echo formatCurrency(0); ?></span></strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total:</h5>
                        <h5 class="text-success"><span id="total"><?php echo formatCurrency(0); ?></span></h5>
                    </div>
                </div>
                
                <button id="checkoutBtn" class="btn btn-success w-100 btn-lg" disabled>
                    <i class="fas fa-check"></i> Complete Sale
                </button>
                <button id="clearCartBtn" class="btn btn-danger w-100 mt-2">
                    <i class="fas fa-trash"></i> Clear Cart
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};
const csrfToken = '<?php echo generateCsrfToken(); ?>';

// Add to cart
$(document).on('click', '.add-to-cart-btn', function(e) {
    e.stopPropagation();
    const card = $(this).closest('.product-card');
    const productId = card.data('id');
    const productName = card.data('name');
    const productPrice = parseFloat(card.data('price'));
    
    if (cart[productId]) {
        cart[productId].quantity++;
    } else {
        cart[productId] = {
            id: productId,
            name: productName,
            price: productPrice,
            quantity: 1
        };
    }
    
    updateCart();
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
            
            cartHtml += `
                <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                    <div class="flex-grow-1">
                        <strong>${item.name}</strong><br>
                        <small>${item.quantity} x ${formatCurrency(item.price)}</small>
                    </div>
                    <div class="text-end">
                        <strong>${formatCurrency(itemTotal)}</strong><br>
                        <button class="btn btn-sm btn-danger remove-item" data-id="${id}">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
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
    
    $('#subtotal').text(formatCurrency(subtotal));
    $('#tax').text(formatCurrency(tax));
    $('#total').text(formatCurrency(total));
}

// Remove from cart
$(document).on('click', '.remove-item', function() {
    const productId = $(this).data('id');
    delete cart[productId];
    updateCart();
});

// Clear cart
$('#clearCartBtn').click(function() {
    if (confirm('Clear all items from cart?')) {
        cart = {};
        updateCart();
    }
});

// Checkout
$('#checkoutBtn').click(function() {
    const customerId = $('#selectedCustomerId').val();
    const paymentMethod = $('#paymentMethod').val();
    const discount = $('#discount').val();
    
    // Disable button to prevent double-submit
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
            $('#checkoutBtn').prop('disabled', false).html('<i class="fas fa-check"></i> Complete Sale');
            
            if (response.success) {
                alert('Order created successfully! Order ID: ' + response.order_id);
                cart = {};
                updateCart();
                window.open(response.receipt_url, '_blank');
            } else {
                alert('Error: ' + (response.message || 'Failed to create order'));
                if (response.error_details) {
                    console.error('Checkout error details:', response.error_details);
                }
            }
        },
        error: function(xhr) {
            $('#checkoutBtn').prop('disabled', false).html('<i class="fas fa-check"></i> Complete Sale');
            
            let errorMessage = 'Failed to create order. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            alert(errorMessage);
            console.error('Checkout error:', xhr.responseText);
        }
    });
});

// Product search
$('#productSearch').on('keyup', function() {
    const query = $(this).val();
    
    if (query.length < 2) return;
    
    $.ajax({
        url: '/api/products?search=' + encodeURIComponent(query),
        method: 'GET',
        success: function(response) {
            if (response.success) {
                displayProducts(response.products);
            }
        }
    });
});

function displayProducts(products) {
    let html = '';
    products.forEach(function(product) {
        html += `
            <div class="col-md-4 mb-3">
                <div class="card h-100 product-card" style="cursor: pointer;" data-id="${product.id}" data-name="${product.name}" data-price="${product.price}">
                    <div class="card-body">
                        <h6 class="card-title">${product.name}</h6>
                        <p class="card-text">
                            <strong class="text-success">${formatCurrency(product.price)}</strong><br>
                            <small class="text-muted">Stock: ${product.stock_quantity || 'N/A'}</small>
                        </p>
                        <button class="btn btn-sm btn-primary w-100 add-to-cart-btn">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    $('#productList').html(html);
}

function formatCurrency(amount) {
    return '₹' + parseFloat(amount).toFixed(2);
}

// Update totals when discount changes
$('#discount').on('input', updateCart);
</script>
