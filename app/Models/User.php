<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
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

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
