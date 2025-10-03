<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceStatusNotification extends Mailable
{
    use Queueable, SerializesModels;

   public $invoice;
public $status;

public function __construct($invoice, $status)
{
    $this->invoice = $invoice; // can be PendingInvoice or Invoice
    $this->status = $status;
}

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject("Invoice {$this->status}")
                    ->markdown('invoices.emails.status-notification')
                    ->with([
                        'invoice' => $this->invoice,
                        'status'  => $this->status,
                    ]);
    }
}
