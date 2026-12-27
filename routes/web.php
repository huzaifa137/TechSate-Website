<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Old .html addresses redirect permanently to the clean ones, keeping the query string. */
Route::get('/{path}.html', function (Request $request, string $path) {
    $path = preg_replace('#(^|/)index$#', '', $path);
    $path = preg_replace('#^admin$#', 'admin/dashboard', $path);
    $query = $request->getQueryString();

    return redirect(url($path ?: '/').($query ? '?'.$query : ''), 301);
})->where('path', '[A-Za-z0-9\-/]+');

/* Admin sign-in */
Route::middleware('guest')->group(function () {
    Route::view('/admin/login', 'admin.pages.login')->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:5,1');
});

/* Admin console: signed-in users only */
Route::middleware('auth')->group(function () {
    Route::post('/admin/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::redirect('/admin', '/admin/dashboard');
    Route::get('/admin/{page}', function (string $page) {
        abort_unless($page !== 'login' && view()->exists('admin.pages.'.$page), 404);

        return view('admin.pages.'.$page);
    })->where('page', '[a-z\-]+')->name('admin.page');
});

/* Public site */
Route::view('/', 'pages.index', ['nav' => '/']);
Route::get('/{path}', function (string $path) {
    $view = 'pages.'.str_replace('/', '.', $path);
    abort_unless(view()->exists($view), 404);

    return view($view);
})->where('path', '(?!admin|api|up$)[A-Za-z0-9\-/]+');
