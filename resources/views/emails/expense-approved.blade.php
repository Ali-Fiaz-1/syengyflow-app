<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Approved</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f5f6fa; margin:0; padding:0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f6fa; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background:#1b5e20; color:#fff; text-align:center; padding:20px;">
                            <h2 style="margin:0;">Expense Approved</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="font-size:16px;">Hello <strong>{{ $expense->employee->name }}</strong>,</p>
                            <p>Your expense request has been <strong style="color:green;">Approved</strong>.</p>

                            <!-- Employee Info -->
                            <h3 style="color:#1a237e; border-bottom:2px solid #eee; padding-bottom:5px;">Employee Info</h3>
                            <table width="100%" style="margin-bottom:20px; border-collapse:collapse;">
                                <tr><td><strong>Name:</strong></td><td>{{ $expense->employee->name }}</td></tr>
                                <tr><td><strong>Email:</strong></td><td>{{ $expense->employee->employee_email ?? 'N/A' }}</td></tr>
                                <tr><td><strong>Employee ID:</strong></td><td>{{ $expense->employee->employee_id }}</td></tr>
                                <tr><td><strong>Department:</strong></td><td>{{ $expense->employee->department }}</td></tr>
                                <tr><td><strong>Remaining Balance:</strong></td><td>PKR {{ number_format($expense->employee->remaining_balance, 2) }}</td></tr>
                            </table>

                            <!-- Expense Info -->
                            <h3 style="color:#1a237e; border-bottom:2px solid #eee; padding-bottom:5px;">Expense Details</h3>
                            <table width="100%" style="border-collapse:collapse; margin-bottom:20px;">
                                <tr><td><strong>Tracking #:</strong></td><td>{{ $expense->tracking_number }}</td></tr>
                                <tr><td><strong>Date:</strong></td><td>{{ $expense->date }}</td></tr>
                                <tr><td><strong>Category:</strong></td><td>{{ $expense->category }}</td></tr>
                                <tr><td><strong>Expense Type:</strong></td><td>{{ $expense->expense_type }}</td></tr>
                                <tr><td><strong>Amount:</strong></td><td>PKR {{ number_format($expense->amount, 2) }}</td></tr>
                                <tr><td><strong>Mode of Payment:</strong></td><td>{{ $expense->mode_of_payment }}</td></tr>
                                <tr><td><strong>Status:</strong></td><td style="color:green;"><strong>Approved</strong></td></tr>
                            </table>

                            <p style="margin-top:30px; color:#777; font-size:14px;">
                                Thank you,<br>Ocentra Group Expense System
                            </p>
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
