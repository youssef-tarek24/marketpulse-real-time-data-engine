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
        Schema::create('gold_global_and_local_prices', function (Blueprint $table) {
            $table->date('Date');
            $table->integer('24K - Local Price/Sell');
            $table->integer('24K - Local Price/Buy');
            $table->integer('22K - Local Price/Sell');
            $table->integer('22K - Local Price/Buy');
            $table->integer('21K - Local Price/Sell');
            $table->integer('21K - Local Price/Buy');
            $table->integer('18K - Local Price/Sell');
            $table->integer('18K - Local Price/Buy');
            $table->integer('14K - Local Price/Sell');
            $table->integer('14K - Local Price/Buy');
            $table->integer('12K - Local Price/Sell');
            $table->integer('12K - Local Price/Buy');
            $table->float('24K - Global Price');
            $table->float('22K - Global Price');
            $table->float('21K - Global Price');
            $table->float('18K - Global Price');
            $table->float('14K - Global Price');
            $table->float('12K - Global Price');
            $table->float('9K - Global Price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gold_global_and_local_prices');
    }
};
