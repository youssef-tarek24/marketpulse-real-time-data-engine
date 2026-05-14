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
        Schema::create('stock_details', function (Blueprint $table) {
            $table->tinyInteger('id')->unsigned()->autoIncrement();
            $table->string('symbol', 40);
            $table->string('name', 100);
            $table->string('price', 40);
            $table->string('change', 40);
            $table->string('change_percent', 30);
            $table->string('volume', 30);
            $table->string('average_volume_per_3_months', 40);
            $table->string('market_cap', 40);
            $table->string('PE_Ratio_TTM', 40);
            $table->string('_52_week_change_percent', 30);
            $table->timestamp('scraped_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_details');
    }
};
