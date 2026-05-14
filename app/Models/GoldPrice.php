<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoldPrice extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'gold_prices';
    protected $fillable = ['gold_id', 'buy_price', 'sell_price'];
}
