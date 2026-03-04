<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeInquiry extends Model
{
    use HasFactory;

    protected $table = 'home_inquiries';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
        'admin_reply',
        'replied_at',
        'ip_address',
    ];

    protected $casts = [
        'replied_at' => 'datetime',
    ];

    public function isNew(): bool
    {
        return $this->status === 'new';
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }
}
