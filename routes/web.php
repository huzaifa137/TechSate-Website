<?php

use Illuminate\Support\Facades\Route;

// =============================================
// PUBLIC CONTROLLERS
// =============================================
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController as PublicBlogController;
use App\Http\Controllers\ProjectController as PublicProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\ContactPageController;

// =============================================
// ADMIN CONTROLLERS
// =============================================
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\AdminRegisterController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ReceiptController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;

// =============================================
// PUBLIC ROUTES (Everyone can access)
// =============================================

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::get('/services', [ServiceController::class, 'service'])->name('services');
Route::get('/projects', [PublicProjectController::class, 'project'])->name('projects');
Route::get('/blog', [PublicBlogController::class, 'blog'])->name('blog');
Route::get('/team', [TeamController::class, 'team'])->name('team');
Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial');
Route::get('/contact', [ContactPageController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');

Route::fallback(function () {
    return view('404');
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
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        
        // User Management Routes (for Super Admin only)
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('index');
            Route::get('/create', [UserManagementController::class, 'create'])->name('create');
            Route::post('/', [UserManagementController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
        });
        
        // Receipt Management Routes
        Route::resource('receipts', ReceiptController::class);
        Route::get('receipts/{id}/download-pdf', [ReceiptController::class, 'downloadPdf'])->name('receipts.download-pdf');

        // Project Management Routes (Admin)
        Route::resource('projects', AdminProjectController::class);

        // Blog Management Routes (Admin)
        Route::resource('blogs', AdminBlogController::class);
        Route::post('blogs/{id}/publish', [AdminBlogController::class, 'publish'])->name('blogs.publish');

        // Message Management Routes
        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{id}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('messages/{id}/reply', [MessageController::class, 'reply'])->name('messages.reply');
        Route::delete('messages/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');

        // Settings Routes
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    });
});