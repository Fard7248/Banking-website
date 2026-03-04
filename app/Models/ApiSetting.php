<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'provider', 'credentials', 'webhook_url', 'is_active', 'extra_config'
    ];

    protected $casts = [
        'credentials' => 'array',
        'is_active' => 'boolean',
        'extra_config' => 'array',
    ];
}
