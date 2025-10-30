<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Returns & Exchange Management - <?= $config['app']['name'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .content-wrapper {
            padding: 30px;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .stat-card h3 {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
            margin: 10px 0;
        }
        
        .search-filter-bar {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .returns-table {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .badge-pending { background: #ffc107; }
        .badge-approved { background: #28a745; }
        .badge-completed { background: #17a2b8; }
        .badge-rejected { background: #dc3545; }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-undo"></i> Returns & Exchange Management</h1>
            <button class="btn btn-primary btn-lg" onclick="window.location.href='/pos'">
                <i class="fas fa-arrow-left"></i> Back to POS
            </button>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card">
                <p>Total Returns</p>
                <h3 id="totalReturns">0</h3>
            </div>
            <div class="stat-card">
                <p>Pending</p>
                <h3 id="pendingReturns">0</h3>
            </div>
            <div class="stat-card">
                <p>Completed</p>
                <h3 id="completedReturns">0</h3>
            </div>
            <div class="stat-card">
                <p>30-Day Refunds</p>
                <h3 id="refundAmount30d">₹0</h3>
            </div>
        </div>
        
        <div class="search-filter-bar">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" class="form-control" id="searchReturn" placeholder="🔍 Search by return number, order number...">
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
                    <button class="btn btn-secondary w-100" onclick="searchReturns()">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>
        
        <div class="returns-table">
            <table class="table table-hover">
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
                <tbody id="returnsTableBody">
                    <tr>
                        <td colspan="10" class="text-center">
                            <div class="spinner-border text-primary" role="status"></div>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="pagination-wrapper" id="paginationWrapper"></div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentPage = 1;
        const itemsPerPage = 20;
        
        $(document).ready(function() {
            loadReturns();
            loadStats();
            
            $('#searchReturn').on('keyup', function(e) {
                if (e.key === 'Enter') searchReturns();
            });
        });
        
        function loadStats() {
            $.ajax({
                url: '/api/returns/stats',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#totalReturns').text(response.data.total_returns || 0);
                        $('#pendingReturns').text(response.data.pending_returns || 0);
                        $('#completedReturns').text(response.data.completed_returns || 0);
                        $('#refundAmount30d').text('₹' + formatPrice(response.data.refund_amount_30d || 0));
                    }
                }
            });
        }
        
        function loadReturns(page = 1) {
            currentPage = page;
            const search = $('#searchReturn').val();
            const status = $('#filterStatus').val();
            
            $.ajax({
                url: '/api/returns',
                method: 'GET',
                data: { page, limit: itemsPerPage, search, status },
                success: function(response) {
                    if (response.success) {
                        renderReturnsTable(response.data);
                        renderPagination(response.pagination);
                    }
                },
                error: function() {
                    $('#returnsTableBody').html('<tr><td colspan="10" class="text-center text-danger">Error loading returns</td></tr>');
                }
            });
        }
        
        function renderReturnsTable(returns) {
            const tbody = $('#returnsTableBody');
            tbody.empty();
            
            if (returns.length === 0) {
                tbody.html('<tr><td colspan="10" class="text-center">No returns found</td></tr>');
                return;
            }
            
            returns.forEach(ret => {
                const statusClass = 'badge-' + ret.status;
                const row = `
                    <tr>
                        <td><strong>${ret.return_number}</strong></td>
                        <td>${ret.original_order_number || 'N/A'}</td>
                        <td>${ret.customer_name || 'Walk-in'}</td>
                        <td>${ret.return_type.replace('_', ' ').toUpperCase()}</td>
                        <td>${ret.return_reason}</td>
                        <td>₹${formatPrice(ret.refund_amount)}</td>
                        <td>${ret.refund_method.toUpperCase()}</td>
                        <td><span class="badge ${statusClass}">${ret.status.toUpperCase()}</span></td>
                        <td>${formatDate(ret.created_at)}</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewReturn(${ret.id})" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${ret.status === 'pending' ? `
                            <button class="btn btn-sm btn-success" onclick="approveReturn(${ret.id})" title="Approve">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="rejectReturn(${ret.id})" title="Reject">
                                <i class="fas fa-times"></i>
                            </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        }
        
        function renderPagination(pagination) {
            const wrapper = $('#paginationWrapper');
            wrapper.empty();
            
            if (!pagination || pagination.total_pages <= 1) return;
            
            let html = '<nav><ul class="pagination">';
            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadReturns(${currentPage - 1}); return false;">Previous</a>
            </li>`;
            
            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === 1 || i === pagination.total_pages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="loadReturns(${i}); return false;">${i}</a>
                    </li>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }
            
            html += `<li class="page-item ${currentPage === pagination.total_pages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadReturns(${currentPage + 1}); return false;">Next</a>
            </li></ul></nav>`;
            
            wrapper.html(html);
        }
        
        function searchReturns() {
            loadReturns(1);
        }
        
        function resetFilters() {
            $('#searchReturn').val('');
            $('#filterStatus').val('');
            loadReturns(1);
        }
        
        function viewReturn(id) {
            window.location.href = '/admin/returns/view/' + id;
        }
        
        function approveReturn(id) {
            if (!confirm('Approve this return?')) return;
            updateReturnStatus(id, 'approved');
        }
        
        function rejectReturn(id) {
            const notes = prompt('Rejection reason:');
            if (!notes) return;
            updateReturnStatus(id, 'rejected', notes);
        }
        
        function updateReturnStatus(id, status, notes = null) {
            $.ajax({
                url: `/api/returns/${id}/status`,
                method: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({ status, notes }),
                success: function(response) {
                    if (response.success) {
                        alert('Return status updated');
                        loadReturns(currentPage);
                        loadStats();
                    }
                },
                error: function() {
                    alert('Error updating return status');
                }
            });
        }
        
        function formatPrice(price) {
            return parseFloat(price || 0).toFixed(2);
        }
        
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
        }
    </script>
</body>
</html>
