<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Store;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;  // Add this line
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;  // Add this line for password generation

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        // Get total statistics
        $stats = [
            'total_users' => User::count(),
            'total_stores' => Store::count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::sum('total_amount') ?? 0,
        ];

        // Get recent users
        $recentUsers = User::latest()->take(5)->get();

        // Get recent orders with store and user info
        $recentOrders = Order::with(['user', 'store'])
            ->latest()
            ->take(5)
            ->get();

        // Get stores with their order counts
        $stores = Store::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();

        // Get daily sales for chart
        $dailySales = DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentOrders', 'stores', 'dailySales'));
    }

    public function users()
{
    $users = User::withCount(['orders', 'ownedStores'])
        ->latest()
        ->paginate(10);

    return view('admin.users', compact('users'));
    // Only $users is passed, no $recentUsers
}

    public function stores()
    {
        $stores = Store::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->with('owner')
            ->latest()
            ->paginate(10);

        return view('admin.stores', compact('stores'));
    }

    public function orders()
    {
        $orders = Order::with(['user', 'store'])
            ->latest()
            ->paginate(10);

        return view('admin.orders', compact('orders'));
    }

    // Add User (Store Owner/Manager) - Fixed version
   public function storeUser(Request $request)
{
    $request->validate([
        'first_name' => 'required|string|max:50',
        'last_name' => 'required|string|max:50',
        'email' => 'required|email|unique:users|max:100',
        'password' => 'required|min:6',
        'role' => 'required|in:Admin,StoreOwner,StoreManager,Customer', // Fixed this line
    ]);

    DB::beginTransaction();
    try {
        // Create user
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        DB::commit();
        
        return redirect()->route('admin.users')
            ->with('success', 'User created successfully!');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to create user: ' . $e->getMessage());
    }
}

    // View Manager Requests
    public function requests()
    {
        $requests = DB::table('manager_requests')
            ->join('stores', 'manager_requests.store_id', '=', 'stores.store_id')
            ->join('users', 'manager_requests.owner_id', '=', 'users.id')
            ->select('manager_requests.*', 'stores.store_name', 'users.first_name as owner_first', 'users.last_name as owner_last')
            ->orderBy('manager_requests.created_at', 'desc')
            ->paginate(10);

        return view('admin.requests', compact('requests'));
    }

    // Approve Store Manager Request
    public function approveRequest($id)
    {
        $requestData = DB::table('manager_requests')->find($id);
        
        if (!$requestData) {
            return redirect()->back()->with('error', 'Request not found.');
        }

        DB::beginTransaction();
        try {
            // Generate random password
            $password = Str::random(8);
            
            // Create user account
            $user = User::create([
                'first_name' => explode(' ', $requestData->manager_name)[0],
                'last_name' => explode(' ', $requestData->manager_name)[1] ?? 'User',
                'email' => $requestData->manager_email,
                'password' => Hash::make($password),
                'role' => 'StoreManager',
            ]);

            // Link to store
            DB::table('store_users')->insert([
                'store_id' => $requestData->store_id,
                'user_id' => $user->id,
                'role' => 'Manager',
                'created_at' => now(),
            ]);

            // Update request status
            DB::table('manager_requests')
                ->where('id', $id)
                ->update([
                    'status' => 'approved',
                    'admin_notes' => 'Account created with temporary password: ' . $password,
                    'updated_at' => now(),
                ]);

            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Store manager account created! Password: ' . $password);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to create account: ' . $e->getMessage());
        }
    }

    // Reject Store Manager Request
    public function rejectRequest($id)
    {
        DB::table('manager_requests')
            ->where('id', $id)
            ->update([
                'status' => 'rejected',
                'admin_notes' => 'Request rejected by admin.',
                'updated_at' => now(),
            ]);

        return redirect()->back()
            ->with('success', 'Request rejected successfully.');
    }

    // View Messages from Store Owners
    public function messages()
    {
        $messages = DB::table('admin_messages')
            ->join('users', 'admin_messages.user_id', '=', 'users.id')
            ->select('admin_messages.*', 'users.first_name', 'users.last_name', 'users.email')
            ->orderBy('admin_messages.created_at', 'desc')
            ->paginate(10);

        return view('admin.messages', compact('messages'));
    }

    // Reply to Message
    public function replyToMessage(Request $request, $id)
    {
        $request->validate([
            'admin_reply' => 'required|string',
        ]);

        DB::table('admin_messages')
            ->where('id', $id)
            ->update([
                'admin_reply' => $request->admin_reply,
                'status' => 'replied',
                'updated_at' => now(),
            ]);

        return redirect()->back()
            ->with('success', 'Reply sent successfully.');
    }

    // Delete User - Changed from destroyUser to deleteUser
    // Add this method to your controller
    
    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|string|in:Customer,StoreOwner,StoreManager,Admin',
        ]);

        $user = User::findOrFail($id);
        
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->role = $request->role;
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        
        $user->save();

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }
    
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users')->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    // STORE MANAGEMENT METHODS
    public function showStore($id)
    {
        $store = Store::with(['owner', 'orders'])->findOrFail($id);
        return view('admin.store-detail', compact('store'));
    }

    public function editStore($id)
    {
        $store = Store::findOrFail($id);
        $owners = User::where('role', 'StoreOwner')->get();
        return view('admin.store-edit', compact('store', 'owners'));
    }

    public function updateStore(Request $request, $id)
    {
        $store = Store::findOrFail($id);
        
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'owner_id' => 'required|exists:users,id',
            'picture' => 'nullable|image|mimes:jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            // Delete old picture if exists
            if ($store->picture && file_exists(storage_path('app/public/' . $store->picture))) {
                unlink(storage_path('app/public/' . $store->picture));
            }
            
            $path = $request->file('picture')->store('stores', 'public');
            $validated['picture'] = $path;
        }

        $store->update($validated);
        
        return redirect()->route('admin.stores')->with('success', 'Store updated successfully.');
    }

    public function deleteStore($id)
    {
        $store = Store::findOrFail($id);
        
        // Delete picture if exists
        if ($store->picture && file_exists(storage_path('app/public/' . $store->picture))) {
            unlink(storage_path('app/public/' . $store->picture));
        }
        
        $store->delete();
        
        return redirect()->route('admin.stores')->with('success', 'Store deleted successfully.');
    }
    
}
