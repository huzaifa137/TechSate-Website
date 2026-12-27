<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as Rules;

class PasswordResetController extends Controller
{
    public function send(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        try {
            Password::sendResetLink(['email' => $request->input('email'), 'status' => 'Active']);
        } catch (\Throwable $e) {
            report($e);
        }

        // The same answer either way, so nobody can find out which emails have accounts.
        return back()->with('saved', 'If that email has an active account, a reset link is on its way.');
    }

    public function update(Request $request)
    {
        $request->validate(['token' => 'required', 'email' => 'required|email', 'password' => ['required', 'confirmed', Rules::min(12)]]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token') + ['status' => 'Active'], function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            }
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('saved', 'Password changed. Sign in with the new one.')
            : back()->withErrors(['email' => 'That link is invalid or has expired. Ask for a new one.']);
    }
}
