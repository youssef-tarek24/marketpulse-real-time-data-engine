<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportGoldCsvFileRequest;
use App\Models\GoldGlobalAndLocalPrices;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class ImportGoldCsvFileController extends Controller
{
    function import_gold_csv_file_to_database(ImportGoldCsvFileRequest $request)
    {
        try {
            $csv = Reader::createFromPath(env('GOLD_CSV_FILE_PATH'), 'r');
            $csv->setHeaderOffset(0);
            $records = $csv->getRecords();
            if (GoldGlobalAndLocalPrices::count() > 0) {
                return response()->json([
                    'message' => 'Table already has data'
                ], 200);
            }
            DB::transaction(function () use ($records) {
                foreach ($records as $record) {
                    GoldGlobalAndLocalPrices::create([
                        'Date' => Carbon::createFromFormat('m/d/Y', $record['Date'])->format('Y-m-d'),
                        '24K - Local Price/Sell' => $record['24K - Local Price/Sell'],
                        '24K - Local Price/Buy' => $record['24K - Local Price/Buy'],
                        '22K - Local Price/Sell' => $record['22K - Local Price/Sell'],
                        '22K - Local Price/Buy' => $record['22K - Local Price/Buy'],
                        '21K - Local Price/Sell' => $record['21K - Local Price/Sell'],
                        '21K - Local Price/Buy' => $record['21K - Local Price/Buy'],
                        '18K - Local Price/Sell' => $record['18K - Local Price/Sell'],
                        '18K - Local Price/Buy' => $record['18K - Local Price/Buy'],
                        '14K - Local Price/Sell' => $record['14K - Local Price/Sell'],
                        '14K - Local Price/Buy' => $record['14K - Local Price/Buy'],
                        '12K - Local Price/Sell' => $record['12K - Local Price/Sell'],
                        '12K - Local Price/Buy' => $record['12K - Local Price/Buy'],
                        '24K - Global Price' => $record['24K - Global Price'],
                        '22K - Global Price' => $record['22K - Global Price'],
                        '21K - Global Price' => $record['21K - Global Price'],
                        '18K - Global Price' => $record['18K - Global Price'],
                        '14K - Global Price' => $record['14K - Global Price'],
                        '12K - Global Price' => $record['12K - Global Price'],
                        '9K - Global Price' => $record['9K - Global Price'],
                    ]);
                }
            });
            return response()->json(['success' => 'Csv File Imported Successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_gold_details_in_bank_from_gold_csv_file()
    {
        try {
            $required_columns = [
                '24K - Local Price/Buy',
                '22K - Local Price/Buy',
                '21K - Local Price/Buy',
                '18K - Local Price/Buy',
                '14K - Local Price/Buy',
                '12K - Local Price/Buy',
                '24K - Global Price',
                '22K - Global Price',
                '21K - Global Price',
                '18K - Global Price',
                '14K - Global Price',
                '12K - Global Price',
                '9K - Global Price'
            ];
            $local_gold_sell_prices_columns = [
                '24K - Local Price/Sell',
                '22K - Local Price/Sell',
                '21K - Local Price/Sell',
                '18K - Local Price/Sell',
                '14K - Local Price/Sell',
                '12K - Local Price/Sell'
            ];
            $gold_details = [];
            foreach ($required_columns as $index => $column_name) {
                $gold_details[$index]['name'] = $column_name;
                $gold_details[$index]['buy_prices'] = GoldGlobalAndLocalPrices::pluck($column_name)->toArray();
                $gold_details[$index]['current_buy_price'] = end($gold_details[$index]['buy_prices']);
            }
            foreach ($local_gold_sell_prices_columns as $index => $local_column) {
                $gold_details[$index]['sell_prices'] = GoldGlobalAndLocalPrices::pluck($local_column)->toArray();
                $gold_details[$index]['current_sell_price'] = end($gold_details[$index]['sell_prices']);
            }
            foreach ($gold_details as &$detail) {
                unset($detail['sell_prices']);
            }
            unset($detail); // Ensure $detail is no longer a reference
            return response()->json(array_values($gold_details));
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
