<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalarySlip extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'month',
        'employee_name',
        'employee_id',
        'designation',
        'department',
        'basic_salary',
        'house_rent_allowance',
        'transport_allowance',
        'conveyance_allowance',
        'mobile_allowance',
        'sales_allowance',
        'other_allowance',
        'late_attendance_fine',
        'extra_leave_fine',
        'advance_payment_deduction',
        'medical_reimbursement',
        'food_reimbursement',
        'telephone_reimbursement',
        'other_reimbursement',
        'total_allowances',
        'total_deductions',
        'total_reimbursements',
        'gross_salary',
        'net_salary',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}