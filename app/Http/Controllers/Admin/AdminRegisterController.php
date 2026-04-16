<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminRegisterController extends Controller
{
    // Show registration form
    public function showRegistrationForm()
    {
        return view('admin.auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|min:3|max:255|unique:users,username|regex:/^[a-zA-Z0-9_]+$/',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|same:password',
            'terms' => 'accepted',
        ], [
            'username.regex' => 'Username can only contain letters, numbers, and underscores.',
            'phone.required' => 'Phone number is required for account recovery.',
            'terms.accepted' => 'You must agree to the Terms and Conditions.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Determine role based on existing users
        // First user becomes Super Admin, subsequent become Admin (role=2)
        $userCount = User::count();
        $role = $userCount == 0 ? User::ROLE_SUPER_ADMIN : User::ROLE_ADMIN;

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $role,
            'is_active' => true,
        ]);

        // Auto login after registration
        Auth::login($user);

        // Determine redirect based on role
        if ($user->isSuperAdmin()) {
            $redirect = route('admin.dashboard');
        } else {
            $redirect = route('admin.dashboard');
        }

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Welcome to TechSate.',
            'redirect' => $redirect,
            'role' => $user->role_name
        ]);
    }
}