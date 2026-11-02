<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Locked — Security Alert</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a0000 0%, #2d0a0a 30%, #1a1a2e 70%, #0f0f1a 100%);
            color: #fff;
        }
        .container {
            max-width: 520px;
            width: 90%;
            text-align: center;
        }
        .shield-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 40px rgba(220, 38, 38, 0.4), 0 0 80px rgba(220, 38, 38, 0.15);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 40px rgba(220, 38, 38, 0.4); }
            50% { box-shadow: 0 0 60px rgba(220, 38, 38, 0.6); }
        }
        .shield-icon svg {
            width: 44px;
            height: 44px;
            fill: #fff;
        }
        h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #fca5a5;
        }
        .subtitle {
            font-size: 14px;
            color: #9ca3af;
            margin-bottom: 28px;
        }
        .alert-card {
            background: rgba(220, 38, 38, 0.08);
            border: 1px solid rgba(220, 38, 38, 0.25);
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 24px;
            text-align: left;
        }
        .alert-card .label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #ef4444;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .alert-card .reason {
            font-size: 14px;
            color: #fecaca;
            line-height: 1.6;
        }
        .info-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 28px;
            text-align: left;
        }
        .info-card h3 {
            font-size: 13px;
            font-weight: 600;
            color: #d1d5db;
            margin-bottom: 12px;
        }
        .info-card ul {
            list-style: none;
            padding: 0;
        }
        .info-card li {
            font-size: 13px;
            color: #9ca3af;
            padding: 4px 0;
            padding-left: 18px;
            position: relative;
        }
        .info-card li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: #6b7280;
        }
        .btn-login {
            display: inline-block;
            padding: 12px 32px;
            background: linear-gradient(135deg, #374151, #1f2937);
            color: #d1d5db;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #4b5563, #374151);
            color: #fff;
        }
        .footer {
            margin-top: 32px;
            font-size: 11px;
            color: #4b5563;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="shield-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-1 6h2v2h-2V7zm0 4h2v6h-2v-6z"/>
            </svg>
        </div>

        <h1>Account Locked</h1>
        <p class="subtitle">Your account has been suspended due to a security anomaly.</p>

        <div class="alert-card">
            <div class="label">⚠ Security Reason</div>
            <div class="reason">
                {{ session('lock_reason', 'Suspicious login activity detected. Your account has been flagged by the geofenced authentication system.') }}
            </div>
        </div>

        <div class="info-card">
            <h3>What should you do?</h3>
            <ul>
                <li>Contact HR immediately at <strong>hr@synergyflow.com</strong></li>
                <li>Do not attempt to log in from other devices</li>
                <li>Prepare to verify your identity in person</li>
                <li>An incident report has been filed automatically</li>
            </ul>
        </div>

        <a href="{{ route('login') }}" class="btn-login">← Back to Login</a>

        <div class="footer">
            SynergyFlow Security System &bull; Geofenced IP &amp; Device Verification
        </div>
    </div>
</body>
</html>
