<?php

namespace App\Http\Controllers;

use App\Models\SilverPrice;
use App\Models\SilverType;
use Goutte\Client;
use GuzzleHttp\Exception\RequestException;

class SilverDetailsController extends Controller
{
    function scrap_silver_name(Client $client)
    {
        try {
            $silver_data = [];
            $response = $client->request('GET', 'https://banklive.net/silver-price-today-in-egypt');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            if (SilverType::count() > 0) {
                return response()->json([
                    'message' => 'Table already has data'
                ], 200);
            }
            $response->filter('.banklive-table tbody tr')->each(function ($tr) use (&$silver_data) {
                $silver_row['name'] = $tr->filter('td')->text();
                $silver_data[] = $silver_row;
                SilverType::create($silver_row);
            });
            return response()->json($silver_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
    function scrap_silver_details(Client $client)
    {
        try {
            $silver_data = [];
            $response = $client->request('GET', 'https://banklive.net/silver-price-today-in-egypt');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            $response->filter('.banklive-table tbody tr')->each(function ($tr) use (&$silver_data) {
                $silver_name = $tr->filter('td')->text();
                $silver_row = [];
                $tr->filter('td')->each(function ($td, $index) use (&$silver_row) {
                    if ($index == 1) {
                        $silver_row['price_in_egp'] = $td->filter('.fw-bold')->text();
                        $silver_row['rate_change_in_egp'] = $td->filter('.small')->text();
                        if (strpos($td->filter('.small')->attr('class'), 'small down') !== false) {
                            $silver_row['rate_change_in_egp_color'] = "red";
                        } else {
                            $silver_row['rate_change_in_egp_color'] = "green";
                        }
                    } else if ($index == 2) {
                        $silver_row['price_in_usd'] = $td->filter('.fw-bold')->text();
                        $silver_row['rate_change_in_usd'] = $td->filter('.small')->text();
                        if (strpos($td->filter('.small')->attr('class'), 'small down') !== false) {
                            $silver_row['rate_change_in_usd_color'] = "red";
                        } else {
                            $silver_row['rate_change_in_usd_color'] = "green";
                        }
                    }
                });
                $silver_row['silver_id'] = SilverType::where('name', $silver_name)->first()->id;
                $silver_data[] = $silver_row;
                SilverPrice::create($silver_row);
            });
            return response()->json($silver_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_silver_details()
    {
        try {
            $silver_types = SilverType::all();
            $silver_prices = SilverPrice::all()->groupBy('silver_id');
            $silver_details = [];
            foreach ($silver_types as $silver_type) {
                $prices_collection = $silver_prices[$silver_type->id] ?? collect();
                $latest_price = $prices_collection->last();
                $prices = [];
                foreach ($silver_prices[$silver_type->id] as $silver_price) {
                    $prices[] = [
                        'price_in_egp' => $silver_price->price_in_egp,
                        'rate_change_in_egp' => $silver_price->rate_change_in_egp,
                        'rate_change_in_egp_color' => $silver_price->rate_change_in_egp_color,
                        'price_in_usd' => $silver_price->price_in_usd,
                        'rate_change_in_usd' => $silver_price->rate_change_in_usd,
                        'rate_change_in_usd_color' => $silver_price->rate_change_in_usd_color,
                        'scraped_at' => $silver_price->scraped_at
                    ];
                }
                $silver_details[] = [
                    'silver_id' => $silver_type->id,
                    'name' => $silver_type->name,
                    'current_price_in_egp' => $latest_price?->price_in_egp,
                    'current_rate_change_in_egp' => $latest_price?->rate_change_in_egp,
                    'current_rate_change_in_egp_color' => $latest_price?->rate_change_in_egp_color,
                    'current_price_in_usd' => $latest_price?->price_in_usd,
                    'current_rate_change_in_usd' => $latest_price?->rate_change_in_usd,
                    'current_rate_change_in_usd_color' => $latest_price?->rate_change_in_usd_color,
                    'scraped_at' => $latest_price?->scraped_at,
                    'prices' => $prices
                ];
            }
            return response()->json($silver_details);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
