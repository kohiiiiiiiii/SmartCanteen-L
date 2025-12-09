<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - SmartCanteen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #ffc107;
            --secondary: #e4d211;
            --dark: #212529;
            --light: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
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
            background-color: var(--secondary);
            color: #000;
        }
        
        /* PROFILE SECTION */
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
        
        /* CONTENT AREA */
        .content-area {
            margin-left: 250px;
            padding: 2rem;
            width: 100%;
        }
        
        /* GLASS CARD STYLE */
        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.12);
            margin-bottom: 2rem;
        }
        
        /* FOOD ITEM CARDS */
        .food-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .food-card img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        /* BADGES */
        .badge-status { 
            font-size: 0.75rem; 
            padding: 0.35em 0.65em; 
            border-radius: 8px; 
        }
        
        .badge-pending { background: #ffc107; color: #212529; }
        .badge-completed { background: #198754; color: #fff; }
        .badge-preparing { background: #0dcaf0; color: #fff; }
        .badge-ready { background: #0d6efd; color: #fff; }
        
        /* STATS CARDS */
        .stat-card {
            border-radius: 15px;
            padding: 1.5rem;
            color: white;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.orders {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .stat-card.total {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .stat-card.stores {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .add-to-cart-btn {
            background: var(--secondary);
            color: #000;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .add-to-cart-btn:hover {
            background: #d4c00e;
            transform: scale(1.05);
        }
        
        /* CART & NOTIFICATION BADGES */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* ENHANCED SEARCH BAR */
        .search-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border: 2px solid var(--secondary);
        }
        
        .search-container {
            position: relative;
        }
        
        .search-container .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            font-size: 1.2rem;
        }
        
        .search-container input {
            padding-left: 55px;
            padding-right: 20px;
            height: 55px;
            border-radius: 12px;
            border: 2px solid #e9ecef;
            font-size: 1.1rem;
            transition: all 0.3s;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .search-container input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
            background: white;
        }
        
        .filter-btn {
            background: var(--secondary);
            color: #000;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .filter-btn:hover {
            background: #d4c00e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(228, 210, 17, 0.3);
        }
        
        .filter-btn:active {
            transform: translateY(0);
        }
        
        /* FILTER MODAL STYLES */
        .filter-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 4px solid var(--secondary);
        }
        
        .filter-section h6 {
            color: var(--dark);
            margin-bottom: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-section h6 i {
            color: var(--secondary);
        }
        
        .filter-checkbox {
            margin-bottom: 0.5rem;
        }
        
        .form-check-input:checked {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }
        
        .price-range-inputs {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        
        .price-range-inputs .form-control {
            flex: 1;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            transition: all 0.3s;
        }
        
        .price-range-inputs .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.25rem rgba(228, 210, 17, 0.25);
        }
        
        .availability-radio {
            display: flex;
            gap: 1rem;
        }
        
        .availability-radio .form-check {
            flex: 1;
            text-align: center;
            padding: 0.5rem;
            border-radius: 8px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .availability-radio .form-check:hover {
            border-color: var(--secondary);
        }
        
        .availability-radio .form-check-input:checked {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }
        
        .modal-footer .btn-primary {
            background: var(--secondary);
            color: #000;
            border: none;
            font-weight: 600;
        }
        
        .modal-footer .btn-primary:hover {
            background: #d4c00e;
        }
        
        .modal-footer .btn-secondary {
            background: #6c757d;
            color: white;
            border: none;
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
            .search-container input {
                font-size: 1rem;
                padding-left: 50px;
            }
            .filter-btn {
                padding: 0.5rem 1rem;
                font-size: 1rem;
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
            <a href="{{ route('customer.dashboard') }}" class="active">
                <i class="bi bi-house-door me-2"></i> Dashboard
            </a>
            <a href="#stores">
                <i class="bi bi-shop me-2"></i> Stores
            </a>
            <a href="#orderhistory">
                <i class="bi bi-clock-history me-2"></i> Order History
            </a>
            <a href="#" id="cart-link">
                <i class="bi bi-cart me-2"></i> Cart
                <span class="badge bg-danger float-end">3</span>
            </a>
            <a href="#">
                <i class="bi bi-gear me-2"></i> Settings
            </a>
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
                                case 'customer':
                                    $roleDisplay = 'Customer';
                                    $roleColor = 'text-success';
                                    break;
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
        <!-- Welcome Header with Cart & Notification -->
        <div class="glass-card mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">Welcome back, {{ Auth::user()->first_name }}!</h2>
                    <p class="text-muted mb-0">Browse our delicious menu and place your orders</p>
                </div>
                
                <div class="d-flex align-items-center gap-3">
                    <!-- Cart Button -->
                    <div class="position-relative">
                        <button class="btn btn-warning position-relative" id="cart-btn">
                            <i class="bi bi-cart-fill"></i>
                            <span class="notification-badge">3</span>
                        </button>
                    </div>
                    
                    <!-- Notification Button -->
                    <div class="dropdown position-relative">
                        <button class="btn btn-outline-secondary position-relative" id="notification-dropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-bell-fill"></i>
                            <span class="notification-badge">5</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notification-dropdown" style="width: 300px;">
                            <li><h6 class="dropdown-header">Notifications (5)</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <div class="me-3 text-primary">
                                            <i class="bi bi-bag-check"></i>
                                        </div>
                                        <div>
                                            <small>Order #1234 is ready for pickup</small>
                                            <div class="text-muted">10 minutes ago</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <div class="me-3 text-success">
                                            <i class="bi bi-cash-coin"></i>
                                        </div>
                                        <div>
                                            <small>Payment received for Order #1233</small>
                                            <div class="text-muted">2 hours ago</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">
                                    <div class="d-flex">
                                        <div class="me-3 text-warning">
                                            <i class="bi bi-shop"></i>
                                        </div>
                                        <div>
                                            <small>New store "Burger Corner" is now open</small>
                                            <div class="text-muted">Yesterday</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-center" href="#">View all notifications</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Search Bar -->
        <div class="search-card mb-4">
            <div class="row align-items-center">
                <div class="col-md-9">
                    <div class="search-container">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" class="form-control form-control-lg" placeholder="What are you craving for today? Search food, stores, or categories...">
                    </div>
                </div>
                <div class="col-md-3 text-end">
                    <button class="btn filter-btn w-100" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="bi bi-funnel me-2"></i> Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Popular Food Items -->
        <div class="glass-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0">🔥 Popular Food Items</h3>
                <a href="#" class="text-primary">View all</a>
            </div>
            
            <div class="row">
                <!-- Food Item 1 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Burger">
                        <div class="p-3">
                            <h5 class="mb-2">Classic Burger</h5>
                            <p class="text-muted small mb-3">Juicy beef patty with fresh veggies</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱129.00</span>
                                <span class="badge bg-primary">Breakfast</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Food Item 2 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Pizza">
                        <div class="p-3">
                            <h5 class="mb-2">Pepperoni Pizza</h5>
                            <p class="text-muted small mb-3">Cheesy pizza with pepperoni toppings</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱199.00</span>
                                <span class="badge bg-success">Lunch</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Food Item 3 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Fries">
                        <div class="p-3">
                            <h5 class="mb-2">French Fries</h5>
                            <p class="text-muted small mb-3">Crispy golden fries with ketchup</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱79.00</span>
                                <span class="badge bg-warning text-dark">Snack</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Food Item 4 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Fried Chicken">
                        <div class="p-3">
                            <h5 class="mb-2">Fried Chicken</h5>
                            <p class="text-muted small mb-3">Crispy fried chicken with rice</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱149.00</span>
                                <span class="badge bg-success">Lunch</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Second Row of Food Items -->
            <div class="row">
                <!-- Food Item 5 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Spaghetti">
                        <div class="p-3">
                            <h5 class="mb-2">Spaghetti</h5>
                            <p class="text-muted small mb-3">Italian pasta with meat sauce</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱119.00</span>
                                <span class="badge bg-success">Lunch</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Food Item 6 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Salad">
                        <div class="p-3">
                            <h5 class="mb-2">Garden Salad</h5>
                            <p class="text-muted small mb-3">Fresh vegetables with dressing</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱89.00</span>
                                <span class="badge bg-primary">Breakfast</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Food Item 7 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Double Burger">
                        <div class="p-3">
                            <h5 class="mb-2">Double Cheeseburger</h5>
                            <p class="text-muted small mb-3">Double patty with extra cheese</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱169.00</span>
                                <span class="badge bg-warning text-dark">Snack</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Food Item 8 -->
                <div class="col-md-3 mb-4">
                    <div class="food-card">
                        <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Pancakes">
                        <div class="p-3">
                            <h5 class="mb-2">Pancakes</h5>
                            <p class="text-muted small mb-3">Fluffy pancakes with maple syrup</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-success mb-0">₱99.00</span>
                                <span class="badge bg-info">Beverages</span>
                                <button class="add-to-cart-btn btn-sm">
                                    <i class="bi bi-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Modal -->
        <div class="modal fade" id="filterModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title"><i class="bi bi-funnel me-2"></i>Filter Options</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Category Filter -->
                        <div class="filter-section">
                            <h6><i class="bi bi-tags"></i> Category</h6>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-check filter-checkbox">
                                        <input class="form-check-input" type="checkbox" id="breakfast">
                                        <label class="form-check-label" for="breakfast">Breakfast</label>
                                    </div>
                                    <div class="form-check filter-checkbox">
                                        <input class="form-check-input" type="checkbox" id="lunch">
                                        <label class="form-check-label" for="lunch">Lunch</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check filter-checkbox">
                                        <input class="form-check-input" type="checkbox" id="snack">
                                        <label class="form-check-label" for="snack">Snack</label>
                                    </div>
                                    <div class="form-check filter-checkbox">
                                        <input class="form-check-input" type="checkbox" id="beverages">
                                        <label class="form-check-label" for="beverages">Beverages</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Price Range Filter -->
                        <div class="filter-section">
                            <h6><i class="bi bi-currency-dollar"></i> Price Range</h6>
                            <div class="price-range-inputs">
                                <div>
                                    <label class="form-label small">Minimum Price</label>
                                    <input type="number" class="form-control" placeholder="₱0" min="0" value="0">
                                </div>
                                <div>
                                    <label class="form-label small">Maximum Price</label>
                                    <input type="number" class="form-control" placeholder="₱500" min="0" value="500">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Availability Filter -->
                        <div class="filter-section">
                            <h6><i class="bi bi-check-circle"></i> Availability</h6>
                            <div class="availability-radio">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="availability" id="available" checked>
                                    <label class="form-check-label" for="available">Available</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="availability" id="sold">
                                    <label class="form-check-label" for="sold">Sold Out</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="availability" id="both">
                                    <label class="form-check-label" for="both">Both</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="clearFilters">Clear Filters</button>
                        <button type="button" class="btn btn-primary" id="applyFilters">Apply Filters</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart Preview Modal (Hidden by default) -->
        <div class="modal fade" id="cartModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Your Cart (3 items)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="cart-items">
                            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                                <div class="d-flex align-items-center">
                                    <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" 
                                         class="rounded me-3" width="60" height="60">
                                    <div>
                                        <h6 class="mb-1">Classic Burger</h6>
                                        <small class="text-muted">Quantity: 1</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="h6 mb-1">₱129.00</div>
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                                <div class="d-flex align-items-center">
                                    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" 
                                         class="rounded me-3" width="60" height="60">
                                    <div>
                                        <h6 class="mb-1">Pepperoni Pizza</h6>
                                        <small class="text-muted">Quantity: 1</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="h6 mb-1">₱199.00</div>
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center py-3">
                                <div class="d-flex align-items-center">
                                    <img src="https://images.unsplash.com/photo-1551782450-a2132b4ba21d?ixlib=rb-1.2.1&auto=format&fit=crop&w=100&q=80" 
                                         class="rounded me-3" width="60" height="60">
                                    <div>
                                        <h6 class="mb-1">French Fries</h6>
                                        <small class="text-muted">Quantity: 1</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="h6 mb-1">₱79.00</div>
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="total-section border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>₱407.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Service Fee:</span>
                                <span>₱20.00</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total:</span>
                                <span class="text-success">₱427.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Continue Shopping</button>
                        <button type="button" class="btn btn-primary">Proceed to Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cart button functionality
    const cartBtn = document.getElementById('cart-btn');
    const cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
    
    if (cartBtn) {
        cartBtn.addEventListener('click', function() {
            cartModal.show();
        });
    }
    
    // Add to cart buttons functionality
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            const foodName = this.closest('.food-card').querySelector('h5').textContent;
            alert(`${foodName} has been added to cart!`);
            
            // Update cart count (dummy functionality)
            const cartBadge = document.querySelector('#cart-link .badge');
            if (cartBadge) {
                const currentCount = parseInt(cartBadge.textContent);
                cartBadge.textContent = currentCount + 1;
            }
            
            const notificationBadge = document.querySelector('#cart-btn .notification-badge');
            if (notificationBadge) {
                const currentCount = parseInt(notificationBadge.textContent);
                notificationBadge.textContent = currentCount + 1;
            }
        });
    });
    
    // Search functionality
    const searchInput = document.querySelector('input[placeholder*="craving"]');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const foodCards = document.querySelectorAll('.food-card');
            
            foodCards.forEach(card => {
                const foodName = card.querySelector('h5').textContent.toLowerCase();
                const foodDesc = card.querySelector('.text-muted').textContent.toLowerCase();
                const category = card.querySelector('.badge').textContent.toLowerCase();
                
                if (foodName.includes(searchTerm) || foodDesc.includes(searchTerm) || category.includes(searchTerm)) {
                    card.parentElement.style.display = '';
                } else {
                    card.parentElement.style.display = 'none';
                }
            });
        });
    }
    
    // Filter functionality
    const filterModal = document.getElementById('filterModal');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const applyFiltersBtn = document.getElementById('applyFilters');
    
    // Clear filters button
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            // Uncheck all category checkboxes
            document.querySelectorAll('#filterModal .form-check-input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Reset price range
            document.querySelectorAll('#filterModal .form-control[type="number"]').forEach(input => {
                if (input.placeholder.includes('Minimum')) {
                    input.value = '0';
                } else {
                    input.value = '500';
                }
            });
            
            // Reset availability to "Available"
            document.getElementById('available').checked = true;
            
            alert('All filters have been cleared!');
        });
    }
    
    // Apply filters button
    if (applyFiltersBtn) {
        applyFiltersBtn.addEventListener('click', function() {
            // Get selected categories
            const selectedCategories = [];
            if (document.getElementById('breakfast').checked) selectedCategories.push('Breakfast');
            if (document.getElementById('lunch').checked) selectedCategories.push('Lunch');
            if (document.getElementById('snack').checked) selectedCategories.push('Snack');
            if (document.getElementById('beverages').checked) selectedCategories.push('Beverages');
            
            // Get price range
            const minPrice = parseFloat(document.querySelector('#filterModal input[placeholder*="Minimum"]').value) || 0;
            const maxPrice = parseFloat(document.querySelector('#filterModal input[placeholder*="Maximum"]').value) || 500;
            
            // Get availability
            const availability = document.querySelector('input[name="availability"]:checked').value;
            
            // Show filter summary
            let message = 'Filters applied:\n';
            if (selectedCategories.length > 0) {
                message += `Categories: ${selectedCategories.join(', ')}\n`;
            } else {
                message += `Categories: All\n`;
            }
            message += `Price: ₱${minPrice} - ₱${maxPrice}\n`;
            message += `Availability: ${availability}`;
            
            alert(message);
            
            // Close the modal
            const modalInstance = bootstrap.Modal.getInstance(filterModal);
            modalInstance.hide();
            
            // In a real app, you would filter the food items based on these criteria
            // For now, we'll just demonstrate with console log
            console.log('Filter Criteria:', {
                categories: selectedCategories,
                priceRange: { min: minPrice, max: maxPrice },
                availability: availability
            });
        });
    }
});
</script>
</body>
</html>