<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLoginLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'latitude',
        'longitude',
        'login_time',
        'is_anomaly',
        'anomaly_reason',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'is_anomaly' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
