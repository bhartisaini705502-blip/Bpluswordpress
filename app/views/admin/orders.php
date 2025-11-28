<?php include __DIR__ . '/_header.php'; ?>

<style>
.orders-wrapper {
    margin-left: 0 !important;
    padding: 0 !important;
}
.orders-content {
    margin-left: 260px;
    margin-top: 70px;
    padding: 30px;
    min-height: calc(100vh - 70px);
    background: #f5f7fa;
}
.orders-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}
.orders-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin: 0;
}
.orders-actions {
    display: flex;
    gap: 10px;
}
.orders-actions button {
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.2s;
}
.btn-primary-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    color: white;
}
.btn-secondary-custom {
    background: #f0f0f0;
    color: #2c3e50;
    border: 1px solid #ddd;
}
.btn-secondary-custom:hover {
    background: #e0e0e0;
}
.orders-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow: hidden;
    margin-bottom: 20px;
}
.orders-table-wrapper {
    overflow-x: auto;
}
.orders-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}
.orders-table thead {
    background: #f8f9fa;
    border-bottom: 2px solid #e1e8ed;
}
.orders-table th {
    padding: 16px;
    text-align: left;
    font-weight: 600;
    font-size: 13px;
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
    padding: 16px;
    color: #2c3e50;
    font-size: 14px;
}
.order-number {
    font-weight: 700;
    color: #667eea;
}
.badge-custom {
    display: inline-block;
    padding: 4px 12px;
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
.btn-action {
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-view {
    background: #e3f2fd;
    color: #1976d2;
}
.btn-view:hover {
    background: #1976d2;
    color: white;
}
.btn-print {
    background: #f3e5f5;
    color: #7b1fa2;
}
.btn-print:hover {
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
.modal-header-custom {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
}
.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}
.summary-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    border-left: 4px solid #667eea;
}
.summary-value {
    font-size: 24px;
    font-weight: 700;
    color: #667eea;
}
.summary-label {
    font-size: 12px;
    color: #7f8c8d;
    margin-top: 5px;
    text-transform: uppercase;
}
</style>

<div class="orders-wrapper">
    <div class="orders-content">
        <div class="orders-header">
            <div>
                <h1><i class="fas fa-receipt"></i> Order Management</h1>
            </div>
            <div class="orders-actions">
                <button class="btn-primary-custom" onclick="location.reload()">
                    <i class="fas fa-redo"></i> Refresh
                </button>
                <button class="btn-secondary-custom" onclick="exportToCSV()">
                    <i class="fas fa-file-excel"></i> Export
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-value" id="totalOrders">0</div>
                <div class="summary-label">Total Orders</div>
            </div>
            <div class="summary-card">
                <div class="summary-value" id="todayOrders">0</div>
                <div class="summary-label">Today's Orders</div>
            </div>
            <div class="summary-card">
                <div class="summary-value" id="totalRevenue">₹0</div>
                <div class="summary-label">Total Revenue</div>
            </div>
            <div class="summary-card">
                <div class="summary-value" id="completedOrders">0</div>
                <div class="summary-label">Completed</div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="orders-card">
            <div class="orders-table-wrapper">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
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
                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="fas fa-spinner fa-spin"></i>
                                <p>Loading orders...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title">Order Details - <span id="modalOrderNum">#</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body" id="modalOrderBody">
                <div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printFromModal()"><i class="fas fa-print"></i> Print</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let currentOrderData = null;

$(document).ready(function() {
    loadOrdersData();
});

function loadOrdersData() {
    $.ajax({
        url: '/admin/orders',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response && response.orders) {
                displayOrders(response.orders);
                updateSummaryCards(response.orders);
            }
        },
        error: function() {
            console.log('Loading orders from page data...');
            loadOrdersFromTable();
        }
    });
}

function loadOrdersFromTable() {
    const rows = document.querySelectorAll('.orders-table tbody tr');
    let totalOrders = 0;
    let todayCount = 0;
    let totalRev = 0;
    let completedCount = 0;
    const today = new Date().toDateString();

    rows.forEach(row => {
        if (!row.querySelector('td')?.textContent.includes('Loading')) {
            totalOrders++;
            const dateCell = row.cells[6]?.textContent;
            if (dateCell && new Date(dateCell).toDateString() === today) {
                todayCount++;
            }
            const amountCell = row.cells[3]?.textContent;
            if (amountCell) {
                totalRev += parseFloat(amountCell.replace('₹', '')) || 0;
            }
            const statusCell = row.cells[5]?.textContent;
            if (statusCell && statusCell.includes('Completed')) {
                completedCount++;
            }
        }
    });

    $('#totalOrders').text(totalOrders);
    $('#todayOrders').text(todayCount);
    $('#totalRevenue').text('₹' + totalRev.toFixed(2));
    $('#completedOrders').text(completedCount);
}

