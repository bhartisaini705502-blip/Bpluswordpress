<?php include __DIR__ . '/_header.php'; ?>

<style>
    .orders-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px;
        background: #f5f7fa;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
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
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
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
        font-size: 28px;
        font-weight: 700;
        color: #667eea;
    }

    .orders-table-card {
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
        padding: 16px;
        text-align: left;
        font-weight: 700;
        font-size: 12px;
        color: #2c3e50;
        text-transform: uppercase;
        border-bottom: 2px solid #e0e0e0;
    }

    td {
        padding: 16px;
        color: #2c3e50;
        border-bottom: 1px solid #f0f0f0;
    }

    tr:hover {
        background: #f8f9fa;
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

    .btn-action {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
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

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 15px;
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

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-label {
        font-weight: 600;
        color: #2c3e50;
    }

    .detail-value {
        color: #555;
    }
</style>

<div class="orders-container">
    <div class="page-title">
        <div><i class="fas fa-receipt" style="margin-right: 12px;"></i>Order Management</div>
        <div class="action-buttons">
            <button class="btn btn-secondary" onclick="location.reload()">
                <i class="fas fa-redo"></i> Refresh
            </button>
            <button class="btn btn-primary" onclick="exportToCSV()">
                <i class="fas fa-download"></i> Export
            </button>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value"><?php echo count($orders ?? []); ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Today's Orders</div>
            <div class="stat-value" id="todayCount">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value" id="totalRevenue">₹0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value" id="completedCount">0</div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="orders-table-card">
        <div class="table-wrapper">
            <table>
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
                                $badgeClass = 'badge-' . $status;
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span>
                            </td>
                            <td><?php echo date('M d, Y H:i', strtotime($order['created_at'] ?? 'now')); ?></td>
                            <td style="text-align: center;">
                                <button class="btn-action btn-view" onclick="viewOrderDetails(<?php echo htmlspecialchars(json_encode($order)); ?>)" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-action btn-print" onclick="printOrder(<?php echo htmlspecialchars(json_encode($order)); ?>)" title="Print">
                                    <i class="fas fa-print"></i>
                                </button>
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

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details #<span id="orderNum"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderContent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printFromModal()">
                    <i class="fas fa-print"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let currentOrder = null;
let allOrders = <?php echo json_encode($orders ?? []); ?>;

$(document).ready(function() {
    updateStats();
});

function updateStats() {
    const today = new Date().toDateString();
    let todayCount = 0;
    let totalRev = 0;
    let completedCount = 0;

    allOrders.forEach(order => {
        totalRev += parseFloat(order.total || 0);
        if (new Date(order.created_at).toDateString() === today) {
            todayCount++;
        }
        if (order.order_status === 'completed') {
            completedCount++;
        }
    });

    $('#todayCount').text(todayCount);
    $('#totalRevenue').text('₹' + totalRev.toFixed(2));
    $('#completedCount').text(completedCount);
}

function viewOrderDetails(order) {
    currentOrder = order;
    $('#orderNum').text(order.order_number);
    
    let html = `
        <div style="background: #f8f9fa; padding: 16px; border-radius: 6px; margin-bottom: 16px;">
            <div class="detail-row">
                <span class="detail-label">Order #:</span>
                <span class="detail-value">${order.order_number}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Customer:</span>
                <span class="detail-value">${order.customer_name || 'Walk-in'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Cashier:</span>
                <span class="detail-value">${order.cashier_name || 'N/A'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">${new Date(order.created_at).toLocaleString()}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment:</span>
                <span class="detail-value">${order.payment_method || 'N/A'}</span>
            </div>
            <div class="detail-row" style="border-bottom: none;">
                <span class="detail-label">Status:</span>
                <span class="detail-value"><span class="badge badge-${order.order_status}">${order.order_status}</span></span>
            </div>
        </div>

        <h6 style="margin-bottom: 12px; font-weight: 700;">Summary:</h6>
        <div style="background: #f8f9fa; padding: 16px; border-radius: 6px;">
            <div class="detail-row">
                <span class="detail-label">Subtotal:</span>
                <span class="detail-value">₹${parseFloat(order.subtotal || 0).toFixed(2)}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Discount:</span>
                <span class="detail-value" style="color: #27ae60;">-₹${parseFloat(order.discount_amount || 0).toFixed(2)}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tax:</span>
                <span class="detail-value">₹${parseFloat(order.tax_amount || 0).toFixed(2)}</span>
            </div>
            <div class="detail-row" style="border-bottom: none; border-top: 2px solid #ddd; padding-top: 12px; margin-top: 12px;">
                <span class="detail-label" style="font-size: 16px;">Total:</span>
                <span class="detail-value" style="font-size: 16px; font-weight: 700; color: #667eea;">₹${parseFloat(order.total || 0).toFixed(2)}</span>
            </div>
        </div>
    `;
    
    $('#orderContent').html(html);
    new bootstrap.Modal(document.getElementById('orderModal')).show();
}

function printFromModal() {
    if (currentOrder) {
        printOrder(currentOrder);
    }
}

function printOrder(order) {
    const printWindow = window.open('', '', 'width=800,height=600');
    const html = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt #${order.order_number}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #fff; }
                .receipt { max-width: 500px; margin: 0 auto; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #000; padding-bottom: 10px; }
                .header h2 { margin: 0; font-size: 18px; }
                .header p { margin: 5px 0; font-size: 12px; }
                .info { margin-bottom: 15px; font-size: 12px; }
                .info-row { display: flex; justify-content: space-between; padding: 4px 0; }
                .total-section { margin-top: 15px; border-top: 2px solid #000; border-bottom: 2px solid #000; padding: 10px 0; }
                .total-row { display: flex; justify-content: space-between; padding: 4px 0; font-size: 13px; }
                .total-amount { font-weight: bold; font-size: 16px; }
                .footer { text-align: center; margin-top: 15px; font-size: 11px; }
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
                <div class="total-section">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>₹${parseFloat(order.subtotal || 0).toFixed(2)}</span>
                    </div>
                    <div class="total-row">
                        <span>Discount:</span>
                        <span>-₹${parseFloat(order.discount_amount || 0).toFixed(2)}</span>
                    </div>
                    <div class="total-row">
                        <span>Tax:</span>
                        <span>₹${parseFloat(order.tax_amount || 0).toFixed(2)}</span>
                    </div>
                    <div class="total-row total-amount" style="border-top: 1px solid #000; margin-top: 5px; padding-top: 5px;">
                        <span>Total:</span>
                        <span>₹${parseFloat(order.total || 0).toFixed(2)}</span>
                    </div>
                </div>
                <div class="footer">
                    <p>Thank you for your purchase!</p>
                    <p>Printed on ${new Date().toLocaleString()}</p>
                </div>
            </div>
            <script>window.print();</script>
        </body>
        </html>
    `;
    printWindow.document.write(html);
    printWindow.document.close();
}

function exportToCSV() {
    if (allOrders.length === 0) {
        alert('No orders to export');
        return;
    }

    let csv = 'Order ID,Customer,Cashier,Amount,Payment,Status,Date\n';
    allOrders.forEach(order => {
        const date = new Date(order.created_at).toLocaleDateString();
        csv += `${order.order_number},"${order.customer_name || 'Walk-in'}","${order.cashier_name || 'N/A'}",${order.total},"${order.payment_method || 'N/A'}","${order.order_status}","${date}"\n`;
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
