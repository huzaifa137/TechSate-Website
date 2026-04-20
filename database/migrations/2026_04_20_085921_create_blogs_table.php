<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->enum('category', ['Web Design', 'Development', 'Security', 'Digital Marketing', 'IT News'])->default('Development');
            $table->enum('status', ['Draft', 'Published', 'Archived'])->default('Draft');
            $table->integer('views')->default(0);
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->date('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};