<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Target extends Model
{
    use HasFactory;

    protected $fillable = [
        'division',
        'total_target',
        'obtain_target',
        'percentage',
        'unit',
        'comment',
        'employee_id',
        'employee_name',
        'employee_email',
        'created_by',
        'start_date', 
        'end_date',   
    ];

    public function employee() {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
