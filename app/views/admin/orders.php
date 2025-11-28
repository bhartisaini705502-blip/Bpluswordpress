<?php include __DIR__ . '/_header.php'; ?>

<div class="admin-content">
    <div class="admin-header">
        <h1><i class="fas fa-receipt"></i> Order Management</h1>
        <p>View and manage all POS orders</p>
    </div>

    <!-- Filter Panel -->
    <div class="content-card mb-3" id="filterPanel" style="display: none;">
        <div class="content-card-header">
            <h3 class="content-card-title"><i class="fas fa-filter"></i> Filter Orders</h3>
        </div>
        <div class="content-card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control form-control-sm" id="filterDateFrom">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control form-control-sm" id="filterDateTo">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select form-select-sm" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="completed">Completed</option>
                        <option value="pending">Pending</option>
                        <option value="held">Held</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Payment Method</label>
                    <select class="form-select form-select-sm" id="filterPayment">
                        <option value="">All Methods</option>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="upi">UPI</option>
                        <option value="wallet">Wallet</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary btn-sm w-100" onclick="applyFilters()">
                        <i class="fas fa-check"></i> Apply
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title"><i class="fas fa-list"></i> All Orders (<span id="orderCount"><?php echo count($orders); ?></span>)</h3>
            <div>
                <button class="btn btn-outline-primary btn-sm" onclick="toggleFilterPanel()">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button class="btn btn-outline-success btn-sm" onclick="exportToCSV()">
                    <i class="fas fa-file-excel"></i> Export CSV
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.location.reload()">
                    <i class="fas fa-redo"></i> Refresh
                </button>
            </div>
        </div>

        <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Cashier</th>
                        <th>Items</th>
                        <th>Subtotal</th>
                        <th>Discount</th>
                        <th>Tax</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <?php 
                    $orderDate = new DateTime($order['created_at']);
                    $isoDate = $orderDate->format('c'); // ISO 8601 format
                    ?>
                    <tr data-order-date="<?php echo $isoDate; ?>" data-payment-method="<?php echo strtolower($order['payment_method'] ?? ''); ?>" data-status="<?php echo strtolower($order['order_status']); ?>">
                        <td><strong>#<?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                        <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Walk-in'); ?></td>
                        <td><?php echo htmlspecialchars($order['cashier_name'] ?? 'N/A'); ?></td>
                        <td><?php echo number_format($order['subtotal'], 2); ?></td>
                        <td>₹<?php echo number_format($order['subtotal'], 2); ?></td>
                        <td>₹<?php echo number_format($order['discount_amount'], 2); ?></td>
                        <td>₹<?php echo number_format($order['tax_amount'], 2); ?></td>
                        <td><strong>₹<?php echo number_format($order['total'], 2); ?></strong></td>
                        <td><?php echo strtoupper($order['payment_method'] ?? 'N/A'); ?></td>
                        <td>
                            <?php 
                            $statusClass = $order['order_status'] === 'completed' ? 'success' : 
                                         ($order['order_status'] === 'pending' ? 'warning' : 
                                         ($order['order_status'] === 'held' ? 'info' : 'danger'));
                            ?>
                            <span class="badge badge-<?php echo $statusClass; ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewOrder(<?php echo $order['id']; ?>)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" onclick="printOrder(<?php echo $order['id']; ?>)" title="Print Receipt">
                                <i class="fas fa-print"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center text-muted py-5">
            <i class="fas fa-receipt fa-3x mb-3" style="opacity: 0.3;"></i>
            <p>No orders found</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                <h5 class="modal-title">Order Details - <span id="orderNum">#</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body" id="orderDetailsBody">
                <div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printOrderFromModal()"><i class="fas fa-print"></i> Print</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentOrderId = null;

