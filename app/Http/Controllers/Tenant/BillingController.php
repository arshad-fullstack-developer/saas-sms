<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Landlord\BillingInvoice;
use App\Models\Landlord\PaymentMethod;
use App\Models\Landlord\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class BillingController extends Controller
{
    /**
     * Show the billing dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        // Get billing data
        $billingData = [
            'tenant' => $tenant->load('currentPlan'),
            'invoices' => $tenant->billingInvoices()
                ->with('subscriptionPlan')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
            'paymentMethods' => $tenant->paymentMethods()
                ->orderBy('is_default', 'desc')
                ->get(),
            'availablePlans' => SubscriptionPlan::active()
                ->orderBy('sort_order')
                ->get(),
            'billingStats' => [
                'totalInvoices' => $tenant->billingInvoices()->count(),
                'paidInvoices' => $tenant->billingInvoices()->where('status', 'paid')->count(),
                'pendingInvoices' => $tenant->billingInvoices()->where('status', 'pending')->count(),
                'overdueInvoices' => $tenant->billingInvoices()->where('status', 'overdue')->count(),
                'totalAmount' => $tenant->billingInvoices()->where('status', 'paid')->sum('amount'),
            ],
        ];

        return Inertia::render('Tenant/Billing/Index', $billingData);
    }

    /**
     * Show billing history
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        $invoices = $tenant->billingInvoices()
            ->with('subscriptionPlan')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Tenant/Billing/History', [
            'invoices' => $invoices,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Show payment methods
     */
    public function paymentMethods(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        $paymentMethods = $tenant->paymentMethods()
            ->orderBy('is_default', 'desc')
            ->get();

        return Inertia::render('Tenant/Billing/PaymentMethods', [
            'paymentMethods' => $paymentMethods,
            'currentDomain' => $tenant->domain,
        ]);
    }

    /**
     * Add new payment method
     */
    public function addPaymentMethod(Request $request)
    {
        $request->validate([
            'stripe_payment_method_id' => 'required|string',
            'type' => 'required|string',
            'brand' => 'nullable|string',
            'last4' => 'nullable|string|max:4',
            'exp_month' => 'nullable|integer|between:1,12',
            'exp_year' => 'nullable|integer|min:' . date('Y'),
        ]);

        $user = Auth::user();
        $tenant = $user->tenant;

        // If this is the first payment method, make it default
        $isDefault = $tenant->paymentMethods()->count() === 0;

        $paymentMethod = $tenant->paymentMethods()->create([
            'stripe_payment_method_id' => $request->stripe_payment_method_id,
            'type' => $request->type,
            'brand' => $request->brand,
            'last4' => $request->last4,
            'exp_month' => $request->exp_month,
            'exp_year' => $request->exp_year,
            'is_default' => $isDefault,
        ]);

        return back()->with('success', 'Payment method added successfully.');
    }

    /**
     * Set default payment method
     */
    public function setDefaultPaymentMethod(Request $request, PaymentMethod $paymentMethod)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        // Ensure the payment method belongs to the current tenant
        if ($paymentMethod->tenant_id !== $tenant->id) {
            abort(403);
        }

        DB::transaction(function () use ($tenant, $paymentMethod) {
            // Remove default from all other payment methods
            $tenant->paymentMethods()->update(['is_default' => false]);
            
            // Set this one as default
            $paymentMethod->update(['is_default' => true]);
        });

        return back()->with('success', 'Default payment method updated.');
    }

    /**
     * Remove payment method
     */
    public function removePaymentMethod(Request $request, PaymentMethod $paymentMethod)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        // Ensure the payment method belongs to the current tenant
        if ($paymentMethod->tenant_id !== $tenant->id) {
            abort(403);
        }

        // Don't allow removal if it's the only payment method
        if ($tenant->paymentMethods()->count() === 1) {
            return back()->with('error', 'Cannot remove the only payment method.');
        }

        $paymentMethod->delete();

        // If this was the default, set another one as default
        if ($paymentMethod->is_default) {
            $newDefault = $tenant->paymentMethods()->first();
            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return back()->with('success', 'Payment method removed successfully.');
    }

    /**
     * Download invoice
     */
    public function downloadInvoice(Request $request, BillingInvoice $invoice)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        // Ensure the invoice belongs to the current tenant
        if ($invoice->tenant_id !== $tenant->id) {
            abort(403);
        }

        // TODO: Implement PDF generation and download
        // For now, return a simple response
        return response()->json([
            'message' => 'Invoice download functionality coming soon',
            'invoice' => $invoice->load('subscriptionPlan'),
        ]);
    }

    /**
     * Change subscription plan
     */
    public function changePlan(Request $request)
    {
        $request->validate([
            'plan_slug' => 'required|exists:subscription_plans,slug',
        ]);

        $user = Auth::user();
        $tenant = $user->tenant;
        $newPlan = SubscriptionPlan::where('slug', $request->plan_slug)->first();

        // TODO: Implement Stripe subscription change
        // For now, just update the plan in the database
        $tenant->update([
            'plan' => $newPlan->slug,
        ]);

        return back()->with('success', 'Subscription plan updated successfully.');
    }

    /**
     * Cancel subscription
     */
    public function cancelSubscription(Request $request)
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        // TODO: Implement Stripe subscription cancellation
        // For now, just mark as cancelled
        $tenant->update([
            'subscription_status' => 'cancelled',
            'subscription_ends_at' => now(),
        ]);

        return back()->with('success', 'Subscription cancelled successfully.');
    }
}