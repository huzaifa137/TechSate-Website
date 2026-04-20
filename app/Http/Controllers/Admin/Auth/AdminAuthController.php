<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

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

    // Send reset link via email (SECURE)
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        
        $user = User::where('email', $request->email)->where(function($q) {
            $q->where('role', User::ROLE_SUPER_ADMIN)->orWhere('role', User::ROLE_ADMIN);
        })->first();
        
        if (!$user) {
            // Don't reveal that the email doesn't exist for security
            return back()->with('success', 'If an account exists with this email, a password reset link has been sent.');
        }
        
        // Generate reset token
        $token = Str::random(64);
        
        // Delete old tokens for this email
        \DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        
        // Store token in password_resets table
        \DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token),
            'created_at' => Carbon::now()
        ]);
        
        // Send email with reset link
        try {
            $this->sendResetEmail($user->email, $user->name, $token);
            return back()->with('success', 'We have sent a password reset link to your email address.');
        } catch (\Exception $e) {
            \Log::error('Password reset email failed: ' . $e->getMessage());
            return back()->with('error', 'Unable to send reset link. Please try again later.');
        }
    }
    
    /**
     * Send password reset email
     */
    private function sendResetEmail($email, $name, $token)
    {
        $resetUrl = route('admin.password.reset', ['token' => $token, 'email' => $email]);
        
        // For Laravel 8+, you can use Mail facade
        // First, create a mailable: php artisan make:mail PasswordResetMail
        
        // For now, let's use a simple mail send
        $subject = 'TechSate - Password Reset Request';
        
        $message = "
        <html>
        <head>
            <title>Password Reset Request</title>
        </head>
        <body>
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                <div style='text-align: center; padding: 20px; background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);'>
                    <img src='https://yourdomain.com/img/techsate_logo.png' alt='TechSate Logo' style='height: 50px;'>
                    <h2 style='color: white;'>TechSate</h2>
                </div>
                <div style='padding: 30px;'>
                    <h3>Hello {$name},</h3>
                    <p>We received a request to reset your password for your TechSate account.</p>
                    <p>Click the button below to reset your password:</p>
                    <div style='text-align: center; margin: 30px 0;'>
                        <a href='{$resetUrl}' style='background: #0066FF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;'>
                            Reset Password
                        </a>
                    </div>
                    <p>Or copy and paste this link into your browser:</p>
                    <p style='background: #f5f5f5; padding: 10px; word-break: break-all;'>{$resetUrl}</p>
                    <p>This link will expire in 60 minutes.</p>
                    <p>If you did not request a password reset, please ignore this email.</p>
                    <hr>
                    <p style='color: #666; font-size: 12px;'>This is an automated message, please do not reply.</p>
                    <p style='color: #666; font-size: 12px;'>&copy; " . date('Y') . " TechSate. All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: TechSate <noreply@techsate.com>" . "\r\n";
        
        mail($email, $subject, $message, $headers);
    }

    // Show reset password form
    public function showResetForm(Request $request, $token)
    {
        $email = $request->query('email');
        return view('admin.auth.reset-password', compact('token', 'email'));
    }

    // Reset password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required'
        ]);
        
        // Check if token exists and is valid
        $reset = \DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->first();
        
        if (!$reset) {
            return back()->with('error', 'Invalid or expired reset link.');
        }
        
        // Check if token is not expired (60 minutes)
        $createdAt = Carbon::parse($reset->created_at);
        if ($createdAt->diffInMinutes(Carbon::now()) > 60) {
            \DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return redirect()->route('admin.password.request')->with('error', 'Reset link has expired. Please request a new one.');
        }
        
        // Verify token
        if (!Hash::check($request->token, $reset->token)) {
            return back()->with('error', 'Invalid reset token.');
        }
        
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }
        
        // Update password
        $user->password = Hash::make($request->password);
        $user->save();
        
        // Delete used token
        \DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        
        return redirect()->route('admin.login')->with('success', 'Password reset successful. Please login with your new password.');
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