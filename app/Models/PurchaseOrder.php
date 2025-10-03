<?php
// app/Models/PurchaseOrder.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'po_number',
        'department',
        'project_name',
        'client_name',
        'description',
        'amount',
        'po_date',
         'user_email',
        'expected_delivery_date',
        'status',
        'notes'
    ];

    protected $casts = [
        'po_date' => 'date',
        'expected_delivery_date' => 'date',
        'amount' => 'decimal:2'
    ];

    // Generate PO Number automatically
    public static function generatePONumber()
    {
        $prefix = date('Y-m-d-');
        $lastPO = self::where('po_number', 'like', $prefix . '%')->orderBy('po_number', 'desc')->first();
        
        if ($lastPO) {
            $lastNumber = intval(substr($lastPO->po_number, -3));
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        
        return $prefix . $newNumber;
    }

    // Scope for active POs
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['approved', 'pending']);
    }

    // Relationship with expenses (if needed)
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'project_name', 'project_name');
    }
}