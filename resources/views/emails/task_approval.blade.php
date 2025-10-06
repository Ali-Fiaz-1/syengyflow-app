<h2>Task Completion Request</h2>
<p>User <strong>{{ $user->name }}</strong> has marked a task as completed:</p>

<p><strong>Task Title:</strong> {{ $task->title }}</p>
<p><strong>Comment:</strong> {{ $progress->comment ?? 'No comments' }}</p>

<p>Please review and approve/reject:</p>

<a href="{{ route('task.approval', ['progressId' => $progress->id, 'action' => 'approve']) }}" 
   style="padding:10px 20px;background:#28a745;color:#fff;text-decoration:none;">Approve</a>

<a href="{{ route('task.approval', ['progressId' => $progress->id, 'action' => 'reject']) }}" 
   style="padding:10px 20px;background:#dc3545;color:#fff;text-decoration:none;">Reject</a>
