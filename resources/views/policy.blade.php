<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Policy</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --text: #2b2d42;
            --text-light: #8d99ae;
            --bg: #f8f9fa;
            --card-bg: rgba(255, 255, 255, 0.95);
            --border: #e9ecef;
            --error: #ef233c;
            --section-bg: rgba(67, 97, 238, 0.05);
            --success: #4caf50;
        }

        

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: var(--bg);
            color: var(--text);
            transition: background 0.3s ease;
            line-height: 1.6;
        }

        .policy-portal {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 2rem 0;
        }

  

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }




        /* Form Container */
        .form-container {
            width: 90%;
            max-width: 1000px;
        }

        .form-card {
            background: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Form Header */
        .form-header {
            padding: 2rem;
            text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .company-logo img {
            max-width: 180px;
            margin-bottom: 1rem;
        }

        .form-header h1 {
            font-size: 2rem;
            margin: 0.5rem 0;
        }

        .form-subtitle {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        /* Progress Steps */
        .progress-container {
            padding: 1.5rem 2rem;
            background: var(--section-bg);
        }

        .progress-bar {
            height: 6px;
            background: var(--border);
            border-radius: 3px;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: 3px;
            width: 0%;
            transition: width 0.5s ease;
        }

        .steps {
            display: flex;
            justify-content: space-between;
            position: relative;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--border);
            color: var(--text-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            border: 3px solid var(--border);
        }

        .step.active .step-number {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
        }

        .step-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--text-light);
            transition: color 0.3s ease;
        }

        .step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }

        /* Form Body */
        .form-body {
            padding: 2rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .form-step {
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .form-step.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .policy-section {
            margin-bottom: 2rem;
            background: var(--section-bg);
            border-radius: 12px;
            padding: 1.5rem;
            transition: transform 0.3s ease;
        }

        .policy-section:hover {
            transform: translateY(-3px);
        }

        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid var(--border);
        }

        .section-header i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: var(--primary);
        }

        .section-header h2 {
            font-size: 1.4rem;
            margin: 0;
        }

        .policy-content {
            line-height: 1.8;
        }

        .policy-content h3 {
            color: var(--primary);
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .policy-content ul {
            padding-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .policy-content li {
            margin-bottom: 0.5rem;
        }

        /* Step Actions */
        .step-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
        }

        .btn-prev, .btn-next {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-prev {
            background: var(--text-light);
            color: white;
        }

        .btn-prev:hover {
            background: var(--text);
            transform: translateY(-2px);
        }

        .btn-next {
            background: var(--primary);
            color: white;
        }

        .btn-next:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        /* Form Submission */
        .form-submit {
            margin-top: 2rem;
        }

        .form-check {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .form-check-input {
            margin-right: 0.5rem;
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            background: var(--success);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn i {
            margin-right: 8px;
        }

        .submit-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form-header {
                padding: 1.5rem;
            }
            
            .form-body {
                padding: 1.5rem;
            }
            
            .step-label {
                font-size: 0.7rem;
            }
            
            .step-actions {
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn-prev, .btn-next {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .policy-portal {
                padding: 1rem 0;
            }
            
            .form-container {
                width: 95%;
            }
            
            .form-header h1 {
                font-size: 1.6rem;
            }
            
            .section-header h2 {
                font-size: 1.2rem;
            }
            
            .section-header i {
                font-size: 1.2rem;
            }
            
            .step-number {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="policy-portal">
      


        <!-- Main Content -->
        <div class="form-container">
            <div class="form-card">
                <!-- Form Header -->
                <div class="form-header">
                    <div class="company-logo">
                        <img src="https://via.placeholder.com/180x60?text=Ocentra+Group" alt="Ocentra Group Logo">
                    </div>
                    <h1>Company Policy Agreement</h1>
                    <p class="form-subtitle">Please read and accept our company policies</p>
                </div>

                <!-- Progress Steps -->
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" id="progress-fill"></div>
                    </div>
                    <div class="steps">
                        <div class="step active" data-step="1">
                            <div class="step-number">1</div>
                            <div class="step-label">Code of Conduct</div>
                        </div>
                        <div class="step" data-step="2">
                            <div class="step-number">2</div>
                            <div class="step-label">HR Policies</div>
                        </div>
                        <div class="step" data-step="3">
                            <div class="step-number">3</div>
                            <div class="step-label">IT & Security</div>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <div class="form-body">
                    <form method="POST" action="{{ route('policy.accept') }}" id="policy-form">
                        @csrf

                        <!-- Step 1: Code of Conduct -->
                        <div class="form-step active" id="step-1">
                            <div class="policy-section">
                                <div class="section-header">
                                    <i class="fas fa-handshake"></i>
                                    <h2>Code of Conduct & Ethics</h2>
                                </div>
                                
                                <div class="policy-content">
                                    <h3>Professional Behavior</h3>
                                    <p>All employees are expected to maintain the highest standards of professional conduct and ethical behavior in all business activities.</p>
                                    
                                    <h3>Workplace Respect</h3>
                                    <ul>
                                        <li>Treat all colleagues with respect and dignity</li>
                                        <li>Maintain a harassment-free work environment</li>
                                        <li>Promote diversity and inclusion</li>
                                        <li>Resolve conflicts professionally and constructively</li>
                                    </ul>

                                    <h3>Confidentiality</h3>
                                    <p>Protect company confidential information, including trade secrets, business strategies, and employee data. Do not disclose sensitive information without proper authorization.</p>

                                    <h3>Compliance with Laws</h3>
                                    <p>Adhere to all applicable laws, regulations, and company policies in every jurisdiction where we operate.</p>
                                </div>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn-next" onclick="nextStep(2)">Next <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Step 2: HR Policies -->
                        <div class="form-step" id="step-2">
                            <div class="policy-section">
                                <div class="section-header">
                                    <i class="fas fa-users"></i>
                                    <h2>Human Resources Policies</h2>
                                </div>

                                <div class="policy-content">
                                    <h3>Attendance & Punctuality</h3>
                                    <ul>
                                        <li>Standard working hours: 9:00 AM to 5:00 PM, Monday to Friday</li>
                                        <li>Flexible work arrangements available upon approval</li>
                                        <li>Prompt attendance at all meetings and appointments</li>
                                        <li>Notify supervisor in case of unexpected absence</li>
                                    </ul>

                                    <h3>Leave Policy</h3>
                                    <ul>
                                        <li><strong>Annual Leave:</strong> 20 working days per year</li>
                                        <li><strong>Sick Leave:</strong> 10 working days per year</li>
                                        <li><strong>Maternity Leave:</strong> 12 weeks with full pay</li>
                                        <li><strong>Paternity Leave:</strong> 2 weeks with full pay</li>
                                        <li><strong>Emergency Leave:</strong> 5 days per year</li>
                                    </ul>

                                    <h3>Performance Management</h3>
                                    <p>Regular performance reviews conducted quarterly with annual comprehensive evaluations. Feedback sessions focus on professional development and goal achievement.</p>

                                    <h3>Professional Development</h3>
                                    <p>Company supports continuous learning through training programs, workshops, and educational assistance for job-related courses.</p>
                                </div>
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn-prev" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Previous</button>
                                <button type="button" class="btn-next" onclick="nextStep(3)">Next <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Step 3: IT & Security Policies -->
                        <div class="form-step" id="step-3">
                            <div class="policy-section">
                                <div class="section-header">
                                    <i class="fas fa-shield-alt"></i>
                                    <h2>IT & Security Policies</h2>
                                </div>

                                <div class="policy-content">
                                    <h3>Password Security</h3>
                                    <ul>
                                        <li>Use strong passwords (minimum 12 characters with mix of letters, numbers, and symbols)</li>
                                        <li>Change passwords every 90 days</li>
                                        <li>Do not share passwords or write them down</li>
                                        <li>Use multi-factor authentication where available</li>
                                    </ul>

                                    <h3>Data Protection</h3>
                                    <ul>
                                        <li>Classify data according to sensitivity levels</li>
                                        <li>Encrypt sensitive data in storage and transmission</li>
                                        <li>Follow data retention and disposal policies</li>
                                        <li>Report any data breaches immediately</li>
                                    </ul>

                                    <h3>Acceptable Use of Technology</h3>
                                    <ul>
                                        <li>Company devices are for business purposes</li>
                                        <li>No unauthorized software installation</li>
                                        <li>Regular software updates and patches required</li>
                                        <li>Secure remote access protocols must be followed</li>
                                    </ul>

                                    <h3>Incident Reporting</h3>
                                    <p>Immediately report any security incidents, lost devices, or suspicious activities to the IT Security Department.</p>
                                </div>
                            </div>

                            <!-- Form Submission -->
                            <div class="form-submit">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="declaration" required>
                                        <label class="form-check-label" for="declaration">
                                            I have read, understood, and agree to comply with all company policies outlined above
                                        </label>
                                    </div>  
                                </div>

                                <div class="step-actions">
                                    <button type="button" class="btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Previous</button>
                                    <button type="submit" class="submit-btn">
                                        <i class="fas fa-check-circle"></i> I Accept
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        

        // Multi-step form functionality
        let currentStep = 1;
        const totalSteps = 3;

        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.form-step').forEach(el => {
                el.classList.remove('active');
            });
            
            // Show current step
            document.getElementById(`step-${step}`).classList.add('active');
            
            // Update progress bar
            const progressFill = document.getElementById('progress-fill');
            progressFill.style.width = `${((step - 1) / (totalSteps - 1)) * 100}%`;
            
            // Update step indicators
            document.querySelectorAll('.step').forEach((el, index) => {
                if (index + 1 <= step) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });
            
            currentStep = step;
        }

        function nextStep(step) {
            showStep(step);
        }

        function prevStep(step) {
            showStep(step);
        }

        // Initialize first step
        document.addEventListener('DOMContentLoaded', function() {
            showStep(1);
        });

        // Form submission validation
        document.getElementById('policy-form').addEventListener('submit', function(e) {
            const declaration = document.getElementById('declaration');
            if (!declaration.checked) {
                e.preventDefault();
                alert('Please accept the company policies by checking the declaration box.');
                declaration.focus();
            }
        });
    </script>
</body>
</html>