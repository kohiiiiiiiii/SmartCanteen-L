<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Owner Dashboard - SmartCanteen</title>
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

        /* STATS CARD - Matching Admin */
        .stat-card {
            border-left: 6px solid #e4d211ff;
            border-radius: 15px;
            background: #ffffffcc;
            padding: 1.5rem;
            backdrop-filter: blur(8px);
            transition: 0.3s;
            box-shadow: 0 6px 14px rgba(0,0,0,0.1);
            height: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .stat-content {
            flex: 1;
        }

        .stat-number {
            font-size: 2.4rem;
            font-weight: 800;
            color: #ba9d08ff;
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
            margin-left: 1rem;
        }

        /* Icon colors */
        .stat-icon.text-primary { color: #0d6efd !important; }
        .stat-icon.text-success { color: #198754 !important; }
        .stat-icon.text-warning { color: #ffc107 !important; }
        .stat-icon.text-danger { color: #dc3545 !important; }

        /* ACTION BUTTONS */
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

        /* STORE CARDS */
        .store-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
            height: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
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
    </style>
</head>
<body>
    <div class="main-container">
        <!-- SIDEBAR - Matching Admin Dashboard Style -->
        <div class="sidebar">
            <img src="{{ asset('smartcanteenLogo.png') }}" class="logo">

            <div class="links">
                <a href="{{ route('owner.dashboard') }}" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a href="{{ route('owner.stores') }}"><i class="bi bi-shop me-2"></i> My Stores</a>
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
            <div class="glass-card text-center mb-4">
                <h1 class="fw-bold mb-2">Store Owner Dashboard</h1>
                <p class="text-muted mb-0">Welcome back, <strong>{{ Auth::user()->first_name }}</strong>!</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show glass-card">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- STATS CARDS - Matching Admin Dashboard Style -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-number">{{ $stats['stores_count'] ?? 0 }}</div>
                            <div class="stat-label">My Stores</div>
                        </div>
                        <i class="bi bi-shop stat-icon text-primary"></i>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-number">{{ $stats['total_orders'] ?? 0 }}</div>
                            <div class="stat-label">Total Orders</div>
                        </div>
                        <i class="bi bi-receipt stat-icon text-success"></i>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-number">{{ $stats['managers_count'] ?? 0 }}</div>
                            <div class="stat-label">Store Managers</div>
                        </div>
                        <i class="bi bi-people stat-icon text-warning"></i>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-content">
                            <div class="stat-number">₱{{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
                            <div class="stat-label">Total Revenue</div>
                        </div>
                        <i class="bi bi-currency-dollar stat-icon text-danger"></i>
                    </div>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="action-buttons">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStoreModal">
                    <i class="bi bi-plus-circle me-2"></i> Create New Store
                </button>
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#requestManagerModal">
                    <i class="bi bi-person-plus me-2"></i> Request Store Manager
                </button>
                <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#contactAdminModal">
                    <i class="bi bi-envelope me-2"></i> Contact Admin
                </button>
            </div>

            <!-- MY STORES SECTION -->
            <div class="glass-card mt-4">
                <h4 class="mb-3 fw-bold">My Stores</h4>
                @if($stores->count() > 0)
                    <div class="row">
                        @foreach($stores as $store)
                            <div class="col-md-4 mb-3">
                                <div class="store-card">
                                    <h5>{{ $store->store_name }}</h5>
                                    <p class="description text-muted small">{{ $store->description }}</p>
                                    <div class="store-stats">
                                        <div>
                                            <span class="badge bg-primary">{{ $store->orders_count }} orders</span>
                                            <div class="text-success mt-1 fw-bold">₱{{ number_format($store->orders_sum_total_amount, 2) }}</div>
                                        </div>
                                        <a href="{{ route('owner.stores.manage', $store->store_id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-gear me-1"></i> Manage
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info text-center py-4">
                        <i class="bi bi-info-circle me-2"></i>
                        You don't have any stores yet. Create your first store to get started!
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
                <form action="{{ route('owner.stores.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Store Name *</label>
                            <input type="text" name="store_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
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

    <!-- REQUEST STORE MANAGER MODAL -->
    <div class="modal fade" id="requestManagerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Store Manager Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('owner.requests.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p class="text-muted">Fill out the details for the store manager you want to hire. The admin will review and create their account.</p>
                        
                        <div class="mb-3">
                            <label class="form-label">Select Store *</label>
                            <select name="store_id" class="form-select" required>
                                <option value="">Choose a store</option>
                                @foreach($stores as $store)
                                    <option value="{{ $store->store_id }}">{{ $store->store_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Manager's Full Name *</label>
                            <input type="text" name="manager_name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Manager's Email *</label>
                            <input type="email" name="manager_email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Manager's Phone</label>
                            <input type="text" name="manager_phone" class="form-control">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Additional Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Why do you need this manager? What will they be responsible for?"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Send Request to Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- CONTACT ADMIN MODAL -->
    <div class="modal fade" id="contactAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Contact Administrator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('owner.contact.admin') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" required placeholder="e.g., Need help with store setup">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required placeholder="Describe your issue or request..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Priority</label>
                            <select name="priority" class="form-select">
                                <option value="Low">Low</option>
                                <option value="Normal" selected>Normal</option>
                                <option value="High">High</option>
                                <option value="Urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add any JavaScript needed for interactions
        document.addEventListener('DOMContentLoaded', function() {
            // Modal validation if needed
            const createStoreForm = document.querySelector('#createStoreModal form');
            if (createStoreForm) {
                createStoreForm.addEventListener('submit', function(e) {
                    const storeName = this.querySelector('input[name="store_name"]');
                    if (!storeName.value.trim()) {
                        e.preventDefault();
                        alert('Store name is required');
                    }
                });
            }
        });
    </script>
</body>
</html>