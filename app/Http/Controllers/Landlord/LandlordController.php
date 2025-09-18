<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Landlord\Tenant;
use App\Models\User;
use App\Models\Landlord\SubscriptionPlan;
use App\Models\Landlord\BillingInvoice;
use App\Models\Landlord\PaymentMethod;
use App\Services\TenantDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class LandlordController extends Controller
{
    public function __construct()
    {
        // Don't apply auth middleware globally - apply it per route
    }


    public function dashboard()
    {
        // Check if user has app admin role
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        try {
            // Use raw SQL queries with explicit sqlite connection to bypass any model scoping issues
            $totalSchools = DB::connection('sqlite')->table('tenants')->count();
            $activeSchools = DB::connection('sqlite')->table('tenants')->where('subscription_status', 'active')->count();
            $trialSchools = DB::connection('sqlite')->table('tenants')->where('subscription_status', 'inactive')->whereNotNull('trial_ends_at')->count();
            $suspendedSchools = DB::connection('sqlite')->table('tenants')->where('subscription_status', 'cancelled')->count();
            
            
            
            // Revenue calculations - use raw queries for consistency
            $totalRevenue = DB::connection('sqlite')->table('billing_invoices')->where('status', 'paid')->sum('amount') ?? 0;
            $monthlyRevenue = DB::connection('sqlite')->table('billing_invoices')
                ->where('status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount') ?? 0;
            
            // User statistics - use raw queries
            $totalUsers = DB::connection('sqlite')->table('users')->count();
            $activeUsers = DB::connection('sqlite')->table('users')
                ->join('tenants', 'users.tenant_id', '=', 'tenants.id')
                ->whereIn('tenants.subscription_status', ['active', 'inactive'])
                ->count();
            
            // Growth calculations
            $lastMonthSchools = DB::connection('sqlite')->table('tenants')
                ->whereMonth('created_at', now()->subMonth()->month)
                ->whereYear('created_at', now()->subMonth()->year)
                ->count();
            $growthRate = $lastMonthSchools > 0 ? round((($totalSchools - $lastMonthSchools) / $lastMonthSchools) * 100, 1) : 0;
            
            // Plan distribution
            $planDistribution = DB::connection('sqlite')->table('tenants')
                ->selectRaw('plan, count(*) as count')
                ->groupBy('plan')
                ->pluck('count', 'plan')
                ->toArray();
            
            $stats = [
                'total_schools' => $totalSchools,
                'active_schools' => $activeSchools,
                'trial_schools' => $trialSchools,
                'suspended_schools' => $suspendedSchools,
                'total_revenue' => number_format($totalRevenue, 2),
                'monthly_revenue' => number_format($monthlyRevenue, 2),
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'growth_rate' => $growthRate,
                'plan_distribution' => $planDistribution,
                'pending_revenue' => DB::connection('sqlite')->table('billing_invoices')->where('status', 'pending')->sum('amount') ?? 0,
                'active_subscriptions' => DB::connection('sqlite')->table('tenants')->whereIn('subscription_status', ['active', 'inactive'])->count(),
            ];

            // Get recent schools using raw query
            $recentSchoolsData = DB::connection('sqlite')->table('tenants')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
                
            $recentSchools = $recentSchoolsData->map(function ($tenant) {
                $userCount = DB::connection('sqlite')->table('users')->where('tenant_id', $tenant->id)->count();
                return [
                    'id' => $tenant->id,
                    'name' => $tenant->name,
                    'domain' => $tenant->domain,
                    'subscription_status' => $tenant->subscription_status,
                    'users_count' => $userCount,
                    'created_at' => $tenant->created_at,
                ];
            });

            // Get recent invoices using raw query
            $recentInvoices = DB::connection('sqlite')->table('billing_invoices')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Get subscription plans using raw query
            $subscriptionPlans = DB::connection('sqlite')->table('subscription_plans')
                ->get();

            return Inertia::render('Landlord/Dashboard', [
                'stats' => $stats,
                'recentSchools' => $recentSchools,
                'recentInvoices' => $recentInvoices,
                'subscriptionPlans' => $subscriptionPlans,
            ]);
        } catch (\Exception $e) {
            Log::error('App Admin Dashboard Error: ' . $e->getMessage());
            Log::error('Dashboard Error Stack: ' . $e->getTraceAsString());
            return Inertia::render('Landlord/Dashboard', [
                'stats' => [
                    'total_schools' => 0,
                    'active_schools' => 0,
                    'trial_schools' => 0,
                    'suspended_schools' => 0,
                    'total_revenue' => '0.00',
                    'monthly_revenue' => '0.00',
                    'total_users' => 0,
                    'active_users' => 0,
                    'growth_rate' => 0,
                    'plan_distribution' => [],
                    'pending_revenue' => 0,
                    'active_subscriptions' => 0,
                ],
                'recentSchools' => [],
                'recentInvoices' => [],
                'subscriptionPlans' => [],
                'error' => 'Failed to load dashboard data: ' . $e->getMessage(),
            ]);
        }
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        // Get schools with users count
        $schools = DB::connection('sqlite')->table('tenants')
            ->leftJoin('users', 'tenants.id', '=', 'users.tenant_id')
            ->select(
                'tenants.*',
                DB::raw('COUNT(users.id) as users_count')
            )
            ->groupBy('tenants.id')
            ->orderBy('tenants.created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Landlord/Schools/Index', [
            'schools' => $schools,
        ]);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        return Inertia::render('Landlord/Schools/Create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:tenants,domain',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'subscription_status' => 'required|in:active,inactive,cancelled,past_due',
            'plan' => 'nullable|string|max:255',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        try {
            DB::beginTransaction();

            // Map plan name to enum value
            $planMapping = [
                'Basic Plan' => 'basic',
                'Professional Plan' => 'pro',
                'Enterprise Plan' => 'enterprise',
                'Basic' => 'basic',
                'Professional' => 'pro',
                'Enterprise' => 'enterprise',
            ];
            
            $planValue = $planMapping[$request->plan] ?? 'basic';

            // Create the tenant/school
            $school = Tenant::create([
                'name' => $request->name,
                'domain' => $request->domain,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'description' => $request->description,
                'subscription_status' => $request->subscription_status,
                'plan' => $planValue,
            ]);

            // Create separate database for the tenant
            $tenantDatabaseService = new TenantDatabaseService();
            if (!$tenantDatabaseService->createDatabase($school)) {
                throw new \Exception('Failed to create tenant database');
            }

            // Create the admin user in main database
            $adminUser = User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'tenant_id' => $school->id,
                'email_verified_at' => now(),
            ]);

            // Assign admin role to the user
            $adminUser->assignRole('admin');

            // Create initial data in tenant's database
            $tenantDatabaseService->createInitialData($school, [
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => $request->admin_password,
            ]);

            DB::commit();

            return redirect()->route('landlord.schools.show', $school->id)
                ->with('success', 'School created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('School creation failed: ' . $e->getMessage());
            Log::error('School creation error stack: ' . $e->getTraceAsString());
            
            // Provide more specific error messages
            $errorMessage = 'Failed to create school. Please try again.';
            
            if (str_contains($e->getMessage(), 'role named')) {
                $errorMessage = 'Role assignment failed. Please contact system administrator.';
            } elseif (str_contains($e->getMessage(), 'unique')) {
                $errorMessage = 'A school with this domain or admin email already exists.';
            } elseif (str_contains($e->getMessage(), 'validation')) {
                $errorMessage = 'Please check all required fields and try again.';
            }
            
            return back()->withErrors(['error' => $errorMessage]);
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        // Use raw query to avoid multitenancy scoping
        $school = DB::connection('sqlite')->table('tenants')
            ->leftJoin('users', 'tenants.id', '=', 'users.tenant_id')
            ->leftJoin('billing_invoices', 'tenants.id', '=', 'billing_invoices.tenant_id')
            ->leftJoin('payment_methods', 'tenants.id', '=', 'payment_methods.tenant_id')
            ->select(
                'tenants.*',
                DB::raw('COUNT(DISTINCT users.id) as users_count'),
                DB::raw('COUNT(DISTINCT billing_invoices.id) as invoices_count'),
                DB::raw('COUNT(DISTINCT payment_methods.id) as payment_methods_count')
            )
            ->where('tenants.id', $id)
            ->groupBy('tenants.id')
            ->first();

        if (!$school) {
            abort(404, 'School not found.');
        }

        return Inertia::render('Landlord/Schools/Show', [
            'school' => $school,
        ]);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        // Use raw query to avoid multitenancy scoping
        $school = DB::connection('sqlite')->table('tenants')
            ->leftJoin('users', 'tenants.id', '=', 'users.tenant_id')
            ->leftJoin('billing_invoices', 'tenants.id', '=', 'billing_invoices.tenant_id')
            ->leftJoin('payment_methods', 'tenants.id', '=', 'payment_methods.tenant_id')
            ->select(
                'tenants.*',
                DB::raw('COUNT(DISTINCT users.id) as users_count'),
                DB::raw('COUNT(DISTINCT billing_invoices.id) as invoices_count'),
                DB::raw('COUNT(DISTINCT payment_methods.id) as payment_methods_count')
            )
            ->where('tenants.id', $id)
            ->groupBy('tenants.id')
            ->first();

        if (!$school) {
            abort(404, 'School not found.');
        }

        return Inertia::render('Landlord/Schools/Edit', [
            'school' => $school,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'domain' => 'required|string|max:255|unique:tenants,domain,' . $id,
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'subscription_status' => 'required|in:active,inactive,cancelled,past_due',
            'plan' => 'nullable|string|max:255',
        ]);

        // Check if school exists using raw query
        $schoolExists = DB::connection('sqlite')->table('tenants')->where('id', $id)->exists();
        if (!$schoolExists) {
            abort(404, 'School not found.');
        }
        
        // Map plan name to enum value
        $planMapping = [
            'Basic Plan' => 'basic',
            'Professional Plan' => 'pro',
            'Enterprise Plan' => 'enterprise',
            'Basic' => 'basic',
            'Professional' => 'pro',
            'Enterprise' => 'enterprise',
        ];
        
        $updateData = $request->only([
            'name', 'domain', 'email', 'phone', 'address', 'description', 
            'subscription_status'
        ]);
        
        if ($request->has('plan')) {
            $updateData['plan'] = $planMapping[$request->plan] ?? 'basic';
        }
        
        // Add updated_at timestamp
        $updateData['updated_at'] = now();
        
        // Update using raw query
        DB::connection('sqlite')->table('tenants')->where('id', $id)->update($updateData);

        return redirect()->route('landlord.schools.show', $id)
            ->with('success', 'School updated successfully.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $school = Tenant::findOrFail($id);
        
        // Delete associated data
        $school->users()->delete();
        $school->billingInvoices()->delete();
        $school->paymentMethods()->delete();
        
        // Delete the school
        $school->delete();

        return redirect()->route('landlord.schools.index')
            ->with('success', 'School deleted successfully.');
    }

    public function suspendSchool($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $school = Tenant::findOrFail($id);
        $school->update(['subscription_status' => 'suspended']);

        return redirect()->back()->with('success', 'School suspended successfully.');
    }

    public function activateSchool($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $school = Tenant::findOrFail($id);
        $school->update(['subscription_status' => 'active']);

        return redirect()->back()->with('success', 'School activated successfully.');
    }

    public function subscriptionPlans()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $plans = SubscriptionPlan::latest()->get();
        
        // Add tenants count to each plan
        $plans->each(function ($plan) {
            $plan->tenants_count = $plan->tenants()->count();
        });

        return Inertia::render('Landlord/Subscriptions/Index', [
            'plans' => $plans,
        ]);
    }

    public function createSubscriptionPlan()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        return Inertia::render('Landlord/Subscriptions/Create');
    }

    public function storeSubscriptionPlan(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:subscription_plans',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,yearly',
            'features' => 'nullable|array',
            'max_users' => 'nullable|integer|min:-1',
            'max_storage_mb' => 'nullable|integer|min:-1',
            'max_api_calls' => 'nullable|integer|min:-1',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
        ]);

        SubscriptionPlan::create($request->all());

        return redirect()->route('landlord.subscription-plans')->with('success', 'Subscription plan created successfully.');
    }

    public function showSubscriptionPlan($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $plan = SubscriptionPlan::findOrFail($id);
        
        // Get tenants using this plan
        $tenants = $plan->tenants()->get();
        $plan->tenants = $tenants;
        $plan->tenants_count = $tenants->count();

        return Inertia::render('Landlord/Subscriptions/Show', [
            'plan' => $plan,
        ]);
    }

    public function editSubscriptionPlan($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $plan = SubscriptionPlan::findOrFail($id);

        return Inertia::render('Landlord/Subscriptions/Edit', [
            'plan' => $plan,
        ]);
    }

    public function updateSubscriptionPlan(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:subscription_plans,slug,' . $id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,yearly',
            'features' => 'nullable|array',
            'max_users' => 'nullable|integer|min:-1',
            'max_storage_mb' => 'nullable|integer|min:-1',
            'max_api_calls' => 'nullable|integer|min:-1',
            'is_active' => 'boolean',
            'is_popular' => 'boolean',
        ]);

        $plan = SubscriptionPlan::findOrFail($id);
        $plan->update($request->all());

        return redirect()->route('landlord.subscriptions.show', $id)->with('success', 'Subscription plan updated successfully.');
    }

    public function deleteSubscriptionPlan($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $plan = SubscriptionPlan::findOrFail($id);
        
        // Check if any schools are using this plan
        if ($plan->tenants()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete plan that is being used by schools.');
        }

        $plan->delete();

        return redirect()->route('landlord.subscription-plans')->with('success', 'Subscription plan deleted successfully.');
    }

    public function billingOverview()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $billingStats = [
            'total_revenue' => BillingInvoice::where('status', 'paid')->sum('amount'),
            'pending_revenue' => BillingInvoice::where('status', 'pending')->sum('amount'),
            'overdue_revenue' => BillingInvoice::where('status', 'overdue')->sum('amount'),
            'total_invoices' => BillingInvoice::count(),
            'paid_invoices' => BillingInvoice::where('status', 'paid')->count(),
            'pending_invoices' => BillingInvoice::where('status', 'pending')->count(),
            'overdue_invoices' => BillingInvoice::where('status', 'overdue')->count(),
        ];

        $recentInvoices = BillingInvoice::with(['tenant', 'subscriptionPlan'])
            ->latest()
            ->limit(20)
            ->get();

        return Inertia::render('Landlord/Billing/Index', [
            'billingStats' => $billingStats,
            'recentInvoices' => $recentInvoices,
        ]);
    }

    public function systemSettings()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        return Inertia::render('Landlord/Settings/Index');
    }

    public function updateSystemSettings(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        // Handle system settings update
        // This would typically update configuration files or database settings
        
        return redirect()->back()->with('success', 'System settings updated successfully.');
    }

    /**
     * Display the landlord profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        
        // Get basic stats for profile page
        $stats = [
            'total_schools' => DB::connection('sqlite')->table('tenants')->count(),
            'active_subscriptions' => DB::connection('sqlite')->table('tenants')->whereIn('subscription_status', ['active', 'inactive'])->count(),
            'total_revenue' => DB::connection('sqlite')->table('billing_invoices')->where('status', 'paid')->sum('amount') ?? 0,
        ];
        
        return Inertia::render('Landlord/Profile/Index', [
            'user' => $user,
            'stats' => $stats,
        ]);
    }

    /**
     * Display the landlord profile edit page.
     */
    public function editProfile()
    {
        $user = Auth::user();
        
        return Inertia::render('Landlord/Profile/Edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the landlord profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name', 'email'));

        return redirect()->route('landlord.profile.index')->with('success', 'Profile updated successfully.');
    }

    /**
     * Show the password edit form.
     */
    public function editPassword()
    {
        return Inertia::render('Landlord/Profile/EditPassword');
    }

    /**
     * Update the landlord password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('landlord.profile.index')->with('success', 'Password updated successfully.');
    }
}
