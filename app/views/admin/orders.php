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
                            <button class="btn btn-sm btn-outline-primary" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" title="Print Receipt">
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

<script>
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
