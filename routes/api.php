<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\CryptoDetailsController;
use App\Http\Controllers\CurrenciesDetailsInBankController;
use App\Http\Controllers\CurrenciesDetailsInBlackMarketController;
use App\Http\Controllers\GoldDetailsController;
use App\Http\Controllers\ImportCurrenciesCsvFileController;
use App\Http\Controllers\ImportGoldCsvFileController;
use App\Http\Controllers\SilverDetailsController;
use App\Http\Controllers\StocksDetailsController;
use Illuminate\Support\Facades\Route;

Route::controller(CurrenciesDetailsInBankController::class)->group(function () {
    Route::get('/scrap_currencies_names_and_images_in_bank', 'scrap_currencies_names_and_images_in_bank');
    Route::get('/scrap_currencies_details_in_bank', 'scrap_currencies_details_in_bank');
    Route::get('/return_currencies_details_in_bank', 'return_currencies_details_in_bank');
});

Route::controller(CurrenciesDetailsInBlackMarketController::class)->group(function () {
    Route::get('/scrap_currencies_names_and_images_in_black_market', 'scrap_currencies_names_and_images_in_black_market');
    Route::get('/scrap_currencies_details_in_black_market', 'scrap_currencies_details_in_black_market');
    Route::get('/return_currencies_details_in_black_market', 'return_currencies_details_in_black_market');
});

Route::controller(GoldDetailsController::class)->group(function () {
    Route::get('/scrap_gold_name', 'scrap_gold_name');
    Route::get('/scrap_gold_details', 'scrap_gold_details');
    Route::get('/return_gold_details', 'return_gold_details');
});

Route::controller(SilverDetailsController::class)->group(function () {
    Route::get('/scrap_silver_name', 'scrap_silver_name');
    Route::get('/scrap_silver_details', 'scrap_silver_details');
    Route::get('/return_silver_details', 'return_silver_details');
});

Route::controller(CryptoDetailsController::class)->group(function () {
    Route::get('/scrap_crypto_details', 'scrap_crypto_details');
    Route::get('/return_crypto_details', 'return_crypto_details');
});

Route::controller(StocksDetailsController::class)->group(function () {
    Route::get('/scrap_stocks_details', 'scrap_stocks_details');
    Route::get('/return_stocks_details', 'return_stocks_details');
});

Route::controller(ImportCurrenciesCsvFileController::class)->group(function () {
    Route::post('/import_currencies_csv_file_to_database', 'import_currencies_csv_file_to_database');
    Route::get('/return_currencies_details_in_bank_from_currencies_csv_file', 'return_currencies_details_in_bank_from_currencies_csv_file');
});

Route::controller(ImportGoldCsvFileController::class)->group(function () {
    Route::post('/import_gold_csv_file_to_database', 'import_gold_csv_file_to_database');
    Route::get('/return_gold_details_in_bank_from_gold_csv_file', 'return_gold_details_in_bank_from_gold_csv_file');
});

Route::controller(AuthenticationController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->middleware('auth:sanctum');
    Route::post('/get_user_details', 'get_user_details')->middleware('auth:sanctum');
});
