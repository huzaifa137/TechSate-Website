<?php

use App\Models\Invoice;
use App\Models\Ticket;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->string('id', 30)->primary();
            foreach (['client', 'project', 'issued', 'due'] as $column) {
                $table->string($column)->nullable();
            }
            $table->unsignedBigInteger('amount')->default(0);
            $table->unsignedBigInteger('paid')->default(0);
            $table->string('status')->default('Draft');
            $table->json('items')->nullable();
            $table->timestamps();
        });

        Schema::create('tickets', function (Blueprint $table) {
            $table->string('id', 30)->primary();
            $table->string('subject');
            foreach (['client', 'project', 'priority', 'assignee', 'channel', 'created', 'updated'] as $column) {
                $table->string($column)->nullable();
            }
            $table->string('status')->default('Open');
            $table->json('thread')->nullable();
            $table->timestamps();
        });

        // Sample records never reach a live server.
        if (app()->environment('local', 'testing')) {
            foreach (['invoices' => Invoice::class, 'tickets' => Ticket::class] as $file => $model) {
                foreach (json_decode(file_get_contents(database_path("data/$file.json")), true) as $row) {
                    $model::forceCreate($row);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('invoices');
    }
};