function displayOrders(orders) {
    const tbody = $('#ordersTableBody');
    tbody.empty();

    if (!orders || orders.length === 0) {
        tbody.html(`
            <tr>
                <td colspan="8" class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No orders found</p>
                </td>
            </tr>
        `);
        return;
    }

    orders.forEach(order => {
        const statusClass = order.order_status === 'completed' ? 'completed' : 
                           (order.order_status === 'pending' ? 'pending' : 
                           (order.order_status === 'held' ? 'held' : 'cancelled'));
        
        tbody.append(`
            <tr>
                <td><span class="order-number">#${order.order_number}</span></td>
                <td>${order.customer_name || 'Walk-in'}</td>
                <td>${order.cashier_name || 'N/A'}</td>
                <td><strong>₹${parseFloat(order.total).toFixed(2)}</strong></td>
                <td>${order.payment_method || 'N/A'}</td>
                <td><span class="badge-custom badge-${statusClass}">${order.order_status}</span></td>
                <td>${new Date(order.created_at).toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'})}</td>
                <td style="text-align: center;">
                    <div class="action-buttons">
                        <button class="btn-action btn-view" onclick="viewOrder(${order.id})" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-action btn-print" onclick="printOrder(${order.id})" title="Print Receipt">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `);
    });
}

function updateSummaryCards(orders) {
    let totalOrders = orders.length;
    let todayCount = 0;
    let totalRev = 0;
    let completedCount = 0;
    const today = new Date().toDateString();

    orders.forEach(order => {
        if (new Date(order.created_at).toDateString() === today) {
            todayCount++;
        }
        totalRev += parseFloat(order.total) || 0;
        if (order.order_status === 'completed') {
            completedCount++;
        }
    });

    $('#totalOrders').text(totalOrders);
    $('#todayOrders').text(todayCount);
    $('#totalRevenue').text('₹' + totalRev.toFixed(2));
    $('#completedOrders').text(completedCount);
}

function viewOrder(orderId) {
    $.ajax({
        url: '/api/order/' + orderId,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                currentOrderData = response.data;
                displayOrderModal(response.data);
                const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
                modal.show();
            }
        },
        error: function(xhr) {
            alert('Error loading order details: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}

function displayOrderModal(data) {
    const order = data.order;
    const items = data.items || [];
    
    $('#modalOrderNum').text('#' + order.order_number);
    
    let html = `
        <div style="background: #f8f9fa; padding: 16px; border-radius: 8px; margin-bottom: 16px;">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Order #:</strong> ${order.order_number}</p>
                    <p><strong>Customer:</strong> ${order.customer_name || 'Walk-in'}</p>
                    <p><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Cashier:</strong> ${order.cashier_name || 'N/A'}</p>
                    <p><strong>Payment:</strong> ${order.payment_method || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge-custom badge-${order.order_status}">${order.order_status}</span></p>
                </div>
            </div>
        </div>
        
        <h6 style="margin-top: 16px; margin-bottom: 12px;"><strong>Ordered Items:</strong></h6>
        <div style="overflow-x: auto; margin-bottom: 16px;">
            <table class="table table-sm" style="margin: 0;">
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
                        <td>${item.product_name || 'Product'}</td>
                        <td>${item.quantity}</td>
                        <td>₹${parseFloat(item.price).toFixed(2)}</td>
                        <td>₹${(item.quantity * item.price).toFixed(2)}</td>
                    </tr>`;
    });
    
    html += `
                </tbody>
            </table>
        </div>
        
        <div style="background: #f8f9fa; padding: 16px; border-radius: 8px;">
            <div class="row" style="margin-bottom: 8px;">
                <div class="col-8"><strong>Subtotal:</strong></div>
                <div class="col-4 text-end">₹${parseFloat(order.subtotal).toFixed(2)}</div>
            </div>
            <div class="row" style="margin-bottom: 8px;">
                <div class="col-8"><strong>Discount:</strong></div>
                <div class="col-4 text-end" style="color: #27ae60;">-₹${parseFloat(order.discount_amount).toFixed(2)}</div>
            </div>
            <div class="row" style="margin-bottom: 12px;">
                <div class="col-8"><strong>Tax:</strong></div>
                <div class="col-4 text-end">₹${parseFloat(order.tax_amount).toFixed(2)}</div>
            </div>
            <div class="row" style="border-top: 2px solid #ddd; padding-top: 12px;">
                <div class="col-8"><h5><strong>Total:</strong></h5></div>
                <div class="col-4 text-end"><h5><strong>₹${parseFloat(order.total).toFixed(2)}</strong></h5></div>
            </div>
        </div>`;
    
    $('#modalOrderBody').html(html);
}

function printFromModal() {
    if (currentOrderData) {
        printOrderReceipt(currentOrderData);
    }
}

function printOrder(orderId) {
    $.ajax({
        url: '/api/order/' + orderId,
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                printOrderReceipt(response.data);
            }
        },
        error: function(xhr) {
            alert('Error loading order for printing: ' + (xhr.responseJSON?.message || 'Unknown error'));
        }
    });
}

