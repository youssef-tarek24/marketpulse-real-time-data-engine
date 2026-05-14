<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockDetail extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'stock_details';
    protected $fillable = ['symbol', 'name', 'price', 'change', 'change_percent', 'volume', 'average_volume_per_3_months', 'market_cap', 'PE_Ratio_TTM', '_52_week_change_percent'];
}
