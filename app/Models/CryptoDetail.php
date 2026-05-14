<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoDetail extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'crypto_details';
    protected $fillable = ['symbol', 'name', 'price', 'change', 'change_percent', 'market_cap', 'volume', 'volume_in_currency_24_hour', 'total_volume_all_currencies_24_hour', 'circulating_supply', '_52_week_change_percent'];
}