function viewOrder(orderId) {
    currentOrderId = orderId;
    const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
    
    $.ajax({
        url: '/api/order/' + orderId,
        method: 'GET',
        success: function(response) {
            if (response.success && response.data) {
                const order = response.data.order;
                const items = response.data.items || [];
                
                $('#orderNum').text('#' + order.order_number);
                
                let html = `
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order ID:</strong> #${order.order_number}</p>
                                <p><strong>Customer:</strong> ${order.customer_name || 'Walk-in'}</p>
                                <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Cashier:</strong> ${order.cashier_name || 'N/A'}</p>
                                <p><strong>Payment:</strong> ${order.payment_method || 'N/A'}</p>
                                <p><strong>Status:</strong> <span class="badge bg-${order.order_status === 'completed' ? 'success' : (order.order_status === 'pending' ? 'warning' : 'danger')}">${order.order_status}</span></p>
                            </div>
                        </div>
                    </div>
                    
                    <h6 class="mb-3">Items Ordered:</h6>
                    <div class="table-responsive" style="margin-bottom: 20px;">
                        <table class="table table-sm">
                            <thead style="background: #f0f0f0;">
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>`;
                
                items.forEach(item => {
                    html += `
                        <tr>
                            <td>${item.product_name || 'N/A'}</td>
                            <td>${item.quantity}</td>
                            <td>₹${parseFloat(item.price).toFixed(2)}</td>
                            <td>₹${(item.quantity * item.price).toFixed(2)}</td>
                        </tr>`;
                });
                
                html += `
                            </tbody>
                        </table>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                        <div class="row text-end">
                            <div class="col-md-8"><strong>Subtotal:</strong></div>
                            <div class="col-md-4">₹${parseFloat(order.subtotal).toFixed(2)}</div>
                        </div>
                        <div class="row text-end">
                            <div class="col-md-8"><strong>Discount:</strong></div>
                            <div class="col-md-4" style="color: #27ae60;">-₹${parseFloat(order.discount_amount).toFixed(2)}</div>
                        </div>
                        <div class="row text-end">
                            <div class="col-md-8"><strong>Tax:</strong></div>
                            <div class="col-md-4">₹${parseFloat(order.tax_amount).toFixed(2)}</div>
                        </div>
                        <div class="row text-end mt-2" style="border-top: 2px solid #ddd; padding-top: 10px;">
                            <div class="col-md-8"><h5><strong>Total:</strong></h5></div>
                            <div class="col-md-4"><h5>₹${parseFloat(order.total).toFixed(2)}</h5></div>
                        </div>
                    </div>
                `;
                
                $('#orderDetailsBody').html(html);
                modal.show();
            }
        },
        error: function() {
            $('#orderDetailsBody').html('<div class="alert alert-danger">Error loading order details</div>');
        }
    });
}

function printOrder(orderId) {
    currentOrderId = orderId;
    $.ajax({
        url: '/api/order/' + orderId,
        method: 'GET',
        success: function(response) {
            if (response.success && response.data) {
                printOrderReceipt(response.data);
            }
        },
        error: function() {
            alert('Error loading order for printing');
        }
    });
}

function printOrderFromModal() {
    if (currentOrderId) {
        printOrder(currentOrderId);
    }
}

