<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Leave Application</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px; }
        .details { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px; margin: 20px 0; }
        .actions { text-align: center; margin: 20px 0; }
        .btn { display: inline-block; padding: 10px 20px; margin: 0 10px; text-decoration: none; border-radius: 5px; color: white; font-weight: bold; }
        .btn-approve { background: #28a745; color:white; padding: 10px 20px; margin: 10px; }
        .btn-reject { background: #dc3545; color:white; padding: 10px 20px; margin: 10px; }
        .btn-view { background: #007bff; color:white;  padding: 10px 20px; margin: 10px;}
        .footer { text-align: center; margin-top: 20px; color: #666; }
        .attachment { background: #f8f9fa; padding: 10px; border-radius: 5px; margin: 10px 0; }
        a{color:white; text-decoration:none;}
    </style>
        <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Leave Application Submitted</h2>
        </div>
        
        <div class="details">
            <h3>Employee Details:</h3>
            <p><strong>Employee Name:</strong> {{ $leave->employee_name }}</p>
            <p><strong>Employee Email:</strong> {{ $leave->employee_email }}</p>
            <p><strong>Department:</strong> {{ $leave->department }}</p>
            <p><strong>Leave Type:</strong> {{ ucfirst($leave->leave_type) }}</p>
            <p><strong>Reason:</strong> {{ $leave->reason }}</p>
            <p><strong>Start Date:</strong> {{ $leave->start_date->format('M d, Y') }}</p>
            <p><strong>End Date:</strong> {{ $leave->end_date->format('M d, Y') }}</p>
            <p><strong>Total Days:</strong> {{ $leave->total_days }}</p>
            
            @if($leave->attachment)
            <div class="attachment">
                <h4> Attached Document:</h4>
                <p>A supporting document has been attached with this email.</p>
                <p><strong>File:</strong> {{ basename($leave->attachment) }}</p>
            </div>
            @endif
        </div>

        <div class="actions">
            <h3>Quick Actions:</h3>
             <a href="{{ route('leave.direct.approve', $leave->id) }}" 
       class="bg-green-500 hover:bg-green-600 btn-approve text-white px-3 py-1 rounded text-xs font-medium">
        Approve Leave
    </a>
<a href="{{ route('leave.direct.reject', $leave->id) }}" 
   class="bg-red-500 hover:bg-red-600 btn-reject text-white px-3 py-1 rounded text-xs font-medium">
   Reject Leave
</a>
            <a href="{{ url('/leave/applications') }}" class="btn btn-view">View All Applications</a>
        </div>

        <div class="footer">
            <p>This is an automated notification from Leave Management System.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>