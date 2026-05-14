<?php

namespace App\Http\Controllers;

use App\Models\GoldPrice;
use App\Models\GoldType;
use Goutte\Client;
use GuzzleHttp\Exception\RequestException;

class GoldDetailsController extends Controller
{
    function scrap_gold_name(Client $client)
    {
        try {
            $gold_data = [];
            $response = $client->request('GET', 'https://goldpricenow.live/');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            if (GoldType::count() > 0) {
                return response()->json([
                    'message' => 'Table already has data'
                ], 200);
            }
            $response->filter('table')->first()->filter('tbody tr')->each(function ($tr) use (&$gold_data) {
                $gold_row['name'] = $tr->filter('td')->text();
                $gold_data[] = $gold_row;
                GoldType::create($gold_row);
            });
            return response()->json($gold_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function scrap_gold_details(Client $client)
    {
        try {
            $gold_data = [];
            $response = $client->request('GET', 'https://goldpricenow.live/');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            $response->filter('table')->first()->filter('tbody tr')->each(function ($tr) use (&$gold_data) {
                $gold_name = $tr->filter('td')->text();
                $gold_row = [];
                $tr->filter('td')->each(function ($td, $index) use (&$gold_row) {
                    if ($index == 1) {
                        $gold_row['buy_price'] = preg_replace("/[^0-9.]/", "", $td->text());
                    } else if ($index == 2) {
                        $gold_row['sell_price'] = preg_replace("/[^0-9.]/", "", $td->text());
                    }
                });
                $gold_row['gold_id'] = GoldType::where('name', $gold_name)->first()->id;
                $gold_data[] = $gold_row;
                GoldPrice::create($gold_row);
            });
            return response()->json($gold_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_gold_details()
    {
        try {
            $gold_types = GoldType::all();
            $gold_prices = GoldPrice::all()->groupBy('gold_id');
            $gold_details = [];
            foreach ($gold_types as $gold_type) {
                $prices_collection = $gold_prices[$gold_type->id] ?? collect();
                $latest_price = $prices_collection->last();
                $prices = [];
                foreach ($gold_prices[$gold_type->id] as $gold_price) {
                    $prices[] = [
                        'buy_price' => $gold_price->buy_price,
                        'sell_price' => $gold_price->sell_price,
                        'scraped_at' => $gold_price->scraped_at
                    ];
                }
                $gold_details[] = [
                    'gold_id' => $gold_type->id,
                    'name' => $gold_type->name,
                    'current_buy_price' => $latest_price?->buy_price,
                    'current_sell_price' => $latest_price?->sell_price,
                    'scraped_at' => $latest_price?->scraped_at,
                    'prices' => $prices
                ];
            }
            return response()->json($gold_details);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
