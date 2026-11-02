<?php

namespace App\Mail;

use App\Models\Target;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TargetProactiveWarningMail extends Mailable
{
    use Queueable, SerializesModels;

    public $target;
    public $predictedPercentage;
    public $daysRemaining;

    public function __construct(Target $target, float $predictedPercentage, int $daysRemaining)
    {
        $this->target = $target;
        $this->predictedPercentage = $predictedPercentage;
        $this->daysRemaining = $daysRemaining;
    }

    public function build()
    {
        return $this->subject('[Proactive Warning] Target Progress Anomaly Detected')
                    ->view('emails.target_warning');
    }
}
