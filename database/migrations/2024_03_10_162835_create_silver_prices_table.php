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
        Schema::create('silver_prices', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('silver_id')->unsigned();
            $table->foreign('silver_id')->references('id')->on('silver_types');
            $table->string('price_in_egp', 25);
            $table->string('rate_change_in_egp', 20);
            $table->string('rate_change_in_egp_color', 20);
            $table->string('price_in_usd', 25);
            $table->string('rate_change_in_usd', 20);
            $table->string('rate_change_in_usd_color', 20);
            $table->timestamp('scraped_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('silver_prices');
    }
};
