<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop the accidental empty table first to clear the error
        Schema::dropIfExists('transactions');

        // 2. Create the master ledger with our custom columns
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique(); // e.g., TXN-12345 or Paystack ref
            $table->string('type'); // 'deposit', 'data_purchase', 'api_purchase', 'commission'
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); // 'pending', 'successful', 'failed'
            $table->string('description')->nullable(); // e.g., "Bought 1GB MTN", "Referral Bonus"
            $table->json('meta')->nullable(); // Store extra details like phone number or plan ID
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};