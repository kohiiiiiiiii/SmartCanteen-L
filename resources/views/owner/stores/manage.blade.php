<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Store - SmartCanteen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* Same sidebar styles as owner dashboard */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar .logo {
            width: 120px;
            margin: 1rem auto;
            display: block;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 0.75rem 1rem;
            margin: 0.25rem 0.5rem;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: #495057;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
            min-height: 100vh;
        }

        .header-bar {
            background: white;
            padding: 1rem 2rem;
            border-bottom: 1px solid #dee2e6;
            margin: -2rem -2rem 2rem -2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="position-sticky pt-3">
                <img src="{{ asset('smartcanteenLogo.png') }}" alt="SmartCanteen" class="logo rounded-pill">
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('owner.dashboard') }}">
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('owner.stores') }}">
                            <i class="bi bi-shop"></i>
                            My Stores
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-start w-100" style="color: #adb5bd;">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h2 mb-0">{{ $store->store_name }}</h1>
                        <p class="text-muted mb-0">{{ $store->description }}</p>
                    </div>
                    <div class="btn-toolbar">
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary me-2">
                            <i class="bi bi-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Store Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card p-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-primary">{{ $storeStats['orders_today'] }}</h5>
                                <p class="text-muted mb-0">Orders Today</p>
                            </div>
                            <i class="bi bi-cart-check text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-success">₱{{ number_format($storeStats['revenue_today'], 2) }}</h5>
                                <p class="text-muted mb-0">Revenue Today</p>
                            </div>
                            <i class="bi bi-currency-dollar text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-warning">{{ $storeStats['total_orders'] }}</h5>
                                <p class="text-muted mb-0">Total Orders</p>
                            </div>
                            <i class="bi bi-receipt text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-3">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-danger">₱{{ number_format($storeStats['total_revenue'], 2) }}</h5>
                                <p class="text-muted mb-0">Total Revenue</p>
                            </div>
                            <i class="bi bi-graph-up text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Store Managers Section -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="card-title">
                            <i class="bi bi-people me-2"></i>Store Managers
                            <button class="btn btn-sm btn-primary float-end" data-bs-toggle="modal" data-bs-target="#requestManagerModal">
                                <i class="bi bi-person-plus me-1"></i>Request New
                            </button>
                        </h5>
                        
                        @if($managers->count() > 0)
                            <div class="list-group mt-3">
                                @foreach($managers as $manager)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $manager->first_name }} {{ $manager->last_name }}</h6>
                                                <small class="text-muted">{{ $manager->email }}</small>
                                            </div>
                                            <span class="badge bg-success">Active</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle me-2"></i>
                                No store managers assigned yet. Request one from admin.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="card-title">
                            <i class="bi bi-clock-history me-2"></i>Recent Orders
                        </h5>
                        
                        @if($recentOrders->count() > 0)
                            <div class="table-responsive mt-3">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentOrders as $order)
                                            <tr>
                                                <td>#{{ $order->order_id }}</td>
                                                <td>{{ $order->customer_name ?? 'Guest' }}</td>
                                                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : 'warning' }}">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info mt-3">
                                <i class="bi bi-info-circle me-2"></i>
                                No orders yet for this store.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Store Actions -->
            <div class="card p-3">
                <h5 class="card-title">
                    <i class="bi bi-tools me-2"></i>Store Management
                </h5>
                <div class="row mt-3">
                    <div class="col-md-4 mb-2">
                        <button class="btn btn-outline-primary w-100">
                            <i class="bi bi-menu-button-wide me-2"></i>Manage Menu
                        </button>
                    </div>
                    <div class="col-md-4 mb-2">
                        <button class="btn btn-outline-success w-100">
                            <i class="bi bi-bar-chart me-2"></i>View Reports
                        </button>
                    </div>
                    <div class="col-md-4 mb-2">
                        <button class="btn btn-outline-info w-100">
                            <i class="bi bi-printer me-2"></i>Print Labels
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Request Store Manager Modal -->
    <div class="modal fade" id="requestManagerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('owner.requests.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Request Store Manager Account</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted">Fill out the details for the store manager you want to hire for <strong>{{ $store->store_name }}</strong>.</p>
                        
                        <input type="hidden" name="store_id" value="{{ $store->store_id }}">
                        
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
                            <textarea name="notes" class="form-control" rows="3" 
                                      placeholder="Why do you need this manager? What will they be responsible for?"></textarea>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>