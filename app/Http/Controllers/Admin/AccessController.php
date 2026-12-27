<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccessController extends Controller
{
    public function updateUser(Request $request, User $user): RedirectResponse
    {
        // Stops the last Super Admin locking themselves out.
        abort_if($user->is($request->user()), 403, 'You cannot change your own access.');

        $user->update($request->validate([
            'role' => ['required', Rule::in(config('console.roles'))],
            'status' => ['required', Rule::in(['Active', 'Invited', 'Suspended'])],
        ]));

        return back()->with('saved', $user->name.' updated.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160|unique:users',
            'role' => ['required', Rule::in(config('console.roles'))],
            'password' => 'required|string|min:12',
        ]);
        User::create($data + ['status' => 'Active']);

        return back()->with('saved', $data['name'].' added.');
    }

    public function updateMatrix(Request $request): RedirectResponse
    {
        $input = $request->input('perms', []);
        $rows = [];

        // Only known roles and modules are ever stored.
        foreach (array_keys(config('console.defaults')) as $role) {
            foreach (array_keys(config('console.modules')) as $module) {
                if (in_array($module, (array) ($input[$role] ?? []), true)) {
                    $rows[] = compact('role', 'module');
                }
            }
        }

        DB::transaction(function () use ($rows) {
            DB::table('role_permissions')->delete();
            DB::table('role_permissions')->insert($rows);
        });

        \App\Models\Activity::record('changed role permissions');

        return back()->with('saved', 'Permissions saved.');
    }
}
