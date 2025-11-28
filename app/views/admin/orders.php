<?php include __DIR__ . '/_header.php'; ?>

<style>
    .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
    .title { font-size: 28px; font-weight: bold; color: #333; }
    .btn { padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; font-weight: 600; transition: 0.3s; }
    .btn-primary { background: #667eea; color: white; }
    .btn-primary:hover { background: #5568d3; }
    .btn-secondary { background: #f0f0f0; color: #333; border: 1px solid #ddd; }
    .btn-secondary:hover { background: #e0e0e0; }
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px; }
    .stat { background: white; padding: 15px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
    .stat-label { font-size: 12px; color: #999; margin-bottom: 8px; }
    .stat-value { font-size: 24px; font-weight: bold; color: #667eea; }
    .table-card { background: white; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); overflow: hidden; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #f5f5f5; padding: 12px; text-align: left; font-weight: 600; font-size: 12px; color: #666; }
    td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
    tr:hover { background: #f9f9f9; }
    .order-id { font-weight: bold; color: #667eea; }
    .badge { display: inline-block; padding: 4px 8px; border-radius: 3px; font-size: 11px; font-weight: 600; }
    .badge-completed { background: #d4edda; color: #155724; }
    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-held { background: #d1ecf1; color: #0c5460; }
    .actions { display: flex; gap: 5px; }
    .btn-action { width: 32px; height: 32px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
    .btn-view { background: #e3f2fd; color: #1976d2; }
    .btn-view:hover { background: #1976d2; color: white; }
    .btn-print { background: #f3e5f5; color: #7b1fa2; }
    .btn-print:hover { background: #7b1fa2; color: white; }
    .empty { text-align: center; padding: 40px; color: #999; }
</style>

<div class="container">
    <div class="header">
        <div class="title">Order Management</div>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-secondary" onclick="location.reload()">Refresh</button>
            <button class="btn btn-primary" onclick="downloadCSV()">Export CSV</button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value" id="stat-total">0</div>
        </div>
        <div class="stat">
            <div class="stat-label">Today's Orders</div>
            <div class="stat-value" id="stat-today">0</div>
        </div>
        <div class="stat">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value" id="stat-revenue">₹0</div>
        </div>
        <div class="stat">
            <div class="stat-label">Completed</div>
            <div class="stat-value" id="stat-completed">0</div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="table-card">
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
            <tbody id="orders-tbody">
                <tr><td colspan="7" class="empty">Loading orders...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div id="orderModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;">
    <div style="background: white; border-radius: 8px; padding: 30px; max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0;">Order #<span id="modal-order-num"></span></h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 24px; cursor: pointer;">×</button>
        </div>
        <div id="modal-content"></div>
        <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
            <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            <button class="btn btn-primary" onclick="printFromModal()">Print</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
var ordersData = [];
var currentOrder = null;

$(document).ready(function() {
    loadOrders();
});

function loadOrders() {
    // Direct data from server
    ordersData = <?php echo json_encode($orders ?? []); ?>;
    renderTable();
    updateStats();
}

function renderTable() {
    const tbody = document.getElementById('orders-tbody');
    
    if (!ordersData || ordersData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="empty">No orders found</td></tr>';
        return;
    }

    let html = '';
    ordersData.forEach(order => {
        const status = order.order_status || 'pending';
        const badgeClass = 'badge-' + status;
        const date = new Date(order.created_at).toLocaleString();
        const cashier = order.cashier_name || 'N/A';
        const payment = order.payment_method || 'N/A';
        const amount = parseFloat(order.total || 0).toFixed(2);
        
        html += `
            <tr>
                <td><span class="order-id">#${order.order_number}</span></td>
                <td>${cashier}</td>
                <td><strong>₹${amount}</strong></td>
                <td>${payment}</td>
                <td><span class="badge ${badgeClass}">${status.toUpperCase()}</span></td>
                <td>${date}</td>
                <td style="text-align: center;">
                    <div class="actions">
                        <button class="btn-action btn-view" onclick="viewOrder(${order.id})" title="View">👁️</button>
                        <button class="btn-action btn-print" onclick="printOrder(${order.id})" title="Print">🖨️</button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function updateStats() {
    const today = new Date().toDateString();
    let todayCount = 0;
    let revenue = 0;
    let completed = 0;

    ordersData.forEach(order => {
        revenue += parseFloat(order.total || 0);
        if (new Date(order.created_at).toDateString() === today) {
            todayCount++;
        }
        if (order.order_status === 'completed') {
            completed++;
        }
    });

    document.getElementById('stat-total').textContent = ordersData.length;
    document.getElementById('stat-today').textContent = todayCount;
    document.getElementById('stat-revenue').textContent = '₹' + revenue.toFixed(2);
    document.getElementById('stat-completed').textContent = completed;
}

function viewOrder(orderId) {
    currentOrder = ordersData.find(o => o.id === orderId);
    if (!currentOrder) return;

    document.getElementById('modal-order-num').textContent = currentOrder.order_number;
    
    const html = `
        <div style="margin-bottom: 15px;">
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 15px; margin-bottom: 10px;">
                <strong>Cashier:</strong>
                <span>${currentOrder.cashier_name || 'N/A'}</span>
            </div>
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 15px; margin-bottom: 10px;">
                <strong>Date:</strong>
                <span>${new Date(currentOrder.created_at).toLocaleString()}</span>
            </div>
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 15px; margin-bottom: 10px;">
                <strong>Payment:</strong>
                <span>${currentOrder.payment_method || 'N/A'}</span>
            </div>
            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 15px;">
                <strong>Status:</strong>
                <span class="badge badge-${currentOrder.order_status}">${(currentOrder.order_status || 'pending').toUpperCase()}</span>
            </div>
        </div>
        <hr style="margin: 15px 0;">
        <div>
            <strong style="display: block; margin-bottom: 10px;">Financial Summary:</strong>
            <div style="background: #f9f9f9; padding: 10px; border-radius: 4px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 8px;">
                    <span>Subtotal:</span>
                    <span>₹${parseFloat(currentOrder.subtotal || 0).toFixed(2)}</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 8px;">
                    <span>Discount:</span>
                    <span style="color: #27ae60;">-₹${parseFloat(currentOrder.discount_amount || 0).toFixed(2)}</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 8px;">
                    <span>Tax:</span>
                    <span>₹${parseFloat(currentOrder.tax_amount || 0).toFixed(2)}</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; border-top: 2px solid #ddd; padding-top: 8px; margin-top: 8px; font-weight: bold; font-size: 16px; color: #667eea;">
                    <span>Total:</span>
                    <span>₹${parseFloat(currentOrder.total || 0).toFixed(2)}</span>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('modal-content').innerHTML = html;
    document.getElementById('orderModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('orderModal').style.display = 'none';
    currentOrder = null;
}

function printFromModal() {
    if (currentOrder) {
        printOrder(currentOrder.id);
    }
}

function printOrder(orderId) {
    const order = ordersData.find(o => o.id === orderId);
    if (!order) return;

    const receipt = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt</title>
            <style>
                body { font-family: monospace; margin: 20px; background: #fff; }
                .receipt { max-width: 400px; margin: 0 auto; }
                .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px; }
                .header h2 { margin: 0; font-size: 18px; }
                .info { font-size: 12px; margin-bottom: 15px; }
                .info-line { display: flex; justify-content: space-between; margin: 3px 0; }
                .summary { border: 2px solid #000; padding: 10px; margin: 15px 0; }
                .summary-line { display: flex; justify-content: space-between; margin: 5px 0; font-size: 13px; }
                .total-line { border-top: 1px solid #000; padding-top: 8px; font-weight: bold; font-size: 14px; }
                .footer { text-align: center; margin-top: 15px; font-size: 11px; }
            </style>
        </head>
        <body>
            <div class="receipt">
                <div class="header">
                    <h2>B-Plus POS</h2>
                    <p style="margin: 5px 0;">Receipt</p>
                </div>
                <div class="info">
                    <div class="info-line"><strong>Order #:</strong> <span>${order.order_number}</span></div>
                    <div class="info-line"><strong>Date:</strong> <span>${new Date(order.created_at).toLocaleString()}</span></div>
                    <div class="info-line"><strong>Cashier:</strong> <span>${order.cashier_name || 'N/A'}</span></div>
                    <div class="info-line"><strong>Payment:</strong> <span>${order.payment_method || 'N/A'}</span></div>
                </div>
                <div class="summary">
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span>₹${parseFloat(order.subtotal || 0).toFixed(2)}</span>
                    </div>
                    <div class="summary-line">
                        <span>Discount</span>
                        <span>-₹${parseFloat(order.discount_amount || 0).toFixed(2)}</span>
                    </div>
                    <div class="summary-line">
                        <span>Tax</span>
                        <span>₹${parseFloat(order.tax_amount || 0).toFixed(2)}</span>
                    </div>
                    <div class="summary-line total-line">
                        <span>TOTAL</span>
                        <span>₹${parseFloat(order.total || 0).toFixed(2)}</span>
                    </div>
                </div>
                <div class="footer">
                    <p>Thank you for your purchase!</p>
                    <p>Printed: ${new Date().toLocaleString()}</p>
                </div>
            </div>
            <script>window.print();</script>
        </body>
        </html>
    `;

    const win = window.open('', '', 'width=800,height=600');
    win.document.write(receipt);
    win.document.close();
}

function downloadCSV() {
    if (!ordersData || ordersData.length === 0) {
        alert('No orders to export');
        return;
    }

    let csv = 'Order ID,Cashier,Amount,Payment,Status,Date\n';
    ordersData.forEach(order => {
        csv += `"${order.order_number}","${order.cashier_name || 'N/A'}","${order.total}","${order.payment_method || 'N/A'}","${order.order_status}","${new Date(order.created_at).toLocaleDateString()}"\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'orders.csv';
    link.click();
    URL.revokeObjectURL(url);
}

// Close modal when clicking outside
document.getElementById('orderModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

<?php include __DIR__ . '/_footer.php'; ?>
