<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OwnerDashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get owner's stores with stats using manual queries
        $stores = Store::where('owner_id', $user->id)
            ->select('stores.*')
            ->selectRaw('(SELECT COUNT(*) FROM orders WHERE orders.store_id = stores.store_id) as orders_count')
            ->selectRaw('(SELECT COUNT(*) FROM menu WHERE menu.store_id = stores.store_id) as menu_items_count')
            ->selectRaw('(SELECT SUM(total_amount) FROM orders WHERE orders.store_id = stores.store_id) as orders_sum_total_amount')
            ->get();

        // Count store managers
        $managersCount = DB::table('store_users')
            ->join('stores', 'store_users.store_id', '=', 'stores.store_id')
            ->where('stores.owner_id', $user->id)
            ->where('store_users.role', 'Manager')
            ->count();

        $totalStats = [
            'stores_count' => $stores->count(),
            'total_orders' => $stores->sum('orders_count'),
            'total_revenue' => $stores->sum('orders_sum_total_amount') ?? 0,
            'managers_count' => $managersCount,
        ];

        // Also provide commonly-used individual variables expected by views
        $totalOrders = $totalStats['total_orders'] ?? 0;
        $totalRevenue = $totalStats['total_revenue'] ?? 0;
        // total menu items across all stores
        $totalMenuItems = $stores->sum('menu_items_count');

        return view('owner.dashboard', compact('stores', 'totalStats', 'totalOrders', 'totalRevenue', 'totalMenuItems'));
    }

    // ADD THIS NEW METHOD:
    public function manage($storeId)
    {
        $user = Auth::user();
        
        // Get the store and verify ownership
        $store = Store::where('store_id', $storeId)
            ->where('owner_id', $user->id)
            ->firstOrFail();
            
        // Get store statistics
        $storeStats = [
            'orders_today' => Order::where('store_id', $storeId)
                ->whereDate('created_at', today())
                ->count(),
            'revenue_today' => Order::where('store_id', $storeId)
                ->whereDate('created_at', today())
                ->sum('total_amount'),
            'total_orders' => Order::where('store_id', $storeId)->count(),
            'total_revenue' => Order::where('store_id', $storeId)->sum('total_amount'),
        ];
        
        // Get store managers
        $managers = DB::table('store_users')
            ->join('users', 'store_users.user_id', '=', 'users.id')
            ->where('store_users.store_id', $storeId)
            ->where('store_users.role', 'Manager')
            ->select('users.*')
            ->get();
        
        // Get recent orders for this store
        $recentOrders = Order::where('store_id', $storeId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('owner.stores.manage', compact('store', 'storeStats', 'managers', 'recentOrders'));
    }

    public function stores()
    {
        $user = Auth::user();
        
        $stores = Store::where('owner_id', $user->id)
            ->select('stores.*')
            ->selectRaw('(SELECT COUNT(*) FROM orders WHERE orders.store_id = stores.store_id) as orders_count')
            ->selectRaw('(SELECT COUNT(*) FROM menu WHERE menu.store_id = stores.store_id) as menu_items_count')
            ->selectRaw('(SELECT SUM(total_amount) FROM orders WHERE orders.store_id = stores.store_id) as orders_sum_total_amount')
            ->get();

        // Prepare totals for the view (avoid undefined variable errors)
        $totalOrders = $stores->sum('orders_count');
        $totalRevenue = $stores->sum('orders_sum_total_amount') ?? 0;
        $totalMenuItems = $stores->sum('menu_items_count');

        return view('owner.stores.stores', compact('stores', 'totalOrders', 'totalRevenue', 'totalMenuItems'));
    }

    public function storeStore(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        Store::create([
            'owner_id' => Auth::id(),
            'store_name' => $request->store_name,
            'description' => $request->description,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Store created successfully!');
    }

    public function storeRequest(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,store_id',
            'manager_name' => 'required|string|max:100',
            'manager_email' => 'required|email',
            'manager_phone' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Check if store belongs to owner
        $store = Store::where('store_id', $request->store_id)
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        DB::table('manager_requests')->insert([
            'store_id' => $store->store_id,
            'owner_id' => Auth::id(),
            'manager_name' => $request->manager_name,
            'manager_email' => $request->manager_email,
            'manager_phone' => $request->manager_phone,
            'notes' => $request->notes,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Store manager request sent to admin!');
    }

    public function contactAdmin(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:Low,Normal,High,Urgent',
        ]);

        DB::table('admin_messages')->insert([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'status' => 'unread',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Message sent to admin successfully!');
    }
}