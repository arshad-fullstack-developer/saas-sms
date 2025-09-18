<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Landlord\Tenant;
use Spatie\Multitenancy\Models\Tenant as SpatieTenant;
use Illuminate\Support\Facades\Auth;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get the domain from the route parameter
        $domain = $request->route('domain');
    
        // Find the tenant by domain
        $tenant = Tenant::where('domain', $domain)->first();
        if (!$tenant) {
            // If no tenant found, redirect to landlord login or show error
            if ($request->is('landlord/*') || $request->is('app-admin/*')) {
                return $next($request);
            }
            
            abort(404, 'School not found');
        }
        
       
        // Set the tenant in the request attributes
        $request->attributes->set('tenant', $tenant);
        
        // Set the tenant for the multitenancy package
        $tenant->makeCurrent();
    
        return $next($request);
    }
}