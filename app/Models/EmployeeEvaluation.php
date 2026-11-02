<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeEvaluation extends Model {
    use HasFactory;

    protected $fillable = [
        'employee_id', 'evaluator_id', 'designation',
        'quality_of_work', 'synchronization', 'punctuality',
        'job_knowledge', 'learning_interest', 'problem_solving',
        'team_contribution', 'feedback_response',
         'innovation', 'work_motivation',
        'comments',   'evaluation_date', 'department','total_score', 'percentage'
    ];

    public function employee() {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function evaluator() {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
