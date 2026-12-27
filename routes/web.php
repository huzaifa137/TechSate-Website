<?php

use Illuminate\Support\Facades\Route;

// Public site. URLs are unchanged from the static version, so links, SEO and scripts keep working.
Route::view('/', 'pages.index', ['nav' => 'index.html']);

Route::get('/{path}.html', function (string $path) {
    $view = 'pages.'.str_replace('/', '.', $path);
    abort_unless(view()->exists($view), 404);

    return view($view);
})->where('path', '[A-Za-z0-9\-/]+');
