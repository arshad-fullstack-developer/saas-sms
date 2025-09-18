<?php

use App\Http\Controllers\Tenant\TenantController;
use App\Http\Controllers\Tenant\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| General Routes
|--------------------------------------------------------------------------
|
| Here is where you can register general routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

// Default dashboard route (redirects based on user role)
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    // Check if user is App Admin
    if ($user->hasRole('app_admin')) {
        return redirect()->to('/app-admin/dashboard');
    }
    
    // For tenant users, redirect to their domain-specific dashboard
    if ($user->tenant) {
        return redirect()->to('/' . $user->tenant->domain . '/dashboard');
    } else {
        // User without tenant, show error
        abort(403, 'No tenant associated with this user.');
    }
})->middleware(['auth'])->name('dashboard');

// Auth middleware routes (using our custom pages)
Route::middleware('auth')->group(function () {
    // Email verification
    Route::get('/verify-email', function () {
        return Inertia::render('Auth/VerifyEmail');
    })->name('verification.notice');
    
    Route::get('/verify-email/{id}/{hash}', [TenantController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    
    Route::post('/email/verification-notification', [TenantController::class, 'sendVerificationEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
    
    // Password confirmation
    Route::get('/confirm-password', function () {
        return Inertia::render('Auth/ConfirmPassword');
    })->name('password.confirm');
    
    Route::post('/confirm-password', [TenantController::class, 'confirmPassword']);
    
    // Password update
    Route::put('/password', [TenantController::class, 'updatePassword'])->name('password.update');
    
    // Logout
    Route::post('/logout', [TenantController::class, 'logout'])->name('logout');
    
    // Profile (using our custom Profile page)
    Route::get('/profile', function () {
        $user = Auth::user();
        $tenant = $user->tenant;
        
        return Inertia::render('Auth/Profile', [
            'siteSettings' => $tenant->siteSettings,
        ]);
    })->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.photo.upload');
    
    // Site settings route
    Route::put('/site/settings', [ProfileController::class, 'updateSiteSettings'])->name('site.settings.update');
});

// Two-factor authentication (using our custom pages)
Route::middleware(['auth'])->group(function () {
    Route::get('/two-factor-challenge', function () {
        return Inertia::render('Auth/TwoFactorChallenge');
    })->name('two-factor.login');
    
    Route::get('/two-factor-authentication', function () {
        return Inertia::render('Auth/TwoFactorAuthentication');
    })->name('two-factor.enable');
});


