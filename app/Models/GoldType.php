<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoldType extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'gold_types';
    protected $fillable = ['name'];
}
