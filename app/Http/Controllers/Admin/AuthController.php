<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // "Keep me signed in" lasts 30 days.
        Auth::guard('web')->setRememberDuration(60 * 24 * 30);

        // Only active accounts can sign in. The message never says which part was wrong.
        if (! Auth::attempt($credentials + ['status' => 'Active'], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email or password is incorrect.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.page', 'dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
