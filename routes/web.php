<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Old .html addresses redirect permanently to the clean ones, keeping the query string. */
Route::get('/{path}.html', function (Request $request, string $path) {
    $path = preg_replace('#(^|/)index$#', '', $path);
    $path = preg_replace('#^admin$#', 'admin/dashboard', $path);
    $query = $request->getQueryString();

    return redirect(url($path ?: '/').($query ? '?'.$query : ''), 301);
})->where('path', '[A-Za-z0-9\-/]+');

/* Admin. Still the demo sign-in: step 5 adds the auth middleware to this group. */
Route::redirect('/admin', '/admin/dashboard');
Route::get('/admin/{page}', function (string $page) {
    abort_unless(view()->exists('admin.pages.'.$page), 404);

    return view('admin.pages.'.$page);
})->where('page', '[a-z\-]+')->name('admin.page');

/* Public site */
Route::view('/', 'pages.index', ['nav' => '/']);
Route::get('/{path}', function (string $path) {
    $view = 'pages.'.str_replace('/', '.', $path);
    abort_unless(view()->exists($view), 404);

    return view($view);
})->where('path', '(?!admin|api|up$)[A-Za-z0-9\-/]+');
