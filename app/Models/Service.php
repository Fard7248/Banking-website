<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'is_enabled',
        'default_commission',
        'retailer_charge',
        'distributor_charge',
        'icon',
        'description'
    ];
}
