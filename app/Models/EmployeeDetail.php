<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_name',
        'department',
        'employee_image_path',
        'cnic_front_path',
        'cnic_back_path',
        'cell_number',
        'emergency_contact_name',
        'emergency_relation',
        'emergency_cnic_front_path',
        'emergency_cnic_back_path',
        'emergency_cell_number',
        'bank_name',
        'date_of_birth',          
    'current_location',       
    'permanent_location',
        'account_title',
        'account_number',
        'iban',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
