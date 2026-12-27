<?php

use App\Models\Article;
use App\Models\JobOpening;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('excerpt', 400);
            $table->longText('body');
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('minutes')->default(5);
            $table->date('published_on')->nullable();
            $table->timestamps();
        });

        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('summary', 400);
            $table->boolean('open')->default(true);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        foreach (['articles' => Article::class, 'jobs' => JobOpening::class] as $file => $model) {
            foreach (json_decode(file_get_contents(database_path("data/$file.json")), true) as $row) {
                $model::create($row);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_openings');
        Schema::dropIfExists('articles');
    }
};
