<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Get user and authenticate with appropriate guard
            $user = Auth::user();
            $guard = $this->getGuardForRole($user->role);
            Auth::guard($guard)->login($user);
            
            return $this->redirectToDashboard($user->role);
        }

        return redirect()->back()
            ->with('error', 'Invalid email or password. Please try again.')
            ->withInput($request->except('password'));
    }

    public function logout(Request $request)
    {
        // Logout from all guards
        foreach (['web', 'admin', 'owner', 'manager', 'customer'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }
protected function redirectToDashboard($role)
{
    return match($role) {
        'Admin' => redirect()->route('admin.dashboard')->with('success', 'Welcome back, Administrator!'),
        'StoreOwner' => redirect()->route('owner.dashboard')->with('success', 'Welcome back, Store Owner!'),
        'StoreManager' => redirect()->route('manager.dashboard')->with('success', 'Welcome back, Store Manager!'),
        'Customer' => redirect()->route('customer.dashboard')->with('success', 'Welcome back!'),
        default => redirect()->route('customer.dashboard')->with('success', 'Welcome back!'),
    };
}

protected function getGuardForRole($role)
{
    return match($role) {
        'Admin' => 'admin',
        'StoreOwner' => 'owner',
        'StoreManager' => 'manager',
        'Customer' => 'customer',
        default => 'web',
    };
}
}