<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\PublicController; // Make sure this is imported
use Illuminate\Support\Facades\Route;

// Public routes (no login required)
Route::get('/', function () {
    return view('guest.landing');
})->name('home');

Route::get('/about', function () {
    return view('guest.about');
})->name('guest.about');

// Store request route - MUST be outside any middleware groups
Route::post('/store-request', [PublicController::class, 'submitStoreRequest'])->name('store.request.submit');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    
    // Default dashboard redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match($user->role) {
            'Admin' => redirect()->route('admin.dashboard'),
            'StoreOwner' => redirect()->route('owner.dashboard'),
            'StoreManager' => redirect()->route('manager.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    })->name('dashboard');

    // Admin routes (all admin functionality)
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard and listing routes
        Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
        Route::get('/stores', [AdminDashboardController::class, 'stores'])->name('stores');
        Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('orders');
        Route::get('/requests', [AdminDashboardController::class, 'requests'])->name('requests');
        Route::get('/messages', [AdminDashboardController::class, 'messages'])->name('messages');
        
        // Store management routes
        Route::get('/stores/{id}/show', [AdminDashboardController::class, 'showStore'])->name('stores.show');
        Route::get('/stores/{id}/edit', [AdminDashboardController::class, 'editStore'])->name('stores.edit');
        Route::put('/stores/{id}', [AdminDashboardController::class, 'updateStore'])->name('stores.update');
        Route::delete('/stores/{id}', [AdminDashboardController::class, 'deleteStore'])->name('stores.delete');
        
        // Store requests management routes (Add these)
        Route::get('/store-requests', [AdminDashboardController::class, 'storeRequests'])->name('store.requests');
        Route::post('/store-requests/{id}/update-status', [AdminDashboardController::class, 'updateStoreRequestStatus'])->name('store.requests.update');
        
        // Action routes
        Route::post('/requests/{id}/approve', [AdminDashboardController::class, 'approveRequest'])->name('requests.approve');
        Route::post('/requests/{id}/reject', [AdminDashboardController::class, 'rejectRequest'])->name('requests.reject');
        Route::post('/messages/{id}/reply', [AdminDashboardController::class, 'replyToMessage'])->name('messages.reply');
        
        // User management routes (CRUD)
        Route::post('/users', [AdminDashboardController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{id}', [AdminDashboardController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminDashboardController::class, 'deleteUser'])->name('users.delete');
    });

    // Store Owner routes
    Route::middleware(['owner'])->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/stores', [OwnerDashboardController::class, 'stores'])->name('stores');
        Route::get('/stores/manage/{storeId}', [OwnerDashboardController::class, 'manage'])->name('stores.manage');
        Route::post('/stores', [OwnerDashboardController::class, 'storeStore'])->name('stores.store');
        Route::post('/requests', [OwnerDashboardController::class, 'storeRequest'])->name('requests.store');
        Route::post('/contact-admin', [OwnerDashboardController::class, 'contactAdmin'])->name('contact.admin');
    });


    // Store Manager routes
    Route::prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'dashboard'])->name('dashboard');
    });

    // Customer routes
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [CustomerDashboardController::class, 'orders'])->name('orders');
        Route::get('/customer/dashboard', [DashboardController::class, 'index'])->name('customer.dashboard');
Route::post('/customer/add-to-cart', [DashboardController::class, 'addToCart'])->name('customer.add.to.cart');
Route::get('/customer/cart', [DashboardController::class, 'cart'])->name('customer.cart');
    });
});