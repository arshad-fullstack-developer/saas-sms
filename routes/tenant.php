<?php

use App\Http\Controllers\Tenant\TenantController;
use App\Http\Controllers\Tenant\ProfileController;
use App\Http\Controllers\Tenant\StudentController;
use App\Http\Controllers\Tenant\TeacherController;
use App\Http\Controllers\Tenant\ClassController;
use App\Http\Controllers\Tenant\SubjectController;
use App\Http\Controllers\Tenant\AttendanceController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here is where you can register tenant-specific routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Tenant-specific authentication routes (public)
Route::prefix('{domain}')->group(function () {
    Route::get('/login', [TenantController::class, 'showLoginForm'])->name('tenant.login');
    Route::post('/login', [TenantController::class, 'login'])->name('tenant.login.post');
    Route::get('/register', [TenantController::class, 'showRegisterForm'])->name('tenant.register');
    Route::post('/register', [TenantController::class, 'register'])->name('tenant.register.post');
});

// Tenant-specific routes (protected by tenant middleware)
Route::prefix('{domain}')->middleware(['auth', 'tenant'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [TenantController::class, 'dashboard'])->name('tenant.dashboard');
    Route::post('/logout', [TenantController::class, 'logout'])->name('tenant.logout');
    
    // Billing routes
    Route::prefix('billing')->name('tenant.billing.')->group(function () {
        Route::get('/', [App\Http\Controllers\Tenant\BillingController::class, 'index'])->name('index');
        Route::get('/history', [App\Http\Controllers\Tenant\BillingController::class, 'history'])->name('history');
        Route::get('/payment-methods', [App\Http\Controllers\Tenant\BillingController::class, 'paymentMethods'])->name('payment-methods');
        Route::post('/payment-methods', [App\Http\Controllers\Tenant\BillingController::class, 'addPaymentMethod'])->name('payment-methods.add');
        Route::patch('/payment-methods/{paymentMethod}/default', [App\Http\Controllers\Tenant\BillingController::class, 'setDefaultPaymentMethod'])->name('payment-methods.default');
        Route::delete('/payment-methods/{paymentMethod}', [App\Http\Controllers\Tenant\BillingController::class, 'removePaymentMethod'])->name('payment-methods.remove');
        Route::get('/invoices/{invoice}/download', [App\Http\Controllers\Tenant\BillingController::class, 'downloadInvoice'])->name('invoices.download');
        Route::post('/change-plan', [App\Http\Controllers\Tenant\BillingController::class, 'changePlan'])->name('change-plan');
        Route::post('/cancel-subscription', [App\Http\Controllers\Tenant\BillingController::class, 'cancelSubscription'])->name('cancel-subscription');
    });
    
    // Student Management routes
    Route::resource('students', StudentController::class)->names([
        'index' => 'tenant.students.index',
        'create' => 'tenant.students.create',
        'store' => 'tenant.students.store',
        'show' => 'tenant.students.show',
        'edit' => 'tenant.students.edit',
        'update' => 'tenant.students.update',
        'destroy' => 'tenant.students.destroy',
    ]);

    // Student ID Card route
    Route::get('students/{student}/id-card', [StudentController::class, 'idCard'])
        ->name('tenant.students.idcard');

    
    
    // Teacher Management routes
    Route::resource('teachers', TeacherController::class)->names([
        'index' => 'tenant.teachers.index',
        'create' => 'tenant.teachers.create',
        'store' => 'tenant.teachers.store',
        'show' => 'tenant.teachers.show',
        'edit' => 'tenant.teachers.edit',
        'update' => 'tenant.teachers.update',
        'destroy' => 'tenant.teachers.destroy',
    ]);
    
    // Class Management routes
    Route::resource('classes', ClassController::class)->names([
        'index' => 'tenant.classes.index',
        'create' => 'tenant.classes.create',
        'store' => 'tenant.classes.store',
        'show' => 'tenant.classes.show',
        'edit' => 'tenant.classes.edit',
        'update' => 'tenant.classes.update',
        'destroy' => 'tenant.classes.destroy',
    ]);
    
    // Subject Management routes
    Route::resource('subjects', SubjectController::class)->names([
        'index' => 'tenant.subjects.index',
        'create' => 'tenant.subjects.create',
        'store' => 'tenant.subjects.store',
        'show' => 'tenant.subjects.show',
        'edit' => 'tenant.subjects.edit',
        'update' => 'tenant.subjects.update',
        'destroy' => 'tenant.subjects.destroy',
    ]);
    
    // Attendance routes (explicit, not resource)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('tenant.attendance.index');
    Route::get('/attendance/scan', [AttendanceController::class, 'scan'])->name('tenant.attendance.scan');
    Route::post('/attendance/scan', [AttendanceController::class, 'storeScan'])->name('tenant.attendance.scan.store');

    Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('tenant.attendance.report');
    
    
    // Exams routes
    Route::get('/exams', [\App\Http\Controllers\Tenant\ExamController::class, 'index'])->name('tenant.exams.index');
    Route::get('/exams/create', [\App\Http\Controllers\Tenant\ExamController::class, 'create'])->name('tenant.exams.create');
    Route::post('/exams', [\App\Http\Controllers\Tenant\ExamController::class, 'store'])->name('tenant.exams.store');
    
    // Results Management routes (placeholder - to be implemented)
    Route::get('/results', function () {
        return Inertia::render('Tenant/Results/Index', [
            'currentDomain' => request()->route('domain'),
        ]);
    })->name('tenant.results.index');
    
    // Fees Management routes (placeholder - to be implemented)
    Route::get('/fees', function () {
        return Inertia::render('Tenant/Fees/Index', [
            'currentDomain' => request()->route('domain'),
        ]);
    })->name('tenant.fees.index');
    
    // Reports Management routes (placeholder - to be implemented)
    Route::get('/reports', function () {
        return Inertia::render('Tenant/Reports/Index', [
            'currentDomain' => request()->route('domain'),
        ]);
    })->name('tenant.reports.index');
    
    // Settings Management routes (placeholder - to be implemented)
    Route::get('/settings', function () {
        return Inertia::render('Tenant/Settings/Index', [
            'currentDomain' => request()->route('domain'),
        ]);
    })->name('tenant.settings.index');
    
    // Profile routes (using our custom Profile page)
    Route::get('/profile', function () {
        $user = Auth::user();
        $tenant = $user->tenant;
        
        return Inertia::render('Tenant/Profile/Index', [
            'siteSettings' => $tenant->siteSettings,
            'currentDomain' => $tenant->domain,
        ]);
    })->name('tenant.profile.index');

    
    Route::patch('/profile', [ProfileController::class, 'update'])->name('tenant.profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('tenant.profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('tenant.profile.photo.upload');
    
    // Site settings route
    Route::put('/site/settings', [ProfileController::class, 'updateSiteSettings'])->name('site.settings.update');
});


