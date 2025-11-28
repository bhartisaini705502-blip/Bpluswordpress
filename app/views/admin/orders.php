<?php include __DIR__ . '/_header.php'; ?>

<style>
    html, body {
        width: 100%;
        height: auto;
        margin: 0;
        padding: 0;
        background: #f5f7fa;
    }
    
    .page-wrapper {
        width: 100%;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .page-header {
        background: white;
        padding: 25px 30px;
        border-bottom: 1px solid #e0e0e0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0;
        width: 100%;
        box-sizing: border-box;
    }

    .page-header h1 {
        font-size: 28px;
        color: #2c3e50;
        margin: 0;
        font-weight: 700;
    }

    .page-header-right {
        display: flex;
        gap: 12px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-secondary {
        background: #f0f0f0;
        color: #2c3e50;
        border: 1px solid #ddd;
    }

    .btn-secondary:hover {
        background: #e8e8e8;
    }

    .page-content {
        padding: 30px;
        width: 100%;
        box-sizing: border-box;
        margin: 0;
        flex: 1;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #667eea;
    }

    .stat-label {
        font-size: 12px;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #667eea;
    }

    .orders-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .table-responsive {
        overflow-x: auto;
        width: 100%;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .orders-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #e0e0e0;
    }

    .orders-table th {
        padding: 16px 20px;
        text-align: left;
        font-weight: 700;
        font-size: 12px;
        color: #2c3e50;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .orders-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
    }

    .orders-table tbody tr:hover {
        background: #f8f9fa;
    }

    .orders-table td {
        padding: 16px 20px;
        color: #2c3e50;
        font-size: 14px;
    }

    .order-id {
        font-weight: 700;
        color: #667eea;
    }

    .badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-completed {
        background: #d4edda;
        color: #155724;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
    }

    .badge-held {
        background: #d1ecf1;
        color: #0c5460;
    }

    .badge-cancelled {
        background: #f8d7da;
        color: #721c24;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: all 0.2s;
    }

    .btn-icon-view {
        background: #e3f2fd;
        color: #1976d2;
    }

    .btn-icon-view:hover {
        background: #1976d2;
        color: white;
    }

    .btn-icon-print {
        background: #f3e5f5;
        color: #7b1fa2;
    }

    .btn-icon-print:hover {
        background: #7b1fa2;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 15px;
        display: block;
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border: none;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .modal-body {
        padding: 25px;
    }

    .detail-section {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 6px;
        margin-bottom: 16px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
    }

    .detail-label {
        font-weight: 600;
        color: #2c3e50;
    }

    .detail-value {
        color: #555;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin: 16px 0;
    }

    .items-table thead {
        background: #f0f0f0;
    }

    .items-table th,
    .items-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e0e0e0;
    }

    .items-table th {
        font-weight: 700;
        font-size: 12px;
        color: #2c3e50;
    }

    .summary-box {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 6px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
    }
</style>

<div class="page-wrapper">
    <!-- Header -->
    <div class="page-header">
        <h1><i class="fas fa-receipt" style="margin-right: 12px;"></i>Order Management</h1>
        <div class="page-header-right">
            <button class="btn btn-secondary" onclick="location.reload()">
                <i class="fas fa-redo"></i> Refresh
            </button>
            <button class="btn btn-primary" onclick="exportOrders()">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="page-content">
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Orders</div>
                <div class="stat-value" id="statTotalOrders"><?php echo count($orders ?? []); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Today's Orders</div>
                <div class="stat-value" id="statTodayOrders">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value" id="statRevenue">₹0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Completed</div>
                <div class="stat-value" id="statCompleted">0</div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="orders-card">
            <div class="table-responsive">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Cashier</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <?php if (!empty($orders)): ?>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><span class="order-id">#<?php echo htmlspecialchars($order['order_number'] ?? ''); ?></span></td>
                                <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Walk-in'); ?></td>
                                <td><?php echo htmlspecialchars($order['cashier_name'] ?? 'N/A'); ?></td>
                                <td><strong>₹<?php echo number_format($order['total'] ?? 0, 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></td>
                                <td>
                                    <?php 
                                    $status = $order['order_status'] ?? 'pending';
                                    $statusClass = 'badge-' . $status;
                                    ?>
                                    <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($status); ?></span>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'] ?? 'now')); ?></td>
                                <td style="text-align: center;">
                                    <div class="action-buttons">
                                        <button class="btn-icon btn-icon-view" onclick="viewOrder(<?php echo $order['id']; ?>)" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-icon btn-icon-print" onclick="printOrder(<?php echo $order['id']; ?>)" title="Print Receipt">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>No orders found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details #<span id="modalOrderNum"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printCurrentOrder()">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script type="text/javascript">
let currentOrderId = null;
let allOrders = <?php echo json_encode($orders ?? []); ?>;

$(document).ready(function() {
    updateStatistics();
});

function updateStatistics() {
    const today = new Date().toDateString();
    let todayCount = 0;
    let totalRevenue = 0;
    let completedCount = 0;

    allOrders.forEach(order => {
        totalRevenue += parseFloat(order.total || 0);
        if (new Date(order.created_at).toDateString() === today) {
            todayCount++;
        }
        if (order.order_status === 'completed') {
            completedCount++;
        }
    });

    $('#statTodayOrders').text(todayCount);
    $('#statRevenue').text('₹' + totalRevenue.toFixed(2));
    $('#statCompleted').text(completedCount);
}

function viewOrder(orderId) {
    currentOrderId = orderId;
    
    $.ajax({
        url: '/api/order/' + orderId,
        method: 'GET',
        dataType: 'json',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function(response) {
            console.log('Order response:', response);
            if (response.success && response.data) {
                displayOrderModal(response.data);
                var modal = new bootstrap.Modal(document.getElementById('orderModal'));
                modal.show();
            } else {
                console.error('Error in response:', response);
                alert('Error loading order: ' + (response.message || 'Unknown error'));
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', status, error, xhr.responseText);
            alert('Error loading order details. Status: ' + status);
        }
    });
}

function displayOrderModal(data) {
    const order = data.order;
    const items = data.items || [];

    $('#modalOrderNum').text(order.order_number);

    let itemsHtml = `
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
    `;

    items.forEach(item => {
        const price = parseFloat(item.price) || 0;
        const qty = parseFloat(item.quantity) || 0;
        const itemTotal = price * qty;
        itemsHtml += `
            <tr>
                <td>${(item.product_name || 'Product').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</td>
                <td>${qty}</td>
                <td>₹${price.toFixed(2)}</td>
                <td>₹${itemTotal.toFixed(2)}</td>
            </tr>
        `;
    });

    itemsHtml += `
            </tbody>
        </table>
    `;

    const subtotal = parseFloat(order.subtotal) || 0;
    const discount = parseFloat(order.discount_amount) || 0;
    const tax = parseFloat(order.tax_amount) || 0;
    const total = parseFloat(order.total) || 0;

    const html = `
        <div class="detail-section">
            <div class="detail-row">
                <span class="detail-label">Order Number:</span>
                <span class="detail-value">#${order.order_number}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Customer:</span>
                <span class="detail-value">${(order.customer_name || 'Walk-in').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">${new Date(order.created_at).toLocaleString()}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Cashier:</span>
                <span class="detail-value">${(order.cashier_name || 'N/A').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Method:</span>
                <span class="detail-value">${(order.payment_method || 'N/A').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value"><span class="badge badge-${order.order_status || 'pending'}">${order.order_status || 'pending'}</span></span>
            </div>
        </div>

        <h6 style="margin: 20px 0 12px 0; font-weight: 700;">Items Ordered:</h6>
        ${itemsHtml}

        <div class="summary-box">
            <div class="summary-item">
                <span>Subtotal:</span>
                <strong>₹${subtotal.toFixed(2)}</strong>
            </div>
            <div class="summary-item">
                <span>Discount:</span>
                <strong style="color: #27ae60;">-₹${discount.toFixed(2)}</strong>
            </div>
            <div class="summary-item">
                <span>Tax:</span>
                <strong>₹${tax.toFixed(2)}</strong>
            </div>
            <div class="summary-item" style="border-top: 2px solid #ddd; padding-top: 8px; grid-column: 1 / -1;">
                <span style="font-weight: 700; font-size: 16px;">Total:</span>
                <strong style="font-size: 18px; color: #667eea;">₹${total.toFixed(2)}</strong>
            </div>
        </div>
    `;

    $('#modalBody').html(html);
}

function printCurrentOrder() {
    if (currentOrderId) {
        printOrder(currentOrderId);
    }
}

function printOrder(orderId) {
    $.ajax({
        url: '/api/order/' + orderId,
        method: 'GET',
        dataType: 'json',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        success: function(response) {
            console.log('Print order response:', response);
            if (response.success && response.data) {
                generateReceipt(response.data);
            } else {
                console.error('Print error:', response);
                alert('Error loading order for printing');
            }
        },
        error: function(xhr, status, error) {
            console.error('Print AJAX Error:', status, error, xhr.responseText);
            alert('Error loading order for printing. Status: ' + status);
        }
    });
}

function generateReceipt(data) {
    const order = data.order;
    const items = data.items || [];

    let itemsHtml = '';
    items.forEach(item => {
        const price = parseFloat(item.price) || 0;
        const qty = parseFloat(item.quantity) || 0;
        const itemTotal = price * qty;
        itemsHtml += `
            <tr>
                <td>${(item.product_name || 'Product').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</td>
                <td style="text-align: center;">${qty}</td>
                <td style="text-align: right;">₹${itemTotal.toFixed(2)}</td>
            </tr>
        `;
    });

    const html = `<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt #${order.order_number}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #fff; }
        .receipt { max-width: 500px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; color: #666; }
        .info { margin-bottom: 12px; font-size: 13px; }
        .info-row { display: flex; justify-content: space-between; }
        .items { margin: 15px 0; }
        .items-table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        .items-table tr { border-bottom: 1px solid #eee; }
        .items-table th { background: #f0f0f0; padding: 8px; font-weight: bold; font-size: 12px; text-align: left; }
        .items-table td { padding: 8px; font-size: 12px; }
        .total { margin-top: 15px; border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 10px 0; }
        .total-row { display: flex; justify-content: space-between; padding: 3px 0; font-size: 13px; }
        .total-amount { font-weight: bold; font-size: 16px; }
        .footer { text-align: center; margin-top: 15px; font-size: 11px; color: #666; }
        @media print { body { margin: 0; padding: 0; } }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h2>B-Plus POS</h2>
            <p>Order Receipt</p>
        </div>
        <div class="info">
            <div class="info-row"><span>Order #:</span> <strong>${order.order_number}</strong></div>
            <div class="info-row"><span>Date:</span> <strong>${new Date(order.created_at).toLocaleString()}</strong></div>
            <div class="info-row"><span>Customer:</span> <strong>${(order.customer_name || 'Walk-in').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</strong></div>
            <div class="info-row"><span>Cashier:</span> <strong>${(order.cashier_name || 'N/A').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</strong></div>
        </div>
        <div class="items">
            <strong style="font-size: 13px;">Items:</strong>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    ${itemsHtml}
                </tbody>
            </table>
        </div>
        <div class="total">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>₹${parseFloat(order.subtotal).toFixed(2)}</span>
            </div>
            <div class="total-row">
                <span>Discount:</span>
                <span>-₹${parseFloat(order.discount_amount).toFixed(2)}</span>
            </div>
            <div class="total-row">
                <span>Tax:</span>
                <span>₹${parseFloat(order.tax_amount).toFixed(2)}</span>
            </div>
            <div class="total-row total-amount" style="border-top: 1px solid #000; margin-top: 5px; padding-top: 5px;">
                <span>Total:</span>
                <span>₹${parseFloat(order.total).toFixed(2)}</span>
            </div>
        </div>
        <div class="footer">
            <p><strong>Payment Method:</strong> ${(order.payment_method || 'N/A').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</p>
            <p>Thank you for your purchase!</p>
            <p>Printed on ${new Date().toLocaleString()}</p>
        </div>
    </div>
    <script>window.print();</script>
</body>
</html>`;

    try {
        const win = window.open('', 'receipt_' + order.id, 'width=900,height=700,toolbar=no,location=no,menubar=no');
        if (win) {
            win.document.write(html);
            win.document.close();
            setTimeout(() => win.focus(), 100);
        } else {
            alert('Print window blocked. Please enable popups in your browser.');
        }
    } catch (e) {
        alert('Error opening print window: ' + e.message);
    }
}

function exportOrders() {
    if (allOrders.length === 0) {
        alert('No orders to export');
        return;
    }

    try {
        let csv = 'Order ID,Customer,Cashier,Amount,Payment,Status,Date\n';
        
        allOrders.forEach(order => {
            const date = new Date(order.created_at).toLocaleDateString();
            const escapeCsv = (str) => {
                str = (str || '').toString();
                return '"' + str.replace(/"/g, '""') + '"';
            };
            
            csv += [
                order.order_number,
                escapeCsv(order.customer_name || 'Walk-in'),
                escapeCsv(order.cashier_name || 'N/A'),
                parseFloat(order.total || 0).toFixed(2),
                escapeCsv(order.payment_method || 'N/A'),
                escapeCsv(order.order_status || 'pending'),
                date
            ].join(',') + '\n';
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', `orders_export_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        URL.revokeObjectURL(url);
        alert('✅ Orders exported successfully!');
    } catch (e) {
        alert('Error exporting orders: ' + e.message);
    }
}
</script>

<?php include __DIR__ . '/_footer.php';

