<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            [
                'name' => 'John Mukasa',
                'email' => 'john@mukasa.com',
                'subject' => 'Web Development Inquiry',
                'message' => 'I need a custom e-commerce website for my business.',
                'status' => 'New',
                'created_at' => '2024-12-10',
            ],
            [
                'name' => 'Sarah Namutebi',
                'email' => 'sarah@namutebi.com',
                'subject' => 'Cybersecurity Consultation',
                'message' => 'Need security audit for our company systems.',
                'status' => 'Read',
                'created_at' => '2024-12-09',
            ],
            [
                'name' => 'James Okello',
                'email' => 'james@okello.com',
                'subject' => 'Digital Marketing Quote',
                'message' => 'Please provide quote for SEO services.',
                'status' => 'New',
                'created_at' => '2024-12-08',
            ],
        ];

        foreach ($messages as $message) {
            Message::create($message);
        }
    }
}