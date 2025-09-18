<?php

use App\Http\Controllers\Tenant\TenantController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Dynamic theme CSS route (must be before other routes)
Route::get('/css/theme.css', [ThemeController::class, 'css'])->name('theme.css');

// Legacy app-admin redirects to landlord routes
Route::get('/app-admin/login', function () {
    return redirect()->route('landlord.login');
})->name('app-admin.login');

Route::get('/app-admin/dashboard', function () {
    return redirect()->route('landlord.dashboard');
})->name('app-admin.dashboard');

Route::get('/app-admin/{any}', function ($any) {
    return redirect()->route('landlord.' . $any);
})->where('any', '.*')->name('app-admin.any');

// Include route files (order matters - specific routes before dynamic ones)
require __DIR__.'/landlord.php';
require __DIR__.'/general.php';
require __DIR__.'/tenant.php';


// Custom SaaS Authentication Routes (Primary)
Route::middleware('guest')->group(function () {
    // Custom Registration (using our beautiful SaaS pages)
    Route::get('/register', [TenantController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [TenantController::class, 'register'])->name('register.post');
    
    // Custom Login (using our beautiful SaaS pages) - removed duplicate
    // Route::get('/login', [TenantController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [TenantController::class, 'login'])->name('login.post');
    
    // Password Reset (using our beautiful custom pages)
    Route::get('/forgot-password', function () {
        return Inertia::render('Auth/ForgotPassword');
    })->name('password.request');
    
    Route::post('/forgot-password', [TenantController::class, 'sendPasswordResetLink'])->name('password.email');
    
    Route::get('/reset-password/{token}', function ($token) {
        return Inertia::render('Auth/ResetPassword', [
            'token' => $token,
            'email' => request('email')
        ]);
    })->name('password.reset');
    
    Route::post('/reset-password', [TenantController::class, 'resetPassword'])->name('password.store');
});

// SaaS Registration and Login routes (alternative paths)
Route::prefix('saas')->name('saas.')->group(function () {
    Route::get('/register', [TenantController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [TenantController::class, 'register'])->name('register.post');
    Route::get('/login', [TenantController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [TenantController::class, 'login'])->name('login.post');
});