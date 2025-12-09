<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('Auth.register');
    }

    public function register(Request $request)
    {
        // Simple validation
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name'  => 'required|string|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        // Simple create - Laravel will handle timestamps automatically
        User::create([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'suffix' => $request->suffix,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'Customer', // MUST match ENUM: 'Admin','StoreOwner','StoreManager','Customer'
            'profile_pic' => null,
        ]);

        return redirect()->route('login')->with('success', 'Account created! Please login.');
    }
}