<?php

namespace App\Http\Controllers;

use App\Models\CryptoDetail;
use Goutte\Client;
use GuzzleHttp\Exception\RequestException;

class CryptoDetailsController extends Controller
{
    function scrap_crypto_details(Client $client)
    {
        try {
            $crypto_data = [];
            $response = $client->request('GET', 'https://finance.yahoo.com/markets/crypto/all/');
            if ($client->getResponse()->getStatusCode() !== 200) {
                throw new \Exception('Invalid response from server');
            }
            $response->filter('.yf-1tpeyy7 tbody tr')->each(function ($tr) use (&$crypto_data) {
                $crypto_row = [];
                $tr->filter('td')->each(function ($td, $index) use (&$crypto_row) {
                    if ($index == 0) {
                        $crypto_row['symbol'] = $td->filter('div span a div span')->text();
                    } else if ($index == 1) {
                        $crypto_row['name'] = $td->text();
                    } else if ($index == 3) {
                        $crypto_row['price'] = $td->filter('span')->text();
                    } else if ($index == 4) {
                        $crypto_row['change'] = $td->filter('span')->text();
                    } else if ($index == 5) {
                        $crypto_row['change_percent'] = $td->filter('span')->text();
                    } else if ($index == 6) {
                        $crypto_row['market_cap'] = $td->filter('span')->text();
                    } else if ($index == 7) {
                        $crypto_row['volume'] = $td->filter('span')->text();
                    } else if ($index == 8) {
                        $crypto_row['volume_in_currency_24_hour'] = $td->text();
                    } else if ($index == 9) {
                        $crypto_row['total_volume_all_currencies_24_hour'] = $td->text();
                    } else if ($index == 10) {
                        $crypto_row['circulating_supply'] = $td->text();
                    } else if ($index == 11) {
                        $crypto_row['_52_week_change_percent'] = $td->filter('span')->text();
                    }
                });
                $crypto_data[] = $crypto_row;
                CryptoDetail::updateOrCreate($crypto_row);
            });
            return response()->json($crypto_data);
        } catch (RequestException $e) {
            return response()->json(['error' => 'Request failed, Please Try Again Later'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }

    function return_crypto_details()
    {
        try {
            $crypto_data = CryptoDetail::all();
            $crypto_details = [];
            foreach ($crypto_data as $crypto) {
                $crypto_details[] = [
                    'symbol' => $crypto->symbol,
                    'name' => $crypto->name,
                    'price' => $crypto->price,
                    'change' => $crypto->change,
                    'change_percent' => $crypto->change_percent,
                    'market_cap' => $crypto->market_cap,
                    'volume' => $crypto->volume,
                    'volume_in_currency_24_hour' => $crypto->volume_in_currency_24_hour,
                    'total_volume_all_currencies_24_hour' => $crypto->total_volume_all_currencies_24_hour,
                    'circulating_supply' => $crypto->circulating_supply,
                    '_52_week_change_percent' => $crypto->_52_week_change_percent
                ];
            }
            return response()->json($crypto_details);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An error occurred, Please Try Again Later'], 500);
        }
    }
}