function printOrderReceipt(data) {
    const order = data.order;
    const items = data.items || [];
    
    let html = `
        <html>
        <head>
            <title>Order Receipt #${order.order_number}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .receipt { max-width: 400px; margin: 0 auto; border: 1px solid #ccc; padding: 20px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
                .items { margin: 20px 0; }
                .item { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
                .total { font-weight: bold; font-size: 18px; border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 10px 0; margin: 20px 0; text-align: right; }
                .footer { text-align: center; font-size: 12px; color: #666; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class="receipt">
                <div class="header">
                    <h2>B-Plus POS</h2>
                    <p>Order Receipt</p>
                </div>
                <p><strong>Order #:</strong> ${order.order_number}</p>
                <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                <p><strong>Customer:</strong> ${order.customer_name || 'Walk-in'}</p>
                <p><strong>Cashier:</strong> ${order.cashier_name || 'N/A'}</p>
                
                <div class="items">
                    <h4>Items:</h4>`;
    
    items.forEach(item => {
        html += `
                    <div class="item">
                        <span>${item.product_name || 'Product'} x${item.quantity}</span>
                        <span>₹${(item.quantity * item.price).toFixed(2)}</span>
                    </div>`;
    });
    
    html += `
                </div>
                
                <div class="total">
                    <div>Subtotal: ₹${parseFloat(order.subtotal).toFixed(2)}</div>
                    <div>Discount: -₹${parseFloat(order.discount_amount).toFixed(2)}</div>
                    <div>Tax: ₹${parseFloat(order.tax_amount).toFixed(2)}</div>
                    <div style="font-size: 20px; margin-top: 10px;">Total: ₹${parseFloat(order.total).toFixed(2)}</div>
                </div>
                
                <p style="text-align: center;"><strong>Payment Method:</strong> ${order.payment_method || 'N/A'}</p>
                
                <div class="footer">
                    <p>Thank you for your purchase!</p>
                    <p>Printed on ${new Date().toLocaleString()}</p>
                </div>
            </div>
            <script>
                window.print();
                setTimeout(() => window.close(), 1000);
            </script>
        </body>
        </html>`;
    
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write(html);
    printWindow.document.close();
}

function toggleFilterPanel() {
    const panel = document.getElementById('filterPanel');
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
}

function applyFilters() {
    const dateFrom = document.getElementById('filterDateFrom').value;
    const dateTo = document.getElementById('filterDateTo').value;
    const status = document.getElementById('filterStatus').value;
    const payment = document.getElementById('filterPayment').value;
    
    const rows = document.querySelectorAll('.admin-table tbody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        let show = true;
        
        // Date filter using ISO-8601 data attribute for cross-browser compatibility
        if (dateFrom || dateTo) {
            const isoDate = row.getAttribute('data-order-date');
            if (isoDate) {
                const orderDate = new Date(isoDate);
                if (dateFrom) {
                    const fromDate = new Date(dateFrom);
                    fromDate.setHours(0, 0, 0, 0);
                    if (orderDate < fromDate) show = false;
                }
                if (dateTo) {
                    const toDate = new Date(dateTo);
                    toDate.setHours(23, 59, 59, 999);
                    if (orderDate > toDate) show = false;
                }
            }
        }
        
        // Status filter using data attribute
        if (status) {
            const rowStatus = row.getAttribute('data-status');
            if (rowStatus !== status) {
                show = false;
            }
        }
        
        // Payment method filter using data attribute
        if (payment) {
            const rowPayment = row.getAttribute('data-payment-method');
            if (rowPayment !== payment) {
                show = false;
            }
        }
        
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    
    document.getElementById('orderCount').textContent = visibleCount;
}

function exportToCSV() {
    const rows = document.querySelectorAll('.admin-table tbody tr');
    if (rows.length === 0) {
        alert('No orders to export');
        return;
    }
    
    // CSV header
    let csv = 'Order Number,Customer,Cashier,Items,Subtotal,Discount,Tax,Total,Payment Method,Status,Date\n';
    
    // Add visible rows
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            const cells = row.querySelectorAll('td');
            const rowData = [
                cells[0].textContent.trim(), // Order #
                cells[1].textContent.trim(), // Customer
                cells[2].textContent.trim(), // Cashier
                cells[3].textContent.trim(), // Items
                cells[4].textContent.replace('₹', '').trim(), // Subtotal
                cells[5].textContent.replace('₹', '').trim(), // Discount
                cells[6].textContent.replace('₹', '').trim(), // Tax
                cells[7].textContent.replace('₹', '').trim(), // Total
                cells[8].textContent.trim(), // Payment
                cells[9].textContent.trim(), // Status
                cells[10].textContent.trim()  // Date
            ];
            csv += rowData.map(cell => `"${cell}"`).join(',') + '\n';
        }
    });
    
    // Create download link
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    const today = new Date().toISOString().split('T')[0];
    link.setAttribute('href', url);
    link.setAttribute('download', `orders_export_${today}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    alert('✅ Orders exported successfully!');
}
</script>

<?php include __DIR__ . '/_footer.php'; ?>
