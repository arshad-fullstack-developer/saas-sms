<?php

use App\Http\Controllers\Landlord\LandlordController;
use App\Http\Controllers\Landlord\ThemeController;
use App\Http\Controllers\Landlord\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Landlord\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Landlord\Auth\EmailVerificationPromptController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Landlord Routes
|--------------------------------------------------------------------------
|
| Here is where you can register landlord routes for your SaaS platform.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Landlord Authentication Routes (public)
Route::get('/landlord/login', [AuthenticatedSessionController::class, 'create'])->name('landlord.login');
Route::post('/landlord/login', [AuthenticatedSessionController::class, 'store'])->name('landlord.login.post');
Route::post('/landlord/logout', [AuthenticatedSessionController::class, 'destroy'])->name('landlord.logout');

// Password Confirmation
Route::get('/landlord/confirm-password', [ConfirmablePasswordController::class, 'show'])->name('landlord.password.confirm');
Route::post('/landlord/confirm-password', [ConfirmablePasswordController::class, 'store'])->name('landlord.password.confirm.post');

// Email Verification
Route::get('/landlord/verify-email', EmailVerificationPromptController::class)->name('landlord.verification.notice');

// Landlord routes (protected by auth middleware)
Route::prefix('/landlord')->name('landlord.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [LandlordController::class, 'dashboard'])->name('dashboard');
    
    // School Management
    Route::resource('schools', LandlordController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::post('/schools/{id}/suspend', [LandlordController::class, 'suspendSchool'])->name('schools.suspend');
    Route::post('/schools/{id}/activate', [LandlordController::class, 'activateSchool'])->name('schools.activate');
    
    // Subscription Plans
    Route::get('/subscription-plans', [LandlordController::class, 'subscriptionPlans'])->name('subscription-plans');
    Route::get('/subscription-plans/create', [LandlordController::class, 'createSubscriptionPlan'])->name('subscriptions.create');
    Route::post('/subscription-plans', [LandlordController::class, 'storeSubscriptionPlan'])->name('create-subscription-plan');
    Route::get('/subscription-plans/{id}', [LandlordController::class, 'showSubscriptionPlan'])->name('subscriptions.show');
    Route::get('/subscription-plans/{id}/edit', [LandlordController::class, 'editSubscriptionPlan'])->name('subscriptions.edit');
    Route::put('/subscription-plans/{id}', [LandlordController::class, 'updateSubscriptionPlan'])->name('update-subscription-plan');
    Route::delete('/subscription-plans/{id}', [LandlordController::class, 'deleteSubscriptionPlan'])->name('delete-subscription-plan');
    
    // Billing Overview
    Route::get('/billing-overview', [LandlordController::class, 'billingOverview'])->name('billing-overview');
    
    // System Settings
    Route::get('/system-settings', [LandlordController::class, 'systemSettings'])->name('system-settings');
    Route::put('/system-settings', [LandlordController::class, 'updateSystemSettings'])->name('update-system-settings');
    
    // Theme Management (Landlord Only)
    Route::resource('themes', ThemeController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::post('/themes/{id}/activate', [ThemeController::class, 'activate'])->name('themes.activate');
    
    // Profile Management
    Route::get('/profile', [LandlordController::class, 'profile'])->name('profile.index');
    Route::get('/profile/edit', [LandlordController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [LandlordController::class, 'updateProfile'])->name('profile.update');
    Route::get('/profile/password', [LandlordController::class, 'editPassword'])->name('profile.password');
    Route::put('/profile/password', [LandlordController::class, 'updatePassword'])->name('profile.password.update');
});
