<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SystemController;
use App\Support\SiteContent;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Website (content comes from the database, with a built-in fallback)
Route::get('/', fn () => view('app', ['site' => SiteContent::get()]))->name('home');

Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1') // max 5 submissions per minute per IP
    ->name('enquiries.store');

/*
|--------------------------------------------------------------------------
| Admin panel  (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

        Route::get('enquiries/export', [Admin\EnquiryController::class, 'export'])->name('enquiries.export');
        Route::resource('enquiries', Admin\EnquiryController::class)->only(['index', 'show', 'update', 'destroy']);

        Route::resource('countries', Admin\CountryController::class)->except('show');
        Route::resource('job-sectors', Admin\JobSectorController::class)->except('show')->parameters(['job-sectors' => 'jobSector']);
        Route::resource('services', Admin\ServiceController::class)->except('show');

        Route::get('password', [Admin\PasswordController::class, 'edit'])->name('password.edit');
        Route::put('password', [Admin\PasswordController::class, 'update'])->name('password.update');
    });
});

/*
|--------------------------------------------------------------------------
| Run migrations + seeders from the browser (local or live server)
|--------------------------------------------------------------------------
|
|   http://127.0.0.1:8000/system/migrate?token=YOUR_TOKEN        (local)
|   https://your-domain.com/system/migrate?token=YOUR_TOKEN      (live)
|
| Set MIGRATE_URL_TOKEN in .env to enable it; leave it empty to disable (404).
| Sessions/cookies are skipped because on a brand-new database the sessions
| table does not exist yet — this route is what creates it.
|
*/
Route::get('/system/migrate', [SystemController::class, 'migrate'])
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        PreventRequestForgery::class, // CSRF check (Laravel 13 name); needs a session — this GET is protected by its own token
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
    ])
    ->name('system.migrate');
