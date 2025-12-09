<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders Management - SmartCanteen</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body {
    background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-height: 100vh;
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

/* Content */
.content-area { margin-left: 250px; padding: 2rem; width: 100%; }

/* Glass Card */
.glass-card {
    background: rgba(255, 255, 255, 0.92);
    border-radius: 20px;
    padding: 2rem;
    backdrop-filter: blur(10px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.12);
    margin-bottom: 2rem;
}

/* Recent Item Style */
.recent-item {
    border-bottom: 1px solid #e8e8e8;
    padding: 0.75rem 0;
    transition: all 0.3s;
}
.recent-item:hover {
    background: #ffffffaa;
    padding-left: 0.5rem;
    border-radius: 10px;
}

/* Badges */
.badge-status { font-size: 0.75rem; padding: 0.35em 0.65em; border-radius: 8px; }

.badge-pending { background: #ffc107; color: #212529; }
.badge-preparing { background: #0dcaf0; color: #fff; }
.badge-ready { background: #0d6efd; color: #fff; }
.badge-completed { background: #198754; color: #fff; }
.badge-cancelled { background: #dc3545; color: #fff; }
.badge-pickup { background: #17a2b8; color: #fff; }

.btn-outline-primary, .btn-outline-warning {
    border-radius: 8px; padding: 0.3rem 0.6rem;
}

@media (max-width: 768px) {
    .sidebar { width: 100%; height: auto; position: relative; }
    .content-area { margin-left: 0; padding: 1rem; }
}
</style>
</head>
<body>

<div class="main-container">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="{{ asset('smartcanteenLogo.png') }}" class="logo">

        <div class="links">
            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="{{ route('admin.users') }}"><i class="bi bi-people me-2"></i> Users</a>
            <a href="{{ route('admin.stores') }}"><i class="bi bi-shop me-2"></i> Stores</a>
            <a href="{{ route('admin.orders') }}" class="active"><i class="bi bi-receipt me-2"></i> Orders</a>
        </div>

        <!-- PROFILE SECTION -->
        <div class="profile-bar">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center profile-info">
                    <img src="{{ asset('user_avatar.png') }}" 
                         alt="Profile" 
                         class="rounded-circle me-3" 
                         width="50" 
                         height="50"
                         style="object-fit: cover; border: 2px solid #e4d211ff;">
                    <div>
                        <h6 class="mb-0 truncate-text" title="{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}">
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
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="logout-btn" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content-area">
        <div class="glass-card text-center mb-4">
            <h2 class="fw-bold">Orders Management</h2>
        </div>

        <div class="glass-card">
            @forelse($orders as $order)
            @php
                $statusColors = [
                    'Pending' => 'badge-pending',
                    'Preparing' => 'badge-preparing',
                    'Ready' => 'badge-ready',
                    'Completed' => 'badge-completed',
                    'Cancelled' => 'badge-cancelled'
                ];
            @endphp
            <div class="recent-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>Order #{{ $order->order_id }}</strong><br>
                    <small class="text-muted">
                        {{ $order->user->first_name ?? 'N/A' }} {{ $order->user->last_name ?? '' }} —
                        {{ $order->store->store_name ?? 'N/A' }}
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <strong class="text-success">₱{{ number_format($order->total_amount, 2) }}</strong>
                    <span class="badge badge-pickup text-capitalize">{{ $order->pickup_option }}</span>
                    <span class="badge {{ $statusColors[$order->status] ?? 'badge-secondary' }}">{{ $order->status }}</span>
                    <small class="text-muted">
                        @if($order->created_at && $order->created_at instanceof \Carbon\Carbon)
                            {{ $order->created_at->format('M d, Y H:i') }}
                        @else
                            {{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y H:i') }}
                        @endif
                    </small>
                    <div class="btn-group">
                        <button class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-outline-warning btn-sm"><i class="bi bi-pencil"></i></button>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted py-4">No orders found.</p>
            @endforelse

            @if($orders->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $orders->firstItem() }} to {{ $orders->lastItem() }} of {{ $orders->total() }} orders
                </div>
                <nav>{{ $orders->links() }}</nav>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
