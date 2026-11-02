<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesmanTask extends Model {
    use HasFactory;

    protected $fillable = [
        'title', 'description',     'department',
'team_lead_id', 'tasks', 'assigned_to', 'start_date', 'end_date', 'status'
    ];

    protected $casts = [
        'tasks' => 'array',
        'assigned_to' => 'array',
    ];

    public function progresses() {
        return $this->hasMany(TaskProgress::class, 'task_id');
    }
    
}

