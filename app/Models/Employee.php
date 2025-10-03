<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


   class Employee extends Model
{
    protected $fillable = [
        'name', 'employee_id',   'employee_email',  'department', 'initial_balance', 
        'remaining_balance', 'user_id', 'public_token', 'team_lead_id'
    ];

   // App\Models\Employee.php
public function teamLead()
{
    return $this->belongsTo(User::class, 'team_lead_id');
}


    protected static function boot()
    {
        parent::boot();
        static::creating(function ($employee) {
            $employee->public_token = Str::uuid()->toString();
        });
    }

    public function expenses(): HasMany 
    { 
        return $this->hasMany(Expense::class); 
    }
    
    public function fundAllocations(): HasMany 
    { 
        return $this->hasMany(FundAllocation::class); 
    }
    

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function employeeUser()
{
    return $this->belongsTo(User::class, 'employee_id');
}
}