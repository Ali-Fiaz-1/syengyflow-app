<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchaseOrderStatusNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $po;
    public $status;

    /**
     * Accept both PurchaseOrder and PendingPurchaseOrder
     */
    public function __construct($po, $status)
    {
        $this->po = $po;
        $this->status = $status;
    }

    public function build()
    {
        return $this->subject('Your Purchase Order Status Update')
            ->markdown('purchase-orders.emails.status-notification', [
                'po' => $this->po,
                'status' => $this->status,
            ]);
    }
}
