<?php

namespace App\Mail;

use App\Models\PendingExpense;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExpenseApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $pendingExpense;
    public $approveUrl;
    public $rejectUrl;

    public function __construct(PendingExpense $pendingExpense, $approveUrl, $rejectUrl)
    {
        $this->pendingExpense = $pendingExpense;
        $this->approveUrl = $approveUrl;
        $this->rejectUrl = $rejectUrl;
    }

    public function build()
    {
        $expenseData = json_decode($this->pendingExpense->data, true);
        
        return $this->subject('Expense Approval Request - ' . $expenseData['amount'])
                    ->view('emails.expense_approval_request')
                    ->with([
                        'expenseData' => $expenseData,
                        'employee' => $this->pendingExpense->employee,
                        'approveUrl' => $this->approveUrl,
                        'rejectUrl' => $this->rejectUrl,
                    ]);
    }
}