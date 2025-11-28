<?php include __DIR__ . '/_header.php'; ?>

<style>
    * { box-sizing: border-box; }
    body { margin: 0; padding: 0; }
    
    .orders-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
        background: #f5f5f5;
        min-height: 100vh;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .title {
        font-size: 32px;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .header-btns {
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #667eea;
        color: white;
    }

    .btn-primary:hover {
        background: #5568d3;
    }

    .btn-secondary {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
    }

    .btn-secondary:hover {
        background: #f5f5f5;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        border-left: 4px solid #667eea;
    }

    .stat-label {
        font-size: 11px;
        color: #999;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #667eea;
    }

    .table-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: #f9f9f9;
    }

    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        border-bottom: 2px solid #e0e0e0;
    }

    td {
        padding: 14px 15px;
        color: #333;
        border-bottom: 1px solid #f0f0f0;
    }

    tbody tr:hover {
        background: #f9f9f9;
    }

    .order-num {
        font-weight: 700;
        color: #667eea;
        font-size: 14px;
    }

    .badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 3px;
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

    .actions {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .btn-view {
        background: #e8f4f8;
        color: #0288d1;
    }

    .btn-view:hover {
        background: #0288d1;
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

    .empty-msg {
        text-align: center;
        padding: 50px 20px;
        color: #999;
    }

    .empty-msg i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 15px;
    }

    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 8px;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 5px 30px rgba(0,0,0,0.3);
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 20px;
        border-bottom: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 18px;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 28px;
        cursor: pointer;
        padding: 0;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        opacity: 0.8;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #e0e0e0;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .detail-row {
        display: grid;
        grid-template-columns: 120px 1fr;
        gap: 15px;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-row:last-of-type {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #333;
    }

    .detail-value {
        color: #666;
    }

    .summary-box {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 5px;
        margin-top: 15px;
    }

    .summary-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        margin-bottom: 10px;
        font-size: 13px;
    }

    .summary-row:last-child {
        border-top: 2px solid #ddd;
        padding-top: 10px;
        margin-top: 10px;
        font-weight: 700;
        font-size: 15px;
        color: #667eea;
    }
</style>

<div class="orders-container">
    <!-- Header -->
    <div class="header">
        <h1 class="title">Order Management</h1>
        <div class="header-btns">
            <button class="btn btn-secondary" onclick="location.reload()">↻ Refresh</button>
            <button class="btn btn-primary" onclick="exportCSV()">⬇ Export CSV</button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Orders</div>
            <div class="stat-value" id="total-orders">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Today Orders</div>
            <div class="stat-value" id="today-orders">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Revenue</div>
            <div class="stat-value" id="total-revenue">₹0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Completed</div>
            <div class="stat-value" id="completed-orders">0</div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <div class="table-wrapper">
            <table id="orders-table">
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
                <tbody id="tbody">
                    <tr>
                        <td colspan="7" class="empty-msg">Loading orders...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Order #<span id="modal-order-id"></span></h3>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body" id="modal-body"></div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal()">Close</button>
            <button class="btn btn-primary" onclick="printOrder()">Print Receipt</button>
        </div>
    </div>
</div>

