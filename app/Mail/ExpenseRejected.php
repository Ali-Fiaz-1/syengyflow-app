<?php

namespace App\Mail;

use App\Models\Employee;
use App\Models\PendingExpense;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExpenseRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $pendingExpense;
    public $employee;

    public function __construct(PendingExpense $pendingExpense, Employee $employee)
    {
        $this->pendingExpense = $pendingExpense;
        $this->employee = $employee;
    }

    public function build()
    {
        return $this->subject('Your Expense Request Has Been Rejected')
                    ->view('emails.expense-rejected')
                    ->with([
                        'pendingExpense' => $this->pendingExpense,
                        'employee'       => $this->employee,
                    ]);
    }
}
