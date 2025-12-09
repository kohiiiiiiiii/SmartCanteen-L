<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Requests - SmartCanteen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* Same sidebar styles as admin dashboard */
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

        .request-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid;
        }

        .request-pending { border-left-color: #ffc107; }
        .request-approved { border-left-color: #28a745; }
        .request-rejected { border-left-color: #dc3545; }

        .badge-status {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .header-bar {
                margin: -1rem -1rem 1rem -1rem;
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
            <a href="{{ route('admin.users') }}" class="active"><i class="bi bi-people me-2"></i> Users</a>
            <a href="{{ route('admin.stores') }}"><i class="bi bi-shop me-2"></i> Stores</a>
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

        <!-- Main content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header-bar">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h2 mb-0">Store Manager Requests</h1>
                    <div class="btn-toolbar">
                        <span class="me-3 text-muted">Welcome, <strong>{{ Auth::user()->first_name }}</strong>!</span>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Requests List -->
            <div class="requests-list">
                @forelse($requests as $request)
                    @php
                        $statusKey = strtolower($request->status ?? 'pending');
                        $statusColors = [
                            'pending' => 'warning',
                            'approved' => 'success',
                            'rejected' => 'danger'
                        ];
                        $badge = $statusColors[$statusKey] ?? 'secondary';
                        $displayStatus = ucfirst($statusKey);
                    @endphp
                    <div class="request-card request-{{ $statusKey }}">
                        <div class="row align-items-start">
                            <!-- Manager Info Column -->
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <h6 class="mb-1 fw-bold">{{ $request->manager_name }}</h6>
                                    <small class="text-muted d-block">
                                        <i class="bi bi-envelope me-1"></i>{{ $request->manager_email }}
                                    </small>
                                    @if($request->manager_phone)
                                        <small class="text-muted d-block">
                                            <i class="bi bi-phone me-1"></i>{{ $request->manager_phone }}
                                        </small>
                                    @endif
                                </div>
                            </div>

                            <!-- Store & Owner Info Column -->
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <small class="d-block text-muted">
                                        <strong>Store:</strong> {{ $request->store_name }}
                                    </small>
                                    <small class="d-block text-muted">
                                        <strong>By:</strong> {{ $request->owner_first }} {{ $request->owner_last }}
                                    </small>
                                    <span class="badge badge-status bg-{{ $badge }} mt-1">
                                        {{ $displayStatus }}
                                    </span>
                                    <div class="text-muted small mt-1">
                                        {{ isset($request->created_at) ? \Carbon\Carbon::parse($request->created_at)->format('M d, Y H:i') : '' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes Section (if present) -->
                        @if($request->notes)
                            <div class="mt-2 pt-2 border-top">
                                <small><strong>Notes:</strong> {{ $request->notes }}</small>
                            </div>
                        @endif

                        <!-- Admin Notes (if present) -->
                        @if($request->admin_notes)
                            <div class="alert alert-info mt-2 mb-0 py-2">
                                <small><strong>Admin Notes:</strong> {{ $request->admin_notes }}</small>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        @if($request->status == 'pending')
                            <div class="d-flex gap-2 mt-2">
                                <form action="{{ route('admin.requests.approve', $request->id) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm w-100">
                                        <i class="bi bi-check-circle me-1"></i>Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.requests.reject', $request->id) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-x-circle me-1"></i>Reject
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h3 class="mt-3 text-muted">No pending requests</h3>
                        <p class="text-muted">Store owners will appear here when they request store manager accounts.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($requests->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $requests->links() }}
                </div>
            @endif
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>