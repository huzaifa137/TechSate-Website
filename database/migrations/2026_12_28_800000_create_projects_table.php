<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->string('id', 26)->primary();
            $table->string('name');
            foreach (['client', 'type', 'phase', 'health', 'start', 'due', 'lead', 'priority'] as $column) {
                $table->string($column)->nullable();
            }
            $table->string('status')->default('Planning');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->unsignedBigInteger('budget')->nullable();
            $table->unsignedBigInteger('spent')->nullable();
            $table->json('team')->nullable();
            $table->json('stack')->nullable();
            $table->json('tasks')->nullable();
            $table->timestamps();
        });

        // Sample projects never reach a live server.
        if (app()->environment('local', 'testing')) {
            foreach (json_decode(file_get_contents(database_path('data/projects.json')), true) as $row) {
                Project::forceCreate($row);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
