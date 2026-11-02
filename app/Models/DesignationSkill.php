<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignationSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'division',
        'employee_id',
        'employee_name',
        'employee_email',
        'designation',
        'knowledge_percentage',
        'baseline_knowledge_percentage',
        'comment',
        'created_by',
    ];

    public function employee() {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
