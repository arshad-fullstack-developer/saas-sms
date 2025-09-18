<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Tenant/Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Upload profile photo.
     */
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
        ]);

        $user = $request->user();
        
        // Delete old profile photo if exists
        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        // Store new profile photo
        $path = $request->file('profile_photo')->store('profile-photos', 'public');
        
        // Update user profile photo path
        $user->update([
            'profile_photo_path' => $path
        ]);

        // Refresh the user data in the session
        $user->refresh();

        // Get the full URL for the uploaded image
        $fullUrl = Storage::disk('public')->url($path);
        
        return redirect()->back()->with([
            'success' => true,
            'profile_photo_url' => $fullUrl,
            'profile_photo_path' => $path,
            'message' => 'Profile photo uploaded successfully'
        ]);
    }

    /**
     * Update site settings.
     */
    public function updateSiteSettings(Request $request)
    {
        $request->validate([
            'site_title' => 'required|string|max:255',
        ]);

        $user = $request->user();
        $tenant = $user->tenant;

        // Get or create site settings for this tenant
        $siteSettings = $tenant->siteSettings()->firstOrCreate([
            'tenant_id' => $tenant->id,
        ], [
            'site_title' => 'SchoolSaaS',
            'primary_color' => '#8B5CF6', // Default purple, managed by app-admin
            'secondary_color' => '#A78BFA',
            'accent_color' => '#C4B5FD',
            'text_color' => '#1E293B',
            'background_color' => '#F8FAFC',
            'dark_mode' => false,
        ]);

        // Update only the site title (colors are managed by app-admin)
        $siteSettings->update([
            'site_title' => $request->site_title,
        ]);

        return redirect()->back()->with([
            'success' => true,
            'message' => 'Site settings updated successfully'
        ]);
    }
}