function printOrderReceipt(data) {
    const order = data.order;
    const items = data.items || [];
    
    let html = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Order Receipt #${order.order_number}</title>
            <style>
                * { margin: 0; padding: 0; box-sizing: border-box; }
                body { font-family: Arial, sans-serif; padding: 20px; }
                .receipt { max-width: 400px; margin: 0 auto; border: 1px solid #000; padding: 20px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
                .header h2 { font-size: 20px; margin-bottom: 5px; }
                .info-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 13px; }
                .items-header { margin-top: 15px; margin-bottom: 10px; border-bottom: 1px solid #ddd; font-weight: bold; }
                .item-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 12px; }
                .total-section { margin-top: 15px; border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 10px 0; }
                .total-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 13px; }
                .total-row.final { font-weight: bold; font-size: 16px; }
                .footer { text-align: center; margin-top: 20px; font-size: 11px; color: #666; }
                @media print { body { margin: 0; padding: 0; } }
            </style>
        </head>
        <body>
            <div class="receipt">
                <div class="header">
                    <h2>B-Plus POS</h2>
                    <p>Order Receipt</p>
                </div>
                <div class="info-row"><strong>Order #:</strong> ${order.order_number}</div>
                <div class="info-row"><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</div>
                <div class="info-row"><strong>Customer:</strong> ${order.customer_name || 'Walk-in'}</div>
                <div class="info-row"><strong>Cashier:</strong> ${order.cashier_name || 'N/A'}</div>
                <div class="items-header">Items:</div>`;
    
    items.forEach(item => {
        html += `<div class="item-row">
                    <span>${item.product_name || 'Product'} x${item.quantity}</span>
                    <span>₹${(item.quantity * item.price).toFixed(2)}</span>
                </div>`;
    });
    
    html += `
                <div class="total-section">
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
                    <div class="total-row final">
                        <span>Total:</span>
                        <span>₹${parseFloat(order.total).toFixed(2)}</span>
                    </div>
                </div>
                <div class="info-row"><strong>Payment:</strong> ${order.payment_method || 'N/A'}</div>
                <div class="footer">
                    <p>Thank you for your purchase!</p>
                    <p>Printed on ${new Date().toLocaleString()}</p>
                </div>
            </div>
            <script>
                window.print();
            </script>
        </body>
        </html>`;
    
    const printWindow = window.open('', '', 'width=600,height=800');
    printWindow.document.write(html);
    printWindow.document.close();
}

function exportToCSV() {
    const rows = document.querySelectorAll('.orders-table tbody tr');
    if (rows.length === 0) {
        alert('No orders to export');
        return;
    }
    
    let csv = 'Order Number,Customer,Cashier,Amount,Payment Method,Status,Date\n';
    
    rows.forEach(row => {
        if (row.style.display !== 'none' && !row.textContent.includes('No orders')) {
            const cells = row.querySelectorAll('td');
            const rowData = [
                cells[0].textContent.replace('#', '').trim(),
                cells[1].textContent.trim(),
                cells[2].textContent.trim(),
                cells[3].textContent.replace('₹', '').trim(),
                cells[4].textContent.trim(),
                cells[5].textContent.trim(),
                cells[6].textContent.trim()
            ];
            csv += rowData.map(cell => `"${cell}"`).join(',') + '\n';
        }
    });
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    const today = new Date().toISOString().split('T')[0];
    
    link.setAttribute('href', url);
    link.setAttribute('download', `orders_${today}.csv`);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    alert('✅ Orders exported successfully!');
}
</script>

<?php include __DIR__ . '/_footer.php'; ?>
