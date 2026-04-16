<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user by email or username
        $user = User::where('email', $request->login)
                    ->orWhere('username', $request->login)
                    ->first();
        
        if (!$user) {
            return back()->with('error', 'No account found with these credentials.');
        }
        
        // Check if user is admin (Super Admin or Admin)
        if (!$user->isAdmin()) {
            return back()->with('error', 'Access denied. Admin privileges required.');
        }
        
        // Check if account is active
        if (!$user->is_active) {
            return back()->with('error', 'Your account has been deactivated. Contact support.');
        }
        
        // Attempt login
        $credentials = ['email' => $user->email, 'password' => $request->password];
        
        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
        
        return back()->with('error', 'Invalid password.');
    }

    // Show forgot password form
    public function showForgotForm()
    {
        return view('admin.auth.forgot-password');
    }

    // Send reset link
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $user = User::where('email', $request->email)->where(function($q) {
            $q->where('role', User::ROLE_SUPER_ADMIN)->orWhere('role', User::ROLE_ADMIN);
        })->first();
        
        if (!$user) {
            return back()->with('error', 'No admin account found with this email.');
        }
        
        // Generate reset token
        $token = Str::random(64);
        
        // Store token in password_resets table
        \DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );
        
        // In production, send email here
        return back()->with('success', 'Password reset link sent to your email. (Demo Token: ' . $token . ')');
    }

    // Show reset password form
    public function showResetForm($token)
    {
        return view('admin.auth.reset-password', ['token' => $token]);
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);
        
        $reset = \DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->first();
        
        if (!$reset || !Hash::check($request->token, $reset->token)) {
            return back()->with('error', 'Invalid or expired token.');
        }
        
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();
        
        \DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        
        return redirect()->route('admin.login')->with('success', 'Password reset successful. Please login.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}