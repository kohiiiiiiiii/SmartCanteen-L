<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Stores - SmartCanteen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR - Matching Admin Dashboard */
        .sidebar {
            width: 250px;
            background: #ffffff;
            padding: 1rem;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .logo {
            width: 120px;
            margin: 0 auto 2rem;
            display: block;
        }

        .links {
            flex-grow: 1;
        }

        .links a {
            width: 100%;
            display: block;
            text-decoration: none;
            color: black;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: 0.3s;
            background: none;
            border: none;
            text-align: left;
        }

        .links a:hover,
        .links a.active {
            background-color: #e4d211ff;
        }

        /* PROFILE SECTION AT BOTTOM - Matching Admin */
        .profile-bar {
            border-top: 1px solid #dee2e6;
            padding-top: 1rem;
            margin-top: auto;
        }

        .profile-info {
            flex: 1;
            min-width: 0;
        }

        .logout-btn {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 1.2rem;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #f8d7da;
            color: #c82333;
        }

        .content-area {
            margin-left: 250px;
            padding: 2rem;
            width: 100%;
        }

        /* CARD GLASS STYLE - Matching Admin */
        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
            margin-bottom: 2rem;
        }

        /* STORE CARD - Matching Dashboard Style */
        .store-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1.5rem;
        }

        .store-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .store-card h5 {
            color: #333;
            margin-bottom: 0.75rem;
            font-weight: 600;
        }

        .store-card .description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .store-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .store-metrics {
            display: flex;
            gap: 1.5rem;
            margin: 1rem 0;
        }

        .metric-box {
            text-align: center;
        }

        .metric-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ba9d08ff;
        }

        .metric-label {
            font-size: 0.8rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ACTION BUTTONS - Matching Dashboard */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin: 2rem 0;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .action-buttons .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        /* MODAL STYLING */
        .modal-content {
            border-radius: 20px;
            border: none;
        }

        .modal-header {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            color: white;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .modal-title {
            font-weight: 600;
        }

        /* ALERT STYLING */
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        /* Text truncation */
        .truncate-text {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            max-width: none;
        }

        /* Empty State Styling */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .empty-state-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }

        /* Badge styling */
        .store-id-badge {
            background: linear-gradient(135deg, #e4d211ff 0%, #ba9d08ff 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Image Preview Styling */
        .image-preview-container {
            width: 120px;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
            margin: 0 auto 1rem;
            border: 3px solid #e4d211ff;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            color: white;
            font-size: 2rem;
        }

        /* Statistics Cards */
        .stats-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid rgba(228, 210, 17, 0.2);
        }

        /* Store Status Badge */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background-color: rgba(40, 167, 69, 0.2);
            color: #28a745;
            border: 1px solid #28a745;
        }

        .status-inactive {
            background-color: rgba(220, 53, 69, 0.2);
            color: #dc3545;
            border: 1px solid #dc3545;
        }

        /* Store Image in Modal */
        .store-modal-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- SIDEBAR - Matching Admin Dashboard Style -->
        <div class="sidebar">
            <img src="{{ asset('smartcanteenLogo.png') }}" class="logo">

            <div class="links">
                <a href="{{ route('owner.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="{{ route('owner.stores') }}" class="active"><i class="bi bi-shop me-2"></i> My Stores</a>
            </div>

            <!-- PROFILE SECTION - Matching Admin Dashboard -->
            <div class="profile-bar">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center profile-info" style="flex: 1;">
                        <img src="{{ asset('user_avatar.png') }}" 
                             alt="Profile" 
                             class="rounded-circle me-3 flex-shrink-0" 
                             width="50" 
                             height="50"
                             style="object-fit: cover; border: 2px solid #e4d211ff;">
                        <div style="flex: 1; min-width: 0;">
                            <h6 class="mb-0" style="word-break: break-word;">
                                {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                            </h6>
                            
                            @php
                                $userRole = Auth::user()->role;
                                $roleDisplay = '';
                                $roleColor = '';
                                
                                switch(strtolower($userRole)) {
                                    case 'admin':
                                        $roleDisplay = 'Administrator';
                                        $roleColor = 'text-danger';
                                        break;
                                    case 'owner':
                                    case 'storeowner':
                                        $roleDisplay = 'Store Owner';
                                        $roleColor = 'text-warning';
                                        break;
                                    case 'manager':
                                    case 'storemanager':
                                        $roleDisplay = 'Manager';
                                        $roleColor = 'text-primary';
                                        break;
                                    case 'customer':
                                        $roleDisplay = 'Customer';
                                        $roleColor = 'text-success';
                                        break;
                                    default:
                                        $roleDisplay = ucfirst($userRole);
                                        $roleColor = 'text-muted';
                                }
                            @endphp
                            
                            <small class="{{ $roleColor }} fw-bold">{{ $roleDisplay }}</small>
                        </div>
                    </div>
                    
                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="d-inline flex-shrink-0">
                        @csrf
                        <button type="submit" class="logout-btn" title="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="content-area">
            <!-- Header Glass Card - Matching Admin Dashboard -->
            <div class="glass-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="fw-bold mb-2">My Stores</h1>
                        <p class="text-muted mb-0">Manage all your stores, menus, and orders</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStoreModal">
                        <i class="bi bi-plus-circle me-2"></i> Create New Store
                    </button>
                </div>

                <!-- Statistics Row -->
                @if($stores->count() > 0)
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-shop text-primary fs-4"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0">{{ $stores->count() }}</h3>
                                    <p class="text-muted mb-0">Total Stores</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-receipt text-success fs-4"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
                                    <p class="text-muted mb-0">Total Orders</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-cash-coin text-warning fs-4"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0">₱{{ number_format($totalRevenue, 0) }}</h3>
                                    <p class="text-muted mb-0">Total Revenue</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-info bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-egg-fried text-info fs-4"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-0">{{ $totalMenuItems }}</h3>
                                    <p class="text-muted mb-0">Menu Items</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show glass-card">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show glass-card">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- STORES GRID -->
            <div class="glass-card">
                <h4 class="mb-3 fw-bold">All Stores</h4>
                
                @if($stores->count() > 0)
                    <div class="row">
                        @foreach($stores as $store)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="store-card">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="mb-0">{{ $store->store_name }}</h5>
                                            <span class="status-badge {{ $store->is_active ? 'status-active' : 'status-inactive' }}">
                                                {{ $store->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                        <span class="store-id-badge">ID: {{ $store->store_id }}</span>
                                    </div>
                                    
                                    <!-- Store Image -->
                                    @if($store->picture)
                                    <div class="mb-3">
                                        <img src="{{ asset('storage/' . $store->picture) }}" 
                                             alt="{{ $store->store_name }}" 
                                             class="store-modal-image">
                                    </div>
                                    @endif
                                    
                                    <p class="description text-muted small">
                                        {{ $store->description ?: 'No description provided' }}
                                    </p>
                                    
                                    <div class="store-metrics">
                                        <div class="metric-box">
                                            <div class="metric-value">{{ $store->orders_count ?? 0 }}</div>
                                            <div class="metric-label">Orders</div>
                                        </div>
                                        <div class="metric-box">
                                            <div class="metric-value">{{ $store->menu_items_count ?? 0 }}</div>
                                            <div class="metric-label">Menu Items</div>
                                        </div>
                                        <div class="metric-box">
                                            <div class="metric-value">₱{{ number_format($store->orders_sum_total_amount ?? 0, 0) }}</div>
                                            <div class="metric-label">Revenue</div>
                                        </div>
                                    </div>
                                    
                                    <div class="store-stats">
                                        <div>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar me-1"></i>
                                                Created: {{ \Carbon\Carbon::parse($store->created_at)->format('M d, Y') }}
                                            </small>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <!-- Manage Button -->
                                            <a href="{{ route('owner.stores.manage', $store->store_id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Manage Store">
                                                <i class="bi bi-gear me-1"></i> Manage
                                            </a>
                                            
                                            <!-- Edit Button -->
                                            <button class="btn btn-sm btn-outline-warning edit-store-btn"
                                                    data-store-id="{{ $store->store_id }}"
                                                    data-store-name="{{ $store->store_name }}"
                                                    data-store-description="{{ $store->description }}"
                                                    data-store-picture="{{ $store->picture ? asset('storage/' . $store->picture) : '' }}"
                                                    data-store-status="{{ $store->is_active ? 'active' : 'inactive' }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editStoreModal"
                                                    title="Edit Store">
                                                <i class="bi bi-pencil me-1"></i> Edit
                                            </button>
                                            
                                            <!-- View Details Button -->
                                            <button class="btn btn-sm btn-outline-info view-store-btn"
                                                    data-store-id="{{ $store->store_id }}"
                                                    data-store-name="{{ $store->store_name }}"
                                                    data-store-description="{{ $store->description }}"
                                                    data-store-picture="{{ $store->picture ? asset('storage/' . $store->picture) : '' }}"
                                                    data-store-created="{{ \Carbon\Carbon::parse($store->created_at)->format('M d, Y') }}"
                                                    data-store-orders="{{ $store->orders_count ?? 0 }}"
                                                    data-store-revenue="{{ $store->orders_sum_total_amount ?? 0 }}"
                                                    data-store-items="{{ $store->menu_items_count ?? 0 }}"
                                                    data-store-status="{{ $store->is_active ? 'active' : 'inactive' }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#viewStoreModal"
                                                    title="View Details">
                                                <i class="bi bi-eye me-1"></i> View
                                            </button>
                                            
                                            <!-- Delete Button -->
                                            <button class="btn btn-sm btn-outline-danger delete-store-btn"
                                                    data-store-id="{{ $store->store_id }}"
                                                    data-store-name="{{ $store->store_name }}"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteStoreModal"
                                                    title="Delete Store">
                                                <i class="bi bi-trash me-1"></i> Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-shop empty-state-icon"></i>
                        <h4 class="mt-3">No Stores Yet</h4>
                        <p class="text-muted">You haven't created any stores yet. Create your first store to get started!</p>
                        <button class="btn btn-primary btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#createStoreModal">
                            <i class="bi bi-plus-circle me-2"></i> Create Your First Store
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- CREATE STORE MODAL -->
    <div class="modal fade" id="createStoreModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Store</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('owner.stores.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- Store Picture Upload -->
                        <div class="mb-3">
                            <label class="form-label">Store Picture</label>
                            <div class="input-group">
                                <input type="file" name="picture" class="form-control" id="createStorePicture" accept="image/*">
                            </div>
                            <small class="text-muted d-block mt-2">Accepted formats: JPG, PNG, GIF (Max 2MB)</small>
                            <!-- Image Preview -->
                            <div id="createImagePreview" class="mt-3 text-center" style="display: none;">
                                <label class="form-label">Preview</label>
                                <div class="image-preview-container">
                                    <img id="createPreviewImg" src="" alt="Store picture preview" class="image-preview">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Store Name *</label>
                            <input type="text" name="store_name" class="form-control" required placeholder="e.g., Main Campus Canteen">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Describe your store..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Store Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Store</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- VIEW STORE MODAL -->
    <div class="modal fade" id="viewStoreModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Store Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div id="viewImagePreview" class="image-preview-container">
                            <div class="image-placeholder">
                                <i class="bi bi-shop"></i>
                            </div>
                        </div>
                        <h4 id="viewStoreName" class="fw-bold mb-2"></h4>
                        <span id="viewStoreStatus" class="status-badge"></span>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-3 text-center">
                            <div class="metric-value" id="viewStoreOrders">0</div>
                            <div class="metric-label">Orders</div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="metric-value" id="viewStoreItems">0</div>
                            <div class="metric-label">Menu Items</div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="metric-value" id="viewStoreRevenue">₱0</div>
                            <div class="metric-label">Revenue</div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="metric-value" id="viewStoreId">0</div>
                            <div class="metric-label">Store ID</div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold">Description</h6>
                        <p id="viewStoreDescription" class="text-muted"></p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Created Date</h6>
                            <p id="viewStoreCreated" class="text-muted"></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold">Last Updated</h6>
                            <p id="viewStoreUpdated" class="text-muted">Just now</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="editCurrentStore()">Edit Store</button>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT STORE MODAL -->
    <div class="modal fade" id="editStoreModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Store</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editStoreForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <!-- Store Picture Upload -->
                        <div class="mb-3">
                            <label class="form-label">Store Picture</label>
                            <div class="input-group">
                                <input type="file" name="picture" class="form-control" id="editStorePicture" accept="image/*">
                            </div>
                            <small class="text-muted d-block mt-2">Leave empty to keep current image</small>
                            <!-- Current Image Preview -->
                            <div id="editImagePreview" class="mt-3 text-center">
                                <label class="form-label">Current Image</label>
                                <div class="image-preview-container">
                                    <div class="image-placeholder" id="editPlaceholder">
                                        <i class="bi bi-shop"></i>
                                    </div>
                                    <img id="editPreviewImg" src="" alt="Store picture preview" class="image-preview" style="display: none;">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Store Name *</label>
                            <input type="text" name="store_name" id="editStoreName" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="editStoreDescription" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Store Status</label>
                            <select name="is_active" id="editStoreStatus" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Store</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- DELETE STORE MODAL -->
    <div class="modal fade" id="deleteStoreModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Delete Store</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-exclamation-triangle text-danger display-4"></i>
                        <h4 class="mt-3">Confirm Deletion</h4>
                    </div>
                    <p>Are you sure you want to delete <strong id="deleteStoreName"></strong>?</p>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone. All store data, including menu items and order history, will be permanently deleted.
                    </div>
                    <p class="text-muted small">Store ID: <span id="deleteStoreId"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteStoreForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Store</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables to store current store data
        let currentStoreId = null;
        let currentStoreData = null;

        // Image preview for create store modal
        const createStorePicture = document.getElementById('createStorePicture');
        const createImagePreview = document.getElementById('createImagePreview');
        const createPreviewImg = document.getElementById('createPreviewImg');

        if (createStorePicture) {
            createStorePicture.addEventListener('change', function(e) {
                handleImagePreview(this, createImagePreview, createPreviewImg);
            });
        }

        // Image preview for edit store modal
        const editStorePicture = document.getElementById('editStorePicture');
        const editImagePreview = document.getElementById('editImagePreview');
        const editPreviewImg = document.getElementById('editPreviewImg');
        const editPlaceholder = document.getElementById('editPlaceholder');

        if (editStorePicture) {
            editStorePicture.addEventListener('change', function(e) {
                handleImagePreview(this, editImagePreview, editPreviewImg, editPlaceholder);
            });
        }

        // Function to handle image preview
        function handleImagePreview(input, previewContainer, previewImg, placeholder = null) {
            const file = input.files[0];
            
            if (file) {
                // Validate file size (max 2MB)
                const maxSize = 2 * 1024 * 1024;
                if (file.size > maxSize) {
                    alert('File size must not exceed 2MB');
                    input.value = '';
                    if (placeholder) {
                        placeholder.style.display = 'flex';
                        previewImg.style.display = 'none';
                    }
                    previewContainer.style.display = 'none';
                    return;
                }

                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Please upload a valid image file (JPG, PNG, GIF, or WebP)');
                    input.value = '';
                    if (placeholder) {
                        placeholder.style.display = 'flex';
                        previewImg.style.display = 'none';
                    }
                    previewContainer.style.display = 'none';
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewImg.src = event.target.result;
                    previewImg.style.display = 'block';
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    previewContainer.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                if (placeholder) {
                    placeholder.style.display = 'flex';
                    previewImg.style.display = 'none';
                }
            }
        }

        // View Store Modal functionality
        document.querySelectorAll('.view-store-btn').forEach(button => {
            button.addEventListener('click', function() {
                currentStoreId = this.getAttribute('data-store-id');
                currentStoreData = {
                    name: this.getAttribute('data-store-name'),
                    description: this.getAttribute('data-store-description'),
                    picture: this.getAttribute('data-store-picture'),
                    created: this.getAttribute('data-store-created'),
                    orders: this.getAttribute('data-store-orders'),
                    revenue: this.getAttribute('data-store-revenue'),
                    items: this.getAttribute('data-store-items'),
                    status: this.getAttribute('data-store-status')
                };

                // Update view modal content
                document.getElementById('viewStoreName').textContent = currentStoreData.name;
                document.getElementById('viewStoreDescription').textContent = 
                    currentStoreData.description || 'No description provided';
                document.getElementById('viewStoreCreated').textContent = currentStoreData.created;
                document.getElementById('viewStoreOrders').textContent = currentStoreData.orders;
                document.getElementById('viewStoreItems').textContent = currentStoreData.items;
                document.getElementById('viewStoreRevenue').textContent = `₱${parseInt(currentStoreData.revenue).toLocaleString()}`;
                document.getElementById('viewStoreId').textContent = currentStoreId;

                // Update status badge
                const statusBadge = document.getElementById('viewStoreStatus');
                statusBadge.textContent = currentStoreData.status === 'active' ? 'Active' : 'Inactive';
                statusBadge.className = `status-badge ${currentStoreData.status === 'active' ? 'status-active' : 'status-inactive'}`;

                // Update image
                const imagePreview = document.getElementById('viewImagePreview');
                if (currentStoreData.picture) {
                    imagePreview.innerHTML = `<img src="${currentStoreData.picture}" alt="${currentStoreData.name}" class="image-preview">`;
                } else {
                    imagePreview.innerHTML = '<div class="image-placeholder"><i class="bi bi-shop"></i></div>';
                }
            });
        });

        // Edit Store Modal functionality
        document.querySelectorAll('.edit-store-btn').forEach(button => {
            button.addEventListener('click', function() {
                currentStoreId = this.getAttribute('data-store-id');
                const storeData = {
                    name: this.getAttribute('data-store-name'),
                    description: this.getAttribute('data-store-description'),
                    picture: this.getAttribute('data-store-picture'),
                    status: this.getAttribute('data-store-status')
                };

                // Update form action
                document.getElementById('editStoreForm').action = `/owner/stores/${currentStoreId}`;

                // Update form fields
                document.getElementById('editStoreName').value = storeData.name;
                document.getElementById('editStoreDescription').value = storeData.description;
                document.getElementById('editStoreStatus').value = storeData.status;

                // Update image preview
                if (storeData.picture) {
                    editPreviewImg.src = storeData.picture;
                    editPreviewImg.style.display = 'block';
                    editPlaceholder.style.display = 'none';
                } else {
                    editPreviewImg.style.display = 'none';
                    editPlaceholder.style.display = 'flex';
                }
            });
        });

        // Delete Store Modal functionality
        document.querySelectorAll('.delete-store-btn').forEach(button => {
            button.addEventListener('click', function() {
                currentStoreId = this.getAttribute('data-store-id');
                const storeName = this.getAttribute('data-store-name');

                // Update modal content
                document.getElementById('deleteStoreName').textContent = storeName;
                document.getElementById('deleteStoreId').textContent = currentStoreId;

                // Update form action
                document.getElementById('deleteStoreForm').action = `/owner/stores/${currentStoreId}`;
            });
        });

        // Function to edit current viewed store
        function editCurrentStore() {
            if (currentStoreId && currentStoreData) {
                // Close view modal
                const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewStoreModal'));
                viewModal.hide();

                // Set edit form data
                document.getElementById('editStoreForm').action = `/owner/stores/${currentStoreId}`;
                document.getElementById('editStoreName').value = currentStoreData.name;
                document.getElementById('editStoreDescription').value = currentStoreData.description || '';
                document.getElementById('editStoreStatus').value = currentStoreData.status;

                // Update image preview
                if (currentStoreData.picture) {
                    editPreviewImg.src = currentStoreData.picture;
                    editPreviewImg.style.display = 'block';
                    editPlaceholder.style.display = 'none';
                } else {
                    editPreviewImg.style.display = 'none';
                    editPlaceholder.style.display = 'flex';
                }

                // Show edit modal
                setTimeout(() => {
                    const editModal = new bootstrap.Modal(document.getElementById('editStoreModal'));
                    editModal.show();
                }, 300);
            }
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            // Create store form validation
            const createStoreForm = document.querySelector('#createStoreModal form');
            if (createStoreForm) {
                createStoreForm.addEventListener('submit', function(e) {
                    const storeName = this.querySelector('input[name="store_name"]');
                    if (!storeName.value.trim()) {
                        e.preventDefault();
                        alert('Store name is required');
                        storeName.focus();
                    }
                });
            }

            // Edit store form validation
            const editStoreForm = document.getElementById('editStoreForm');
            if (editStoreForm) {
                editStoreForm.addEventListener('submit', function(e) {
                    const storeName = this.querySelector('input[name="store_name"]');
                    if (!storeName.value.trim()) {
                        e.preventDefault();
                        alert('Store name is required');
                        storeName.focus();
                    }
                });
            }

            // Reset create modal when closed
            const createModal = document.getElementById('createStoreModal');
            if (createModal) {
                createModal.addEventListener('hidden.bs.modal', function() {
                    createModal.querySelector('form').reset();
                    createImagePreview.style.display = 'none';
                });
            }

            // Reset edit modal when closed
            const editModal = document.getElementById('editStoreModal');
            if (editModal) {
                editModal.addEventListener('hidden.bs.modal', function() {
                    editModal.querySelector('form').reset();
                    editPreviewImg.style.display = 'none';
                    editPlaceholder.style.display = 'flex';
                });
            }

            // Handle success messages
            @if(session('success'))
                setTimeout(() => {
                    const alerts = document.querySelectorAll('.alert');
                    alerts.forEach(alert => {
                        const bsAlert = new bootstrap.Alert(alert);
                        setTimeout(() => bsAlert.close(), 5000);
                    });
                }, 1000);
            @endif
        });

        // Quick stats update (simulated)
        function updateStoreStats(storeId, metric, value) {
            const storeCard = document.querySelector(`[data-store-id="${storeId}"]`).closest('.store-card');
            if (storeCard) {
                switch(metric) {
                    case 'orders':
                        storeCard.querySelector('.metric-value:first-child').textContent = value;
                        break;
                    case 'revenue':
                        storeCard.querySelector('.metric-value:last-child').textContent = `₱${parseInt(value).toLocaleString()}`;
                        break;
                }
            }
        }

        // Example of how to update stats (you would call this from your backend)
        // updateStoreStats(1, 'orders', 15);
        // updateStoreStats(1, 'revenue', 12500);
    </script>
</body>
</html>