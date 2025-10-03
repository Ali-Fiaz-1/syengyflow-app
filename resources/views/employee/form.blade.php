<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <title>Document</title>
    <style>
         :root {
            --primary-dark: #0f172a;
            --primary-blue: #1e40af;
            --secondary-blue: #3b82f6;
            --accent-blue: #60a5fa;
            --text-light: #f8fafc;
            --text-gray: #94a3b8;
        }
          body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }
    </style>
</head>
<body>
      <header class="bg-white shadow-sm z-10">
            <div class="flex items-center justify-between px-6 py-4">
                <!-- Mobile menu button -->
                <button id="open-mobile-sidebar" class="md:hidden text-gray-500 hover:text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Page title -->
                <h1 class="text-2xl font-bold text-gray-800">Company Policies</h1>
                
                <!-- Right side: Notification and User dropdown -->
                <div class="flex items-center space-x-4">
                
                    
                    <!-- User dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" id="user-menu-button" class="flex items-center text-sm rounded-full focus:outline-none">
                            <span class="ml-2 text-gray-700 font-medium hidden md:block">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-1 text-gray-500 text-xs"></i>
                        </button>
                        
                        <!-- Dropdown menu -->
                        <div x-show="open" @click.away="open = false" id="user-menu" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                            <div class="py-1">
                                <a href="{{ route('employee.details.form') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i>Your Profile
                                </a>
                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-cog mr-2"></i>Settings
                                </a>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
<div class="employee-form-portal">
    

    <!-- Main Content -->
    <div class="form-container">
        <div class="form-card">
            <!-- Form Header -->
            <div class="form-header">
                <div class="company-logo">
                    <img src="https://via.placeholder.com/180x60?text=Ocentra+Group" alt="Ocentra Group Logo">
                </div>
                <h1>Employee Details Form</h1>
                <p class="form-subtitle">Complete your profile in 3 simple steps</p>
            </div>

            <!-- Progress Steps -->
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
                <div class="steps">
                    <div class="step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Personal Info</div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Emergency Contact</div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Bank Details</div>
                    </div>
                </div>
            </div>

            <!-- Form Body -->
            <div class="form-body">
                <form method="POST" action="{{ route('employee.details.store') }}" enctype="multipart/form-data" id="employee-form">
                    @csrf

                    <!-- Step 1: Personal Information -->
                    <div class="form-step active" id="step-1">
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-user-circle"></i>
                                <h2>Personal Information</h2>
                            </div>
                            
                            <div class="form-group">
                                <label for="employee_name">Employee Name <span class="required">*</span></label>
                                <input id="employee_name" type="text" class="form-control" name="employee_name" required>
                            </div>

                            <div class="form-group">
                                <label for="department">Department <span class="required">*</span></label>
                                <select id="department" class="form-control" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="Human Resources">Human Resources</option>
                                    <option value="Finance">Finance</option>
                                    <option value="IT">Information Technology</option>
                                    <option value="Operations">Operations</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Sales">Sales</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="employee_image">Employee Photo <span class="required">*</span></label>
                                <div class="file-upload">
                                    <input id="employee_image" type="file" class="form-control-file" name="employee_image" required>
                                    <label for="employee_image" class="file-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span class="file-text">Choose file (Max 2MB)</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="cnic_front">CNIC Front Side <span class="required">*</span></label>
                                    <div class="file-upload">
                                        <input id="cnic_front" type="file" class="form-control-file" name="cnic_front" required>
                                        <label for="cnic_front" class="file-label">
                                            <i class="fas fa-id-card"></i>
                                            <span class="file-text">Upload front side</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="cnic_back">CNIC Back Side <span class="required">*</span></label>
                                    <div class="file-upload">
                                        <input id="cnic_back" type="file" class="form-control-file" name="cnic_back" required>
                                        <label for="cnic_back" class="file-label">
                                            <i class="fas fa-id-card"></i>
                                            <span class="file-text">Upload back side</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="cell_number">Cell Number <span class="required">*</span></label>
                                <input id="cell_number" type="tel" class="form-control" name="cell_number" placeholder="03001234567" required>
                            </div>
                        </div>

                        <div class="step-actions">
                            <button type="button" class="btn-next" onclick="nextStep(2)">Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>

                    <!-- Step 2: Emergency Contact Information -->
                    <div class="form-step" id="step-2">
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-ambulance"></i>
                                <h2>Emergency Contact Information</h2>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="emergency_contact_name">Contact Name <span class="required">*</span></label>
                                    <input id="emergency_contact_name" type="text" class="form-control" name="emergency_contact_name" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="emergency_relation">Relation <span class="required">*</span></label>
                                    <input id="emergency_relation" type="text" class="form-control" name="emergency_relation" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="emergency_cnic_front">CNIC Front Side <span class="required">*</span></label>
                                    <div class="file-upload">
                                        <input id="emergency_cnic_front" type="file" class="form-control-file" name="emergency_cnic_front" required>
                                        <label for="emergency_cnic_front" class="file-label">
                                            <i class="fas fa-id-card"></i>
                                            <span class="file-text">Upload front side</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="emergency_cnic_back">CNIC Back Side <span class="required">*</span></label>
                                    <div class="file-upload">
                                        <input id="emergency_cnic_back" type="file" class="form-control-file" name="emergency_cnic_back" required>
                                        <label for="emergency_cnic_back" class="file-label">
                                            <i class="fas fa-id-card"></i>
                                            <span class="file-text">Upload back side</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="emergency_cell_number">Emergency Cell Number <span class="required">*</span></label>
                                <input id="emergency_cell_number" type="tel" class="form-control" name="emergency_cell_number" placeholder="03001234567" required>
                            </div>
                        </div>

                        <div class="step-actions">
                            <button type="button" class="btn-prev" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> Previous</button>
                            <button type="button" class="btn-next" onclick="nextStep(3)">Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>

                    <!-- Step 3: Bank Information -->
                    <div class="form-step" id="step-3">
                        <div class="form-section">
                            <div class="section-header">
                                <i class="fas fa-university"></i>
                                <h2>Bank Information for Salary</h2>
                            </div>

                            <div class="form-group">
                                <label for="bank_name">Bank Name <span class="required">*</span></label>
                                <select id="bank_name" class="form-control" name="bank_name" required>
                                    <option value="">Select Bank</option>
                                    <option value="HBL">Habib Bank Limited (HBL)</option>
                                    <option value="UBL">United Bank Limited (UBL)</option>
                                    <option value="MCB">Muslim Commercial Bank (MCB)</option>
                                    <option value="ABL">Allied Bank Limited (ABL)</option>
                                    <option value="Alfalah">Bank Alfalah</option>
                                    <option value="Meezan">Meezan Bank</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="account_title">Account Title <span class="required">*</span></label>
                                <input id="account_title" type="text" class="form-control" name="account_title" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="account_number">Account Number <span class="required">*</span></label>
                                    <input id="account_number" type="text" class="form-control" name="account_number" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="iban">IBAN <span class="required">*</span></label>
                                    <input id="iban" type="text" class="form-control" name="iban" placeholder="PK00XXXX0000000000000000" required>
                                </div>
                            </div>
                        </div>

                        <!-- Form Submission -->
                        <div class="form-submit">
                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="declaration" required>
                                    <label class="form-check-label" for="declaration">
                                        I declare that all information provided is accurate and complete
                                    </label>
                                </div>  
                            </div>

                            <div class="step-actions">
                                <button type="button" class="btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Previous</button>
                                <button type="submit" class="submit-btn">
                                    <i class="fas fa-paper-plane"></i> Submit Details
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Interactive Elements -->
<script>
 

    // File input change handler
    document.querySelectorAll('.form-control-file').forEach(input => {
        input.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'No file chosen';
            const fileLabel = this.nextElementSibling.querySelector('.file-text');
            fileLabel.textContent = fileName;
        });
    });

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
        // Validate current step before proceeding
        if (validateStep(currentStep)) {
            showStep(step);
        }
    }

    function prevStep(step) {
        showStep(step);
    }

    function validateStep(step) {
        const currentStepElement = document.getElementById(`step-${step}`);
        const inputs = currentStepElement.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value) {
                isValid = false;
                input.classList.add('error');
            } else {
                input.classList.remove('error');
            }
        });

        if (!isValid) {
            // Add shake animation to indicate error
            currentStepElement.classList.add('shake');
            setTimeout(() => {
                currentStepElement.classList.remove('shake');
            }, 500);
        }

        return isValid;
    }

    // Initialize first step
    document.addEventListener('DOMContentLoaded', function() {
        showStep(1);
    });
