<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCanteen | Admin Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

 .main-container { display: flex; min-height: 100vh; }

        /* SIDEBAR */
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

        /* PROFILE SECTION AT BOTTOM - Updated */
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

        /* CARD GLASS STYLE */
        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
            margin-bottom: 2rem;
        }

        /* STATS CARD */
        .stat-card {
            border-left: 6px solid #e4d211ff;
            border-radius: 15px;
            background: #ffffffcc;
            padding: 1.5rem;
            backdrop-filter: blur(8px);
            transition: 0.3s;
            box-shadow: 0 6px 14px rgba(0,0,0,0.1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .stat-number {
            font-size: 2.4rem;
            font-weight: 800;
            color: #ba9d08ff;
        }

        .chart-box {
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.92);
            padding: 2rem;
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }

        .recent-item {
            border-bottom: 1px solid #e8e8e8;
            padding: 1rem 0;
        }

        .recent-item:hover {
            background: #ffffffaa;
            padding-left: 0.5rem;
            border-radius: 10px;
        }

        /* Text for profile names - allow full display */
        .truncate-text {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            max-width: none;
            word-break: break-word;
        }
    </style>
</head>

<body>

<div class="main-container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="{{ asset('smartcanteenLogo.png') }}" class="logo">

        <div class="links">
            <a href="{{ route('admin.dashboard') }}" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('admin.users') }}"><i class="bi bi-people me-2"></i> Users</a>
            <a href="{{ route('admin.requests') }}"><i class="bi bi-inbox me-2"></i> Applications</a>
            <a href="{{ route('admin.stores') }}"><i class="bi bi-shop me-2"></i> Stores</a>
            <a href="{{ route('admin.orders') }}"><i class="bi bi-receipt me-2"></i> Orders</a>
        </div>

        <!-- UPDATED PROFILE SECTION WITH LOGOUT BUTTON -->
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
                        
                        <!-- Show accurate role based on user data -->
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
                                    $roleDisplay = 'Store Owner';
                                    $roleColor = 'text-warning';
                                    break;
                                case 'manager':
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

        <div class="glass-card">
            <h1 class="text-center fw-bold mb-4">Admin Dashboard</h1>
            <p class="text-center text-muted">Welcome back, <strong>{{ Auth::user()->first_name }}</strong>!</p>
        </div>

        <!-- STATS -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_users'] ?? 0 }}</div>
                    <div class="text-muted">Total Users</div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_stores'] ?? 0 }}</div>
                    <div class="text-muted">Total Stores</div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">{{ $stats['total_orders'] ?? 0 }}</div>
                    <div class="text-muted">Total Orders</div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-card">
                    <div class="stat-number">₱{{ number_format($stats['total_revenue'] ?? 0, 2) }}</div>
                    <div class="text-muted">Total Revenue</div>
                </div>
            </div>
        </div>

        <!-- CHART -->
        <div class="chart-box mb-4">
            <h4 class="mb-3">Sales Overview (Last 30 Days)</h4>
            <canvas id="salesChart" height="140"></canvas>
        </div>

        <!-- ROW: USERS + ORDERS -->
        <div class="row">
            <div class="col-md-6">
                <div class="glass-card">
                    <h4 class="mb-3">Recent Users</h4>

                    @forelse($recentUsers as $user)
                        <div class="recent-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>
                                <div class="text-muted small">{{ $user->email }}</div>
                            </div>

                            @php
                                // Convert role to lowercase to match the keys
                                $role = strtolower($user->role);

                                $roleColors = [
                                    'admin' => 'bg-danger text-white',
                                    'storeowner' => 'bg-warning text-dark',
                                    'storemanager' => 'bg-primary text-white',
                                    'customer' => 'bg-success text-white',
                                ];
                            @endphp

                            <span class="badge {{ $roleColors[$role] ?? 'bg-secondary text-white' }}">
                                {{ ucfirst($role) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-center text-muted">No users found.</p>
                    @endforelse
                </div>
            </div>

            <div class="col-md-6">
                <div class="glass-card">
                    <h4 class="mb-3">Recent Orders</h4>

                    @forelse($recentOrders as $order)
                        <div class="recent-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Order #{{ $order->order_id ?? 'N/A' }}</strong>
                                <div class="small text-muted">
                                    {{ $order->store->store_name ?? 'Store' }} — {{ $order->user->first_name ?? 'Customer' }}
                                </div>
                            </div>
                            <div class="text-end">
                                <strong>₱{{ number_format($order->total_amount ?? 0, 2) }}</strong><br>
                                <span class="badge 
                                    {{ ($order->status ?? '') == 'Completed' ? 'bg-success' : (($order->status ?? '') == 'Pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ $order->status ?? 'Unknown' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted">No orders found.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- TOP STORE CARD - FIXED: Using $stores variable instead of $topStore -->
        @if($stores && $stores->count() > 0)
            @php
                $topStore = $stores->first();
            @endphp
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body d-flex align-items-center">
                    <img src="{{ $topStore->picture ? asset('storage/' . $topStore->picture) : asset('store_logo.png') }}" 
                         alt="Top Store Logo" 
                         style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 4px solid #e4d211ff;">

                    <div class="ms-4">
                        <h4 class="fw-bold" style="color: #ba9d08ff;">Top Store of the Month</h4>

                        <h5 class="mb-1">{{ $topStore->store_name ?? 'Sample Store' }}</h5>
                        <p class="text-muted small mb-1">
                            Owned by: <strong>{{ $topStore->owner->first_name ?? 'Owner' }} {{ $topStore->owner->last_name ?? 'Name' }}</strong>
                        </p>

                        <div class="d-flex gap-4 mt-2">
                            <div>
                                <h5 class="m-0 fw-bold" style="color:#ba9d08ff;">
                                    ₱{{ number_format($topStore->orders_sum_total_amount ?? 0, 2) }}
                                </h5>
                                <small class="text-muted">Total Sales</small>
                            </div>

                            <div>
                                <h5 class="m-0 fw-bold" style="color:#ba9d08ff;">
                                    {{ $topStore->orders_count ?? 0 }}
                                </h5>
                                <small class="text-muted">Total Orders</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body text-center">
                    <h4 class="fw-bold" style="color: #ba9d08ff;">Top Store of the Month</h4>
                    <p class="text-muted">No store data available.</p>
                </div>
            </div>
        @endif

    </div>
</div>

<script>
    const salesCtx = document.getElementById('salesChart');

    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dailySales->pluck('date') ?? []) !!},
                datasets: [{
                    label: 'Daily Sales',
                    data: {!! json_encode($dailySales->pluck('total') ?? []) !!},
                    borderColor: '#ba9d08ff',
                    backgroundColor: 'rgba(234,210,20,0.3)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            }
        });
    }
</script>

</body>
</html>