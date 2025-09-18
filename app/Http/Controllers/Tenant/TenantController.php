<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Landlord\Tenant;
use App\Models\User;
use App\Models\Landlord\SubscriptionPlan;
use App\Services\TenantDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class TenantController extends Controller
{
    /**
     * Show the SaaS registration form
     */
    public function showRegistrationForm()
    {
        $plans = SubscriptionPlan::active()->orderBy('sort_order')->get();
        
        return Inertia::render('Tenant/Auth/Register', [
            'plans' => $plans,
        ]);
    }

    /**
     * Handle SaaS registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'tenant_name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:tenants,domain',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|string|email|max:255|unique:users,email',
            'admin_password' => ['required', 'confirmed', Rules\Password::defaults()],
            'plan_slug' => 'required|exists:subscription_plans,slug',
        ]);

        DB::beginTransaction();

        try {
            // Create tenant
            $plan = SubscriptionPlan::where('slug', $request->plan_slug)->first();
            
            // Map plan name to enum value
            $planMapping = [
                'Basic' => 'basic',
                'Professional' => 'pro',
                'Enterprise' => 'enterprise',
            ];
            
            $tenant = Tenant::create([
                'name' => $request->tenant_name,
                'domain' => $request->domain,
                'plan' => $planMapping[$plan->name] ?? 'basic',
                'subscription_status' => 'inactive',
                'trial_ends_at' => now()->addDays(14),
            ]);

            // Create separate database for the tenant
            $tenantDatabaseService = new TenantDatabaseService();
            if (!$tenantDatabaseService->createDatabase($tenant)) {
                throw new \Exception('Failed to create tenant database');
            }

            // Create admin user in the main database (for authentication)
            $user = User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'tenant_id' => $tenant->id,
                'role' => 'admin',
                'is_tenant_admin' => true,
            ]);

            // Create initial data in tenant's database
            $tenantDatabaseService->createInitialData($tenant, [
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => $request->admin_password,
            ]);

            DB::commit();

            // Log in the user
            Auth::login($user);

            return redirect()->route('tenant.dashboard', ['domain' => $tenant->domain]);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Show the SaaS login form
     */
    public function showLoginForm(Request $request)
    {
        return Inertia::render('Tenant/Auth/Login', [
            'domain' => $request->get('domain'),
        ]);
    }

    /**
     * Handle SaaS login
     */
    public function login(Request $request)
    {
        $request->validate([
            'domain' => 'required|string|max:255',
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Find tenant by domain
        $tenant = Tenant::where('domain', $request->domain)->first();
        
        if (!$tenant) {
            return back()->withErrors([
                'domain' => 'School not found with this domain.',
            ]);
        }

        // Attempt to authenticate user
        $credentials = $request->only('email', 'password');
        $credentials['tenant_id'] = $tenant->id;

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('tenant.dashboard', ['domain' => $tenant->domain]);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Send password reset link
     */
    public function sendPasswordResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * Verify email
     */
    public function verifyEmail(Request $request, $id, $hash)
    {
        $user = User::find($id);

        if (!$user || !hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        $user->markEmailAsVerified();

        return redirect()->route('dashboard')->with('status', 'Email verified successfully!');
    }

    /**
     * Send verification email
     */
    public function sendVerificationEmail(Request $request)
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            return back()->with('status', 'Email already verified.');
        }

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent!');
    }

    /**
     * Confirm password
     */
    public function confirmPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|password',
        ]);

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('status', 'Password updated successfully!');
    }

    /**
     * Show tenant dashboard
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        // Check if user has a tenant (super admin users won't have one)
        if (!$tenant) {
            // Redirect super admin users to their dashboard
            if ($user->hasRole('super_admin')) {
                return redirect()->route('super-admin.dashboard');
            }
            
            // For other users without tenant, show error
            abort(403, 'No tenant associated with this user.');
        }

        // Get tenant-specific stats
        $tenantStats = [
            'total_students' => 0, // TODO: Add actual student count
            'total_teachers' => 0, // TODO: Add actual teacher count
            'total_classes' => 0,  // TODO: Add actual class count
            'subscription_status' => $tenant->subscription_status ?? 'unknown',
            'attendance_today' => 85, // TODO: Add actual attendance calculation
            'active_classes' => 0,    // TODO: Add actual active classes count
        ];
        
        // Mock data for now - replace with actual data from your models
        $recentActivities = [
            [
                'id' => 1,
                'title' => 'New student registered',
                'description' => 'John Doe joined Class 10A',
                'created_at' => now()->subMinutes(5),
            ],
            [
                'id' => 2,
                'title' => 'Teacher assignment',
                'description' => 'Ms. Smith assigned to Class 9B',
                'created_at' => now()->subMinutes(15),
            ],
            [
                'id' => 3,
                'title' => 'Attendance marked',
                'description' => 'Class 11C attendance completed',
                'created_at' => now()->subHour(),
            ],
        ];
        
        $recentNotifications = [
            [
                'id' => 1,
                'title' => 'Payment Due',
                'message' => 'Your subscription payment is due in 3 days',
                'created_at' => now()->subHours(2),
            ],
            [
                'id' => 2,
                'title' => 'System Update',
                'message' => 'New features have been added to your dashboard',
                'created_at' => now()->subDay(),
            ],
        ];

        return Inertia::render('Tenant/Dashboard', [
            'tenantStats' => $tenantStats,
            'recentActivities' => $recentActivities,
            'recentNotifications' => $recentNotifications,
            'currentDomain' => $tenant->domain,
            'siteSettings' => $tenant->siteSettings,
        ]);
    }

    /**
     * Show billing page
     */
    public function billing(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        return Inertia::render('Tenant/Billing/Index', [
            'tenant' => $tenant,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
