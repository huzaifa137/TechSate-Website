<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/** A signed-in person's own profile and password. */
class AccountController extends Controller
{
    public function profile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:160', Rule::unique('users')->ignore($user->id)],
            'current_password' => $request->input('email') === $user->email ? 'nullable' : 'required|current_password',
        ]);
        $user->update(['name' => $data['name'], 'email' => $data['email']]);

        return back()->with('saved', 'Profile saved.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(12)],
        ]);
        $user = $request->user();
        $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();
        // Sign out this account everywhere else.
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
        }
        $request->session()->regenerate();
        Activity::record('changed password', $user->name);

        return back()->with('saved', 'Password changed.');
    }
}
