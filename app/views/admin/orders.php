<?php include __DIR__ . '/_header.php'; ?>

<style>
    .orders-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }
    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
    }
    .action-buttons {
        display: flex;
        gap: 10px;
    }
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .btn-secondary {
        background: #f0f0f0;
        color: #2c3e50;
        border: 1px solid #ddd;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-left: 4px solid #667eea;
    }
    .stat-label {
        font-size: 12px;
        color: #7f8c8d;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #667eea;
    }
    .table-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    .table-wrapper {
        overflow-x: auto;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-weight: 700;
        font-size: 12px;
        color: #2c3e50;
        text-transform: uppercase;
        border-bottom: 2px solid #e0e0e0;
    }
    td {
        padding: 12px;
        color: #2c3e50;
        border-bottom: 1px solid #f0f0f0;
    }
    tr:hover {
        background: #f8f9fa;
    }
    .order-num {
        font-weight: 700;
        color: #667eea;
    }
    .badge {
        display: inline-block;
        padding: 4px 10px;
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
    .action-btns {
        display: flex;
        gap: 6px;
    }
    .btn-action {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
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
    .empty {
        text-align: center;
        padding: 40px;
        color: #7f8c8d;
    }
</style>

<div class="orders-container">
    <div class="page-header">
        <div class="page-title"><i class="fas fa-receipt" style="margin-right: 10px;"></i>Order Management</div>
        <div class="action-buttons">
            <button class="btn btn-secondary" onclick="location.reload()"><i class="fas fa-redo"></i> Refresh</button>
            <button class="btn btn-primary" onclick="exportCSV()"><i class="fas fa-download"></i> Export</button>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value" id="statTotal">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Today's Orders</div>
            <div class="stat-value" id="statToday">0</div>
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

    <div class="table-card">
        <div class="table-wrapper">
            <table id="ordersTable">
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
                <tbody>
                    <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" class="empty">No orders found</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><span class="order-num">#<?php echo $order['order_number']; ?></span></td>
                            <td><?php echo $order['customer_name'] ?? 'Walk-in'; ?></td>
                            <td><?php echo $order['cashier_name'] ?? 'N/A'; ?></td>
                            <td><strong>₹<?php echo number_format($order['total'] ?? 0, 2); ?></strong></td>
                            <td><?php echo $order['payment_method'] ?? 'N/A'; ?></td>
                            <td><span class="badge badge-<?php echo $order['order_status'] ?? 'pending'; ?>"><?php echo ucfirst($order['order_status'] ?? 'pending'); ?></span></td>
                            <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                            <td style="text-align: center;">
                                <div class="action-btns">
                                    <button class="btn-action btn-view" onclick="viewOrder(this)" data-order="<?php echo htmlspecialchars(json_encode($order)); ?>" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-print" onclick="printReceipt(this)" data-order="<?php echo htmlspecialchars(json_encode($order)); ?>" title="Print">
                                        <i class="fas fa-print"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Modal -->
<div class="modal fade" id="viewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                <h5 class="modal-title">Order Details #<span id="modalOrderNum"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: brightness(0) invert(1);"></button>
            </div>
            <div class="modal-body" id="modalBody" style="padding: 20px;"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printFromModal()">Print Receipt</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let allOrders = <?php echo json_encode($orders ?? []); ?>;
let currentOrder = null;

$(document).ready(function() {
    updateStats();
});

function updateStats() {
    let today = 0;
    let revenue = 0;
    let completed = 0;
    const todayStr = new Date().toDateString();

    allOrders.forEach(o => {
        revenue += parseFloat(o.total || 0);
        if (new Date(o.created_at).toDateString() === todayStr) today++;
        if (o.order_status === 'completed') completed++;
    });

    $('#statTotal').text(allOrders.length);
    $('#statToday').text(today);
    $('#statRevenue').text('₹' + revenue.toFixed(2));
    $('#statCompleted').text(completed);
}

function viewOrder(btn) {
    const orderData = JSON.parse(btn.dataset.order);
    currentOrder = orderData;
    
    $('#modalOrderNum').text(orderData.order_number);
    
    let html = `
        <div style="margin-bottom: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div><strong>Customer:</strong><br>${orderData.customer_name || 'Walk-in'}</div>
                <div><strong>Cashier:</strong><br>${orderData.cashier_name || 'N/A'}</div>
                <div><strong>Date:</strong><br>${new Date(orderData.created_at).toLocaleString()}</div>
                <div><strong>Payment:</strong><br>${orderData.payment_method || 'N/A'}</div>
            </div>
        </div>
        <hr>
        <div style="margin-bottom: 20px;">
            <strong style="font-size: 16px;">Summary</strong>
            <div style="margin-top: 10px;">
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span>Subtotal:</span>
                    <span>₹${(orderData.subtotal || 0).toFixed(2)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee;">
                    <span>Discount:</span>
                    <span style="color: #27ae60;">-₹${(orderData.discount_amount || 0).toFixed(2)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 2px solid #667eea;">
                    <span>Tax:</span>
                    <span>₹${(orderData.tax_amount || 0).toFixed(2)}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 12px 0; font-size: 18px; font-weight: 700; color: #667eea;">
                    <span>Total:</span>
                    <span>₹${(orderData.total || 0).toFixed(2)}</span>
                </div>
            </div>
        </div>
    `;
    
    $('#modalBody').html(html);
    new bootstrap.Modal(document.getElementById('viewModal')).show();
}

function printFromModal() {
    if (currentOrder) printReceipt(null, currentOrder);
}

function printReceipt(btn, orderOverride = null) {
    const order = orderOverride || (btn ? JSON.parse(btn.dataset.order) : null);
    if (!order) return;

    const win = window.open('', '', 'width=900,height=700');
    const html = `<!DOCTYPE html>
<html>
<head>
    <title>Receipt #${order.order_number}</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; padding: 20px; background: #fff; }
        .receipt { max-width: 500px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { font-size: 20px; margin-bottom: 5px; }
        .info { margin-bottom: 15px; font-size: 13px; }
        .info-row { display: flex; justify-content: space-between; padding: 4px 0; }
        .total-box { border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 10px 0; margin: 15px 0; font-size: 13px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; }
        .total-final { font-size: 16px; font-weight: bold; padding-top: 5px; border-top: 1px solid #000; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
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
            <div class="info-row"><strong>Order #:</strong> ${order.order_number}</div>
            <div class="info-row"><strong>Date:</strong> ${new Date(order.created_at).toLocaleString()}</div>
            <div class="info-row"><strong>Customer:</strong> ${order.customer_name || 'Walk-in'}</div>
            <div class="info-row"><strong>Cashier:</strong> ${order.cashier_name || 'N/A'}</div>
            <div class="info-row"><strong>Payment:</strong> ${order.payment_method || 'N/A'}</div>
        </div>
        <div class="total-box">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>₹${(order.subtotal || 0).toFixed(2)}</span>
            </div>
            <div class="total-row">
                <span>Discount:</span>
                <span>₹${(order.discount_amount || 0).toFixed(2)}</span>
            </div>
            <div class="total-row">
                <span>Tax:</span>
                <span>₹${(order.tax_amount || 0).toFixed(2)}</span>
            </div>
            <div class="total-row total-final">
                <span>Total:</span>
                <span>₹${(order.total || 0).toFixed(2)}</span>
            </div>
        </div>
        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>Printed on ${new Date().toLocaleString()}</p>
        </div>
    </div>
    <script>window.print();</script>
</body>
</html>`;
    win.document.write(html);
    win.document.close();
}

function exportCSV() {
    if (allOrders.length === 0) { alert('No orders to export'); return; }
    let csv = 'Order ID,Customer,Cashier,Amount,Payment,Status,Date\n';
    allOrders.forEach(o => {
        csv += `${o.order_number},"${o.customer_name || 'Walk-in'}","${o.cashier_name || 'N/A'}",${o.total},"${o.payment_method || 'N/A'}","${o.order_status}","${new Date(o.created_at).toLocaleDateString()}"\n`;
    });
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `orders_${new Date().toISOString().split('T')[0]}.csv`;
    link.click();
    URL.revokeObjectURL(url);
}
</script>

<?php include __DIR__ . '/_footer.php'; ?>
