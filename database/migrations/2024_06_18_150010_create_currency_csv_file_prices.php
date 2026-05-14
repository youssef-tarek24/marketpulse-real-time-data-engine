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
        Schema::create('currency_csv_file_prices', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('currency_id');
            $table->float('buy_price', 30);
            $table->float('buy_rate_change', 15);
            $table->float('sell_price', 30);
            $table->float('sell_rate_change', 15);
            $table->date('scraped_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currency_csv_file_prices');
    }
};
