<?php include __DIR__ . '/_header.php'; ?>

<style>
    .orders-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }
    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #333;
    }
    .header-actions { display: flex; gap: 10px; }
    .btn {
        padding: 10px 18px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
    }
    .btn-primary { background: #667eea; color: white; }
    .btn-primary:hover { background: #5568d3; }
    .btn-secondary { background: #f0f0f0; color: #333; border: 1px solid #ddd; }
    .btn-secondary:hover { background: #e0e0e0; }
    
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }
    .stat-item {
        background: white;
        padding: 18px;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border-left: 4px solid #667eea;
    }
    .stat-label {
        font-size: 11px;
        color: #999;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .stat-num {
        font-size: 26px;
        font-weight: 700;
        color: #667eea;
    }
    
    .table-box {
        background: white;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .table-wrapper { overflow-x: auto; }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        background: #f8f8f8;
        padding: 14px;
        text-align: left;
        font-weight: 600;
        font-size: 12px;
        color: #666;
        border-bottom: 2px solid #ddd;
    }
    td {
        padding: 12px 14px;
        color: #333;
        border-bottom: 1px solid #f0f0f0;
    }
    tr:hover { background: #f9f9f9; }
    .order-num { font-weight: 700; color: #667eea; }
    .badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: 600;
    }
    .badge-completed { background: #d4edda; color: #155724; }
    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-held { background: #d1ecf1; color: #0c5460; }
    .actions-btns {
        display: flex;
        gap: 5px;
    }
    .action-btn {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .btn-view { background: #e3f2fd; color: #1976d2; }
    .btn-view:hover { background: #1976d2; color: white; }
    .btn-print { background: #f3e5f5; color: #7b1fa2; }
    .btn-print:hover { background: #7b1fa2; color: white; }
    .empty { text-align: center; padding: 40px; color: #999; }
    
    /* Modal */
    .modal-bg {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
    }
    .modal-bg.show { display: flex; justify-content: center; align-items: center; }
    .modal-box {
        background: white;
        border-radius: 8px;
        max-width: 500px;
        width: 90%;
        max-height: 85vh;
        overflow-y: auto;
    }
    .modal-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 { margin: 0; font-size: 16px; }
    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
    }
    .modal-body { padding: 18px; }
    .modal-footer {
        padding: 12px 18px;
        border-top: 1px solid #e0e0e0;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    
    /* Invoice Styles */
    .invoice-header {
        text-align: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #667eea;
        padding-bottom: 15px;
    }
    .invoice-header h2 {
        margin: 0 0 5px 0;
        font-size: 20px;
        color: #333;
    }
    .invoice-header p {
        margin: 0;
        font-size: 12px;
        color: #999;
    }
    .invoice-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 12px;
    }
    .info-block label {
        font-weight: 600;
        color: #333;
        display: block;
        margin-bottom: 3px;
    }
    .info-block span {
        color: #666;
    }
    .items-table {
        width: 100%;
        margin-bottom: 15px;
        font-size: 12px;
        border-collapse: collapse;
    }
    .items-table th {
        background: #f0f0f0;
        padding: 8px;
        text-align: left;
        font-weight: 600;
        border-bottom: 2px solid #ddd;
    }
    .items-table td {
        padding: 8px;
        border-bottom: 1px solid #f0f0f0;
    }
    .items-table .amount {
        text-align: right;
    }
    .invoice-summary {
        background: #f8f8f8;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 15px;
        font-size: 12px;
    }
    .summary-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 8px;
    }
    .summary-row.total {
        border-top: 2px solid #667eea;
        padding-top: 8px;
        margin-top: 8px;
        font-weight: 700;
        font-size: 14px;
        color: #667eea;
    }
    .invoice-footer {
        text-align: center;
        font-size: 11px;
        color: #999;
        margin-top: 15px;
        padding-top: 12px;
        border-top: 1px solid #e0e0e0;
    }
</style>

<div class="orders-wrapper">
    <!-- Header -->
    <div class="page-header">
        <div class="page-title">Order Management</div>
        <div class="header-actions">
            <button class="btn btn-secondary" onclick="location.reload()">Refresh</button>
            <button class="btn btn-primary" onclick="exportCSV()">Export CSV</button>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-row">
        <div class="stat-item">
            <div class="stat-label">Total Orders</div>
            <div class="stat-num" id="stat-total">0</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Today Orders</div>
            <div class="stat-num" id="stat-today">0</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-num" id="stat-revenue">₹0</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Completed</div>
            <div class="stat-num" id="stat-completed">0</div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-box">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Cashier</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="orders-list">
                    <tr><td colspan="7" class="empty">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal-bg" id="modal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Invoice</h3>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body" id="modal-content"></div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            <button class="btn btn-primary" onclick="doPrint()">Print Invoice</button>
        </div>
    </div>
</div>

<script>
var ordersArray = [];
var selectedOrder = null;

document.addEventListener('DOMContentLoaded', function() {
    initPage();
});

function initPage() {
    var data = <?php echo json_encode($orders ?? []); ?>;
    if (data && Array.isArray(data)) {
        ordersArray = data;
        renderOrders();
        updateStats();
    } else {
        document.getElementById('orders-list').innerHTML = '<tr><td colspan="7" class="empty">No orders found</td></tr>';
    }
}

function renderOrders() {
    var html = '';
    if (!ordersArray || ordersArray.length === 0) {
        html = '<tr><td colspan="7" class="empty">No orders found</td></tr>';
        document.getElementById('orders-list').innerHTML = html;
        return;
    }

    ordersArray.forEach(function(order) {
        var status = (order.order_status || 'pending').toLowerCase();
        var date = new Date(order.created_at).toLocaleString();
        var amount = parseFloat(order.total || 0).toFixed(2);
        
        html += '<tr>';
        html += '<td><span class="order-num">#' + order.order_number + '</span></td>';
        html += '<td>' + (order.cashier_name || 'N/A') + '</td>';
        html += '<td><strong>₹' + amount + '</strong></td>';
        html += '<td>' + (order.payment_method || 'N/A') + '</td>';
        html += '<td><span class="badge badge-' + status + '">' + status.toUpperCase() + '</span></td>';
        html += '<td>' + date + '</td>';
        html += '<td style="text-align: center;"><div class="actions-btns">';
        html += '<button class="action-btn btn-view" onclick="viewInvoice(' + order.id + ')" title="View Invoice">👁️</button>';
        html += '<button class="action-btn btn-print" onclick="printInvoice(' + order.id + ')" title="Print Invoice">🖨️</button>';
        html += '</div></td>';
        html += '</tr>';
    });

    document.getElementById('orders-list').innerHTML = html;
}

function updateStats() {
    var today = new Date().toDateString();
    var totalOrders = ordersArray.length;
    var todayCount = 0;
    var totalRev = 0;
    var completedCount = 0;

    ordersArray.forEach(function(order) {
        var amt = parseFloat(order.total || 0);
        totalRev += amt;
        
        if (new Date(order.created_at).toDateString() === today) {
            todayCount++;
        }
        
        if ((order.order_status || '').toLowerCase() === 'completed') {
            completedCount++;
        }
    });

    document.getElementById('stat-total').textContent = totalOrders;
    document.getElementById('stat-today').textContent = todayCount;
    document.getElementById('stat-revenue').textContent = '₹' + totalRev.toFixed(2);
    document.getElementById('stat-completed').textContent = completedCount;
}

function viewInvoice(orderId) {
    selectedOrder = null;
    for (var i = 0; i < ordersArray.length; i++) {
        if (ordersArray[i].id === orderId) {
            selectedOrder = ordersArray[i];
            break;
        }
    }
    
    if (!selectedOrder) return;
    
    document.getElementById('modal-content').innerHTML = generateInvoiceHTML();
    document.getElementById('modal').classList.add('show');
}

function closeModal() {
    document.getElementById('modal').classList.remove('show');
    selectedOrder = null;
}

function doPrint() {
    if (selectedOrder) {
        printInvoice(selectedOrder.id);
    }
}

function generateInvoiceHTML() {
    if (!selectedOrder) return '';
    
    var subtotal = parseFloat(selectedOrder.subtotal || 0).toFixed(2);
    var discount = parseFloat(selectedOrder.discount_amount || 0).toFixed(2);
    var tax = parseFloat(selectedOrder.tax_amount || 0).toFixed(2);
    var total = parseFloat(selectedOrder.total || 0).toFixed(2);
    var items = selectedOrder.items || [];
    
    var html = '';
    html += '<div class="invoice-header">';
    html += '<h2>B-Plus POS</h2>';
    html += '<p>Invoice Receipt</p>';
    html += '</div>';
    
    html += '<div class="invoice-info">';
    html += '<div class="info-block"><label>Invoice #:</label><span>' + selectedOrder.order_number + '</span></div>';
    html += '<div class="info-block"><label>Date:</label><span>' + new Date(selectedOrder.created_at).toLocaleString() + '</span></div>';
    html += '<div class="info-block"><label>Cashier:</label><span>' + (selectedOrder.cashier_name || 'N/A') + '</span></div>';
    html += '<div class="info-block"><label>Payment:</label><span>' + (selectedOrder.payment_method || 'N/A') + '</span></div>';
    html += '</div>';
    
    if (items && items.length > 0) {
        html += '<table class="items-table">';
        html += '<thead><tr><th>Product</th><th style="text-align: center;">Qty</th><th style="text-align: right;">Price</th><th style="text-align: right;">Amount</th></tr></thead>';
        html += '<tbody>';
        
        items.forEach(function(item) {
            var qty = parseFloat(item.quantity || 0);
            var price = parseFloat(item.price || 0);
            var amount = qty * price;
            html += '<tr>';
            html += '<td>' + (item.product_name || 'Product') + '</td>';
            html += '<td style="text-align: center;">' + qty + '</td>';
            html += '<td style="text-align: right;">₹' + price.toFixed(2) + '</td>';
            html += '<td style="text-align: right;">₹' + amount.toFixed(2) + '</td>';
            html += '</tr>';
        });
        
        html += '</tbody></table>';
    }
    
    html += '<div class="invoice-summary">';
    html += '<div class="summary-row"><span>Subtotal</span><span style="text-align: right;">₹' + subtotal + '</span></div>';
    html += '<div class="summary-row"><span>Discount</span><span style="text-align: right; color: #27ae60;">-₹' + discount + '</span></div>';
    html += '<div class="summary-row"><span>Tax (GST)</span><span style="text-align: right;">₹' + tax + '</span></div>';
    html += '<div class="summary-row total"><span>TOTAL</span><span style="text-align: right;">₹' + total + '</span></div>';
    html += '</div>';
    
    html += '<div class="invoice-footer">';
    html += '<p>Thank you for your purchase!</p>';
    html += '</div>';
    
    return html;
}

function printInvoice(orderId) {
    var order = null;
    for (var i = 0; i < ordersArray.length; i++) {
        if (ordersArray[i].id === orderId) {
            order = ordersArray[i];
            break;
        }
    }
    
    if (!order) return;

    var subtotal = parseFloat(order.subtotal || 0).toFixed(2);
    var discount = parseFloat(order.discount_amount || 0).toFixed(2);
    var tax = parseFloat(order.tax_amount || 0).toFixed(2);
    var total = parseFloat(order.total || 0).toFixed(2);
    var items = order.items || [];

    var html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Invoice</title><style>';
    html += 'body{font-family:Arial,sans-serif;margin:0;padding:20px;background:#fff}';
    html += '.invoice{max-width:600px;margin:0 auto}';
    html += '.header{text-align:center;margin-bottom:20px;border-bottom:2px solid #667eea;padding-bottom:15px}';
    html += '.header h1{font-size:22px;margin:0;color:#333}';
    html += '.header p{font-size:12px;margin:5px 0 0 0;color:#999}';
    html += '.info{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:15px;font-size:12px}';
    html += '.info-box{margin-bottom:8px}';
    html += '.info-box strong{display:block;color:#333}';
    html += '.info-box span{color:#666}';
    html += '.items-table{width:100%;margin:15px 0;font-size:12px;border-collapse:collapse}';
    html += '.items-table th{background:#f0f0f0;padding:8px;text-align:left;font-weight:600;border-bottom:2px solid #ddd}';
    html += '.items-table td{padding:8px;border-bottom:1px solid #f0f0f0}';
    html += '.amount{text-align:right}';
    html += '.summary{background:#f8f8f8;padding:12px;margin:15px 0;font-size:12px;border-radius:4px}';
    html += '.summary-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:8px}';
    html += '.total-row{border-top:2px solid #667eea;padding-top:8px;margin-top:8px;font-weight:700;font-size:14px;color:#667eea}';
    html += '.footer{text-align:center;margin-top:20px;padding-top:12px;border-top:1px solid #ddd;font-size:11px;color:#999}';
    html += '@media print{body{padding:0}}';
    html += '</style></head><body>';
    html += '<div class="invoice">';
    html += '<div class="header"><h1>B-Plus POS</h1><p>Invoice Receipt</p></div>';
    
    html += '<div class="info">';
    html += '<div class="info-box"><strong>Invoice #:</strong><span>' + order.order_number + '</span></div>';
    html += '<div class="info-box"><strong>Date:</strong><span>' + new Date(order.created_at).toLocaleString() + '</span></div>';
    html += '<div class="info-box"><strong>Cashier:</strong><span>' + (order.cashier_name || 'N/A') + '</span></div>';
    html += '<div class="info-box"><strong>Payment:</strong><span>' + (order.payment_method || 'N/A') + '</span></div>';
    html += '</div>';
    
    if (items && items.length > 0) {
        html += '<table class="items-table">';
        html += '<thead><tr><th>Product</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Price</th><th style="text-align:right;">Amount</th></tr></thead>';
        html += '<tbody>';
        
        items.forEach(function(item) {
            var qty = parseFloat(item.quantity || 0);
            var price = parseFloat(item.price || 0);
            var amount = qty * price;
            html += '<tr>';
            html += '<td>' + (item.product_name || 'Product') + '</td>';
            html += '<td style="text-align:center;">' + qty + '</td>';
            html += '<td style="text-align:right;">₹' + price.toFixed(2) + '</td>';
            html += '<td style="text-align:right;">₹' + amount.toFixed(2) + '</td>';
            html += '</tr>';
        });
        
        html += '</tbody></table>';
    }
    
    html += '<div class="summary">';
    html += '<div class="summary-row"><span>Subtotal</span><span style="text-align:right;">₹' + subtotal + '</span></div>';
    html += '<div class="summary-row"><span>Discount</span><span style="text-align:right;color:#27ae60;">-₹' + discount + '</span></div>';
    html += '<div class="summary-row"><span>Tax (GST)</span><span style="text-align:right;">₹' + tax + '</span></div>';
    html += '<div class="summary-row total-row"><span>TOTAL</span><span style="text-align:right;">₹' + total + '</span></div>';
    html += '</div>';
    
    html += '<div class="footer">';
    html += '<p>Thank you for your purchase!</p>';
    html += '<p>Printed: ' + new Date().toLocaleString() + '</p>';
    html += '</div>';
    
    html += '</div>';
    html += '<script>window.print();</scr' + 'ipt>';
    html += '</body></html>';

    var w = window.open('', '', 'width=900,height=700');
    w.document.write(html);
    w.document.close();
}

function exportCSV() {
    if (!ordersArray || ordersArray.length === 0) {
        alert('No orders to export');
        return;
    }

    var csv = 'Order ID,Cashier,Amount,Payment,Status,Date\n';
    ordersArray.forEach(function(o) {
        csv += '"' + o.order_number + '","' + (o.cashier_name || 'N/A') + '","' + o.total + '","' + (o.payment_method || 'N/A') + '","' + o.order_status + '","' + new Date(o.created_at).toLocaleDateString() + '"\n';
    });

    var blob = new Blob([csv], {type: 'text/csv'});
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = 'orders_' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
    URL.revokeObjectURL(url);
}

document.getElementById('modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

<?php include __DIR__ . '/_footer.php'; ?>
