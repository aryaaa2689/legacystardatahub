<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('data_packages', function (Blueprint $table) {
            $table->id();
            $table->string('network');
            $table->string('package_name');
            $table->decimal('base_price', 8, 2);
            $table->string('provider_code');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('data_packages');
    }
};