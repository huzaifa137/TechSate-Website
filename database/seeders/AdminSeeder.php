<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Primary Admin
        User::updateOrCreate(
            ['email' => 'techsatetechnologies@gmail.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'email' => 'techsatetechnologies@gmail.com',
                'phone' => '+256 702 082209',
                'password' => Hash::make('Admin@techsate1'),
                'role' => 1, // Admin
                'is_active' => true,
            ]
        );

        // Create Second Admin (Optional)
        User::updateOrCreate(
            ['email' => 'muhammadkanaabi431@gmail.com'],
            [
                'name' => 'Muhammad Ali',
                'username' => 'medyAli',
                'email' => 'muhammadkanaabi431@gmail.com',
                'phone' => '+256 759999203',
                'password' => Hash::make('MedyAli@1234'),
                'role' => 1, // Admin
                'is_active' => true,
            ]
        );

        $this->command->info('====================================');
        $this->command->info('Admin Accounts Created Successfully!');
        $this->command->info('Admin 1 - Email: techsatetechnologies@gmail.com, Password: Admin@techsate1');
        $this->command->info('Admin 2 - Email: muhammadkanaabi431@gmail.com, Password: MedyAli@1234');
        $this->command->info('====================================');

    }
}
