<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\SiteSetting;
use Symfony\Component\HttpFoundation\Response;

class InjectSiteSettings
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $tenant = $user->tenant;
            
            if ($tenant) {
                $siteSettings = $tenant->siteSettings()->first();
                
                if ($siteSettings) {
                    // Share site settings with all Inertia pages
                    Inertia::share('siteSettings', [
                        'site_title' => $siteSettings->site_title,
                        'primary_color' => $siteSettings->primary_color,
                        'secondary_color' => $siteSettings->secondary_color,
                        'accent_color' => $siteSettings->accent_color,
                        'text_color' => $siteSettings->text_color,
                        'background_color' => $siteSettings->background_color,
                        'dark_mode' => $siteSettings->dark_mode,
                        'css_variables' => $siteSettings->getCssVariables(),
                    ]);
                }
            }
        }

        return $next($request);
    }
}
