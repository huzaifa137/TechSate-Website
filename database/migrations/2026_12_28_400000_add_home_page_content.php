<?php

use App\Models\CaseStudy;
use App\Models\Testimonial;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            foreach (['tag', 'slide_img', 'slide_mobile', 'logo'] as $column) {
                $table->string($column)->nullable();
            }
            $table->unsignedInteger('slide_order')->default(100);
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->text('quote');
            $table->string('author');
            $table->string('organisation')->nullable();
            $table->string('logo')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        // Keep the home page looking as it did before the move.
        foreach (json_decode(file_get_contents(database_path('data/home.json')), true) as $slug => $values) {
            CaseStudy::where('slug', $slug)->first()?->update($values);
        }

        foreach (json_decode(file_get_contents(database_path('data/testimonials.json')), true) as $row) {
            Testimonial::create($row);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::table('case_studies', fn (Blueprint $table) => $table->dropColumn(['tag', 'slide_img', 'slide_mobile', 'logo', 'slide_order']));
    }
};
