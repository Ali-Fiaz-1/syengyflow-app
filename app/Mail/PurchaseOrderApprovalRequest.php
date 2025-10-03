<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchaseOrderApprovalRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $po;

    /**
     * Accepts either PurchaseOrder or PendingPurchaseOrder
     */
    public function __construct($po)
    {
        $this->po = $po;
    }

    public function build()
    {
        return $this->subject('Purchase Order Approval Request')
            ->markdown('purchase-orders.emails.approval-request', [
                'po' => $this->po, // pass to view
            ]);
    }
}
