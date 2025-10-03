<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Approval Request</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f6fa; margin:0; padding:0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f6fa; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background:#1a237e; color:#fff; text-align:center; padding:20px;">
                            <h2 style="margin:0;">Expense Approval Request</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="font-size:16px;">Hello <strong>{{ $pendingExpense->team_lead_name }}</strong>,</p>
                            <p>You have a new expense approval request from <strong>{{ $employee->name }}</strong>.</p>

                            <!-- Employee Info -->
                            <h3 style="color:#1a237e; border-bottom:2px solid #eee; padding-bottom:5px;">Employee Info</h3>
                            <table width="100%" style="margin-bottom:20px; border-collapse:collapse;">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $employee->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $employee->employee_email ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Employee ID:</strong></td>
                                    <td>{{ $employee->employee_id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Department:</strong></td>
                                    <td>{{ $employee->department }}</td>
                                </tr>
                            </table>

                            <!-- Expense Info -->
                            <h3 style="color:#1a237e; border-bottom:2px solid #eee; padding-bottom:5px;">Expense Details</h3>
                            <table width="100%" style="border-collapse:collapse; margin-bottom:20px;">
                                <tr><td><strong>Date:</strong></td><td>{{ $expenseData['date'] }}</td></tr>
                                <tr><td><strong>Approved By:</strong></td><td>{{ $expenseData['approved_by'] ?? 'N/A' }}</td></tr>
                                <tr><td><strong>Client:</strong></td><td>{{ $expenseData['client'] ?? 'N/A' }}</td></tr>
                                <tr><td><strong>Project:</strong></td><td>{{ $expenseData['project'] ?? 'N/A' }}</td></tr>
                               
                                <tr><td><strong>Amount:</strong></td><td>PKR {{ number_format($expenseData['amount'], 2) }}</td></tr>
                                <tr><td><strong>Bill Status:</strong></td><td>{{ $expenseData['bill_status'] }}</td></tr>
                                <tr><td><strong>Mode of Payment:</strong></td><td>{{ $expenseData['mode_of_payment'] }}</td></tr>
                                <tr><td><strong>Paid By:</strong></td><td>{{ $expenseData['paid_by'] }}</td></tr>
                                <tr><td><strong>Paid By Other:</strong></td><td>{{ $expenseData['paid_by_other'] ?? 'N/A' }}</td></tr>
                                <tr><td><strong>Comment:</strong></td><td>{{ $expenseData['comment'] ?? 'No comments' }}</td></tr>
                            </table>

                            <!-- Action Buttons -->
                            <div style="text-align:center; margin-top:30px;">
                                <a href="{{ $approveUrl }}" style="background:#4CAF50; color:#fff; padding:12px 25px; text-decoration:none; border-radius:5px; margin-right:10px;">Approve</a>
                                <a href="{{ $rejectUrl }}" style="background:#f44336; color:#fff; padding:12px 25px; text-decoration:none; border-radius:5px;">Reject</a>
                            </div>

                            <p style="margin-top:30px; color:#777; font-size:14px;">Thank you,<br>Ocentra Group Expense System</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f1f1f1; text-align:center; padding:15px; font-size:12px; color:#555;">
                            &copy; {{ date('Y') }} Ocentra Group - Expense Management System
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
