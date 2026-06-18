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
        Schema::create('storefront_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('storefront_id')->constrained()->onDelete('cascade');
            $table->foreignId('data_plan_id')->constrained()->onDelete('cascade');
            $table->decimal('custom_price', 8, 2); // What the Reseller charges the public
            $table->timestamps();
            
            // A storefront can only have one custom price per data plan
            $table->unique(['storefront_id', 'data_plan_id']); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('storefront_prices');
    }
};