</script>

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



/* Base Styles */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    transition: background 0.3s ease;
    line-height: 1.6;
}

.employee-form-portal {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    padding: 2rem 0;
}

/* Animated Gradient Background */
.bg-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(-45deg, #4361ee, #3a0ca3, #7209b7, #f72585);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
    opacity: 0.1;
    z-index: -1;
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

.form-section {
    margin-bottom: 2.5rem;
    background: var(--section-bg);
    border-radius: 12px;
    padding: 1.5rem;
    transition: transform 0.3s ease;
}

.form-section:hover {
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

/* Form Elements */
.form-group {
    margin-bottom: 1.5rem;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    margin-right: -15px;
    margin-left: -15px;
}

.form-row .form-group {
    padding-right: 15px;
    padding-left: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--text);
}

.required {
    color: var(--error);
}

.form-control {
    width: 100%;
    padding: 0.8rem 1rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: var(--card-bg);
    color: var(--text);
}

.form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    outline: none;
}

.form-control.error {
    border-color: var(--error);
    box-shadow: 0 0 0 3px rgba(239, 35, 60, 0.2);
}

select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%238d99ae' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    background-size: 16px 12px;
    padding-right: 2.5rem;
}

/* File Upload Styling */
.file-upload {
    position: relative;
    overflow: hidden;
}

.form-control-file {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.file-label {
    display: flex;
    align-items: center;
    padding: 0.8rem 1rem;
    border: 1px dashed var(--border);
    border-radius: 8px;
    background: var(--card-bg);
    transition: all 0.3s ease;
}

.file-label:hover {
    border-color: var(--primary);
    background: rgba(67, 97, 238, 0.05);
}

.file-label i {
    margin-right: 0.8rem;
    color: var(--primary);
}

.file-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    flex-grow: 1;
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

/* Shake Animation for Errors */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

.shake {
    animation: shake 0.5s ease-in-out;
}

/* Responsive Design */
@media (max-width: 768px) {
    .form-header {
        padding: 1.5rem;
    }
    
    .form-body {
        padding: 1.5rem;
    }
    
    .form-row {
        flex-direction: column;
        margin-right: 0;
        margin-left: 0;
    }
    
    .form-row .form-group {
        padding-right: 0;
        padding-left: 0;
        width: 100%;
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
    .employee-form-portal {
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
</body>
</html>