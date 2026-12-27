<?php

use App\Models\CaseStudy;
use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('title');
            $table->string('slug')->unique();
            foreach (['sector', 'type', 'label', 'categories', 'img'] as $column) {
                $table->string($column)->nullable();
            }
            $table->text('summary');
            $table->json('stack')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->boolean('published')->default(true);
            $table->boolean('featured')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        // Start with exactly what the website showed before the move.
        foreach (['faqs' => Faq::class, 'case_studies' => CaseStudy::class] as $file => $model) {
            foreach (json_decode(file_get_contents(database_path("data/$file.json")), true) as $row) {
                $model::create($row);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('faqs');
    }
};
