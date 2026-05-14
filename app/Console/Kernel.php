<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            app()->call('App\Http\Controllers\CurrenciesDetailsInBankController@scrap_currencies_details_in_bank');
        })->everyFourHours();

        $schedule->call(function () {
            app()->call('App\Http\Controllers\CurrenciesDetailsInBlackMarketController@scrap_currencies_details_in_black_market');
        })->everySecond();

        $schedule->call(function () {
            app()->call('App\Http\Controllers\GoldDetailsController@scrap_gold_details');
        })->everyMinute();

        $schedule->call(function () {
            app()->call('App\Http\Controllers\SilverDetailsController@scrap_silver_details');
        })->everySixHours();

        $schedule->call(function () {
            app()->call('App\Http\Controllers\CryptoDetailsController@scrap_crypto_details');
        })->everySecond();

        $schedule->call(function () {
            app()->call('App\Http\Controllers\StockDetailsController@scrap_stock_details');
        })->everySecond();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
