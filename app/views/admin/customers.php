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
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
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
        
        .customers-table-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow-x: auto;
        }
        
        .table-responsive {
            min-height: 400px;
        }
        
        .table thead {
            background: #f8f9fa;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .badge-customer {
            background: #17a2b8;
        }
        
        .action-btns {
            white-space: nowrap;
        }
        
        .action-btns .btn {
            margin: 0 2px;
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
        
        .pagination-wrapper {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .pagination {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(40px, 1fr));
            gap: 4px;
            max-width: 100%;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        .pagination .page-item {
            display: inline-block;
            width: 100%;
        }
        
        .pagination .page-link {
            display: block;
            padding: 6px 8px !important;
            text-align: center;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .content-wrapper {
                padding: 15px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr 1fr;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-card h3 {
                font-size: 24px;
            }
            
            .search-filter-bar {
                padding: 15px;
            }
            
            .table {
                font-size: 13px;
            }
            
            .action-btns .btn {
                padding: 4px 8px;
                font-size: 11px;
            }
            
            .hide-mobile {
                display: none !important;
            }
        }
        
        @media (max-width: 480px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }
        }
        
        .loading-spinner {
            text-align: center;
            padding: 40px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 64px;
            color: #dee2e6;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../components/navbar.php'; ?>
    
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h1><i class="fas fa-users"></i> Customer Management</h1>
            <button class="btn btn-primary btn-lg" onclick="showAddCustomerModal()">
                <i class="fas fa-plus"></i> Add New Customer
            </button>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <p><i class="fas fa-users"></i> Total Customers</p>
                <h3 id="totalCustomers">0</h3>
            </div>
            <div class="stat-card">
                <p><i class="fas fa-user-plus"></i> New This Month</p>
                <h3 id="newCustomers">0</h3>
            </div>
            <div class="stat-card">
                <p><i class="fas fa-star"></i> VIP Customers</p>
                <h3 id="vipCustomers">0</h3>
            </div>
            <div class="stat-card">
                <p><i class="fas fa-coins"></i> Loyalty Points</p>
                <h3 id="totalPoints">0</h3>
            </div>
        </div>
        
        <!-- Search & Filter Bar -->
        <div class="search-filter-bar">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchCustomer" 
                               placeholder="Search by name, email, phone, or username...">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" onclick="searchCustomers()">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Customers Table -->
        <div class="customers-table-card">
            <div id="loadingIndicator" class="loading-spinner" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading customers...</p>
            </div>
            
            <div id="customersTableContainer">
                <div class="table-responsive">
                    <table class="table table-hover" id="customersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th class="hide-mobile">Email</th>
                                <th>Phone</th>
                                <th class="hide-mobile">City</th>
                                <th class="hide-mobile">Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customersTableBody">
                            <tr>
                                <td colspan="7" class="text-center text-muted">Loading customers...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="pagination-wrapper" id="paginationWrapper"></div>
            </div>
        </div>
    </div>
    
    <!-- Add Customer Modal -->
    <div class="modal fade" id="addCustomerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> Add New Customer</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addCustomerForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="addFirstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="addLastName" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="addEmail" required>
                                <small class="text-muted">Will be used as username</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" class="form-control" id="addMobile" required 
                                       pattern="[0-9]{10}" maxlength="10" placeholder="10-digit number">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" id="addAddress" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" id="addCity">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" id="addState">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" class="form-control" id="addPincode" maxlength="6">
                            </div>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Customer will be created in WordPress with 'customer' role
                        </div>
                        <div id="addCustomerError" class="alert alert-danger" style="display: none;"></div>
                        <div id="addCustomerSuccess" class="alert alert-success" style="display: none;"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveNewCustomer()">
                        <i class="fas fa-save"></i> Save Customer
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Edit Customer Modal -->
    <div class="modal fade" id="editCustomerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Customer</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editCustomerForm">
                        <input type="hidden" id="editCustomerId">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="editFirstName" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="editLastName" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="editEmail" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" class="form-control" id="editMobile" required 
                                       pattern="[0-9]{10}" maxlength="10">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" id="editAddress" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" id="editCity">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" id="editState">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" class="form-control" id="editPincode" maxlength="6">
                            </div>
                        </div>
                        <div id="editCustomerError" class="alert alert-danger" style="display: none;"></div>
                        <div id="editCustomerSuccess" class="alert alert-success" style="display: none;"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="updateCustomer()">
                        <i class="fas fa-save"></i> Update Customer
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Customer Modal -->
    <div class="modal fade" id="viewCustomerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user"></i> Customer Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="viewCustomerBody">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let currentPage = 1;
        let currentSearch = '';
        const itemsPerPage = 20;
        
        $(document).ready(function() {
            loadStats();
            loadCustomers();
            
            // Enter key search
            $('#searchCustomer').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    searchCustomers();
                }
            });
        });
        
        // Load statistics
        function loadStats() {
            $.ajax({
                url: '/api/customers/stats',
                success: function(response) {
                    if (response.success) {
                        const stats = response.stats;
                        $('#totalCustomers').text(stats.total || 0);
                        $('#newCustomers').text(stats.new_this_month || 0);
                        $('#vipCustomers').text(stats.vip || 0);
                        $('#totalPoints').text((stats.total_points || 0).toLocaleString());
                    }
                },
                error: function() {
                    console.error('Failed to load stats');
                }
            });
        }
        
        // Load customers with pagination
        function loadCustomers(page = 1) {
            currentPage = page;
            $('#loadingIndicator').show();
            $('#customersTableBody').html('<tr><td colspan="7" class="text-center">Loading...</td></tr>');
            
            const offset = (page - 1) * itemsPerPage;
            
            $.ajax({
                url: '/api/customers',
                data: {
                    limit: itemsPerPage,
                    offset: offset,
                    search: currentSearch
                },
                success: function(response) {
                    $('#loadingIndicator').hide();
                    
                    if (response.success) {
                        displayCustomers(response.customers);
                        displayPagination(response.total, page);
                    } else {
                        $('#customersTableBody').html('<tr><td colspan="7" class="text-center text-danger">Error loading customers</td></tr>');
                    }
                },
                error: function() {
                    $('#loadingIndicator').hide();
                    $('#customersTableBody').html('<tr><td colspan="7" class="text-center text-danger">Failed to load customers</td></tr>');
                }
            });
        }
        
        // Display customers in table
        function displayCustomers(customers) {
            const tbody = $('#customersTableBody');
            tbody.empty();
            
            if (customers.length === 0) {
                tbody.html(`
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <h5>No Customers Found</h5>
                                <p>Try adjusting your search or add a new customer</p>
                            </div>
                        </td>
                    </tr>
                `);
                return;
            }
            
            customers.forEach(customer => {
                const joinDate = new Date(customer.created_at).toLocaleDateString();
                
                tbody.append(`
                    <tr>
                        <td>${customer.id}</td>
                        <td>
                            <strong>${escapeHtml(customer.name || customer.first_name + ' ' + customer.last_name)}</strong>
                            <br><small class="text-muted">${escapeHtml(customer.username || '')}</small>
                        </td>
                        <td class="hide-mobile">${escapeHtml(customer.email || 'N/A')}</td>
                        <td>${escapeHtml(customer.mobile || 'N/A')}</td>
                        <td class="hide-mobile">${escapeHtml(customer.city || 'N/A')}</td>
                        <td class="hide-mobile">${joinDate}</td>
                        <td class="action-btns">
                            <button class="btn btn-sm btn-info" onclick="viewCustomer(${customer.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-primary" onclick="editCustomer(${customer.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteCustomer(${customer.id})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
        }
        
        // Display pagination
        function displayPagination(total, currentPage) {
            const totalPages = Math.ceil(total / itemsPerPage);
            const wrapper = $('#paginationWrapper');
            wrapper.empty();
            
            if (totalPages <= 1) return;
            
            let html = '<nav><ul class="pagination">';
            
            // Previous button
            html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" onclick="loadCustomers(${currentPage - 1}); return false;">Previous</a>
                     </li>`;
            
            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html += `<li class="page-item ${i === currentPage ? 'active' : ''}">
                                <a class="page-link" href="#" onclick="loadCustomers(${i}); return false;">${i}</a>
                             </li>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }
            }
            
            // Next button
            html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" onclick="loadCustomers(${currentPage + 1}); return false;">Next</a>
                     </li>`;
            
            html += '</ul></nav>';
            wrapper.html(html);
        }
        
        // Search customers
        function searchCustomers() {
            currentSearch = $('#searchCustomer').val().trim();
            loadCustomers(1);
        }
        
        // Reset filters
        function resetFilters() {
            $('#searchCustomer').val('');
            currentSearch = '';
            loadCustomers(1);
        }
        
        // Show add customer modal
        function showAddCustomerModal() {
            $('#addCustomerForm')[0].reset();
            $('#addCustomerError, #addCustomerSuccess').hide();
            new bootstrap.Modal(document.getElementById('addCustomerModal')).show();
        }
        
        // Save new customer
        function saveNewCustomer() {
            const firstName = $('#addFirstName').val().trim();
            const lastName = $('#addLastName').val().trim();
            const email = $('#addEmail').val().trim();
            const mobile = $('#addMobile').val().trim();
            const address = $('#addAddress').val().trim();
            const city = $('#addCity').val().trim();
            const state = $('#addState').val().trim();
            const pincode = $('#addPincode').val().trim();
            
            if (!firstName || !lastName || !email || !mobile) {
                $('#addCustomerError').text('Please fill all required fields').show();
                return;
            }
            
            if (!/^\d{10}$/.test(mobile)) {
                $('#addCustomerError').text('Mobile number must be exactly 10 digits').show();
                return;
            }
            
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                $('#addCustomerError').text('Please enter a valid email address').show();
                return;
            }
            
            $('#addCustomerError, #addCustomerSuccess').hide();
            
            $.ajax({
                url: '/api/customers',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    first_name: firstName,
                    last_name: lastName,
                    email: email,
                    mobile: mobile,
                    address: address,
                    city: city,
                    state: state,
                    pincode: pincode
                }),
                success: function(response) {
                    if (response.success) {
                        $('#addCustomerSuccess').text('Customer added successfully to WordPress!').show();
                        setTimeout(function() {
                            bootstrap.Modal.getInstance(document.getElementById('addCustomerModal')).hide();
                            loadCustomers(currentPage);
                            loadStats();
                        }, 1500);
                    } else {
                        $('#addCustomerError').text(response.message || 'Failed to add customer').show();
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Error adding customer. Please try again.';
                    $('#addCustomerError').text(message).show();
                }
            });
        }
        
        // View customer details
        function viewCustomer(id) {
            const modal = new bootstrap.Modal(document.getElementById('viewCustomerModal'));
            modal.show();
            
            $('#viewCustomerBody').html('<div class="text-center"><div class="spinner-border text-primary"></div></div>');
            
            $.ajax({
                url: `/api/customers/${id}`,
                success: function(response) {
                    if (response.success) {
                        const customer = response.customer;
                        $('#viewCustomerBody').html(`
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-user"></i> Personal Information</h6>
                                    <p><strong>Name:</strong> ${escapeHtml(customer.name)}</p>
                                    <p><strong>Email:</strong> ${escapeHtml(customer.email)}</p>
                                    <p><strong>Mobile:</strong> ${escapeHtml(customer.mobile || 'N/A')}</p>
                                    <p><strong>Joined:</strong> ${new Date(customer.created_at).toLocaleDateString()}</p>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-map-marker-alt"></i> Address</h6>
                                    <p>${escapeHtml(customer.address || 'N/A')}</p>
                                    <p>${escapeHtml(customer.city || '')} ${escapeHtml(customer.state || '')}</p>
                                    <p>${escapeHtml(customer.pincode || '')}</p>
                                </div>
                            </div>
                        `);
                    } else {
                        $('#viewCustomerBody').html('<div class="alert alert-danger">Failed to load customer details</div>');
                    }
                },
                error: function() {
                    $('#viewCustomerBody').html('<div class="alert alert-danger">Error loading customer details</div>');
                }
            });
        }
        
        // Edit customer
        function editCustomer(id) {
            $.ajax({
                url: `/api/customers/${id}`,
                success: function(response) {
                    if (response.success) {
                        const customer = response.customer;
                        $('#editCustomerId').val(customer.id);
                        $('#editFirstName').val(customer.first_name || '');
                        $('#editLastName').val(customer.last_name || '');
                        $('#editEmail').val(customer.email || '');
                        $('#editMobile').val(customer.mobile || '');
                        $('#editAddress').val(customer.address || '');
                        $('#editCity').val(customer.city || '');
                        $('#editState').val(customer.state || '');
                        $('#editPincode').val(customer.pincode || '');
                        
                        $('#editCustomerError, #editCustomerSuccess').hide();
                        new bootstrap.Modal(document.getElementById('editCustomerModal')).show();
                    } else {
                        alert('Failed to load customer details');
                    }
                },
                error: function() {
                    alert('Error loading customer details');
                }
            });
        }
        
        // Update customer
        function updateCustomer() {
            const id = $('#editCustomerId').val();
            const firstName = $('#editFirstName').val().trim();
            const lastName = $('#editLastName').val().trim();
            const email = $('#editEmail').val().trim();
            const mobile = $('#editMobile').val().trim();
            const address = $('#editAddress').val().trim();
            const city = $('#editCity').val().trim();
            const state = $('#editState').val().trim();
            const pincode = $('#editPincode').val().trim();
            
            if (!firstName || !lastName || !email || !mobile) {
                $('#editCustomerError').text('Please fill all required fields').show();
                return;
            }
            
            if (!/^\d{10}$/.test(mobile)) {
                $('#editCustomerError').text('Mobile number must be exactly 10 digits').show();
                return;
            }
            
            $('#editCustomerError, #editCustomerSuccess').hide();
            
            $.ajax({
                url: `/api/customers/${id}`,
                method: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({
                    first_name: firstName,
                    last_name: lastName,
                    email: email,
                    mobile: mobile,
                    address: address,
                    city: city,
                    state: state,
                    pincode: pincode
                }),
                success: function(response) {
                    if (response.success) {
                        $('#editCustomerSuccess').text('Customer updated successfully in WordPress!').show();
                        setTimeout(function() {
                            bootstrap.Modal.getInstance(document.getElementById('editCustomerModal')).hide();
                            loadCustomers(currentPage);
                        }, 1500);
                    } else {
                        $('#editCustomerError').text(response.message || 'Failed to update customer').show();
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Error updating customer';
                    $('#editCustomerError').text(message).show();
                }
            });
        }
        
        // Delete customer
        function deleteCustomer(id) {
            if (!confirm('Are you sure you want to delete this customer? This will remove them from WordPress users database.')) {
                return;
            }
            
            $.ajax({
                url: `/api/customers/${id}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        alert('Customer deleted successfully from WordPress!');
                        loadCustomers(currentPage);
                        loadStats();
                    } else {
                        alert('Failed to delete customer: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error deleting customer');
                }
            });
        }
        
        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>
