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
| Maintenance URLs (local or live server, no terminal needed)
|--------------------------------------------------------------------------
|
| Run ALL migrations  = php artisan migrate   (+ seeders)
|   https://your-domain.com/system/migrate/{MIGRATE_URL_TOKEN}
|
| Clear ALL caches    = php artisan optimize:clear
|   https://your-domain.com/system/clear/{CLEAR_URL_TOKEN}
|
| The keys are set in .env. Leave a key empty to switch that URL off (404).
| (?token=KEY also works instead of /KEY.)
| Sessions/cookies are skipped because on a brand-new database the sessions
| table does not exist yet — the migrate URL is what creates it.
|
*/
$systemMiddlewareSkipped = [
    StartSession::class,
    ShareErrorsFromSession::class,
    PreventRequestForgery::class, // CSRF check (Laravel 13 name); needs a session — these GETs are protected by their own keys
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
];

Route::get('/system/migrate/{key?}', [SystemController::class, 'migrate'])
    ->withoutMiddleware($systemMiddlewareSkipped)
    ->name('system.migrate');

Route::get('/system/clear/{key?}', [SystemController::class, 'clear'])
    ->withoutMiddleware($systemMiddlewareSkipped)
    ->name('system.clear');
