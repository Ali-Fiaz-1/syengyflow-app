<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Leave Application {{ ucfirst($status) }}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #f8f9fa; padding: 20px; text-align: center; border-radius: 5px; }
        .status-approved { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .status-rejected { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .details { background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 20px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $status == 'approved' ? 'status-approved' : 'status-rejected' }}">
            <h2>
                @if($status == 'approved')
                    ✅ Your Leave Application Has Been Approved
                @else
                    ❌ Your Leave Application Has Been Rejected
                @endif
            </h2>
        </div>
        
        <div class="details">
            <p>Dear <strong>{{ $leave->employee_name }}</strong>,</p>
            
            <p>Your leave application has been <strong>{{ $status }}</strong>.</p>
            
            <h3>Application Details:</h3>
            <ul>
                <li><strong>Leave Type:</strong> {{ ucfirst($leave->leave_type) }}</li>
                <li><strong>Dates:</strong> {{ $leave->start_date->format('M d, Y') }} to {{ $leave->end_date->format('M d, Y') }}</li>
                <li><strong>Total Days:</strong> {{ $leave->total_days }}</li>
                <li><strong>Reason:</strong> {{ $leave->reason }}</li>
                <li><strong>Application Date:</strong> {{ $leave->created_at->format('M d, Y h:i A') }}</li>
            </ul>
            
            @if($status == 'rejected' && $leave->admin_remarks)
            <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h4>📝 Admin Remarks:</h4>
                <p>{{ $leave->admin_remarks }}</p>
            </div>
            @endif

            @if($status == 'approved')
            <div style="background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <h4>📊 Leave Balance Update:</h4>
                <p>Your leave has been deducted from your annual balance.</p>
            </div>
            @endif
        </div>
        
        <div class="footer">
            <p>Thank you for using our Leave Management System.</p>
            <p>If you have any questions, please contact your HR department.</p>
        </div>
    </div>
</body>
</html>