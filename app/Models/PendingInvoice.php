<?php 


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendingInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id','employee_name','employee_email','division_code',
        'date','project_name','client_name','po_id','po_number',
        'amount','mode_of_payment','comment', 'po_amount',
      
    ];
}

?>