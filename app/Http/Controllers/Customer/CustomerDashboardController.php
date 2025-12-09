<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use App\Models\Menu;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        // Recent orders
        $recentOrders = Order::where('user_id', $user->id)
            ->with('store')
            ->latest()
            ->take(5)
            ->get();

        // Favorite stores (stores with most orders from this user)
        $favoriteStores = Store::whereHas('orders', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->withCount(['orders' => function($query) use ($user) {
            $query->where('user_id', $user->id);
        }])
        ->orderBy('orders_count', 'desc')
        ->take(3)
        ->get();

        // Available stores with menu items
        $stores = Store::with(['menuItems' => function($query) {
            $query->where('stock', '>', 0);
        }])
        ->whereHas('menuItems', function($query) {
            $query->where('stock', '>', 0);
        })
        ->get();

        return view('customer.dashboard', compact('recentOrders', 'favoriteStores', 'stores'));
    }

    public function orders()
    {
        $user = auth()->user();
        $orders = Order::where('user_id', $user->id)
            ->with('store')
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }
}