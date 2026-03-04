<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KycDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pan_number',
        'aadhaar_number',
        'shop_name',
        'address',
        'pan_card_doc',
        'aadhaar_front_doc',
        'aadhaar_back_doc',
        'status',
        'rejection_reason',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
