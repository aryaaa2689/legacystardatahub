<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference')->unique(); 
            $table->string('type'); // 'deposit', 'data_purchase', 'api_purchase', 'commission'
            $table->decimal('amount', 10, 2);
            $table->string('status')->default('pending'); 
            $table->string('description')->nullable(); 
            $table->json('meta')->nullable(); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};