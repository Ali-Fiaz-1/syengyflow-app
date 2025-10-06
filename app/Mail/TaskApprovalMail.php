<?php

namespace App\Mail;

use App\Models\SalesmanTask;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskApprovalMail extends Mailable {
    use Queueable, SerializesModels;

    public $task;
    public $user;
    public $progress;

    public function __construct(SalesmanTask $task, User $user, $progress) {
        $this->task = $task;
        $this->user = $user;
        $this->progress = $progress;
    }

    public function build() {
        return $this->subject('Task Completion Approval Needed')
            ->view('emails.task_approval');
    }
}
