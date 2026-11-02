
@extends('employeeheader')

@section('title', 'Salary Slips')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>synergyflow - Office Policy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        :root {
            --primary: #1a3a8f;
            --primary-light: #2c5aa0;
            --secondary: #f8f9fa;
            --accent: #ff6b35;
            --text: #333;
            --text-light: #666;
            --border: #e0e0e0;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        body {
            background-color: #f5f7fa;
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

       
        /* Policy Sections */
        .policy-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }

        .policy-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .policy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-icon {
            font-size: 1.8rem;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color:white;
        }

        .card-content {
            padding: 20px;
            flex-grow: 1;
        }

        .policy-list {
            list-style: none;
        }

        .policy-list li {
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .policy-list li:last-child {
            border-bottom: none;
        }

        .policy-list li::before {
            content: "•";
            color: var(--primary);
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Popup Styles */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.4s ease, visibility 0.4s;
        }

        .popup-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .popup-container {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            transform: translateY(30px);
            transition: transform 0.5s ease;
        }

        .popup-overlay.active .popup-container {
            transform: translateY(0);
        }

        .popup-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .popup-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
        }

        .popup-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .popup-subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .popup-body {
            padding: 30px;
            text-align: center;
        }

        .popup-message {
            font-size: 1.1rem;
            margin-bottom: 25px;
            color: var(--text-light);
            line-height: 1.7;
        }

        .popup-button {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(26, 58, 143, 0.3);
        }

        .popup-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 58, 143, 0.4);
        }

        .popup-countdown {
            margin-top: 20px;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .countdown-number {
            font-weight: 700;
            color: var(--primary);
        }

        /* Footer */
        footer {
            background: white;
            padding: 40px 0;
            margin-top: 60px;
            border-top: 1px solid var(--border);
        }

        .acknowledgment {
            background: linear-gradient(135deg, #e8f4ff 0%, #f0f8ff 100%);
            border-left: 4px solid var(--primary);
            padding: 25px;
            border-radius: 0 8px 8px 0;
            margin-top: 40px;
        }

        .acknowledgment h3 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .copyright {
            color: var(--text-light);
        }

        .signature {
            font-weight: 600;
            color: var(--primary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .policy-container {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Popup Notification -->
    <div class="popup-overlay" id="policyPopup">
        <div class="popup-container">
            <div class="popup-header">
                <div class="popup-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h2 class="popup-title">Policy Update Notification</h2>
                <p class="popup-subtitle">Please review the updated policies</p>
            </div>
            <div class="popup-body">
                <p class="popup-message">
                    All employees are required to read and acknowledge the updated 
                    <strong>Office Rules & Code of Conduct (2025 Edition)</strong>. 
                    These policies are effective immediately.
                </p>
                <button class="popup-button" id="closePopup">
                    I Understand
                </button>
                <div class="popup-countdown">
                    This message will auto-close in <span class="countdown-number" id="countdown">60</span> seconds
                </div>
            </div>
        </div>
    </div>

   

    <!-- Main Content -->
    <div class="container">
        <div class="policy-container">
            <!-- Office Timings -->
            <div class="policy-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h2 class="card-title">Office Timings</h2>
                </div>
                <div class="card-content">
                    <ul class="policy-list">
                        <li>Official working hours: 10:00 AM to 06:00 PM</li>
                        <li>Lunch Break: 01:00 PM to 02:00 PM (strictly observed)</li>
                        <li>Relaxation Time: 15 minutes in morning and evening</li>
                        <li>Arrival after 10:15 AM = Half-day</li>
                        <li>More than 15 minutes late = Warning + Half-day salary deduction</li>
                        <li>3 late arrivals in a month = Disciplinary action</li>
                        <li>Early leave without permission = Salary deduction</li>
                    </ul>
                </div>
            </div>

            <!-- Lunch & Meals Policy -->
            <div class="policy-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h2 class="card-title">Lunch & Meals</h2>
                </div>
                <div class="card-content">
                    <ul class="policy-list">
                        <li>Lunch Timing: 01:00 PM – 02:00 PM only</li>
                        <li>No meals allowed outside designated time</li>
                        <li>Tea service at 03:00 PM only</li>
                        <li>Lunch orders by 12:15 PM - no exceptions</li>
                        <li>No food at workstations</li>
                        <li>Maintain pantry cleanliness</li>
                    </ul>
                </div>
            </div>

            <!-- Dress Code -->
            <div class="policy-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h2 class="card-title">Dress Code</h2>
                </div>
                <div class="card-content">
                    <ul class="policy-list">
                        <li>Jeans/trousers with dress shirt or plain T-shirt</li>
                        <li>Joggers or formal shoes allowed</li>
                        <li>Open shoes only during Namaz breaks</li>
                        <li>Violations = Warning letter</li>
                        <li>Female staff: Professional, modest attire</li>
                        <li>Fridays: Smart casual (no sandals/shorts/sleeveless)</li>
                    </ul>
                </div>
            </div>

            <!-- Leave Policy -->
            <div class="policy-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h2 class="card-title">Leave Policy</h2>
                </div>
                <div class="card-content">
                    <ul class="policy-list">
                        <li>Maximum 2 leaves per month</li>
                        <li>More than 2 leaves = Warning + Salary deduction</li>
                        <li>Leave adjoining weekends/holidays = Continuous leave</li>
                        <li>Portal approval required in advance</li>
                        <li>Probation (3 months): No leave allowed</li>
                        <li>Emergency leave counts in monthly limit</li>
                        <li>Uninformed absence = Salary deduction + Warning</li>
                        <li>3 consecutive unapproved days = Voluntary resignation</li>
                    </ul>
                </div>
            </div>

            <!-- Discipline & Behavior -->
            <div class="policy-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h2 class="card-title">Discipline & Behavior</h2>
                </div>
                <div class="card-content">
                    <ul class="policy-list">
                        <li>Wear Employee ID card visibly at all times</li>
                        <li>Maintain professional behavior and positive attitude</li>
                        <li>Respect colleagues and management</li>
                        <li>Inform receptionist of meetings in advance</li>
                        <li>Avoid loud conversations and unnecessary mobile use</li>
                        <li>Minimal personal calls and social media use</li>
                        <li>Maintain desk cleanliness</li>
                        <li>No smoking on premises</li>
                    </ul>
                </div>
            </div>

            <!-- Performance & Evaluation -->
            <div class="policy-card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h2 class="card-title">Performance & Evaluation</h2>
                </div>
                <div class="card-content">
                    <ul class="policy-list">
                        <li>Complete daily tasks and monthly targets</li>
                        <li>Evaluation criteria:
                            <ul class="policy-list">
                                <li>Dressing & Discipline</li>
                                <li>Behavior & Attitude</li>
                                <li>Target Achievement</li>
                                <li>Knowledge & Skill</li>
                                <li>Teamwork</li>
                            </ul>
                        </li>
                        <li>Ranking on company portal</li>
                        <li>Top performer = Bonus/Reward</li>
                        <li>Last for 3 consecutive months = Immediate termination</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Acknowledgment Section -->
        <div class="acknowledgment" style="text-align: center;">
            <h3 style="color: var(--primary); margin-bottom: 10px; font-size: 1.3rem;">✅ Acknowledgment</h3>
            <p>All employees must sign the acknowledgment form confirming they have read, understood, and agreed to follow the above rules.</p>
            <p style="margin-bottom: 15px;">Non-compliance will result in disciplinary action as per company policy.</p>
            
            <div id="complianceIndicator" class="mt-4 p-4 rounded-lg text-sm border inline-block text-left" style="background:#fff; border: 1px solid #e0e0e0; min-width:300px; display:none; padding:15px; border-radius:8px; margin: 15px auto;">
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span style="font-weight:600; color:#555;">Dwell Time:</span>
                    <span id="dwellTimerText" class="text-blue-600" style="font-weight:700; color:#1d4ed8;">0s</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="font-weight:600; color:#555;">Scroll Depth:</span>
                    <span id="scrollDepthText" class="text-orange-600" style="font-weight:700; color:#c2410c;">0%</span>
                </div>
            </div>

            <!-- Acknowledgment Form -->
            <form id="acknowledgmentForm" action="{{ route('policy.acknowledge') }}" method="POST" style="margin-top: 15px;">
                @csrf
                <button type="submit" id="acknowledgeBtn" class="popup-button" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); font-size:1.1rem; border-radius:50px; padding:15px 40px; border:none; color:white; font-weight:600; cursor:pointer;">
                    Acknowledge & Confirm Policies
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const popup = document.getElementById('policyPopup');
            const closeButton = document.getElementById('closePopup');
            const countdownElement = document.getElementById('countdown');
            
            // Show popup after page loads
            setTimeout(() => {
                popup.classList.add('active');
                startCountdown();
            }, 1000);
            
            let countdown = 60;
            let countdownInterval;
            
            function startCountdown() {
                countdownInterval = setInterval(() => {
                    countdown--;
                    countdownElement.textContent = countdown;
                    
                    if (countdown <= 0) {
                        closePopup();
                    }
                }, 1000);
            }
            
            function closePopup() {
                clearInterval(countdownInterval);
                popup.classList.remove('active');
                setTimeout(() => {
                    popup.style.display = 'none';
                }, 500);
            }
            
            closeButton.addEventListener('click', closePopup);

            // --- Compliance & Variance Semantic Reading Tracking Engine ---
            const startTime = Date.now();
            let maxScrollPct = 0;
            const targetDwellSeconds = 15; // 15 seconds threshold
            const targetScrollPercentage = 85; // 85% scroll threshold

            // Show indicator
            const complianceIndicator = document.getElementById('complianceIndicator');
            if (complianceIndicator) {
                complianceIndicator.style.display = 'inline-block';
            }

            // Track scroll depth
            window.addEventListener('scroll', function() {
                const scrollTop = window.scrollY || document.documentElement.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const pct = scrollHeight > 0 ? Math.round((scrollTop / scrollHeight) * 100) : 0;
                if (pct > maxScrollPct) {
                    maxScrollPct = Math.min(100, pct);
                }
                const scrollText = document.getElementById('scrollDepthText');
                if (scrollText) {
                    scrollText.textContent = maxScrollPct + '%';
                    if (maxScrollPct >= targetScrollPercentage) {
                        scrollText.style.color = '#15803d'; // green
                    }
                }
            });

            // Track Dwell Timer
            const dwellInterval = setInterval(function() {
                const elapsed = Math.floor((Date.now() - startTime) / 1000);
                const timerText = document.getElementById('dwellTimerText');
                if (timerText) {
                    timerText.textContent = elapsed + 's';
                    if (elapsed >= targetDwellSeconds) {
                        timerText.style.color = '#15803d'; // green
                    }
                }
            }, 1000);

            // Acknowledgment Form Interception & Posting Compliance Log
            const ackForm = document.getElementById('acknowledgmentForm');
            if (ackForm) {
                ackForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const timeSpent = Math.floor((Date.now() - startTime) / 1000);
                    const scrollPct = maxScrollPct;
                    
                    // Assessment: Compliant if user spent >= 15 seconds AND scrolled >= 85%
                    const isCompliant = (timeSpent >= targetDwellSeconds) && (scrollPct >= targetScrollPercentage);
                    const status = isCompliant ? 'compliant' : 'variance';
                    
                    let varianceReason = null;
                    if (!isCompliant) {
                        const reasons = [];
                        if (timeSpent < targetDwellSeconds) {
                            reasons.push(`Instant acknowledgment/insufficient dwell time (${timeSpent}s spent, required ${targetDwellSeconds}s)`);
                        }
                        if (scrollPct < targetScrollPercentage) {
                            reasons.push(`Skipped reading content / insufficient scroll progress (${scrollPct}% scrolled, required ${targetScrollPercentage}%)`);
                        }
                        varianceReason = reasons.join(', ');
                    }

                    // Disable button
                    const btn = document.getElementById('acknowledgeBtn');
                    if (btn) btn.disabled = true;

                    // Send AJAX fetch request
                    fetch(ackForm.action, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            policy_name: 'Office Policy Rules & Conduct',
                            time_spent_seconds: timeSpent,
                            scrolled_percentage: scrollPct,
                            status: status,
                            variance_reason: varianceReason
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        clearInterval(dwellInterval);
                        if (data.status === 'success') {
                            if (status === 'variance') {
                                alert('⚠️ Policy Acknowledged. Note: A Compliance Variance has been logged because policy documents were not fully read/scrolled before acknowledgment.');
                            } else {
                                alert('✅ Compliance policy successfully acknowledged as compliant. Thank you.');
                            }
                            window.location.href = "{{ route('home') }}";
                        } else {
                            alert('Error logging compliance confirmation: ' + (data.message || 'Unknown error'));
                            if (btn) btn.disabled = false;
                        }
                    })
                    .catch(err => {
                        console.error('Compliance log failed:', err);
                        alert('System error recorded. Please contact workspace administrator.');
                        if (btn) btn.disabled = false;
                    });
                });
            }
        });
    </script>
</body>
</html>
@endsection