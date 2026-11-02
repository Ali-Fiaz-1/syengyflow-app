<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;


class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;

 protected $fillable = [
    'name',
    'email',
    'password',
    'phone',
    'employee_id',
    'division',
    'department',
    'designation',
    'basic_salary',
    'mobile_allowance',
    'is_locked',
    'lock_reason',
];
    public function employeeDetail()
    {
        return $this->hasOne(EmployeeDetail::class);
    }
  public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }
    // ✅ Add this missing relationship
    public function salarySlips()
    {
        return $this->hasMany(SalarySlip::class);
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function employeeEvaluations()
    {
        return $this->hasMany(EmployeeEvaluation::class, 'employee_id');
    }
protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed', // Laravel 10+ auto-hashes password
    'face_embedding' => 'array',
];

public function attendances()
{
    return $this->hasMany(Attendance::class);
}

public function attendanceSummaries()
{
    return $this->hasMany(AttendanceSummary::class);
}

public function leaves()
{
    return $this->hasMany(Leave::class);
}

public function leaveBalance()
{
    return $this->hasOne(LeaveBalance::class);
}


    public function snakeScores()
    {
        return $this->hasMany(SnakeScore::class);
    }
}
