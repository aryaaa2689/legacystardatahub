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
        Schema::table('data_plans', function (Blueprint $table) {
            // Place these right after the base_price
            $table->decimal('agent_price', 8, 2)->after('base_price')->nullable();
            $table->decimal('reseller_price', 8, 2)->after('agent_price')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('data_plans', function (Blueprint $table) {
            $table->dropColumn(['agent_price', 'reseller_price']);
        });
    }
};
