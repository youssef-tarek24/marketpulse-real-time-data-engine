<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyTypeInBlackMarket extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'currencies_types_in_black_market';
    protected $fillable = ['name'];
}