<script>
    let orders = [];
    let currentOrder = null;

    document.addEventListener('DOMContentLoaded', function() {
        loadOrders();
    });

    function loadOrders() {
        try {
            orders = <?php echo json_encode($orders ?? []); ?>;
            renderTable();
            updateStats();
        } catch (e) {
            console.error('Error loading orders:', e);
            document.getElementById('tbody').innerHTML = '<tr><td colspan="7" class="empty-msg"><i class="fas fa-exclamation-triangle"></i><p>Error loading orders</p></td></tr>';
        }
    }

    function renderTable() {
        const tbody = document.getElementById('tbody');
        
        if (!orders || orders.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-msg"><i class="fas fa-inbox"></i><p>No orders found</p></td></tr>';
            return;
        }

        let html = '';
        orders.forEach(order => {
            const id = order.id || 0;
            const num = order.order_number || 'N/A';
            const cashier = order.cashier_name || 'N/A';
            const amount = parseFloat(order.total || 0).toFixed(2);
            const payment = order.payment_method || 'N/A';
            const status = (order.order_status || 'pending').toLowerCase();
            const date = new Date(order.created_at).toLocaleString();

            html += `<tr>
                <td><span class="order-num">#${num}</span></td>
                <td>${cashier}</td>
                <td><strong>₹${amount}</strong></td>
                <td>${payment}</td>
                <td><span class="badge badge-${status}">${status.toUpperCase()}</span></td>
                <td>${date}</td>
                <td style="text-align: center;">
                    <div class="actions">
                        <button class="action-btn btn-view" onclick="viewOrder(${id})" title="View">👁️</button>
                        <button class="action-btn btn-print" onclick="printReceipt(${id})" title="Print">🖨️</button>
                    </div>
                </td>
            </tr>`;
        });
        
        tbody.innerHTML = html;
    }

    function updateStats() {
        const today = new Date().toDateString();
        let todayCount = 0;
        let revenue = 0;
        let completed = 0;

        orders.forEach(o => {
            const amt = parseFloat(o.total || 0);
            revenue += amt;
            
            if (new Date(o.created_at).toDateString() === today) {
                todayCount++;
            }
            
            if ((o.order_status || '').toLowerCase() === 'completed') {
                completed++;
            }
        });

        document.getElementById('total-orders').textContent = orders.length;
        document.getElementById('today-orders').textContent = todayCount;
        document.getElementById('total-revenue').textContent = '₹' + revenue.toFixed(2);
        document.getElementById('completed-orders').textContent = completed;
    }

    function viewOrder(id) {
        currentOrder = orders.find(o => o.id === id);
        if (!currentOrder) return;

        document.getElementById('modal-order-id').textContent = currentOrder.order_number || 'N/A';

        const subtotal = parseFloat(currentOrder.subtotal || 0).toFixed(2);
        const discount = parseFloat(currentOrder.discount_amount || 0).toFixed(2);
        const tax = parseFloat(currentOrder.tax_amount || 0).toFixed(2);
        const total = parseFloat(currentOrder.total || 0).toFixed(2);

        const html = `
            <div class="detail-row">
                <span class="detail-label">Cashier:</span>
                <span class="detail-value">${currentOrder.cashier_name || 'N/A'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">${new Date(currentOrder.created_at).toLocaleString()}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment:</span>
                <span class="detail-value">${currentOrder.payment_method || 'N/A'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value"><span class="badge badge-${(currentOrder.order_status || 'pending').toLowerCase()}">${(currentOrder.order_status || 'pending').toUpperCase()}</span></span>
            </div>

            <h4 style="margin: 20px 0 15px 0;">Financial Summary</h4>
            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>₹${subtotal}</span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <span style="color: #27ae60;">-₹${discount}</span>
                </div>
                <div class="summary-row">
                    <span>Tax</span>
                    <span>₹${tax}</span>
                </div>
                <div class="summary-row">
                    <span>TOTAL</span>
                    <span>₹${total}</span>
                </div>
            </div>
        `;

        document.getElementById('modal-body').innerHTML = html;
        document.getElementById('modal').classList.add('active');
    }

    function closeModal() {
        document.getElementById('modal').classList.remove('active');
        currentOrder = null;
    }

    function printReceipt(id) {
        const order = id ? orders.find(o => o.id === id) : currentOrder;
        if (!order) return;

        const subtotal = parseFloat(order.subtotal || 0).toFixed(2);
        const discount = parseFloat(order.discount_amount || 0).toFixed(2);
        const tax = parseFloat(order.tax_amount || 0).toFixed(2);
        const total = parseFloat(order.total || 0).toFixed(2);

        const receipt = `<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Receipt</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: 'Courier New', monospace; background: white; padding: 20px; }
        .receipt { max-width: 400px; margin: 0 auto; }
        .header { text-align: center; border-bottom: 2px solid black; padding-bottom: 10px; margin-bottom: 15px; }
        .header h1 { font-size: 20px; margin-bottom: 5px; }
        .info { font-size: 12px; margin-bottom: 15px; }
        .info-row { display: flex; justify-content: space-between; margin: 3px 0; }
        .section { border: 2px solid black; padding: 10px; margin: 15px 0; }
        .section-row { display: flex; justify-content: space-between; margin: 5px 0; font-size: 13px; }
        .total { border-top: 1px solid black; padding-top: 8px; font-weight: bold; font-size: 15px; }
        .footer { text-align: center; margin-top: 15px; font-size: 11px; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>B-Plus POS</h1>
            <p>Receipt</p>
        </div>
        
        <div class="info">
            <div class="info-row"><strong>Order #:</strong> <span>${order.order_number}</span></div>
            <div class="info-row"><strong>Date:</strong> <span>${new Date(order.created_at).toLocaleString()}</span></div>
            <div class="info-row"><strong>Cashier:</strong> <span>${order.cashier_name || 'N/A'}</span></div>
            <div class="info-row"><strong>Payment:</strong> <span>${order.payment_method || 'N/A'}</span></div>
        </div>
        
        <div class="section">
            <div class="section-row">
                <span>Subtotal</span>
                <span>₹${subtotal}</span>
            </div>
            <div class="section-row">
                <span>Discount</span>
                <span>-₹${discount}</span>
            </div>
            <div class="section-row">
                <span>Tax</span>
                <span>₹${tax}</span>
            </div>
            <div class="section-row total">
                <span>TOTAL</span>
                <span>₹${total}</span>
            </div>
        </div>
        
        <div class="footer">
            <p>Thank you for your purchase!</p>
            <p>Printed: ${new Date().toLocaleString()}</p>
        </div>
    </div>
    <script>window.print();</script>
</body>
</html>`;

        const win = window.open('', '', 'width=800,height=600');
        if (win) {
            win.document.write(receipt);
            win.document.close();
        } else {
            alert('Print window blocked. Please check browser settings.');
        }
    }

    function printOrder() {
        if (currentOrder) {
            printReceipt(currentOrder.id);
        }
    }

    function exportCSV() {
        if (!orders || orders.length === 0) {
            alert('No orders to export');
            return;
        }

        let csv = 'Order ID,Cashier,Amount,Payment,Status,Date\n';
        orders.forEach(o => {
            csv += `"${o.order_number || 'N/A'}","${o.cashier_name || 'N/A'}","${o.total || 0}","${o.payment_method || 'N/A'}","${o.order_status || 'pending'}","${new Date(o.created_at).toLocaleDateString()}"\n`;
        });

        const blob = new Blob([csv], { type: 'text/csv' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'orders_' + new Date().toISOString().split('T')[0] + '.csv';
        a.click();
        URL.revokeObjectURL(url);
    }

    // Close modal when clicking overlay
    document.getElementById('modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
</script>

<?php include __DIR__ . '/_footer.php'; ?>
