<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyPriceInBlackMarket extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'currencies_prices_in_black_market';
    protected $fillable = ['currency_id', 'buy_price', 'buy_price_color'];
}
