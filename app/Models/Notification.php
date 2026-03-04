<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'image',
        'type',
        'category',
        'delivery_channels',
        'source',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'delivery_channels' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
