<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SilverType extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'silver_types';
    protected $fillable = ['name'];
}
