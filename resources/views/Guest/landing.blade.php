<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartCanteen | Delicious Campus Food Delivered</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* ... (keep all your existing styles) ... */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-yellow: #edb90eff;
            --light-yellow: #eee2a5ff;
            --dark-yellow: #ba9d08ff;
            --white: #ffffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #333;
            padding-top: 80px; /* Space for fixed topbar */
        }

        /* Topbar styling - SAME AS LOGIN PAGE */
        .topbar {
            background: #ffffffff;
            color: black;
            padding: 2.5rem 2rem; /* Fixed: Same as Login page */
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

        /* Hero Section with landingpic - NO BLACK OVERLAY */
        .hero-section {
            background: url("{{ asset('landingpic.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 6rem 2rem 4rem;
            position: relative;
        }

        /* Optional: Light overlay for better text readability */
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.2); /* Very light overlay */
            z-index: 0;
        }

        .hero-content {
            max-width: 800px;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: white;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.7);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 600px;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
            font-weight: 500;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(243, 225, 30, 0.5);
            color: white;
        }

        .btn-hero-secondary {
            background: transparent;
            color: white;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: 2px solid white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .btn-hero-secondary:hover {
            background: white;
            color: black;
            transform: translateY(-3px);
        }

        /* Features Section */
        .features-section {
            padding: 5rem 2rem;
            background: var(--white);
        }

        .section-title {
            text-align: center;
            color: #ba9d08ff;
            border-bottom: 3px solid #e4d211ff;
            padding-bottom: 0.5rem;
            margin-bottom: 3rem;
            font-weight: 700;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            height: 100%;
            border-left: 5px solid #e4d211ff;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.8rem;
        }

        .feature-title {
            color: #ba9d08ff;
            margin-bottom: 1rem;
        }

        /* Store Owner Section */
        .store-owner-section {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            padding: 5rem 2rem;
            color: black;
        }

        .store-owner-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .store-owner-title {
            color: #ba9d08ff;
            border-bottom: 3px solid #e4d211ff;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .benefit-list {
            list-style: none;
            padding: 0;
        }

        .benefit-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .benefit-list li i {
            color: #ba9d08ff;
            font-size: 1.2rem;
        }

        /* Enhanced Store Request Modal */
        .store-modal .modal-content {
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 3px solid #e4d211ff;
            overflow: hidden;
        }

        .store-modal .modal-header {
            background: linear-gradient(135deg, #eee2a5ff 0%, #edb90eff 100%);
            color: #333;
            padding: 1.5rem;
            border-bottom: 3px solid #ba9d08ff;
        }

        .store-modal .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .store-modal .modal-body {
            padding: 2rem;
            background: linear-gradient(to bottom, #fefefe, #f8f9fa);
        }

        .store-modal .modal-footer {
            background: #f8f9fa;
            padding: 1.5rem;
            border-top: 1px solid #e4d211ff;
        }

        .modal-section-title {
            color: #ba9d08ff;
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e4d211ff;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .modal-section-title i {
            font-size: 1.2rem;
        }

        .store-modal .form-label {
            color: #555;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .store-modal .form-control {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s;
        }

        .store-modal .form-control:focus {
            border-color: #e4d211ff;
            box-shadow: 0 0 0 0.25rem rgba(228, 210, 17, 0.25);
        }

        .required-field::after {
            content: " *";
            color: #dc3545;
        }

        .store-modal .btn-primary {
            background: linear-gradient(135deg, #ffe100ff 0%, #ba9d08ff 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(186, 157, 8, 0.3);
        }

        .store-modal .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(186, 157, 8, 0.4);
        }

        .store-modal .btn-secondary {
            background: #6c757d;
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .store-modal .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .info-box {
            background: rgba(228, 210, 17, 0.1);
            border-left: 4px solid #e4d211ff;
            padding: 1rem;
            border-radius: 5px;
            margin-top: 1.5rem;
        }

        .info-box i {
            color: #ba9d08ff;
            margin-right: 0.5rem;
        }

        /* NEW STYLES FOR IMAGE UPLOAD */
        .image-upload-container {
            margin-top: 1rem;
        }

        .image-preview-container {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .image-preview {
            width: 120px;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
            border: 2px dashed #e4d211ff;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-preview-placeholder {
            text-align: center;
            color: #6c757d;
            padding: 1rem;
        }

        .image-preview-placeholder i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
            color: #e4d211ff;
        }

        .file-upload-btn {
            background: #f8f9fa;
            border: 2px dashed #e4d211ff;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 0.5rem;
        }

        .file-upload-btn:hover {
            background: rgba(228, 210, 17, 0.1);
            border-color: #ba9d08ff;
        }

        .file-upload-btn i {
            font-size: 2rem;
            color: #e4d211ff;
            margin-bottom: 0.5rem;
        }

        .file-upload-text {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .file-upload-input {
            display: none;
        }

        .remove-image-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(220, 53, 69, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            z-index: 10;
        }

        .remove-image-btn:hover {
            background: #dc3545;
        }

        /* Responsive Design */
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
            
            .hero-title {
                font-size: 2.8rem;
            }
            
            .store-modal .modal-dialog {
                margin: 1rem;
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
            
            .hero-section {
                padding: 4rem 1rem 3rem;
                text-align: center;
            }
            
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-actions {
                justify-content: center;
            }
            
            .store-modal .modal-body {
                padding: 1.5rem;
            }
            
            .image-preview {
                width: 100px;
                height: 100px;
            }
        }

        @media (max-width: 480px) {
            .topbar-links a,
            .topbar-right a {
                padding: 0.5rem;
            }
            
            .hero-title {
                font-size: 1.8rem;
            }
            
            .btn-hero-primary,
            .btn-hero-secondary {
                padding: 0.75rem 1.5rem;
                width: 100%;
                justify-content: center;
            }
            
            .image-preview {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>

<!-- Topbar - EXACTLY SAME AS LOGIN PAGE -->
<nav class="topbar">
    <div class="topbar-left">
        <img src="{{ asset('smartcanteenLogo.png') }}" alt="SmartCanteen logo" class="topbar-logo">
        
        <div class="topbar-links">
            <a href="{{ route('home') }}" class="active"><i class="bi bi-house-door"></i> <span>Home</span></a>
            <a href="{{ route('guest.about') }}"><i class="bi bi-info-circle"></i> <span>About</span></a>
        </div>
    </div>
    
    <!-- Right side with login/register links -->
    <div class="topbar-right">
        <a href="{{ route('login') }}" class="active"><i class="bi bi-box-arrow-in-right"></i> <span>Login</span></a>
        <a href="{{ route('register') }}"><i class="bi bi-person-plus"></i> <span>Register</span></a>
    </div>
</nav>

<!-- Hero Section with landingpic - NO BLACK OVERLAY -->
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Your Favorite Campus Food Delivered Hot & Delicious</h1>
        <p class="hero-subtitle">
            Keep it easy with these simple but delicious meals. From quick breakfasts to satisfying lunches and fuss-free snacks. 
            Order from campus canteens and skip the lines.
        </p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-hero-primary">
                <i class="bi bi-play-fill"></i> Get Started
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">Why Choose SmartCanteen?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h3 class="feature-title">Save Time</h3>
                    <p>Order ahead and skip the long queues. Your food will be ready when you arrive.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h3 class="feature-title">Fresh & Healthy</h3>
                    <p>All meals are prepared fresh daily by campus canteens using quality ingredients.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h3 class="feature-title">Easy Ordering</h3>
                    <p>Order from any device. Simple interface, quick checkout, and multiple payment options.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Store Owner Section -->
<section class="store-owner-section">
    <div class="container">
        <div class="store-owner-card">
            <h2 class="store-owner-title">Want to Open a Store on Campus?</h2>
            <p class="mb-4">Join our growing network of campus food providers and reach thousands of students daily.</p>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <ul class="benefit-list">
                        <li><i class="bi bi-check-circle-fill"></i> Access to thousands of students</li>
                        <li><i class="bi bi-check-circle-fill"></i> No commission for the first 3 months</li>
                        <li><i class="bi bi-check-circle-fill"></i> Easy-to-use management dashboard</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul class="benefit-list">
                        <li><i class="bi bi-check-circle-fill"></i> Real-time order notifications</li>
                        <li><i class="bi bi-check-circle-fill"></i> Sales analytics and reporting</li>
                        <li><i class="bi bi-check-circle-fill"></i> Dedicated support team</li>
                    </ul>
                </div>
            </div>
            
            <button class="btn-hero-primary w-100" data-bs-toggle="modal" data-bs-target="#storeRequestModal">
                <i class="bi bi-shop me-2"></i> Apply to Open a Store
            </button>
        </div>
    </div>
</section>

<!-- Enhanced Store Request Modal with Image Upload -->
<div class="modal fade store-modal" id="storeRequestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-shop me-2"></i> Apply to Open a Store on Campus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('store.request.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <!-- Store Owner Information -->
                    <div class="mb-4">
                        <h6 class="modal-section-title">
                            <i class="bi bi-person-badge"></i> Store Owner Information
                        </h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">First Name *</label>
                                <input type="text" name="first_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Middle Name *</label>
                                <input type="text" name="middle_name" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Last Name *</label>
                                <input type="text" name="last_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Suffix</label>
                                <input type="text" class="form-control" name="suffix" placeholder="Jr, Sr…">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" class="form-control">
                            </div>
                        </div>
                        
                        <!-- Profile Picture Upload -->
                        <div class="image-upload-container">
                            <label class="form-label">Profile Picture (Optional)</label>
                            <div class="file-upload-btn" onclick="document.getElementById('profile-picture-input').click()">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <p class="file-upload-text">Click to upload profile picture</p>
                                <p class="file-upload-text"><small>Recommended: Square image, max 2MB</small></p>
                            </div>
                            <input type="file" id="profile-picture-input" name="profile_picture" class="file-upload-input" accept="image/*" onchange="previewImage(event, 'profile-preview')">
                            
                            <div class="image-preview-container">
                                <div class="image-preview" id="profile-preview">
                                    <div class="image-preview-placeholder">
                                        <i class="bi bi-person-circle"></i>
                                        <small>No image selected</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Store Information -->
                    <div class="mb-4">
                        <h6 class="modal-section-title">
                            <i class="bi bi-shop-window"></i> Store Information
                        </h6>
                        <div class="mb-3">
                            <label class="form-label required-field">Store Name *</label>
                            <input type="text" name="store_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preferred Location</label>
                            <input type="text" name="store_location" class="form-control" placeholder="e.g., Ground Floor, Near Main Entrance">
                        </div>
                        
                        <!-- Store Picture Upload -->
                        <div class="mb-3">
                            <label class="form-label">Store Picture (Optional)</label>
                            <div class="file-upload-btn" onclick="document.getElementById('store-picture-input').click()">
                                <i class="bi bi-images"></i>
                                <p class="file-upload-text">Click to upload store picture</p>
                                <p class="file-upload-text"><small>Recommended: Landscape image, max 2MB</small></p>
                            </div>
                            <input type="file" id="store-picture-input" name="store_picture" class="file-upload-input" accept="image/*" onchange="previewImage(event, 'store-preview')">
                            
                            <div class="image-preview-container">
                                <div class="image-preview" id="store-preview">
                                    <div class="image-preview-placeholder">
                                        <i class="bi bi-shop"></i>
                                        <small>No image selected</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Store Description</label>
                            <textarea name="store_description" class="form-control" rows="3" placeholder="What type of food/items will you sell?"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Why do you want to open a store?</label>
                            <textarea name="reason_for_request" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <!-- Information Box -->
                    <div class="info-box">
                        <i class="bi bi-info-circle"></i>
                        <small>
                            After submitting your request, an administrator will review it. 
                            If approved, you'll receive login credentials to access your Store Owner account.
                            <br><br>
                            <strong>Note:</strong> Uploaded images should be in JPG, PNG, or GIF format. Maximum file size is 2MB per image.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i> Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Image preview function
    function previewImage(event, previewId) {
        const input = event.target;
        const previewContainer = document.getElementById(previewId);
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Check file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('File size should not exceed 2MB');
                input.value = '';
                return;
            }
            
            // Check file type
            const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, or GIF)');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewContainer.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                    <button type="button" class="remove-image-btn" onclick="removeImage('${previewId}', '${input.id}')">
                        <i class="bi bi-x"></i>
                    </button>
                `;
            }
            
            reader.readAsDataURL(file);
        }
    }

    // Remove image function
    function removeImage(previewId, inputId) {
        const previewContainer = document.getElementById(previewId);
        const input = document.getElementById(inputId);
        
        // Reset to placeholder
        if (previewId === 'profile-preview') {
            previewContainer.innerHTML = `
                <div class="image-preview-placeholder">
                    <i class="bi bi-person-circle"></i>
                    <small>No image selected</small>
                </div>
            `;
        } else {
            previewContainer.innerHTML = `
                <div class="image-preview-placeholder">
                    <i class="bi bi-shop"></i>
                    <small>No image selected</small>
                </div>
            `;
        }
        
        // Clear file input
        input.value = '';
    }

    // Show success message if store request was submitted
    @if(session('success'))
        alert('{{ session('success') }}');
    @endif

    // Form validation
    const storeForm = document.querySelector('#storeRequestModal form');
    if (storeForm) {
        storeForm.addEventListener('submit', function(e) {
            const requiredFields = storeForm.querySelectorAll('[required]');
            let isValid = true;
            
            // Check required fields
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            // Check file sizes if files are selected
            const profilePic = document.getElementById('profile-picture-input');
            const storePic = document.getElementById('store-picture-input');
            
            if (profilePic.files[0] && profilePic.files[0].size > 2 * 1024 * 1024) {
                alert('Profile picture size should not exceed 2MB');
                isValid = false;
            }
            
            if (storePic.files[0] && storePic.files[0].size > 2 * 1024 * 1024) {
                alert('Store picture size should not exceed 2MB');
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields marked with * and ensure images are under 2MB');
            }
        });
        
        // Clear validation on input
        storeForm.querySelectorAll('input, textarea').forEach(field => {
            field.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
        });
    }

    // Reset form when modal is closed
    document.getElementById('storeRequestModal').addEventListener('hidden.bs.modal', function () {
        const form = this.querySelector('form');
        if (form) {
            form.reset();
            // Reset image previews
            removeImage('profile-preview', 'profile-picture-input');
            removeImage('store-preview', 'store-picture-input');
        }
    });
</script>
</body>
</html>