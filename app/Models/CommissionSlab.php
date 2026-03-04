<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionSlab extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'min_range',
        'max_range',
        'retailer_comm',
        'distributor_comm',
        'comm_type',
        'status',
    ];
}
