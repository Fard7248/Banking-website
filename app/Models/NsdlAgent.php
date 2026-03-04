<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NsdlAgent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bc_agentid',
        'request_id',
        'status',
        'shop_name',
        'pancard',
        'details'
    ];

    protected $casts = [
        'details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
