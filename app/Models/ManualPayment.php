<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'amount',
        'requested_amount',
        'utr',
        'payment_date',
        'screenshot',
        'screenshot_hash',
        'status',
        'expires_at',
        'admin_remark',
        'ip_address',
        'device_info',
        'is_high_value',
        'is_dual_approved',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
