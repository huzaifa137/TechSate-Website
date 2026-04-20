<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'E-Commerce Platform',
                'client_name' => 'Mukasa Enterprises',
                'client_email' => 'info@mukasa.com',
                'status' => 'Completed',
                'progress' => 100,
                'due_date' => '2024-12-15',
                'technologies' => 'Laravel, Vue.js, MySQL',
                'created_by' => 1,
            ],
            [
                'name' => 'Banking Security System',
                'client_name' => 'Uganda Bank',
                'client_email' => 'info@ugandabank.ug',
                'status' => 'In Progress',
                'progress' => 75,
                'due_date' => '2025-01-20',
                'technologies' => 'Java, Spring Boot, PostgreSQL',
                'created_by' => 1,
            ],
            [
                'name' => 'Mobile Banking App',
                'client_name' => 'FinTech Solutions',
                'client_email' => 'contact@fintech.com',
                'status' => 'In Progress',
                'progress' => 60,
                'due_date' => '2025-02-10',
                'technologies' => 'Flutter, Firebase',
                'created_by' => 1,
            ],
            [
                'name' => 'Healthcare Portal',
                'client_name' => 'MediCare Uganda',
                'client_email' => 'info@medicare.ug',
                'status' => 'Completed',
                'progress' => 100,
                'due_date' => '2024-11-30',
                'technologies' => 'React, Laravel, MySQL',
                'created_by' => 1,
            ],
            [
                'name' => 'CRM Software',
                'client_name' => 'TechStart Inc.',
                'client_email' => 'hello@techstart.com',
                'status' => 'Planning',
                'progress' => 25,
                'due_date' => '2025-03-05',
                'technologies' => 'Laravel, Livewire, Tailwind',
                'created_by' => 1,
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}