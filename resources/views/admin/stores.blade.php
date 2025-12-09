<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stores Management - SmartCanteen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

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

        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
            margin-bottom: 2rem;
        }

        .table-container {
            background: rgba(255,255,255,0.92);
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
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

        /* Store thumbnail styles */
        .store-thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 0.75rem;
            border: 2px solid #e4d211ff;
            flex-shrink: 0;
        }

        .store-thumbnail-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            margin-right: 0.75rem;
            background: linear-gradient(135deg, #e4d211ff 0%, #ba9d08ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .store-info {
            display: flex;
            align-items: center;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content-area {
                margin-left: 0;
                padding: 1rem;
            }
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
            <a href="{{ route('admin.stores') }}" class="active"><i class="bi bi-shop me-2"></i> Stores</a>
            <a href="{{ route('admin.orders') }}"><i class="bi bi-receipt me-2"></i> Orders</a>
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

    <!-- MAIN CONTENT -->
    <div class="content-area">
        <div class="glass-card text-center mb-4">
            <h2 class="fw-bold">Stores Management</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Store Name</th>
                            <th>Owner</th>
                            <th>Description</th>
                            <th>Orders</th>
                            <th>Revenue</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stores as $store)
                        <tr>
                            <td><strong>#{{ $store->store_id }}</strong></td>
                            <td>
                                <div class="store-info">
                                    @if($store->picture)
                                        <img src="{{ asset('storage/' . $store->picture) }}" alt="{{ $store->store_name }}" class="store-thumbnail">
                                    @else
                                        <div class="store-thumbnail-placeholder">
                                            <i class="bi bi-shop"></i>
                                        </div>
                                    @endif
                                    <span>{{ $store->store_name }}</span>
                                </div>
                            </td>
                            <td>{{ $store->owner?->first_name ?? 'N/A' }} {{ $store->owner?->last_name ?? '' }}</td>
                            <td>
                                @if($store->description)
                                    <span class="text-truncate" style="max-width: 200px;" title="{{ $store->description }}">
                                        {{ Str::limit($store->description, 50) }}
                                    </span>
                                @else
                                    <span class="text-muted">No description</span>
                                @endif
                            </td>
                            <td><span class="badge bg-primary">{{ $store->orders_count ?? 0 }}</span></td>
                            <td><strong class="text-success">₱{{ number_format($store->orders_sum_total_amount ?? 0, 2) }}</strong></td>
                            <td>
                                @if($store->created_at instanceof \Carbon\Carbon)
                                    {{ $store->created_at->format('M d, Y') }}
                                @else
                                    {{ \Carbon\Carbon::parse($store->created_at)->format('M d, Y') }}
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.stores.show', $store->store_id) }}" class="btn btn-sm btn-outline-primary" title="View"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.stores.edit', $store->store_id) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.stores.delete', $store->store_id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this store?');"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-shop display-4 text-muted"></i>
                                <p class="mt-2 text-muted">No stores found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($stores->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $stores->firstItem() }} to {{ $stores->lastItem() }} of {{ $stores->total() }} stores
                </div>
                <nav>
                    {{ $stores->links() }}
                </nav>
            </div>
            @endif
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
