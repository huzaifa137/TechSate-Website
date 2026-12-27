<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /** Demo team, matching the console sample data. Safe to run again: existing accounts are left alone. */
    public function run(): void
    {
        // These accounts share one password, so they are for local development only.
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Demo logins can only be seeded in local or testing.');
        }

        $team = [
            ['Huzaifa Ssemakula', 'huzaifa', 'Super Admin', 'Active'],
            ['Aisha Nakato', 'aisha', 'Admin', 'Active'],
            ['Brian Okello', 'brian', 'Project Manager', 'Active'],
            ['Mariam Namugga', 'mariam', 'Developer', 'Active'],
            ['Daniel Kato', 'daniel', 'Developer', 'Active'],
            ['Sarah Achieng', 'sarah', 'Designer', 'Active'],
            ['Ibrahim Lutaaya', 'ibrahim', 'Support', 'Active'],
            ['Grace Nalubega', 'grace', 'Finance', 'Invited'],
            ['Joseph Mugisha', 'joseph', 'Content Editor', 'Suspended'],
        ];

        foreach ($team as [$name, $handle, $role, $status]) {
            User::firstOrCreate(
                ['email' => $handle.'@techsate.com'],
                ['name' => $name, 'role' => $role, 'status' => $status, 'password' => 'ChangeMe!2026'],
            );
        }
    }
}
