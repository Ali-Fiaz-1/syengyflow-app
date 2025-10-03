<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundAllocation extends Model
{
    protected $fillable = ['employee_id','amount','before_balance','after_balance','note'];
    public function employee(): BelongsTo { return $this->belongsTo(Employee::class); }
}
