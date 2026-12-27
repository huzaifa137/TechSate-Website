<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            foreach (['org', 'email', 'phone', 'service', 'source', 'budget', 'timeline', 'owner'] as $column) {
                $table->string($column)->nullable();
            }
            $table->string('stage')->default('new');
            $table->unsignedBigInteger('value')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('from');
            $table->string('email');
            $table->string('org')->nullable();
            $table->string('subject');
            $table->text('body');
            $table->boolean('read')->default(false);
            $table->boolean('starred')->default(false);
            $table->string('folder')->default('inbox');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
        Schema::dropIfExists('leads');
    }
};
