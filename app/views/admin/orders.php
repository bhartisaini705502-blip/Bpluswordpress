<?php 
include __DIR__ . '/_header.php';

// Get database instance and fetch orders
$db = Database::getInstance();
$prefix = $db->getPrefix();

try {
    $stmt = $db->query("
        SELECT 
            o.id,
            o.order_number,
            o.customer_id,
            o.user_id,
            o.total,
            o.subtotal,
            o.tax_amount,
            o.discount_amount,
            o.payment_method,
            o.order_status,
            o.created_at,
            u.display_name as cashier_name
        FROM pos_orders o
        LEFT JOIN {$prefix}users u ON o.user_id = u.ID
        ORDER BY o.created_at DESC
        LIMIT 100
    ");
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    $orders = [];
    error_log("Error fetching orders: " . $e->getMessage());
}
?>

<style>
    .orders-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
        background: #f5f7fa;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }

    .header-actions {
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
        background: #fff;
        color: #2c3e50;
        border: 1px solid #ddd;
    }

    .btn-secondary:hover {
        background: #f0f0f0;
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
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
        margin-bottom: 10px;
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
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .orders-table thead {
        background: #f8f9fa;
        border-bottom: 2px solid #e0e0e0;
    }

    .orders-table th {
        padding: 16px;
        text-align: left;
        font-weight: 700;
        font-size: 12px;
        color: #2c3e50;
        text-transform: uppercase;
    }

    .orders-table td {
        padding: 14px 16px;
        color: #2c3e50;
        border-bottom: 1px solid #f0f0f0;
    }

    .orders-table tbody tr:hover {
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

    .actions-cell {
        display: flex;
        gap: 8px;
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
        border: none;
    }

    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .detail-row {
        display: grid;
        grid-template-columns: 120px 1fr;
        padding: 10px 0;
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

<div class="orders-page">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title"><i class="fas fa-receipt" style="margin-right: 10px;"></i>Order Management</h1>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="location.reload()">
                <i class="fas fa-redo"></i> Refresh
            </button>
            <button class="btn btn-primary" onclick="exportToCSV()">
                <i class="fas fa-download"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-container">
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
            <div class="stat-label">Completed Orders</div>
            <div class="stat-value" id="statCompleted">0</div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="orders-card">
        <div class="table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Cashier</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Date & Time</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>No orders found</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><span class="order-id">#<?php echo htmlspecialchars($order['order_number']); ?></span></td>
                                <td><?php echo htmlspecialchars($order['cashier_name'] ?? 'N/A'); ?></td>
                                <td><strong>₹<?php echo number_format($order['total'] ?? 0, 2); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo htmlspecialchars($order['order_status'] ?? 'pending'); ?>">
                                        <?php echo ucfirst($order['order_status'] ?? 'pending'); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                <td style="text-align: center;">
                                    <div class="actions-cell">
                                        <button class="btn-action btn-view" onclick="showOrderDetails(<?php echo htmlspecialchars(json_encode($order)); ?>)" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action btn-print" onclick="printReceipt(<?php echo htmlspecialchars(json_encode($order)); ?>)" title="Print Receipt">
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

<!-- View Order Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details #<span id="modalOrderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printFromModal()">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Store all orders data
    const allOrders = <?php echo json_encode($orders); ?>;
    let currentViewingOrder = null;

    $(document).ready(function() {
        calculateStats();
    });

    function calculateStats() {
        const today = new Date().toDateString();
        let todayCount = 0;
        let totalRevenue = 0;
        let completedCount = 0;

        allOrders.forEach(order => {
            totalRevenue += parseFloat(order.total || 0);
            
            const orderDate = new Date(order.created_at).toDateString();
            if (orderDate === today) {
                todayCount++;
            }
            
            if (order.order_status === 'completed') {
                completedCount++;
            }
        });

        $('#statTotal').text(allOrders.length);
        $('#statToday').text(todayCount);
        $('#statRevenue').text('₹' + totalRevenue.toFixed(2));
        $('#statCompleted').text(completedCount);
    }

    function showOrderDetails(order) {
        currentViewingOrder = order;
        
        $('#modalOrderId').text(order.order_number);
        
        const html = `
            <div style="margin-bottom: 20px;">
                <div class="detail-row">
                    <span class="detail-label">Order Number:</span>
                    <span class="detail-value">#${order.order_number}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Cashier:</span>
                    <span class="detail-value">${order.cashier_name || 'N/A'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Date & Time:</span>
                    <span class="detail-value">${new Date(order.created_at).toLocaleString()}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Method:</span>
                    <span class="detail-value">${order.payment_method || 'N/A'}</span>
                </div>
                <div class="detail-row" style="border-bottom: 2px solid #667eea;">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value">
                        <span class="badge badge-${order.order_status || 'pending'}">${(order.order_status || 'pending').toUpperCase()}</span>
                    </span>
                </div>
            </div>

            <h6 style="margin: 20px 0 15px 0; font-weight: 700;">Financial Summary:</h6>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px;">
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
                <div class="detail-row" style="border-top: 2px solid #ddd; padding-top: 12px; margin-top: 12px; font-size: 16px; font-weight: 700;">
                    <span class="detail-label">Total:</span>
                    <span class="detail-value" style="color: #667eea; font-size: 18px;">₹${parseFloat(order.total || 0).toFixed(2)}</span>
                </div>
            </div>
        `;

        $('#orderDetailsContent').html(html);
        new bootstrap.Modal(document.getElementById('orderDetailsModal')).show();
    }

    function printFromModal() {
        if (currentViewingOrder) {
            printReceipt(currentViewingOrder);
        }
    }

    function printReceipt(order) {
        const printWindow = window.open('', '', 'width=800,height=600,menubar=no,toolbar=no,location=no');
        
        const receiptHTML = `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Receipt #${order.order_number}</title>
                <style>
                    * { margin: 0; padding: 0; }
                    body {
                        font-family: 'Courier New', monospace;
                        background: #fff;
                        padding: 20px;
                    }
                    .receipt {
                        max-width: 500px;
                        margin: 0 auto;
                    }
                    .header {
                        text-align: center;
                        margin-bottom: 20px;
                        border-bottom: 2px solid #000;
                        padding-bottom: 15px;
                    }
                    .header h1 {
                        font-size: 20px;
                        margin-bottom: 5px;
                    }
                    .info {
                        margin-bottom: 15px;
                        font-size: 12px;
                    }
                    .info-row {
                        display: flex;
                        justify-content: space-between;
                        padding: 4px 0;
                    }
                    .total-section {
                        border-top: 2px solid #000;
                        border-bottom: 2px solid #000;
                        padding: 12px 0;
                        margin: 15px 0;
                    }
                    .total-row {
                        display: flex;
                        justify-content: space-between;
                        padding: 6px 0;
                        font-size: 13px;
                    }
                    .total-amount {
                        display: flex;
                        justify-content: space-between;
                        padding: 8px 0;
                        font-size: 16px;
                        font-weight: bold;
                        border-top: 1px solid #000;
                        margin-top: 8px;
                    }
                    .footer {
                        text-align: center;
                        margin-top: 15px;
                        font-size: 11px;
                    }
                    @media print {
                        body { padding: 0; }
                    }
                </style>
            </head>
            <body>
                <div class="receipt">
                    <div class="header">
                        <h1>B-Plus POS</h1>
                        <p>Order Receipt</p>
                    </div>

                    <div class="info">
                        <div class="info-row">
                            <strong>Order #</strong>
                            <span>${order.order_number}</span>
                        </div>
                        <div class="info-row">
                            <strong>Date</strong>
                            <span>${new Date(order.created_at).toLocaleString()}</span>
                        </div>
                        <div class="info-row">
                            <strong>Cashier</strong>
                            <span>${order.cashier_name || 'N/A'}</span>
                        </div>
                        <div class="info-row">
                            <strong>Payment</strong>
                            <span>${order.payment_method || 'N/A'}</span>
                        </div>
                    </div>

                    <div class="total-section">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>₹${parseFloat(order.subtotal || 0).toFixed(2)}</span>
                        </div>
                        <div class="total-row">
                            <span>Discount</span>
                            <span>-₹${parseFloat(order.discount_amount || 0).toFixed(2)}</span>
                        </div>
                        <div class="total-row">
                            <span>Tax</span>
                            <span>₹${parseFloat(order.tax_amount || 0).toFixed(2)}</span>
                        </div>
                        <div class="total-amount">
                            <span>TOTAL</span>
                            <span>₹${parseFloat(order.total || 0).toFixed(2)}</span>
                        </div>
                    </div>

                    <div class="footer">
                        <p>Thank you for your purchase!</p>
                        <p>Printed on ${new Date().toLocaleString()}</p>
                    </div>
                </div>

                <script>
                    window.onload = function() {
                        window.print();
                    };
                </script>
            </body>
            </html>
        `;

        printWindow.document.write(receiptHTML);
        printWindow.document.close();
    }

    function exportToCSV() {
        if (allOrders.length === 0) {
            alert('No orders to export');
            return;
        }

        let csv = 'Order ID,Cashier,Amount,Payment Method,Status,Date\n';
        
        allOrders.forEach(order => {
            const date = new Date(order.created_at).toLocaleDateString();
            csv += `"${order.order_number}","${order.cashier_name || 'N/A'}","${order.total}","${order.payment_method || 'N/A'}","${order.order_status}","${date}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `orders_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

<?php include __DIR__ . '/_footer.php'; ?>
