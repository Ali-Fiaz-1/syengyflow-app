<?php

namespace App\Mail;

use App\Models\Leave;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeaveStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $leave;
    public $status;

    public function __construct(Leave $leave, $status)
    {
        $this->leave = $leave;
        $this->status = $status;
    }

    public function build()
    {
        $subject = $this->status === 'approved' 
            ? 'Your Leave Application Has Been Approved' 
            : 'Your Leave Application Has Been Rejected';

        return $this->subject($subject)
                    ->view('emails.leave_status')
                    ->with([
                        'leave' => $this->leave,
                        'status' => $this->status
                    ]);
    }
}