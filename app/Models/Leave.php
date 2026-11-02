<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_name',
        'employee_email',
        'department',
        'leave_type',
        'reason',
        'start_date',
        'end_date',
        'total_days',
        'attachment',
        'status',
        'admin_remarks',
        'anomaly_score',
        'is_anomaly'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}