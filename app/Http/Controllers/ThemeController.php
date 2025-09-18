<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ThemeController extends Controller
{
    public function css(Request $request)
    {
        $user = Auth::user();
        $theme = $this->getThemeForUser($user, $request);
        
        $css = $this->generateCSS($theme);
        
        return response($css)
            ->header('Content-Type', 'text/css')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
    
    private function getThemeForUser($user, $request)
    {
        // Default theme colors
        $defaultTheme = [
            'primary_color' => '#8B5CF6',
            'secondary_color' => '#A78BFA',
            'accent_color' => '#C4B5FD',
            'background_color' => '#F8FAFC',
            'text_color' => '#1E293B',
        ];

        try {
            // For app-admin users, use global theme or default
            if ($user && $user->hasRole('app_admin')) {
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

            // For tenant users, try to get theme by tenant_id first
            if ($user && $user->tenant_id) {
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

            // If no user or no tenant_id, try to get theme by domain
            $host = $request->getHost();
            $domain = str_replace('.schoolsas.com', '', $host);
            
            if ($domain && $domain !== $host) {
                $tenant = DB::table('tenants')->where('domain', $domain)->first();
                if ($tenant) {
                    $tenantTheme = DB::table('tenant_themes')
                        ->where('tenant_id', $tenant->id)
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
            }

            return $defaultTheme;
        } catch (\Exception $e) {
            return $defaultTheme;
        }
    }
    
    private function generateCSS($theme)
    {
        $primary = $theme['primary_color'];
        $secondary = $theme['secondary_color'];
        $accent = $theme['accent_color'];
        $background = $theme['background_color'];
        $text = $theme['text_color'];
        
        // Convert hex to RGB for opacity variants
        $primaryRgb = $this->hexToRgb($primary);
        $secondaryRgb = $this->hexToRgb($secondary);
        $accentRgb = $this->hexToRgb($accent);
        
        return "
:root {
  /* Dynamic theme colors - set by app-admin theme management */
  --primary-color: {$primary};
  --primary-color-light: {$secondary};
  --primary-color-dark: {$accent};
  --primary-color-10: rgba({$primaryRgb}, 0.08);
  --primary-color-20: rgba({$primaryRgb}, 0.12);
  --primary-color-30: rgba({$primaryRgb}, 0.18);
  --primary-color-50: rgba({$primaryRgb}, 0.25);
  
  /* Secondary and accent colors */
  --secondary-color: {$secondary};
  --secondary-color-light: {$accent};
  --secondary-color-dark: {$primary};
  --secondary-color-10: rgba({$secondaryRgb}, 0.08);
  --secondary-color-20: rgba({$secondaryRgb}, 0.12);
  --secondary-color-30: rgba({$secondaryRgb}, 0.18);
  --secondary-color-50: rgba({$secondaryRgb}, 0.25);
  
  --accent-color: {$accent};
  --accent-color-light: {$secondary};
  --accent-color-dark: {$primary};
  --accent-color-10: rgba({$accentRgb}, 0.08);
  --accent-color-20: rgba({$accentRgb}, 0.12);
  --accent-color-30: rgba({$accentRgb}, 0.18);
  --accent-color-50: rgba({$accentRgb}, 0.25);
  
  --text-color: {$text};
  --text-color-light: #6B7280;
  --text-color-lighter: #9CA3AF;
  
  --background-color: #FFFFFF;
  --background-color-light: {$background};
  --background-color-dark: #F1F5F9;
  
  --border-color: #E2E8F0;
  --border-color-light: #F1F5F9;
  
  --success-color: #10B981;
  --warning-color: #F59E0B;
  --error-color: #EF4444;
  --info-color: #3B82F6;
}

/* Apply theme colors to common elements */
.bg-primary {
  background-color: var(--primary-color) !important;
}

.bg-primary-light {
  background-color: var(--primary-color-light) !important;
}

.bg-primary-dark {
  background-color: var(--primary-color-dark) !important;
}

.bg-primary-10 {
  background-color: var(--primary-color-10) !important;
}

.bg-primary-20 {
  background-color: var(--primary-color-20) !important;
}

.bg-primary-50 {
  background-color: var(--primary-color-50) !important;
}

.text-primary {
  color: var(--primary-color) !important;
}

.border-primary {
  border-color: var(--primary-color) !important;
}

.ring-primary {
  --tw-ring-color: var(--primary-color) !important;
}

.from-primary {
  --tw-gradient-from: var(--primary-color) !important;
}

.to-primary {
  --tw-gradient-to: var(--primary-color) !important;
}

/* Secondary color utilities */
.bg-secondary {
  background-color: var(--secondary-color) !important;
}

.bg-secondary-10 {
  background-color: var(--secondary-color-10) !important;
}

.bg-secondary-20 {
  background-color: var(--secondary-color-20) !important;
}

.bg-secondary-50 {
  background-color: var(--secondary-color-50) !important;
}

.text-secondary {
  color: var(--secondary-color) !important;
}

.border-secondary {
  border-color: var(--secondary-color) !important;
}

/* Accent color utilities */
.bg-accent {
  background-color: var(--accent-color) !important;
}

.bg-accent-10 {
  background-color: var(--accent-color-10) !important;
}

.bg-accent-20 {
  background-color: var(--accent-color-20) !important;
}

.bg-accent-50 {
  background-color: var(--accent-color-50) !important;
}

.text-accent {
  color: var(--accent-color) !important;
}

.border-accent {
  border-color: var(--accent-color) !important;
}

/* Gradient utilities */
.bg-gradient-primary {
  background: linear-gradient(135deg, var(--primary-color), var(--primary-color-dark)) !important;
}

.bg-gradient-primary-secondary {
  background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
}

.bg-gradient-secondary-accent {
  background: linear-gradient(135deg, var(--secondary-color), var(--accent-color)) !important;
}

.bg-gradient-primary-accent {
  background: linear-gradient(135deg, var(--primary-color), var(--accent-color)) !important;
}

/* Button styles */
.btn-primary {
  background-color: var(--primary-color);
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 0.5rem;
  font-weight: 600;
  transition: all 0.2s;
}

.btn-primary:hover {
  background-color: var(--primary-color-dark);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(var(--primary-color-rgb), 0.3);
}

/* Form styles */
.form-input-primary:focus {
  border-color: var(--primary-color) !important;
  box-shadow: 0 0 0 3px var(--primary-color-20) !important;
}

/* Card styles */
.card-primary {
  border-left: 4px solid var(--primary-color);
  background: linear-gradient(135deg, var(--background-color), var(--background-color-light));
}

/* Sidebar styles */
.sidebar-primary {
  background: linear-gradient(180deg, var(--primary-color), var(--primary-color-dark));
}

/* Header styles */
.header-primary {
  background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
}
";
    }
    
    private function hexToRgb($hex)
    {
        $hex = str_replace('#', '', $hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        return "$r, $g, $b";
    }
}
