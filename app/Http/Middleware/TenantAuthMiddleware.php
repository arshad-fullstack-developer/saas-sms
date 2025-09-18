<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TenantAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            // Get the domain from the route parameter
            $domain = $request->route('domain');
            
            if ($domain) {
                // Redirect to tenant-specific login
                return redirect("/{$domain}/login");
            } else {
                // Fallback to default login
                return redirect('/career/login');
            }
        }

        return $next($request);
    }
}
