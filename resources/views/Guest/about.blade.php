<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCanteen | About Us</title>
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
            padding-top: 80px;
        }

        /* Topbar - same as landing page */
        .topbar {
            background: #ffffff;
            padding: 1.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 80px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
            color: #333;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .topbar-links a:hover,
        .topbar-links a.active {
            background-color: #e4d211ff;
            color: #333;
        }

        .topbar-right {
            display: flex;
            gap: 1rem;
        }

        .topbar-right a {
            color: #333;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }

        .topbar-right a:hover {
            background-color: #f8f9fa;
        }

        .topbar-right a.active {
            background-color: #e4d211ff;
            border-color: #e4d211ff;
        }

        /* About Content */
        .about-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Single Card */
        .about-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
        }

        .about-card:hover {
            transform: translateY(-5px);
        }

        .about-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .about-logo {
            width: 150px;
            height: auto;
            margin-bottom: 1rem;
        }

        .about-title {
            color: #ba9d08ff;
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Card Content */
        .card-content {
            color: #555;
            line-height: 1.6;
        }

        .card-content p {
            margin-bottom: 1.5rem;
        }

        .section-title {
            color: #ba9d08ff;
            margin: 2.5rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e4d211ff;
            font-weight: 600;
        }

        /* Simple Values */
        .values {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .value-item {
            text-align: center;
            padding: 1rem;
        }

        .value-icon {
            font-size: 2rem;
            color: #ba9d08ff;
            margin-bottom: 0.5rem;
        }

        .value-title {
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Simple Buttons */
        .simple-buttons {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #e9ecef;
        }

        .btn-simple {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }

        .btn-simple:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 225, 30, 0.4);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .topbar {
                padding: 1rem;
                height: 70px;
            }
            
            body {
                padding-top: 70px;
            }
            
            .topbar-logo {
                width: 100px;
            }
            
            .topbar-links a span,
            .topbar-right a span {
                display: none;
            }
            
            .topbar-links a i,
            .topbar-right a i {
                margin-right: 0;
            }
            
            .about-title {
                font-size: 2rem;
            }
            
            .about-card {
                padding: 1.5rem;
            }
            
            .values {
                grid-template-columns: 1fr;
            }
            
            .simple-buttons {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn-simple {
                width: 100%;
                margin: 0;
            }
        }
    </style>
</head>
<body>

<!-- Topbar -->
<nav class="topbar">
    <div class="topbar-left">
        <img src="{{ asset('smartcanteenLogo.png') }}" alt="SmartCanteen" class="topbar-logo">
        <div class="topbar-links">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> <span>Home</span></a>
            <a href="{{ route('guest.about') }}" class="active"><i class="bi bi-info-circle"></i> <span>About</span></a>
        </div>
    </div>
    <div class="topbar-right">
        <a href="{{ route('login') }}"  class="active"><i class="bi bi-box-arrow-in-right"></i> <span>Login</span></a>
        <a href="{{ route('register') }}"><i class="bi bi-person-plus"></i> <span>Register</span></a>
    </div>
</nav>

<!-- Main Content -->
<div class="about-container">
    <div class="about-card">
        <!-- Header inside the card -->
        <div class="about-header">
            <img src="{{ asset('smartcanteenLogo.png') }}" alt="SmartCanteen" class="about-logo rounded-pill">
            <h1 class="about-title">About SmartCanteen</h1>
        </div>

        <!-- All content in one card -->
        <div class="card-content">
            <p>SmartCanteen was created to solve a simple problem: students were wasting too much time waiting in cafeteria lines. We wanted to make campus dining faster, smarter, and more convenient for everyone.</p>
            <p>What started as a student project in 2024 has grown into a platform that connects thousands of students with campus food vendors every day.</p>
            
            <h3 class="section-title">What We Do</h3>
            <p>We connect students with campus food vendors through a simple online platform. Students can order ahead, skip the lines, and get their food ready when they arrive.</p>
            
            <div class="values">
                <div class="value-item">
                    <div class="value-icon"><i class="bi bi-clock"></i></div>
                    <h4 class="value-title">Save Time</h4>
                    <p>Order ahead, skip lines</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="bi bi-shop"></i></div>
                    <h4 class="value-title">Support Vendors</h4>
                    <p>Help campus businesses grow</p>
                </div>
                <div class="value-item">
                    <div class="value-icon"><i class="bi bi-people"></i></div>
                    <h4 class="value-title">Community</h4>
                    <p>Built for campus life</p>
                </div>
            </div>

            <h3 class="section-title">Our Mission</h3>
            <p>To make campus dining convenient, efficient, and enjoyable for students while helping campus food vendors grow their businesses.</p>
            <p>We believe technology should make campus life better, not more complicated. That's why we keep things simple.</p>

            <!-- Call to Action -->
            <div class="simple-buttons">
                <a href="{{ route('home') }}" class="btn-simple">
                    <i class="bi bi-house-door me-2"></i> Back to Home
                </a>
                <a href="{{ route('register') }}" class="btn-simple">
                    <i class="bi bi-person-plus me-2"></i> Join Now
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>