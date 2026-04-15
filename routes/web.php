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

// =============================================
// MAIN PAGES ROUTES
// =============================================

// Home Page (in root views folder)
Route::get('/', function () {
    return view('home');
})->name('home');

// About Page (in users subfolder)
Route::get('/about', [AboutController::class, 'about'])->name('about');

// Services Page (in users subfolder)
Route::get('/services', [ServiceController::class, 'service'])->name('services');

// Projects Page (in users subfolder)
Route::get('/projects', [ProjectController::class, 'project'])->name('projects');

// Blog Page (in users subfolder)
Route::get('/blog', [BlogController::class, 'blog'])->name('blog');

// Team Page (in users subfolder)
Route::get('/team', [TeamController::class, 'team'])->name('team');

// Testimonial Page (in users subfolder)
Route::get('/testimonial', [TestimonialController::class, 'index'])->name('testimonial');

// Contact Page (in users subfolder)
Route::get('/contact', [ContactPageController::class, 'contact'])->name('contact');

// 404 Page (in users subfolder) - catch-all route
Route::fallback(function () {
    return view('users.404');
})->name('404');

// =============================================
// CONTACT FORM SUBMISSION
// =============================================

Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');
