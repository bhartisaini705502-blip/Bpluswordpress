<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management - <?= $config['app']['name'] ?></title>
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
        
        .stat-card p {
            color: #6c757d;
            margin: 0;
            font-size: 14px;
        }
        
        .search-filter-bar {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .customers-table {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        .table {
            margin: 0;
        }
        
        .table thead {
            background: #f8f9fa;
        }
        
        .badge-vip {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .badge-regular {
            background: #6c757d;
        }
        
        .action-btns button {
            margin: 0 3px;
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .customer-details-section {
            border-left: 4px solid #667eea;
            padding-left: 15px;
            margin-bottom: 20px;
        }
        
        .order-history-item {
            border-left: 3px solid #e9ecef;
            padding-left: 15px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users"></i> Customer Management</h1>
            <button class="btn btn-primary btn-lg" onclick="showAddCustomerModal()">
                <i class="fas fa-plus"></i> Add New Customer
            </button>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <p>Total Customers</p>
                <h3 id="totalCustomers">0</h3>
            </div>
            <div class="stat-card">
                <p>New This Month</p>
                <h3 id="newCustomers">0</h3>
            </div>
            <div class="stat-card">
                <p>VIP Customers</p>
                <h3 id="vipCustomers">0</h3>
            </div>
            <div class="stat-card">
                <p>Total Loyalty Points</p>
                <h3 id="totalLoyaltyPoints">0</h3>
            </div>
        </div>
        
        <!-- Search & Filter Bar -->
        <div class="search-filter-bar">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" class="form-control" id="searchCustomer" placeholder="🔍 Search by name, email, mobile...">
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-secondary w-100" onclick="searchCustomers()">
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
        
        <!-- Customers Table -->
        <div class="customers-table">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th>Loyalty Points</th>
                        <th>Total Orders</th>
                        <th>Total Spent</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="customersTableBody">
                    <tr>
                        <td colspan="10" class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <div class="pagination-wrapper" id="paginationWrapper"></div>
        </div>
    </div>
    
    <!-- Add/Edit Customer Modal -->
    <div class="modal fade" id="customerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customerModalTitle">Add New Customer</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="customerForm">
                        <input type="hidden" id="customerId">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="firstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="lastName" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="email">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" class="form-control" id="mobile" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" id="address" rows="2"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" id="city">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" id="state">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">PIN Code</label>
                                <input type="text" class="form-control" id="pincode">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="dob">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Anniversary Date</label>
                                <input type="date" class="form-control" id="anniversary">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Loyalty Points</label>
                                <input type="number" class="form-control" id="loyaltyPoints" value="0" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="vip">VIP</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveCustomer()">
                        <i class="fas fa-save"></i> Save Customer
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Customer Details Modal -->
    <div class="modal fade" id="viewCustomerModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Customer Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="customerDetailsBody">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentPage = 1;
        const itemsPerPage = 20;
        let customerModal, viewCustomerModal;
        
        $(document).ready(function() {
            customerModal = new bootstrap.Modal(document.getElementById('customerModal'));
            viewCustomerModal = new bootstrap.Modal(document.getElementById('viewCustomerModal'));
            
            loadCustomers();
            loadStats();
            
            $('#searchCustomer').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    searchCustomers();
                }
            });
        });
        
        function loadStats() {
            $.ajax({
                url: '/api/customers/stats',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#totalCustomers').text(response.data.total || 0);
                        $('#newCustomers').text(response.data.new_this_month || 0);
                        $('#vipCustomers').text(response.data.vip || 0);
                        $('#totalLoyaltyPoints').text(response.data.total_points || 0);
                    }
                }
            });
        }
        
        function loadCustomers(page = 1) {
            currentPage = page;
            const search = $('#searchCustomer').val();
            const status = $('#filterStatus').val();
            
            $.ajax({
                url: '/api/customers',
                method: 'GET',
                data: {
                    page: page,
                    limit: itemsPerPage,
                    search: search,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        renderCustomersTable(response.data);
                        renderPagination(response.pagination);
                    }
                },
                error: function() {
                    $('#customersTableBody').html('<tr><td colspan="10" class="text-center text-danger">Error loading customers</td></tr>');
                }
            });
        }
        
        function renderCustomersTable(customers) {
            const tbody = $('#customersTableBody');
            tbody.empty();
            
            if (customers.length === 0) {
                tbody.html('<tr><td colspan="10" class="text-center">No customers found</td></tr>');
                return;
            }
            
            customers.forEach(customer => {
                const statusBadge = customer.status === 'vip' ? 'badge-vip' : 'badge-regular';
                const row = `
                    <tr>
                        <td>${customer.id}</td>
                        <td>${escapeHtml(customer.first_name)} ${escapeHtml(customer.last_name)}</td>
                        <td>${escapeHtml(customer.email || 'N/A')}</td>
                        <td>${escapeHtml(customer.mobile)}</td>
                        <td><span class="badge ${statusBadge}">${customer.status.toUpperCase()}</span></td>
                        <td>${customer.loyalty_points || 0}</td>
                        <td>${customer.total_orders || 0}</td>
                        <td>₹${formatPrice(customer.total_spent || 0)}</td>
                        <td>${formatDate(customer.created_at)}</td>
                        <td class="action-btns">
                            <button class="btn btn-sm btn-info" onclick="viewCustomer(${customer.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning" onclick="editCustomer(${customer.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteCustomer(${customer.id})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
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
            
            // Previous button
            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadCustomers(${currentPage - 1}); return false;">Previous</a>
            </li>`;
            
            // Page numbers
            for (let i = 1; i <= pagination.total_pages; i++) {
                if (i === 1 || i === pagination.total_pages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" onclick="loadCustomers(${i}); return false;">${i}</a>
                    </li>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }
            
            // Next button
            html += `<li class="page-item ${currentPage === pagination.total_pages ? 'disabled' : ''}">
                <a class="page-link" href="#" onclick="loadCustomers(${currentPage + 1}); return false;">Next</a>
            </li>`;
            
            html += '</ul></nav>';
            wrapper.html(html);
        }
        
        function searchCustomers() {
            loadCustomers(1);
        }
        
        function resetFilters() {
            $('#searchCustomer').val('');
            $('#filterStatus').val('');
            loadCustomers(1);
        }
        
        function showAddCustomerModal() {
            $('#customerModalTitle').text('Add New Customer');
            $('#customerForm')[0].reset();
            $('#customerId').val('');
            customerModal.show();
        }
        
        function editCustomer(id) {
            $.ajax({
                url: `/api/customers/${id}`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        const customer = response.data;
                        $('#customerModalTitle').text('Edit Customer');
                        $('#customerId').val(customer.id);
                        $('#firstName').val(customer.first_name);
                        $('#lastName').val(customer.last_name);
                        $('#email').val(customer.email);
                        $('#mobile').val(customer.mobile);
                        $('#address').val(customer.address);
                        $('#city').val(customer.city);
                        $('#state').val(customer.state);
                        $('#pincode').val(customer.pincode);
                        $('#dob').val(customer.dob);
                        $('#anniversary').val(customer.anniversary);
                        $('#loyaltyPoints').val(customer.loyalty_points);
                        $('#status').val(customer.status);
                        $('#notes').val(customer.notes);
                        customerModal.show();
                    }
                }
            });
        }
        
        function saveCustomer() {
            const customerId = $('#customerId').val();
            const url = customerId ? `/api/customers/${customerId}` : '/api/customers';
            const method = customerId ? 'PUT' : 'POST';
            
            const data = {
                first_name: $('#firstName').val(),
                last_name: $('#lastName').val(),
                email: $('#email').val(),
                mobile: $('#mobile').val(),
                address: $('#address').val(),
                city: $('#city').val(),
                state: $('#state').val(),
                pincode: $('#pincode').val(),
                dob: $('#dob').val(),
                anniversary: $('#anniversary').val(),
                loyalty_points: $('#loyaltyPoints').val(),
                status: $('#status').val(),
                notes: $('#notes').val()
            };
            
            $.ajax({
                url: url,
                method: method,
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(response) {
                    if (response.success) {
                        alert(customerId ? 'Customer updated successfully!' : 'Customer created successfully!');
                        customerModal.hide();
                        loadCustomers(currentPage);
                        loadStats();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error saving customer. Please try again.');
                }
            });
        }
        
        function viewCustomer(id) {
            $('#customerDetailsBody').html('<div class="text-center"><div class="spinner-border text-primary" role="status"></div></div>');
            viewCustomerModal.show();
            
            $.ajax({
                url: `/api/customers/${id}/details`,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        renderCustomerDetails(response.data);
                    }
                }
            });
        }
        
        function renderCustomerDetails(data) {
            const customer = data.customer;
            const orders = data.orders || [];
            
            let html = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="customer-details-section">
                            <h5>Personal Information</h5>
                            <p><strong>Name:</strong> ${escapeHtml(customer.first_name)} ${escapeHtml(customer.last_name)}</p>
                            <p><strong>Email:</strong> ${escapeHtml(customer.email || 'N/A')}</p>
                            <p><strong>Mobile:</strong> ${escapeHtml(customer.mobile)}</p>
                            <p><strong>DOB:</strong> ${customer.dob || 'N/A'}</p>
                            <p><strong>Anniversary:</strong> ${customer.anniversary || 'N/A'}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="customer-details-section">
                            <h5>Address</h5>
                            <p>${escapeHtml(customer.address || 'N/A')}</p>
                            <p>${escapeHtml(customer.city || '')} ${escapeHtml(customer.state || '')}</p>
                            <p>${escapeHtml(customer.pincode || '')}</p>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="customer-details-section">
                            <h5>Account Status</h5>
                            <p><strong>Status:</strong> <span class="badge bg-primary">${customer.status.toUpperCase()}</span></p>
                            <p><strong>Loyalty Points:</strong> ${customer.loyalty_points || 0}</p>
                            <p><strong>Total Orders:</strong> ${customer.total_orders || 0}</p>
                            <p><strong>Total Spent:</strong> ₹${formatPrice(customer.total_spent || 0)}</p>
                            <p><strong>Member Since:</strong> ${formatDate(customer.created_at)}</p>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h5>Recent Orders</h5>
                        <div id="orderHistory">
            `;
            
            if (orders.length === 0) {
                html += '<p class="text-muted">No orders yet</p>';
            } else {
                orders.forEach(order => {
                    html += `
                        <div class="order-history-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Order #${order.order_number}</strong><br>
                                    <small>${formatDate(order.order_date)}</small>
                                </div>
                                <div class="text-end">
                                    <strong>₹${formatPrice(order.total)}</strong><br>
                                    <span class="badge bg-success">${order.payment_method}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }
            
            html += '</div></div></div>';
            
            if (customer.notes) {
                html += `
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <div class="customer-details-section">
                                <h5>Notes</h5>
                                <p>${escapeHtml(customer.notes)}</p>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            $('#customerDetailsBody').html(html);
        }
        
        function deleteCustomer(id) {
            if (!confirm('Are you sure you want to delete this customer? This action cannot be undone.')) {
                return;
            }
            
            $.ajax({
                url: `/api/customers/${id}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        alert('Customer deleted successfully');
                        loadCustomers(currentPage);
                        loadStats();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error deleting customer');
                }
            });
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text ? String(text).replace(/[&<>"']/g, m => map[m]) : '';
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
