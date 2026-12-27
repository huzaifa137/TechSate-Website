<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/* Creates an administrator, or resets the password of an existing account. Works on a live server. */
Artisan::command('admin:user {email} {--name=} {--role=Super Admin}', function (string $email) {
    $role = $this->option('role');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! in_array($role, config('console.roles'), true)) {
        $this->error('Give a valid email and a role from config/console.php.');

        return 1;
    }
    $password = (string) $this->secret('Password (12 characters or more)');
    if (mb_strlen($password) < 12 || $password !== $this->secret('Repeat it')) {
        $this->error('The passwords must match and have at least 12 characters.');

        return 1;
    }
    $user = \App\Models\User::firstOrNew(['email' => $email]);
    $user->fill(['password' => $password, 'status' => 'Active', 'role' => $role]);
    $user->name = $this->option('name') ?: ($user->name ?: strstr($email, '@', true));
    $user->save();
    $this->info("$user->email is ready ($role).");
})->purpose('Create an admin account or reset its password');
