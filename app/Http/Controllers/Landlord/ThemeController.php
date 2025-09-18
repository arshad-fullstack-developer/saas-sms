<?php

namespace App\Http\Controllers\Landlord;

use App\Http\Controllers\Controller;
use App\Models\Landlord\TenantTheme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ThemeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        // Get all tenant themes
        $themes = DB::table('tenant_themes')
            ->leftJoin('tenants', 'tenant_themes.tenant_id', '=', 'tenants.id')
            ->select(
                'tenant_themes.*',
                'tenants.name as tenant_name',
                'tenants.domain as tenant_domain'
            )
            ->orderBy('tenant_themes.created_at', 'desc')
            ->get();

        return Inertia::render('Landlord/Themes/Index', [
            'themes' => $themes,
        ]);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        // Get all tenants for dropdown
        $tenants = DB::table('tenants')
            ->select('id', 'name', 'domain')
            ->orderBy('name')
            ->get();

        return Inertia::render('Landlord/Themes/Create', [
            'tenants' => $tenants,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'accent_color' => 'required|string|max:7',
            'background_color' => 'required|string|max:7',
            'text_color' => 'required|string|max:7',
        ]);

        try {
            // Deactivate existing theme for this tenant
            DB::table('tenant_themes')
                ->where('tenant_id', $request->tenant_id)
                ->update(['is_active' => false]);

            // Create new theme
            TenantTheme::create([
                'tenant_id' => $request->tenant_id,
                'primary_color' => $request->primary_color,
                'secondary_color' => $request->secondary_color,
                'accent_color' => $request->accent_color,
                'background_color' => $request->background_color,
                'text_color' => $request->text_color,
                'is_active' => true,
            ]);

            return redirect()->route('app-admin.themes.index')
                ->with('success', 'Theme created successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create theme. Please try again.']);
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $theme = TenantTheme::findOrFail($id);
        
        // Get all tenants for dropdown
        $tenants = DB::table('tenants')
            ->select('id', 'name', 'domain')
            ->orderBy('name')
            ->get();

        return Inertia::render('Landlord/Themes/Edit', [
            'theme' => $theme,
            'tenants' => $tenants,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'accent_color' => 'required|string|max:7',
            'background_color' => 'required|string|max:7',
            'text_color' => 'required|string|max:7',
        ]);

        try {
            $theme = TenantTheme::findOrFail($id);

            // If changing tenant, deactivate existing theme for new tenant
            if ($theme->tenant_id != $request->tenant_id) {
                DB::table('tenant_themes')
                    ->where('tenant_id', $request->tenant_id)
                    ->update(['is_active' => false]);
            }

            $theme->update([
                'tenant_id' => $request->tenant_id,
                'primary_color' => $request->primary_color,
                'secondary_color' => $request->secondary_color,
                'accent_color' => $request->accent_color,
                'background_color' => $request->background_color,
                'text_color' => $request->text_color,
            ]);

            return redirect()->route('app-admin.themes.index')
                ->with('success', 'Theme updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update theme. Please try again.']);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        try {
            $theme = TenantTheme::findOrFail($id);
            $theme->delete();

            return redirect()->route('app-admin.themes.index')
                ->with('success', 'Theme deleted successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete theme. Please try again.']);
        }
    }

    public function activate($id)
    {
        $user = Auth::user();
        if (!$user->hasRole('app_admin')) {
            abort(403, 'Access denied. App admin privileges required.');
        }

        try {
            $theme = TenantTheme::findOrFail($id);

            // Deactivate all themes for this tenant
            DB::table('tenant_themes')
                ->where('tenant_id', $theme->tenant_id)
                ->update(['is_active' => false]);

            // Activate this theme
            $theme->update(['is_active' => true]);

            return redirect()->route('app-admin.themes.index')
                ->with('success', 'Theme activated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to activate theme. Please try again.']);
        }
    }
}