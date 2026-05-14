<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SilverPrice extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'silver_prices';
    protected $fillable = ['silver_id', 'price_in_egp', 'rate_change_in_egp', 'rate_change_in_egp_color', 'price_in_usd', 'rate_change_in_usd', 'rate_change_in_usd_color'];
}
