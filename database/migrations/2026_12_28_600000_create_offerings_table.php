<?php

use App\Models\Offering;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offerings', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20);
            $table->string('slug');
            $table->string('name');
            $table->string('summary', 400);
            $table->string('lead', 600);
            $table->text('points')->nullable();
            $table->string('image');
            $table->string('address');
            $table->string('alt')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->unique(['kind', 'slug']);
        });

        foreach (json_decode(file_get_contents(database_path('data/offerings.json')), true) as $row) {
            Offering::create($row);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('offerings');
    }
};
