<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('client_name');
            $table->string('client_email')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['Planning', 'In Progress', 'Completed', 'On Hold'])->default('Planning');
            $table->integer('progress')->default(0);
            $table->date('start_date')->nullable();
            $table->date('due_date');
            $table->decimal('budget', 15, 2)->nullable();
            $table->text('technologies')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
