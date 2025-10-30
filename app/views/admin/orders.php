<?php include __DIR__ . '/_header.php'; ?>

<div class="admin-content">
    <div class="admin-header">
        <h1><i class="fas fa-receipt"></i> Order Management</h1>
        <p>View and manage all POS orders</p>
    </div>

    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title"><i class="fas fa-list"></i> All Orders</h3>
            <div>
                <button class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <button class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-excel"></i> Export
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
                    <tr>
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

<?php include __DIR__ . '/_footer.php'; ?>
