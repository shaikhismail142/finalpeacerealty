<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Listings - Peace Realty Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin-style.css">
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3 class="sidebar-brand">Peace Realty</h3>
            <button class="btn-close-sidebar d-lg-none" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar">
                <i class="bi bi-person-circle"></i>
            </div>
            <div class="user-info">
                <h6>Admin User</h6>
                <p>admin@peacerealty.in</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.html" class="nav-item">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="properties.html" class="nav-item active">
                <i class="bi bi-buildings"></i>
                <span>Properties</span>
                <span class="badge">142</span>
            </a>
            <a href="add-property.html" class="nav-item">
                <i class="bi bi-plus-circle"></i>
                <span>Add Property</span>
            </a>
            <a href="inquiries.html" class="nav-item">
                <i class="bi bi-chat-dots"></i>
                <span>Inquiries</span>
                <span class="badge badge-warning">12</span>
            </a>
            <a href="users.html" class="nav-item">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
            <a href="reports.html" class="nav-item">
                <i class="bi bi-bar-chart"></i>
                <span>Reports</span>
            </a>
            <a href="settings.html" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="logout.php" class="nav-item">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-navbar">
            <button class="btn-toggle-sidebar" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>

            <div class="top-navbar-left">
                <h4 class="page-title">Property Listings</h4>
            </div>

            <div class="top-navbar-right">
                <button class="btn-icon" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="notification-dot"></span>
                </button>
                <button class="btn-icon" title="Messages">
                    <i class="bi bi-envelope"></i>
                </button>
                <button class="btn-icon" title="Search">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>

        <!-- Page Content -->
        <div class="content-wrapper">
            
            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card stat-card-primary">
                        <div class="stat-icon">
                            <i class="bi bi-buildings"></i>
                        </div>
                        <div class="stat-details">
                            <h3>142</h3>
                            <p>Total Properties</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card stat-card-success">
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stat-details">
                            <h3>98</h3>
                            <p>Active Listings</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card stat-card-warning">
                        <i class="stat-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="stat-details">
                            <h3>28</h3>
                            <p>Pending Approval</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="stat-card stat-card-danger">
                        <div class="stat-icon">
                            <i class="bi bi-bag-check"></i>
                        </div>
                        <div class="stat-details">
                            <h3>16</h3>
                            <p>Sold/Rented</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Actions -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-2">
                            <select class="form-select" id="filterType">
                                <option value="">All Types</option>
                                <option value="sell">For Sale</option>
                                <option value="rent">For Rent</option>
                                <option value="pg">PG</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-2">
                            <select class="form-select" id="filterCategory">
                                <option value="">All Categories</option>
                                <option value="Residential">Residential</option>
                                <option value="Commercial">Commercial</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-2">
                            <select class="form-select" id="filterStatus">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="sold">Sold/Rented</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-2">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" placeholder="Search properties...">
                                <button class="btn btn-primary" onclick="searchProperties()">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                            <button class="btn btn-primary" onclick="applyFilters()">
                                <i class="bi bi-funnel"></i> Apply Filters
                            </button>
                            <button class="btn btn-outline-secondary" onclick="resetFilters()">
                                <i class="bi bi-arrow-counterclockwise"></i> Reset
                            </button>
                            <a href="index.html" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Add New Property
                            </a>
                            <button class="btn btn-outline-danger" onclick="deleteSelected()">
                                <i class="bi bi-trash"></i> Delete Selected
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Properties Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-table me-2"></i>All Properties
                    </h5>
                    <div class="card-actions">
                        <button class="btn btn-sm btn-outline-primary" onclick="exportTable('excel')">
                            <i class="bi bi-file-earmark-excel"></i> Export
                        </button>
                        <button class="btn btn-sm btn-outline-primary" onclick="printTable()">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover properties-table" id="propertiesTable">
                            <thead>
                                <tr>
                                    <th class="sticky-col">
                                        <input type="checkbox" id="selectAll" onclick="toggleSelectAll()">
                                    </th>
                                    <th class="sticky-col-2">ID</th>
                                    <th>Property Type</th>
                                    <th>Transaction</th>
                                    <th>Category</th>
                                    <th>Location</th>
                                    <th>City</th>
                                    <th>Bedrooms</th>
                                    <th>Bathrooms</th>
                                    <th>Area (sq.ft)</th>
                                    <th>Price (₹)</th>
                                    <th>Owner Contact</th>
                                    <th>Furnishing</th>
                                    <th>Parking</th>
                                    <th>Floor</th>
                                    <th>Status</th>
                                    <th>Posted Date</th>
                                    <th class="sticky-action">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <!-- Data will be loaded here by JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Loading State -->
                    <div id="loadingState" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Loading properties...</p>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="text-center py-5 d-none">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <h5 class="mt-3">No Properties Found</h5>
                        <p class="text-muted">Add your first property to get started</p>
                        <a href="index.html" class="btn btn-primary mt-3">
                            <i class="bi bi-plus-circle"></i> Add Property
                        </a>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            Showing <span id="showingStart">1</span> to <span id="showingEnd">10</span> of <span id="totalRecords">0</span> entries
                        </div>
                        <nav>
                            <ul class="pagination mb-0" id="pagination">
                                <!-- Pagination will be generated by JavaScript -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Property</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="edit_id" name="id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Property Type</label>
                                <input type="text" class="form-control" id="edit_property_type" name="property_type">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Transaction Type</label>
                                <select class="form-control" id="edit_transaction_type" name="transaction_type">
                                    <option value="sell">Sell</option>
                                    <option value="rent">Rent</option>
                                    <option value="pg">PG</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" id="edit_city" name="city">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Locality</label>
                                <input type="text" class="form-control" id="edit_locality" name="locality">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Bedrooms</label>
                                <input type="number" class="form-control" id="edit_bedrooms" name="bedrooms">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Bathrooms</label>
                                <input type="number" class="form-control" id="edit_bathrooms" name="bathrooms">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Carpet Area</label>
                                <input type="number" class="form-control" id="edit_carpet_area" name="carpet_area">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Expected Price (₹)</label>
                            <input type="number" class="form-control" id="edit_expected_price" name="expected_price">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveEdit()">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this property?</p>
                    <p class="text-danger"><strong>This action cannot be undone.</strong></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/admin-script.js"></script>
</body>
</html>