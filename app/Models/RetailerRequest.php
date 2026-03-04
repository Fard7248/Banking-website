<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RetailerRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'distributor_id',
        'name',
        'email',
        'phone',
        'pan_number',
        'aadhaar_number',
        'shop_name',
        'address',
        'state',
        'city',
        'pincode',
        'status',
        'amount_deducted',
        'admin_remark',
        'processed_at'
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount_deducted' => 'decimal:2',
    ];

    public function distributor()
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }
}
