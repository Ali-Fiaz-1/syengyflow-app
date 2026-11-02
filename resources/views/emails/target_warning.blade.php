<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333333; background-color: #f9f9f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e1e8ed; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header { background: linear-gradient(135deg, #e53e3e, #c53030); color: #ffffff; padding: 24px; text-align: center; }
        .header h2 { margin: 0; font-size: 22px; font-weight: 600; letter-spacing: 0.5px; }
        .content { padding: 30px; }
        .info-box { background-color: #fffaf0; border-left: 4px solid #dd6b20; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .metric-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .metric-table th, .metric-table td { padding: 12px; text-align: left; border-bottom: 1px solid #edf2f7; }
        .metric-table th { background-color: #f7fafc; color: #4a5568; font-weight: 600; }
        .footer { background: #f7fafc; text-align: center; padding: 15px; font-size: 12px; color: #718096; border-top: 1px solid #edf2f7; }
        .alert-text { color: #e53e3e; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>KPI Progress Anomaly Warning</h2>
        </div>
        <div class="content">
            <p>Dear Team Lead,</p>
            <p>Our machine learning regression models have analyzed the dynamic completion velocity of <strong>{{ $target->employee_name }}</strong> ({Subject Email: {{ $target->employee_email }}}) and flagged a high risk of target failure.</p>
            
            <div class="info-box">
                <strong>Status Update:</strong> The employee is exactly <strong>{{ $daysRemaining }} days</strong> before target expiration ({{ \Carbon\Carbon::parse($target->end_date)->format('M d, Y') }}), but is running below the velocity required to succeed.
            </div>

            <table class="metric-table">
                <tr>
                    <th>Metric</th>
                    <th>Current Value</th>
                </tr>
                <tr>
                    <td>Target Division</td>
                    <td>{{ $target->division }}</td>
                </tr>
                <tr>
                    <td>Target Scale</td>
                    <td>{{ number_format($target->obtain_target, 2) }} / {{ number_format($target->total_target, 2) }} {{ $target->unit }}</td>
                </tr>
                <tr>
                    <td>Current Progress Percentage</td>
                    <td>{{ number_format($target->percentage, 2) }}%</td>
                </tr>
                <tr class="alert-text">
                    <td>Predicted Exp. Percentage</td>
                    <td>{{ number_format($predictedPercentage, 2) }}%</td>
                </tr>
            </table>

            <p class="alert-text">Prediction: Based on recent daily, weekly, and monthly velocity, they are projected to fail their target, falling short by approximately {{ number_format(100 - $predictedPercentage, 2) }}% at the current rate of velocity.</p>
            
            <p>We recommend scheduling a performance sync or adjusting their task allocation immediately to avoid expiration failures.</p>
        </div>
        <div class="footer">
            SynergyFlow AI Portal &bull; Automated Proactive Performance Monitoring
        </div>
    </div>
</body>
</html>
