<?php

namespace App\Http\Controllers;

use App\Models\CurrencyPriceInBlackMarket;
use App\Models\CurrencyTypeInBlackMarket;
use Goutte\Client;
use GuzzleHttp\Exception\RequestException;

class CurrenciesDetailsInBlackMarketController extends Controller
{
    function scrap_currencies_names_and_images_in_black_market(Client $client)
    {
        try {
            $currency_data = [];
            $response = $client->request('GET', 'https://realegp.com/currencies');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            if (CurrencyTypeInBlackMarket::count() > 0) {
                return response()->json([
                    'message' => 'Table already has data'
                ], 200);
            }
            $response->filter('.currencies-table tbody tr')->each(function ($tr) use (&$currency_data) {
                $currency_row['name'] = $tr->filter('td a div')->text();
                $currency_data[] = $currency_row;
                CurrencyTypeInBlackMarket::create($currency_row);
            });
            return response()->json($currency_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function scrap_currencies_details_in_black_market(Client $client)
    {
        try {
            $currency_data = [];
            $response = $client->request('GET', 'https://realegp.com/currencies');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            $response->filter('.currencies-table tbody tr')->each(function ($tr) use (&$currency_data) {
                $currency_name = $tr->filter('td a div')->text();
                $currency_row = [];
                $tr->filter('td')->each(function ($td, $index) use (&$currency_row) {
                    if ($index == 2) {
                        $currency_row['buy_price'] = $td->filter('span')->text();
                        if (strpos($td->filter('i')->attr('class'), 'bi-caret-down-fill') !== false) {
                            $currency_row['buy_price_color'] = "red";
                        } else {
                            $currency_row['buy_price_color'] = "green";
                        }
                    }
                });
                $currency_row['currency_id'] = CurrencyTypeInBlackMarket::where('name', $currency_name)->first()->id;
                $currency_data[] = $currency_row;
                CurrencyPriceInBlackMarket::create($currency_row);
            });
            return response()->json($currency_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_currencies_details_in_black_market()
    {
        try {
            $currency_types = CurrencyTypeInBlackMarket::all();
            $currency_prices = CurrencyPriceInBlackMarket::all()->groupBy('currency_id');
            $currency_details = [];
            foreach ($currency_types as $currency_type) {
                $prices_collection = $currency_prices[$currency_type->id] ?? collect();
                $latest_price = $prices_collection->last();
                $prices = [];
                foreach ($currency_prices[$currency_type->id] as $currency_price) {
                    $prices[] = [
                        'buy_price' => $currency_price->buy_price,
                        'buy_price_color' => $currency_price->buy_price_color,
                        'scraped_at' => $currency_price->scraped_at
                    ];
                }
                $currency_details[] = [
                    'currency_id' => $currency_type->id,
                    'name' => $currency_type->name,
                    'current_buy_price' => $latest_price?->buy_price,
                    'current_buy_price_color' => $latest_price?->buy_price_color,
                    'scraped_at' => $latest_price?->scraped_at,
                    'prices' => $prices
                ];
            }
            return response()->json($currency_details);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
