<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCanteen | User Management</title>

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

        /* Text for profile names - allow full display */
        .truncate-text {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            max-width: none;
            word-break: break-word;
        }

        /* Table styling - Enhanced */
        .user-table {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0,0,0,0.1);
            border: none;
        }

        .table-header {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            color: white;
            padding: 1.5rem;
            border-bottom: 3px solid #ba9d08ff;
        }

        .table-header h4 {
            font-weight: 700;
            margin: 0;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #555;
            background: #f8f9fa;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1rem 0.75rem;
            border-bottom: 2px solid #e4d211ff;
        }

        .table td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: rgba(228, 210, 17, 0.05);
            box-shadow: inset 0 0 0 1px rgba(228, 210, 17, 0.2);
        }

        .action-buttons .btn {
            padding: 0.35rem 0.65rem;
            margin: 0 3px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .action-buttons .btn:hover {
            transform: scale(1.1);
        }

        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .user-id {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #666;
        }
        
        /* NEW STYLES FOR IMAGE-LIKE MODAL */
        .user-detail-modal {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        
        .user-profile-header {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            padding: 2.5rem 1.5rem;
            text-align: center;
            position: relative;
            border-bottom: 3px solid #ba9d08ff;
        }
        
        .profile-image-container {
            width: 140px;
            height: 140px;
            margin: 0 auto 1rem;
            border: 5px solid white;
            border-radius: 50%;
            overflow: hidden;
            background: white;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        
        .profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .user-name-display {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            text-shadow: 1px 1px 2px rgba(255,255,255,0.5);
        }
        
        .user-role-badge {
            background: rgba(255, 255, 255, 0.3);
            color: #333;
            padding: 0.4rem 1.2rem;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            backdrop-filter: blur(5px);
            border: 2px solid rgba(255, 255, 255, 0.5);
            font-size: 0.9rem;
        }
        
        .user-details-container {
            padding: 2rem;
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        
        .detail-item {
            padding: 1.25rem;
            background: white;
            border-radius: 15px;
            border-left: 5px solid #e4d211ff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .detail-item:hover {
            box-shadow: 0 8px 20px rgba(228, 210, 17, 0.15);
            transform: translateY(-2px);
        }
        
        .detail-label {
            font-size: 0.8rem;
            color: #999;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.75rem;
        }
        
        .detail-value {
            font-size: 1.15rem;
            font-weight: 600;
            color: #333;
        }
        
        .detail-value.badge-value {
            font-size: 0.9rem;
            padding: 0.4rem 0.8rem;
        }
        
        .detail-item.full-width {
            grid-column: span 2;
        }
        
        /* Modal specific adjustments */
        .modal-content {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            color: white;
            padding: 1.5rem;
            border-bottom: none;
            border-radius: 20px 20px 0 0;
        }

        .modal-header .btn-close {
            filter: invert(1) brightness(2);
        }
        
        .modal-title {
            font-weight: 700;
            font-size: 1.4rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .modal-footer {
            background: linear-gradient(to right, #f8f9fa, #f0f0f0);
            border-top: 2px solid #e4d211ff;
            padding: 1.5rem;
        }

        .modal-footer .btn-secondary {
            background: #6c757d;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .modal-footer .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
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
        <!-- Enhanced Header Card -->
        <div class="glass-card mb-4">
            <div class="text-center">
                <h1 class="fw-bold mb-2" style="color: #ba9d08ff; font-size: 2.2rem;">
                    <i class="bi bi-people-fill me-2"></i> User Management
                </h1>
                <p class="text-muted mb-0" style="font-size: 1rem;">Manage all system users, roles, and permissions</p>
            </div>
        </div>

        <!-- Add User Button -->
        <div class="mb-4">
            <button class="btn btn-primary" style="background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%); border: none; font-weight: 600; padding: 0.75rem 1.5rem; border-radius: 10px; box-shadow: 0 4px 12px rgba(186, 157, 8, 0.3);" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus me-2"></i> Add New User
            </button> 
        </div>
        
        <!-- Users Table -->
        <div class="user-table">
            <div class="table-header">
                <h4 class="mb-0">All Users ({{ $users->total() }})</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Orders</th>
                            <th>Stores</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="user-id">{{ $user->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('user_avatar.png') }}" 
                                             class="rounded-circle me-3" 
                                             width="40" 
                                             height="40"
                                             style="object-fit: cover;">
                                        <div>
                                            <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @php
                                        $role = $user->role;
                                        $badgeClass = 'bg-secondary text-white';
                                        
                                        if ($role == 'Admin') {
                                            $badgeClass = 'bg-danger text-white';
                                        } elseif ($role == 'StoreOwner' || $role == 'owner') {
                                            $badgeClass = 'bg-warning text-dark';
                                        } elseif ($role == 'StoreManager' || $role == 'manager') {
                                            $badgeClass = 'bg-primary text-white';
                                        } elseif ($role == 'Customer' || $role == 'customer') {
                                            $badgeClass = 'bg-success text-white';
                                        }
                                        
                                        $displayRole = $role;
                                        if ($role == 'StoreOwner') $displayRole = 'Owner';
                                        if ($role == 'StoreManager') $displayRole = 'Manager';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $displayRole }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $user->orders_count ?? 0 }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $user->owned_stores_count ?? 0 }}</span>
                                </td>
                                <td>
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>
                                <td class="action-buttons">
                                    <!-- View Button -->
                                    <button class="btn btn-sm btn-outline-info" title="View" data-bs-toggle="modal" data-bs-target="#viewUserModal{{ $user->id }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <!-- Edit Button -->
                                    <button class="btn btn-sm btn-outline-primary" title="Edit" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <!-- Delete Button -->
                                    <button class="btn btn-sm btn-outline-danger" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- UPDATED View User Modal - Matches Image Style -->
                            <div class="modal fade" id="viewUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="viewUserModalLabel{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content user-detail-modal">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="viewUserModalLabel{{ $user->id }}">User Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-0">
                                            <!-- Profile Header -->
                                            <div class="user-profile-header">
                                                <div class="profile-image-container">
                                                    <img src="{{ asset('user_avatar.png') }}" 
                                                         alt="Profile" 
                                                         class="profile-image">
                                                </div>
                                                <h3 class="user-name-display">{{ $user->first_name }} {{ $user->last_name }}</h3>
                                                <div class="user-role-badge">{{ $displayRole }}</div>
                                            </div>
                                            
                                            <!-- Details Grid -->
                                            <div class="user-details-container">
                                                <div class="details-grid">
                                                    <!-- Left Column -->
                                                    <div class="detail-item">
                                                        <div class="detail-label">User ID</div>
                                                        <div class="detail-value user-id">7</div>
                                                    </div>
                                                    
                                                    <div class="detail-item">
                                                        <div class="detail-label">Email</div>
                                                        <div class="detail-value">paul@gmail.com</div>
                                                    </div>
                                                    
                                                    <div class="detail-item">
                                                        <div class="detail-label">Total Orders</div>
                                                        <div class="detail-value">
                                                            <span class="badge bg-info detail-value badge-value">0</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Right Column -->
                                                    <div class="detail-item">
                                                        <div class="detail-label">Owned Stores</div>
                                                        <div class="detail-value">
                                                            <span class="badge bg-secondary detail-value badge-value">0</span>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="detail-item full-width">
                                                        <div class="detail-label">Account Created</div>
                                                        <div class="detail-value">December 02, 2025 12:48 PM</div>
                                                    </div>
                                                    
                                                    <div class="detail-item full-width">
                                                        <div class="detail-label">Last Updated</div>
                                                        <div class="detail-value">December 02, 2025 12:48 PM</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary" onclick="location.href='#'">Edit Profile</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Edit User Modal -->
                            <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Edit User</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="edit_first_name{{ $user->id }}" class="form-label">First Name</label>
                                                    <input type="text" class="form-control" id="edit_first_name{{ $user->id }}" name="first_name" value="{{ $user->first_name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="edit_last_name{{ $user->id }}" class="form-label">Last Name</label>
                                                    <input type="text" class="form-control" id="edit_last_name{{ $user->id }}" name="last_name" value="{{ $user->last_name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="edit_email{{ $user->id }}" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="edit_email{{ $user->id }}" name="email" value="{{ $user->email }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="edit_password{{ $user->id }}" class="form-label">Password (Leave blank to keep current)</label>
                                                    <input type="password" class="form-control" id="edit_password{{ $user->id }}" name="password" placeholder="Enter new password">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="edit_role{{ $user->id }}" class="form-label">Role</label>
                                                        <select class="form-select" id="edit_role{{ $user->id }}" name="role" required>
                                                        <option value="Customer" {{ $user->role == 'Customer' ? 'selected' : '' }}>Customer</option>
                                                        <option value="StoreOwner" {{ $user->role == 'StoreOwner' ? 'selected' : '' }}>Store Owner</option>
                                                        <option value="StoreManager" {{ $user->role == 'StoreManager' ? 'selected' : '' }}>Store Manager</option>
                                                        <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Administrator</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update User</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Delete User Modal -->
                            <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel{{ $user->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title text-danger" id="deleteUserModalLabel{{ $user->id }}">Confirm Delete</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="text-center mb-3">
                                                <i class="bi bi-exclamation-triangle text-danger display-4"></i>
                                            </div>
                                            <h5 class="text-center mb-3">Are you sure you want to delete this user?</h5>
                                            <div class="alert alert-warning">
                                                <strong>Warning:</strong> This action cannot be undone. All data associated with this user will be permanently deleted.
                                            </div>
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <h6>User Details:</h6>
                                                    <p class="mb-1"><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
                                                    <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                                                    <p class="mb-1"><strong>Role:</strong> <span class="badge {{ $badgeClass }}">{{ $displayRole }}</span></p>
                                                    <p class="mb-0"><strong>Joined:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete User</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="bi bi-people display-4 text-muted"></i>
                                    <p class="mt-2">No users found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="pagination-container mt-4">
                <nav>
                    {{ $users->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        @endif
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="Customer">Customer</option>
                            <option value="StoreOwner">Store Owner</option>
                            <option value="StoreManager">Store Manager</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Simple form validation for add user modal
    document.addEventListener('DOMContentLoaded', function() {
        const addUserForm = document.querySelector('#addUserModal form');
        if (addUserForm) {
            addUserForm.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                if (password.length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long.');
                }
            });
        }
        
        // Password validation for edit forms
        const editForms = document.querySelectorAll('form[action*="update"]');
        editForms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const passwordInput = form.querySelector('input[name="password"]');
                if (passwordInput && passwordInput.value && passwordInput.value.length < 6) {
                    e.preventDefault();
                    alert('New password must be at least 6 characters long.');
                }
            });
        });
        
        // Show success message if it exists
        @if(session('success'))
            alert('{{ session('success') }}');
        @endif
        
        @if(session('error'))
            alert('{{ session('error') }}');
        @endif
    });
</script>

</body>
</html>