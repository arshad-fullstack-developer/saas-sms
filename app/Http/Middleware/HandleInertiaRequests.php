<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\Landlord\TenantTheme;
use Illuminate\Support\Facades\DB;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $siteSettings = $this->getSiteSettings($user);


        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at,
                    'roles' => $user->roles->pluck('name')->toArray(),
                ] : null,
            ],
            'siteSettings' => $siteSettings,
        ];
    }

    private function getSiteSettings($user): array
    {
        // Default theme colors
        $defaultTheme = [
            'primary_color' => '#8B5CF6',
            'secondary_color' => '#A78BFA',
            'accent_color' => '#C4B5FD',
            'background_color' => '#F8FAFC',
            'text_color' => '#1E293B',
        ];

        if (!$user) {
            return $defaultTheme;
        }

        try {
            // For app-admin users, use global theme or default
            if ($user->hasRole('app_admin')) {
                // App admin can see global theme settings
                $globalTheme = DB::table('tenant_themes')
                    ->where('tenant_id', null)
                    ->where('is_active', true)
                    ->first();
                
                if ($globalTheme) {
                    return [
                        'primary_color' => $globalTheme->primary_color,
                        'secondary_color' => $globalTheme->secondary_color,
                        'accent_color' => $globalTheme->accent_color,
                        'background_color' => $globalTheme->background_color,
                        'text_color' => $globalTheme->text_color,
                    ];
                }
                return $defaultTheme;
            }

            // For tenant users, use their tenant's theme
            if ($user->tenant_id) {
                $tenantTheme = DB::table('tenant_themes')
                    ->where('tenant_id', $user->tenant_id)
                    ->where('is_active', true)
                    ->first();
                
                if ($tenantTheme) {
                    return [
                        'primary_color' => $tenantTheme->primary_color,
                        'secondary_color' => $tenantTheme->secondary_color,
                        'accent_color' => $tenantTheme->accent_color,
                        'background_color' => $tenantTheme->background_color,
                        'text_color' => $tenantTheme->text_color,
                    ];
                }
            }

            return $defaultTheme;
        } catch (\Exception $e) {
            // If there's any error, return default theme
            return $defaultTheme;
        }
    }
}
