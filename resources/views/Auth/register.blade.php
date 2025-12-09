<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCanteen | Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            padding-top: 80px; /* Space for fixed topbar */
        }

        /* Topbar styling - SAME AS LOGIN PAGE */
        .topbar {
            background: #ffffffff;
            color: black;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 80px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .topbar-logo {
            width: 120px;
            height: auto;
        }

        .topbar-links {
            display: flex;
            gap: 0.5rem;
        }

        .topbar-links a {
            display: flex;
            align-items: center;
            color: black;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .topbar-links a:hover,
        .topbar-links a.active {
            background-color: #e4d211ff;
            color: black;
        }

        .topbar-links a i {
            margin-right: 0.5rem;
        }

        /* Right side navigation for login/register */
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-right a {
            display: flex;
            align-items: center;
            color: black;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            transition: all 0.3s;
            border: 1px solid #dee2e6;
        }

        .topbar-right a:hover {
            background-color: #f8f9fa;
            border-color: #ba9d08ff;
        }

        .topbar-right a.active {
            background-color: #e4d211ff;
            color: black;
            font-weight: 500;
            border-color: #e4d211ff;
        }

        .topbar-right a i {
            margin-right: 0.5rem;
        }

        /* Register Card */
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            margin: 0 auto;
            transition: transform 0.3s ease;
        }

        .register-card:hover {
            transform: translateY(-5px);
        }

        .logo-big {
            width: 10rem;
            height: 5.3rem;
            margin: 0 auto 1.5rem;
            display: block;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #e7d50eff;
            box-shadow: 0 0 0 0.2rem rgba(228,153,13,0.25);
        }

        .btn-register {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243,225,30,0.4);
            color: white;
        }

        .register-link {
            color: #ba9d08ff;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link:hover {
            text-decoration: underline;
            color: #8a7506ff;
        }

        /* Responsive design */
        @media (max-width: 992px) {
            .topbar {
                padding: 0.75rem 1rem;
            }
            
            .topbar-links a span {
                display: none;
            }
            
            .topbar-links a i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .topbar-right a span {
                display: none;
            }
            
            .topbar-right a i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .topbar-right a {
                padding: 0.5rem 1rem;
            }
            
            .register-card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }
            
            .topbar {
                height: 70px;
                padding: 0.5rem 1rem;
            }
            
            .topbar-left {
                gap: 1rem;
            }
            
            .topbar-logo {
                width: 100px;
            }
            
            .register-card {
                margin: 0 1rem;
            }
        }

        @media (max-width: 480px) {
            .topbar-links a,
            .topbar-right a {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>

<!-- Topbar -->
<nav class="topbar">
    <div class="topbar-left">
        <img src="{{ asset('smartcanteenLogo.png') }}" alt="SmartCanteen logo" class="topbar-logo">
        
        <div class="topbar-links">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> <span>Home</span></a>
            <a href="{{ route('guest.about') }}"><i class="bi bi-info-circle"></i> <span>About</span></a>
        </div>
    </div>
    
    <!-- Right side with login/register links -->
    <div class="topbar-right">
        <a href="{{ route('login') }}" class="active"><i class="bi bi-box-arrow-in-right"></i> <span>Login</span></a>
        <a href="{{ route('register') }}"><i class="bi bi-person-plus"></i> <span>Register</span></a>
    </div>
</nav>

<!-- Main Content Area -->
<div class="container p-4">
    <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
        <div class="col-md-8 col-lg-6">
            <!-- Register Card -->
            <div class="register-card">
                <img src="{{ asset('smartcanteenLogo.png') }}" class="logo-big rounded-pill">
                
                <h3 class="text-center mb-3">Create Your Account</h3>
                <p class="text-center text-muted mb-4">Join SmartCanteen today</p>

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <!-- FIRST + MIDDLE NAME -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>

                        <div class="col-md-6">
                            <label>Middle Name</label>
                            <input type="text" class="form-control" name="middle_name">
                        </div>
                    </div>

                    <!-- LAST + SUFFIX -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>

                        <div class="col-md-6">
                            <label>Suffix</label>
                            <input type="text" class="form-control" name="suffix" placeholder="Jr, Sr…">
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                    <!-- PASSWORD -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>

                        <div class="col-md-6">
                            <label>Confirm Password</label>
                            <input type="password" class="form-control" name="password_confirmation" required>
                        </div>
                    </div>

                    <!-- HIDDEN FIELDS FOR NEW DATABASE -->
                    <input type="hidden" name="role" value="customer">
                    <input type="hidden" name="status" value="active">

                    <!-- SUBMIT BUTTON -->
                    <button type="submit" class="btn btn-register mb-3">
                        <i class="bi bi-person-plus me-2"></i> Create Account
                    </button>

                    <p class="text-center mt-3">Already have an account? 
                        <a href="{{ route('login') }}" class="register-link">Sign In</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>