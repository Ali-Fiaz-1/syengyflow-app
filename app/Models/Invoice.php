<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice  extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
           'employee_name',   
    'employee_email',  
        'division_code',
        'date',
        'project_name',
        'client_name',
        'po_id',
        'po_number',
        'amount',
   'po_amount',
        'total_received', 
        'remaining_amount',
        'mode_of_payment',
        'comment',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2'
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }


}
