<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->string('id', 26)->primary();
            $table->string('name');
            foreach (['sector', 'contact', 'email', 'phone', 'city', 'since', 'slug'] as $column) {
                $table->string($column)->nullable();
            }
            $table->string('status')->default('Prospect');
            $table->unsignedTinyInteger('health')->default(75);
            $table->unsignedBigInteger('revenue')->default(0);
            $table->timestamps();
        });

        // Sample records (made-up contacts and figures) never reach a live server.
        if (app()->environment('local', 'testing')) {
            foreach (json_decode(file_get_contents(database_path('data/clients.json')), true) as $row) {
                unset($row['projects']);
                DB::table('clients')->insert($row + ['created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
