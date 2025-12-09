<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Store - SmartCanteen</title>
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

        .form-container {
            background: rgba(255,255,255,0.92);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control,
        .form-select {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #e4d211ff;
            box-shadow: 0 0 0 0.2rem rgba(228, 210, 17, 0.25);
        }

        .image-preview-container {
            margin-top: 1rem;
            text-align: center;
        }

        .image-preview {
            max-width: 300px;
            max-height: 300px;
            border-radius: 10px;
            border: 2px solid #e4d211ff;
            object-fit: cover;
            margin: 1rem auto;
        }

        .image-placeholder {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #e4d211ff 0%, #ba9d08ff 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            margin: 1rem auto;
        }

        .btn-back {
            margin-bottom: 2rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #e4d211ff 0%, #ba9d08ff 100%);
            border: none;
            color: #1b1b18;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #ba9d08ff 0%, #8b7a06ff 100%);
            color: #1b1b18;
        }

        .error-text {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 0.25rem;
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

            .image-preview,
            .image-placeholder {
                max-width: 100%;
                width: 100%;
                height: auto;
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
            <h2 class="fw-bold">Edit Store</h2>
            <p class="text-muted mb-0">{{ $store->store_name }}</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle me-2"></i>Errors found:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="form-container">
            <form action="{{ route('admin.stores.update', $store->store_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <!-- Store Name -->
                        <div class="form-group">
                            <label class="form-label">Store Name <span class="text-danger">*</span></label>
                            <input type="text" name="store_name" class="form-control @error('store_name') is-invalid @enderror" 
                                   value="{{ old('store_name', $store->store_name) }}" required>
                            @error('store_name')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="4">{{ old('description', $store->description) }}</textarea>
                            @error('description')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Owner Selection -->
                        <div class="form-group">
                            <label class="form-label">Store Owner <span class="text-danger">*</span></label>
                            <select name="owner_id" class="form-select @error('owner_id') is-invalid @enderror" required>
                                <option value="">-- Select Owner --</option>
                                @foreach($owners as $owner)
                                    <option value="{{ $owner->id }}" 
                                            {{ old('owner_id', $store->owner_id) == $owner->id ? 'selected' : '' }}>
                                        {{ $owner->first_name }} {{ $owner->last_name }} ({{ $owner->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('owner_id')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <!-- Store Picture -->
                        <div class="form-group">
                            <label class="form-label">Store Picture</label>
                            <input type="file" name="picture" id="picture" class="form-control @error('picture') is-invalid @enderror" 
                                   accept="image/jpeg,image/png,image/gif" onchange="previewImage(event)">
                            <small class="text-muted d-block mt-2">Max 2MB. Formats: JPG, PNG, GIF</small>
                            @error('picture')
                                <div class="error-text">{{ $message }}</div>
                            @enderror

                            <!-- Current or Preview Image -->
                            <div class="image-preview-container">
                                @if($store->picture)
                                    <img id="preview" src="{{ asset('storage/' . $store->picture) }}" alt="Current picture" class="image-preview">
                                @else
                                    <div id="placeholder" class="image-placeholder">
                                        <i class="bi bi-image"></i>
                                    </div>
                                    <img id="preview" src="#" alt="Preview" class="image-preview" style="display: none;">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 pt-4 border-top">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.stores') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');
        const placeholder = document.getElementById('placeholder');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);
        }
    }
</script>
</body>
</html>
