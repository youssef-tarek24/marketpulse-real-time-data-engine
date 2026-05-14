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
        Schema::create('currencies_prices_in_black_market', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('currency_id')->unsigned();
            $table->foreign('currency_id')->references('id')->on('currencies_types_in_black_market');
            $table->string('buy_price', 25);
            $table->string('buy_price_color', 15);
            $table->timestamp('scraped_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies_prices_in_black_market');
    }
};
