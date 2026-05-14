<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoldGlobalAndLocalPrices extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'gold_global_and_local_prices';
    protected $fillable = [
        'Date',
        '24K - Local Price/Sell',
        '24K - Local Price/Buy',
        '22K - Local Price/Sell',
        '22K - Local Price/Buy',
        '21K - Local Price/Sell',
        '21K - Local Price/Buy',
        '18K - Local Price/Sell',
        '18K - Local Price/Buy',
        '14K - Local Price/Sell',
        '14K - Local Price/Buy',
        '12K - Local Price/Sell',
        '12K - Local Price/Buy',
        '24K - Global Price',
        '22K - Global Price',
        '21K - Global Price',
        '18K - Global Price',
        '14K - Global Price',
        '12K - Global Price',
        '9K - Global Price'
    ];
}
