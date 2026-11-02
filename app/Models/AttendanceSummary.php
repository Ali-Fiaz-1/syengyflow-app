<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSummary extends Model
{
    use HasFactory;

    protected $table = 'attendance_summaries';

    protected $fillable = [
        'user_id',
        'created_by',
        'employee_id',
        'employee_name',
        'division',
        'department',
        'basic_salary',
        'total_salary',
        'attendance_date',
        'month',
        'year',
        'total_working_days',
        'on_time_days',
        'late_less_15',
        'late_more_15',
        'absent_days',
        'checkin_logs',
        'deduction_remarks',
        'leave_count',
        'salary_deduction',
        'final_salary',
        'attendance_percentage',
    ];

    // Relations
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
