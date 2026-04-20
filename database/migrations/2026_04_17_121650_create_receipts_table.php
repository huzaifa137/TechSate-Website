<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->string('client_name');
            $table->string('client_company')->nullable();
            $table->string('client_address')->nullable();
            $table->string('payment_for');
            $table->string('amount_numeric');
            $table->decimal('amount', 15, 2);
            $table->string('currency')->default('UGX');
            $table->string('amount_in_words');
            $table->string('payment_method'); // MOMO / CASH / CHEQUE / BANK
            $table->string('cheque_number')->nullable();
            $table->string('balance')->nullable();
            $table->date('payment_date');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};