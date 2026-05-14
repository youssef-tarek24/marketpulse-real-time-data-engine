<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportCurrenciesCsvFileRequest;
use App\Models\CurrencyCsvFilePrices;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class ImportCurrenciesCsvFileController extends Controller
{
    function import_currencies_csv_file_to_database(ImportCurrenciesCsvFileRequest $request)
    {
        try {
            $csv = Reader::createFromPath(env('CURRENCY_CSV_FILE_PATH'), 'r');
            $csv->setHeaderOffset(0);
            $records = $csv->getRecords();
            if (CurrencyCsvFilePrices::count() > 0) {
                return response()->json([
                    'message' => 'Table already has data'
                ], 200);
            }
            DB::transaction(function () use ($records) {
                foreach ($records as $record) {
                    CurrencyCsvFilePrices::create([
                        'currency_id' => $record['currency_id'],
                        'buy_price' => $record['buy_price'],
                        'buy_rate_change' => $record['buy_rate_change'],
                        'sell_price' => $record['sell_price'],
                        'sell_rate_change' => $record['sell_rate_change'],
                        'scraped_at' => Carbon::createFromFormat('d/m/Y', $record['scraped_at'])->format('Y-m-d')
                    ]);
                }
            });
            return response()->json(['success' => 'Csv File Imported Successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_currencies_details_in_bank_from_currencies_csv_file()
    {
        try {
            $currency_prices = CurrencyCsvFilePrices::all();
            $currency_details = [];
            foreach ($currency_prices as $currency_price) {
                $currency_details[] = [
                    'currency_id' => $currency_price->currency_id,
                    'buy_price' => $currency_price->buy_price,
                    'buy_rate_change' => $currency_price->buy_rate_change,
                    'sell_price' => $currency_price->sell_price,
                    'sell_rate_change' => $currency_price->sell_rate_change,
                    'scraped_at' => $currency_price->scraped_at
                ];
            }
            return response()->json($currency_details);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
