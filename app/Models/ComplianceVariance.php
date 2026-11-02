<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplianceVariance extends Model
{
    protected $table = 'compliance_variances';

    protected $fillable = [
        'user_id',
        'policy_name',
        'time_spent_seconds',
        'scrolled_percentage',
        'status',
        'variance_reason'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
