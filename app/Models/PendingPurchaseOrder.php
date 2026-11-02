<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendingPurchaseOrder extends Model
{
    use HasFactory;

    protected $table = 'pending_purchase_orders';

    protected $fillable = [
        'department',
        'project_name',
        'client_name',
        'user_email',
        'description',
        'amount',
        'is_anomalous',
        'po_date',
        'expected_delivery_date',
        'notes',
    ];
}
