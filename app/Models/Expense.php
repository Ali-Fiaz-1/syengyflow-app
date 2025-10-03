<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'division_code',
        'tracking_number',
        'date',
        'approved_by',
        'project_name',
        'client_name',
        'po_id',
        'po_number',
        'expense_category',
        'expense_subcategory',
        'expense_nested_subcategory',
        'amount',
        'bill_status',
        'mode_of_payment',
        'paid_by',
        'paid_by_other',
        'comment'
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

    // Tracking number generator
    public static function generateTrackingNumber($divisionCode)
    {
        $lastExpense = static::where('division_code', $divisionCode)
                            ->orderBy('id', 'desc')
                            ->first();
        
        $number = $lastExpense ? intval(substr($lastExpense->tracking_number, 3)) + 1 : 1;
        
        return $divisionCode . str_pad($number, 3, '0', STR_PAD_LEFT);
    }
}
