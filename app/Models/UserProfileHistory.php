<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfileHistory extends Model
{
    use HasFactory;

    protected $table = 'user_profile_history';

    protected $fillable = [
        'user_id',
        'admin_id',
        'snapshot',
        'version_reason'
    ];

    protected $casts = [
        'snapshot' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
