<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NsdlAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'request_id',
        'account_type',
        'first_name',
        'last_name',
        'phone',
        'pancard',
        'account_number',
        'ifsc_code',
        'status',
        'rejection_reason',
        'meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
