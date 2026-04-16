<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ContactPageController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\AdminRegisterController;
use app\Http\Controllers\Admin\UserManagementController;

// =============================================
// PUBLIC ROUTES (Everyone can access)
// =============================================

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/services', [ServiceController::class, 'service'])->name('services');
Route::get('/projects', [ProjectController::class, 'project'])->name('projects');
Route::get('/blog', [BlogController::class, 'blog'])->name('blog');
Route::get('/team', [TeamController::class, 'team'])->name('team');
Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial');
Route::get('/contact', [ContactPageController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');

Route::fallback(function () {
    return view('users.404');
})->name('404');

// =============================================
// ADMIN AUTHENTICATION ROUTES
// =============================================

Route::prefix('admin')->name('admin.')->group(function () {
    
    // Guest routes (not logged in)
    Route::middleware('guest')->group(function () {
        // Registration routes
        Route::get('/register', [AdminRegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/register', [AdminRegisterController::class, 'register'])->name('register.submit');
        
        // Login routes
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
        
        // Password reset routes
        Route::get('/forgot-password', [AdminAuthController::class, 'showForgotForm'])->name('password.request');
        Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLink'])->name('password.email');
        Route::get('/reset-password/{token}', [AdminAuthController::class, 'showResetForm'])->name('password.reset');
        Route::post('/reset-password', [AdminAuthController::class, 'resetPassword'])->name('password.update');
    });
    
    // Protected admin routes (require login)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        
        // User management routes (only for Super Admin)
        Route::middleware('auth')->group(function () {
           Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
           Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
           Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
           Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
           Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
        });
    });
});
