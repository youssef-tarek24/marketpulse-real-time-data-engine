<?php

namespace App\Http\Controllers;

use App\Models\CurrencyPriceInBank;
use App\Models\CurrencyTypeInBank;
use Goutte\Client;
use GuzzleHttp\Exception\RequestException;

class CurrenciesDetailsInBankController extends Controller
{
    function scrap_currencies_names_and_images_in_bank(Client $client)
    {
        try {
            $currency_data = [];
            $response = $client->request('GET', 'https://banklive.net/currency-exchange-rates-in-central-bank-of-egypt');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            if (CurrencyTypeInBank::count() > 0) {
                return response()->json([
                    'message' => 'Table already has data'
                ], 200);
            }
            $response->filter('.banklive-tablse tbody tr')->each(function ($tr) use (&$currency_data) {
                $currency_row['name'] = $tr->filter('td a .currencyName')->text();
                $currency_row['image'] = 'https://banklive.net' . $tr->filter('td a div img')->attr('data-src');
                $currency_data[] = $currency_row;
                CurrencyTypeInBank::create($currency_row);
            });
            return response()->json($currency_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception  $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function scrap_currencies_details_in_bank(Client $client)
    {
        try {
            $currency_data = [];
            $response = $client->request('GET', 'https://banklive.net/currency-exchange-rates-in-central-bank-of-egypt');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            $response->filter('.banklive-tablse tbody tr')->each(function ($tr) use (&$currency_data) {
                $currency_name = $tr->filter('td a .currencyName')->text();
                $currency_row = [];
                $tr->filter('td')->each(function ($td, $index) use (&$currency_row) {
                    if ($index == 1) {
                        $currency_row['buy_price'] = $td->filter('.bankRate')->text();
                        $currency_row['buy_rate_change'] = $td->filter('.rate-change')->text();
                        if (strpos($td->attr('class'), 'price up') !== false) {
                            $currency_row['buy_rate_change_color'] = "green";
                        } else {
                            $currency_row['buy_rate_change_color'] = "red";
                        }
                    } else if ($index == 2) {
                        $currency_row['sell_price'] = $td->filter('.bankRate')->text();
                        $currency_row['sell_rate_change'] = $td->filter('.rate-change')->text();
                        if (strpos($td->attr('class'), 'price up') !== false) {
                            $currency_row['sell_rate_change_color'] = "green";
                        } else {
                            $currency_row['sell_rate_change_color'] = "red";
                        }
                    }
                });
                $currency_row['currency_id'] = CurrencyTypeInBank::where('name', $currency_name)->first()->id;
                $currency_data[] = $currency_row;
                CurrencyPriceInBank::create($currency_row);
            });
            return response()->json($currency_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_currencies_details_in_bank()
    {
        try {
            $currency_types = CurrencyTypeInBank::all();
            $currency_prices = CurrencyPriceInBank::all()->groupBy('currency_id');
            $currency_details = [];
            foreach ($currency_types as $currency_type) {
                $prices_collection = $currency_prices[$currency_type->id] ?? collect();
                $latest_price = $prices_collection->last();
                $prices = [];
                foreach ($currency_prices[$currency_type->id] as $currency_price) {
                    $prices[] = [
                        'buy_price' => $currency_price->buy_price,
                        'buy_rate_change' => $currency_price->buy_rate_change,
                        'buy_rate_change_color' => $currency_price->buy_rate_change_color,
                        'sell_price' => $currency_price->sell_price,
                        'sell_rate_change' => $currency_price->sell_rate_change,
                        'sell_rate_change_color' => $currency_price->sell_rate_change_color,
                        'scraped_at' => $currency_price->scraped_at
                    ];
                }
                $currency_details[] = [
                    'currency_id' => $currency_type->id,
                    'name' => $currency_type->name,
                    'image' => $currency_type->image,
                    'current_buy_price' => $latest_price?->buy_price,
                    'current_buy_price_change' => $latest_price?->buy_rate_change,
                    'current_sell_price' => $latest_price?->sell_price,
                    'current_sell_price_change' => $latest_price?->sell_rate_change,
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
