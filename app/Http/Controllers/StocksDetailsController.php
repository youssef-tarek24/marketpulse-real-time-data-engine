<?php

namespace App\Http\Controllers;

use App\Models\StockDetail;
use Goutte\Client;
use GuzzleHttp\Exception\RequestException;

class StocksDetailsController extends Controller
{
    function scrap_stocks_details(Client $client)
    {
        try {
            $stock_data = [];
            $response = $client->request('GET', 'https://finance.yahoo.com/markets/stocks/trending/');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            $response->filter('.yf-1tpeyy7 tbody tr')->each(function ($tr) use (&$stock_data) {
                $stock_row = [];
                $tr->filter('td')->each(function ($td, $index) use (&$stock_row) {
                    if ($index == 0) {
                        $stock_row['symbol'] = $td->filter('div span a div span')->text();
                    } else if ($index == 1) {
                        $stock_row['name'] = $td->text();
                    } else if ($index == 3) {
                        $stock_row['price'] = $td->filter('span')->text();
                    } else if ($index == 4) {
                        $stock_row['change'] = $td->filter('span')->text();
                    } else if ($index == 5) {
                        $stock_row['change_percent'] = $td->filter('span')->text();
                    } else if ($index == 6) {
                        $stock_row['volume'] = $td->filter('span')->text();
                    } else if ($index == 7) {
                        $stock_row['average_volume_per_3_months'] = $td->text();
                    } else if ($index == 8) {
                        $stock_row['market_cap'] = $td->filter('span')->text();
                    } else if ($index == 9) {
                        $stock_row['PE_Ratio_TTM'] = $td->text();
                    } else if ($index == 10) {
                        $stock_row['_52_week_change_percent'] = $td->filter('span')->text();
                    }
                });
                $stock_data[] = $stock_row;
                StockDetail::updateOrCreate($stock_row);
            });
            return response()->json($stock_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_stocks_details()
    {
        try {
            $stock_data = StockDetail::all();
            $stock_details = [];
            foreach ($stock_data as $stock) {
                $stock_details[] = [
                    'symbol' => $stock->symbol,
                    'name' => $stock->name,
                    'price' => $stock->price,
                    'change' => $stock->change,
                    'change_percent' => $stock->change_percent,
                    'volume' => $stock->volume,
                    'average_volume_per_3_months' => $stock->average_volume_per_3_months,
                    'market_cap' => $stock->market_cap,
                    'PE_Ratio_TTM' => $stock->PE_Ratio_TTM,
                    '_52_week_change_percent' => $stock->_52_week_change_percent
                ];
            }
            return response()->json($stock_details);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
