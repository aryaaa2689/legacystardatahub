<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('storefronts', function (Blueprint $table) {
        $table->string('whatsapp_number')->nullable();
    });

    Schema::table('storefront_prices', function (Blueprint $table) {
        $table->boolean('is_active')->default(true);
    });
}

public function down()
{
    Schema::table('storefronts', function (Blueprint $table) {
        $table->dropColumn('whatsapp_number');
    });

    Schema::table('storefront_prices', function (Blueprint $table) {
        $table->dropColumn('is_active');
    });
}
};
