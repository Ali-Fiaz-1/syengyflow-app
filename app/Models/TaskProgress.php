<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskProgress extends Model {
    use HasFactory;

    protected $fillable = [
        'task_id', 'user_id',    'task_number' ,'task_completion', 'comment', 'date'
    ];

    protected $casts = [
        'task_completion' => 'array',
    ];

    public function task() {
        return $this->belongsTo(SalesmanTask::class, 'task_id');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
