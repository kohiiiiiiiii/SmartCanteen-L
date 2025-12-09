<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagerDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        
        // Get stores managed by this user
        $managedStores = DB::table('store_users')
            ->join('stores', 'store_users.store_id', '=', 'stores.store_id')
            ->where('store_users.user_id', $user->id)
            ->where('store_users.role', 'Manager')
            ->select('stores.*')
            ->get();

        $storeIds = $managedStores->pluck('store_id');

        $stats = [
            'stores_count' => $managedStores->count(),
            'total_orders' => Order::whereIn('store_id', $storeIds)->count(),
            'total_revenue' => Order::whereIn('store_id', $storeIds)->sum('total_amount') ?? 0,
            'total_items' => Menu::whereIn('store_id', $storeIds)->count(),
        ];

        // Recent orders for managed stores
        $recentOrders = Order::whereIn('store_id', $storeIds)
            ->with(['user', 'store'])
            ->latest()
            ->take(5)
            ->get();

        // Low stock items
        $lowStockItems = Menu::whereIn('store_id', $storeIds)
            ->where('stock', '<', 10)
            ->with('store')
            ->get();

        return view('manager.dashboard', compact('managedStores', 'stats', 'recentOrders', 'lowStockItems'));
    }
}