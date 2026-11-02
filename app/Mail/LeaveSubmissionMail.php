<?php

namespace App\Mail;

use App\Models\Leave;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeaveSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $leave;
    public $approveUrl;
    public $rejectUrl;

    public function __construct(Leave $leave)
    {
        $this->leave = $leave;
      $this->approveUrl = url("/leave/{$leave->id}/direct-approve");
$this->rejectUrl = url("/leave/{$leave->id}/direct-reject");

    }

    public function build()
    {
        $mail = $this->subject('New Leave Application - Action Required')
                    ->view('emails.leave_submission')
                    ->with([
                        'leave' => $this->leave,
                        'approveUrl' => $this->approveUrl,
                        'rejectUrl' => $this->rejectUrl
                    ]);

        // Attach the document if exists
        if ($this->leave->attachment) {
            $attachmentPath = storage_path('app/public/' . $this->leave->attachment);
            if (file_exists($attachmentPath)) {
                $mail->attach($attachmentPath, [
                    'as' => 'leave_document.' . pathinfo($attachmentPath, PATHINFO_EXTENSION),
                    'mime' => mime_content_type($attachmentPath),
                ]);
            }
        }

        return $mail;
    }
}