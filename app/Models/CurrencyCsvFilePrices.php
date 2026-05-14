<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyCsvFilePrices extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'currency_csv_file_prices';
    protected $fillable = ['currency_id', 'buy_price', 'buy_rate_change', 'sell_price', 'sell_rate_change', 'scraped_at'];
}
