<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCanteen | Login</title>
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

        /* Topbar styling */
        .topbar {
            background: #ffffffff;
            color: black;
            padding: 2.5rem 2rem;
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

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            max-width: 450px;
            width: 100%;
            padding: 2.5rem;
            transition: transform 0.3s ease;
            margin: 0 auto;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .logo {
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
            box-shadow: 0 0 0 0.2rem rgba(228, 153, 13, 0.25);
        }

        .btn-login {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 225, 30, 0.4);
            color: white;
        }

        .login-link {
            color: #ba9d08ff;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link:hover {
            text-decoration: underline;
            color: #8a7506ff;
        }

        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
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
            
            .login-card {
                padding: 1.5rem;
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
            <!-- Login Card -->
            <div class="login-card">
                <img src="{{ asset('smartcanteenLogo.png') }}" alt="SmartCanteen" class="logo rounded-pill">
                
                <h3 class="text-center mb-3">Welcome Back</h3>
                <p class="text-center text-muted mb-4">Sign in to your SmartCanteen account</p>

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required
                               placeholder="Enter your email address">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3 position-relative">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required
                               placeholder="Enter your password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        <div>
                            <a href="#" class="text-decoration-none" style="color: #ba9d08ff;">Forgot password?</a>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-login mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>

                    <!-- Register Link -->
                    <div class="text-center">
                        <p>Don't have an account? <a href="{{ route('register') }}" class="login-link">Create one here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Form validation
    document.getElementById('loginForm').addEventListener('submit', function(event) {
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        
        if (!email.value || !password.value) {
            event.preventDefault();
            if (!email.value) {
                email.classList.add('is-invalid');
            }
            if (!password.value) {
                password.classList.add('is-invalid');
            }
        }
    });

    // Clear validation on input
    document.getElementById('email').addEventListener('input', function() {
        this.classList.remove('is-invalid');
    });

    document.getElementById('password').addEventListener('input', function() {
        this.classList.remove('is-invalid');
    });

    // Toggle password visibility (if you add the eye icon)
    const passwordToggle = document.querySelector('.password-toggle');
    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    }
</script>
</body>
</html>