<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyPriceInBank extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'currencies_prices_in_bank';
    protected $fillable = ['currency_id', 'buy_price', 'buy_rate_change', 'buy_rate_change_color', 'sell_price', 'sell_rate_change', 'sell_rate_change_color', 'updated_at'];
}
