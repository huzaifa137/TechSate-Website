<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function __construct()
    {
        // Check if user is logged in
        if (!Auth::check()) {
            abort(403, 'Please login first.');
        }
        
        // Check if user has admin role (1 or 2)
        $user = Auth::user();
        $role = $user->role;
        
        if ($role != User::ROLE_SUPER_ADMIN && $role != User::ROLE_ADMIN) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }
    }

    public function index()
    {
        // Get all settings as key-value pairs
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // Set default values if not exists
        $defaults = [
            'site_name' => 'TechSate',
            'site_email' => 'info@techsate.com',
            'site_phone' => '+256 702 082209',
            'site_address' => 'Sky City Building @Rooftop, Bwaise, Kampala, Uganda',
            'site_description' => 'Smart Solutions, Smarter Future',
            'facebook_url' => '#',
            'twitter_url' => '#',
            'instagram_url' => '#',
            'linkedin_url' => '#',
        ];
        
        // Merge defaults with existing settings
        $settings = array_merge($defaults, $settings);
        
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:50',
            'site_address' => 'nullable|string|max:500',
            'site_description' => 'nullable|string|max:1000',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => 'text']
            );
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}