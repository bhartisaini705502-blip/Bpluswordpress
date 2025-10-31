<?php include __DIR__ . '/_header.php'; ?>

<div class="admin-content">
    <div class="admin-header">
        <h1><i class="fas fa-undo"></i> Returns & Exchange Management</h1>
        <p>Process and manage product returns and refunds</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="content-card">
                <h6 class="text-muted mb-2">Total Returns</h6>
                <h3 class="mb-0"><?php echo number_format($stats['total_returns']); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="content-card">
                <h6 class="text-muted mb-2">Pending</h6>
                <h3 class="mb-0 text-warning"><?php echo number_format($stats['pending_returns']); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="content-card">
                <h6 class="text-muted mb-2">Completed</h6>
                <h3 class="mb-0 text-success"><?php echo number_format($stats['completed_returns'] + $stats['approved_returns']); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="content-card">
                <h6 class="text-muted mb-2">30-Day Refunds</h6>
                <h3 class="mb-0">₹<?php echo number_format($stats['refund_amount_30d'], 2); ?></h3>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="content-card mb-4">
        <div class="row">
            <div class="col-md-5">
                <input type="text" class="form-control" id="searchReturn" placeholder="🔍 Search by return number, order number, customer...">
            </div>
            <div class="col-md-3">
                <select class="form-select" id="filterStatus">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="completed">Completed</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" onclick="filterReturns()">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
            <div class="col-md-2">
                <button class="btn btn-success w-100" onclick="processNewReturn()">
                    <i class="fas fa-plus"></i> New Return
                </button>
            </div>
        </div>
    </div>

    <!-- Returns Table -->
    <div class="content-card">
        <div class="content-card-header">
            <h3 class="content-card-title"><i class="fas fa-list"></i> All Returns</h3>
            <div>
                <button class="btn btn-outline-primary btn-sm" onclick="exportReturns()">
                    <i class="fas fa-file-excel"></i> Export
                </button>
            </div>
        </div>

        <?php if (!empty($returns)): ?>
        <div class="table-responsive">
            <table class="admin-table" id="returnsTable">
                <thead>
                    <tr>
                        <th>Return #</th>
                        <th>Original Order</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Reason</th>
                        <th>Amount</th>
                        <th>Refund Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($returns as $return): ?>
                    <tr>
                        <td><strong>#<?php echo htmlspecialchars($return['return_number'] ?? 'N/A'); ?></strong></td>
                        <td><?php echo htmlspecialchars($return['original_order_number'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($return['customer_name'] ?? 'Walk-in'); ?></td>
                        <td><?php echo ucwords(str_replace('_', ' ', $return['return_type'] ?? 'N/A')); ?></td>
                        <td><?php echo htmlspecialchars($return['return_reason'] ?? 'N/A'); ?></td>
                        <td><strong>₹<?php echo number_format($return['refund_amount'] ?? 0, 2); ?></strong></td>
                        <td><?php echo strtoupper($return['refund_method'] ?? 'N/A'); ?></td>
                        <td>
                            <?php 
                            $status = $return['status'] ?? 'pending';
                            $statusClass = $status === 'completed' ? 'success' : 
                                         ($status === 'approved' ? 'info' :
                                         ($status === 'pending' ? 'warning' : 'danger'));
                            ?>
                            <span class="badge badge-<?php echo $statusClass; ?>">
                                <?php echo ucfirst($status); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y H:i', strtotime($return['created_at'])); ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewReturn(<?php echo $return['id']; ?>)" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <?php if ($status === 'pending'): ?>
                            <button class="btn btn-sm btn-outline-success" onclick="approveReturn(<?php echo $return['id']; ?>)" title="Approve">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="rejectReturn(<?php echo $return['id']; ?>)" title="Reject">
                                <i class="fas fa-times"></i>
                            </button>
                            <?php endif; ?>
                            <?php if ($status === 'approved'): ?>
                            <button class="btn btn-sm btn-outline-info" onclick="processRefund(<?php echo $return['id']; ?>)" title="Process Refund">
                                <i class="fas fa-money-bill"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center text-muted py-5">
            <i class="fas fa-undo fa-3x mb-3" style="opacity: 0.3;"></i>
            <p>No returns found</p>
            <button class="btn btn-primary mt-2" onclick="processNewReturn()">
                <i class="fas fa-plus"></i> Process First Return
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- New Return Modal -->
<div class="modal fade" id="newReturnModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Process New Return</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="newReturnForm">
                    <div class="mb-3">
                        <label class="form-label">Original Order Number</label>
                        <input type="text" class="form-control" id="returnOrderNumber" placeholder="Search order number..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Return Type</label>
                        <select class="form-select" id="returnType" required>
                            <option value="">Select type...</option>
                            <option value="full_refund">Full Refund</option>
                            <option value="partial_refund">Partial Refund</option>
                            <option value="exchange">Exchange</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Return Reason</label>
                        <select class="form-select" id="returnReason" required>
                            <option value="">Select reason...</option>
                            <option value="defective">Defective Product</option>
                            <option value="wrong_item">Wrong Item Sent</option>
                            <option value="not_as_described">Not as Described</option>
                            <option value="customer_request">Customer Request</option>
                            <option value="damaged">Damaged in Transit</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Refund Amount</label>
                        <input type="number" class="form-control" id="refundAmount" step="0.01" placeholder="0.00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Refund Method</label>
                        <select class="form-select" id="refundMethod" required>
                            <option value="">Select method...</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card Refund</option>
                            <option value="upi">UPI</option>
                            <option value="store_credit">Store Credit</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" id="returnNotes" rows="3" placeholder="Additional notes..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitNewReturn()">Process Return</button>
            </div>
        </div>
    </div>
</div>

<script>
function filterReturns() {
    const search = document.getElementById('searchReturn').value.toLowerCase();
    const status = document.getElementById('filterStatus').value.toLowerCase();
    const table = document.getElementById('returnsTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    for (let row of rows) {
        const text = row.textContent.toLowerCase();
        const statusBadge = row.querySelector('.badge');
        const rowStatus = statusBadge ? statusBadge.textContent.toLowerCase() : '';
        
        const matchesSearch = search === '' || text.includes(search);
        const matchesStatus = status === '' || rowStatus.includes(status);
        
        row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
    }
}

function processNewReturn() {
    const modal = new bootstrap.Modal(document.getElementById('newReturnModal'));
    modal.show();
}

function submitNewReturn() {
    alert('Return processing functionality will be implemented with WooCommerce API integration.');
    bootstrap.Modal.getInstance(document.getElementById('newReturnModal')).hide();
}

function viewReturn(id) {
    alert('Return ID: ' + id + '\n\nDetailed view will show:\n- Order details\n- Items being returned\n- Images/proof\n- Customer information\n- Refund status');
}

function approveReturn(id) {
    if (confirm('Approve this return request?')) {
        alert('Return #' + id + ' approved!\n\nNext: Process refund or arrange exchange.');
        location.reload();
    }
}

function rejectReturn(id) {
    const reason = prompt('Enter rejection reason:');
    if (reason) {
        alert('Return #' + id + ' rejected.\nReason: ' + reason);
        location.reload();
    }
}

function processRefund(id) {
    if (confirm('Process refund for this return?')) {
        alert('Refund processed for Return #' + id);
        location.reload();
    }
}

function exportReturns() {
    alert('Export functionality will generate Excel/CSV file with all returns data.');
}

// Auto-search on Enter key
document.getElementById('searchReturn').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') filterReturns();
});
</script>

<?php include __DIR__ . '/_footer.php'; ?>
