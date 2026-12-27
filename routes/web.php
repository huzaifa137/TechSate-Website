<?php

use App\Http\Controllers\Admin\AccessController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\RecordController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\OfferingController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Middleware\EnsureActive;
use App\Http\Middleware\EnsureCanOpen;
use App\Models\Article;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\JobOpening;
use App\Models\Offering;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Old .html addresses redirect permanently to the clean ones, keeping the query string. */
Route::get('/{path}.html', function (Request $request, string $path) {
    $path = preg_replace('#(^|/)index$#', '', $path);
    $path = preg_replace('#^admin$#', 'admin/dashboard', $path);
    $query = $request->getQueryString();

    return redirect(url($path ?: '/').($query ? '?'.$query : ''), 301);
})->where('path', '[A-Za-z0-9\-/]+');

/* Website forms */
Route::post('/api/contact', [EnquiryController::class, 'store'])->middleware('throttle:5,60');

/* Admin sign-in */
Route::middleware('guest')->group(function () {
    Route::view('/admin/login', 'admin.pages.login')->name('login');
    Route::post('/admin/login', [AuthController::class, 'store'])->middleware('throttle:5,1');
    Route::view('/admin/forgot-password', 'admin.pages.forgot')->name('password.request');
    Route::post('/admin/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:5,10')->name('password.email');
    Route::get('/admin/reset-password/{token}', fn (string $token) => view('admin.pages.reset', ['token' => $token]))->name('password.reset');
    Route::post('/admin/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:5,10')->name('password.update');
});

/* Admin console: signed-in users only */
Route::middleware(['auth', EnsureActive::class])->group(function () {
    Route::post('/admin/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::redirect('/admin', '/admin/dashboard');
    Route::put('/admin/account', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/admin/account/password', [AccountController::class, 'password'])->middleware('throttle:5,1')->name('account.password');
    Route::resource('admin/faqs', FaqController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureCanOpen::class.':faqs');
    Route::resource('admin/articles', ArticleController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureCanOpen::class.':insights');
    Route::resource('admin/jobs', JobController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureCanOpen::class.':careers');
    Route::resource('admin/testimonials', TestimonialController::class)->only(['store', 'update', 'destroy'])->middleware(EnsureCanOpen::class.':testimonials');
    Route::middleware(EnsureCanOpen::class.':media')->group(function () {
        Route::post('admin/media/chunk', [MediaController::class, 'chunk']);
        Route::delete('admin/media/{media}', [MediaController::class, 'destroy']);
    });
    Route::put('admin/offerings/{offering}', [OfferingController::class, 'update'])->name('offerings.update')->middleware(EnsureCanOpen::class.':services');
    Route::controller(RecordController::class)->prefix('admin/data')->whereIn('type', ['clients', 'projects', 'invoices', 'tickets', 'leads', 'messages', 'portfolio'])->group(function () {
        Route::post('{type}', 'store');
        Route::patch('{type}/{id}', 'update');
        Route::delete('{type}/{id}', 'destroy');
    });
    Route::middleware('can:manage-access')->group(function () {
        Route::post('/admin/users', [AccessController::class, 'storeUser'])->name('access.store');
        Route::put('/admin/users/{user}', [AccessController::class, 'updateUser'])->name('access.user');
        Route::put('/admin/permissions', [AccessController::class, 'updateMatrix'])->name('access.matrix');
    });
    Route::get('/admin/{page}', function (string $page) {
        abort_unless(! in_array($page, ['login', 'forgot', 'reset'], true) && view()->exists('admin.pages.'.$page), 404);

        Gate::authorize('page', $page);

        if ($page === 'roles') {
            return view('admin.pages.roles', [
                'users' => User::orderBy('name')->get(),
                'granted' => DB::table('role_permissions')->get()->groupBy('role')->map->pluck('module'),
            ]);
        }

        return view('admin.pages.'.$page);
    })->where('page', '[a-z\-]+')->name('admin.page');
});

/* Public site */
Route::get('/insights', fn () => view('pages.insights', ['articles' => Article::published()->orderByDesc('published_on')->get()]));
Route::get('/insights/{slug}', function (string $slug) {
    $article = Article::published()->where('slug', $slug)->firstOrFail();

    return view('pages.insight', ['article' => $article, 'more' => Article::published()->whereKeyNot($article->id)->orderByDesc('published_on')->limit(2)->get()]);
});
Route::get('/careers', fn () => view('pages.careers', ['jobs' => JobOpening::where('open', true)->orderBy('position')->get()]));
foreach (['services', 'solutions'] as $kind) {
    Route::get("/$kind", fn () => view("pages.$kind", ['offerings' => Offering::where('kind', $kind)->orderBy('position')->get()]));
    Route::get("/$kind/{slug}", fn (string $slug) => view("pages.$kind.$slug", ['offering' => Offering::where(compact('kind', 'slug'))->firstOrFail()]));
}
Route::get('/faq', fn () => view('pages.faq', ['faqs' => Faq::orderBy('position')->orderBy('id')->get()]));
Route::get('/work', fn () => view('pages.work', ['studies' => CaseStudy::where('published', true)->orderBy('position')->get()]));
Route::get('/', function () {
    $studies = CaseStudy::where('published', true)->get();

    return view('pages.index', [
        'nav' => '/',
        'slides' => $studies->where('featured', true)->sortBy(['slide_order', 'position'])->values(),
        'clients' => $studies->whereNotNull('logo')->sortBy('position')->values(),
        'testimonials' => Testimonial::orderBy('position')->orderBy('id')->get(),
    ]);
});
Route::get('/{path}', function (string $path) {
    $view = 'pages.'.str_replace('/', '.', $path);
    abort_unless(view()->exists($view), 404);

    return view($view);
})->where('path', '(?!admin|api|up$)[A-Za-z0-9\-/]+');
