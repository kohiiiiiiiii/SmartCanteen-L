<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Details - SmartCanteen</title>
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

        /* PROFILE SECTION AT BOTTOM */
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

        .detail-container {
            background: rgba(255,255,255,0.92);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .store-picture {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 15px;
            border: 3px solid #e4d211ff;
            object-fit: cover;
            margin-bottom: 2rem;
        }

        .store-picture-placeholder {
            width: 100%;
            max-width: 400px;
            height: 300px;
            background: linear-gradient(135deg, #e4d211ff 0%, #ba9d08ff 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            margin-bottom: 2rem;
        }

        .detail-item {
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #e4d211ff;
        }

        .detail-label {
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .detail-value {
            color: #333;
            font-size: 1.1rem;
        }

        .btn-back {
            margin-bottom: 2rem;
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

            .store-picture,
            .store-picture-placeholder {
                max-width: 100%;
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
        <div class="btn-back">
            <a href="{{ route('admin.stores') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back to Stores
            </a>
        </div>

        <div class="glass-card text-center mb-4">
            <h2 class="fw-bold">{{ $store->store_name }}</h2>
            <p class="text-muted mb-0">#{{ $store->store_id }}</p>
        </div>

        <div class="detail-container">
            <div class="row">
                <div class="col-md-6">
                    <!-- Store Picture -->
                    @if($store->picture)
                        <img src="{{ asset('storage/' . $store->picture) }}" alt="{{ $store->store_name }}" class="store-picture">
                    @else
                        <div class="store-picture-placeholder">
                            <i class="bi bi-shop"></i>
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <!-- Store Information -->
                    <div class="detail-item">
                        <div class="detail-label">Store Name</div>
                        <div class="detail-value">{{ $store->store_name }}</div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Store ID</div>
                        <div class="detail-value">#{{ $store->store_id }}</div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Owner</div>
                        <div class="detail-value">
                            {{ $store->owner?->first_name ?? 'N/A' }} {{ $store->owner?->last_name ?? '' }}
                            <small class="d-block text-muted">{{ $store->owner?->email ?? 'N/A' }}</small>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Description</div>
                        <div class="detail-value">{{ $store->description ?? 'No description provided' }}</div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Created Date</div>
                        <div class="detail-value">
                            @if($store->created_at instanceof \Carbon\Carbon)
                                {{ $store->created_at->format('M d, Y \a\t h:i A') }}
                            @else
                                {{ \Carbon\Carbon::parse($store->created_at)->format('M d, Y \a\t h:i A') }}
                            @endif
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Total Orders</div>
                        <div class="detail-value">
                            <span class="badge bg-primary">{{ $store->orders()->count() }}</span>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-label">Total Revenue</div>
                        <div class="detail-value text-success fw-bold">₱{{ number_format($store->orders()->sum('total_amount') ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-4 pt-4 border-top">
                <a href="{{ route('admin.stores.edit', $store->store_id) }}" class="btn btn-warning me-2">
                    <i class="bi bi-pencil me-2"></i> Edit Store
                </a>
                <form action="{{ route('admin.stores.delete', $store->store_id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this store?');">
                        <i class="bi bi-trash me-2"></i> Delete Store
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
