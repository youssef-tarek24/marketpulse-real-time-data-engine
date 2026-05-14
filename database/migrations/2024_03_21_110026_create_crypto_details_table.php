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
        Schema::create('crypto_details', function (Blueprint $table) {
            $table->tinyInteger('id')->unsigned()->autoIncrement();
            $table->string('symbol', 40);
            $table->string('name', 100);
            $table->string('price', 40);
            $table->string('change', 40);
            $table->string('change_percent', 30);
            $table->string('market_cap', 30);
            $table->string('volume', 40);
            $table->string('volume_in_currency_24_hour', 50);
            $table->string('total_volume_all_currencies_24_hour', 50);
            $table->string('circulating_supply', 50);
            $table->string('_52_week_change_percent', 30);
            $table->timestamp('scraped_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto_details');
    }
};
