<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Setup - Ocentra Group</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <style>
        :root {
            --primary: #1e40af;
            --primary-dark: #1e3a8a;
            --secondary: #64748b;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --text-light: #64748b;
        }

        body {
            background: var(--bg);
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        /* Header Styles */
        .dashboard-header {
            background: var(--card-bg);
            border-left: 4px solid var(--primary);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-radius: 0 8px 8px 0;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dashboard-subtitle {
            color: var(--text-light);
            font-size: 1.1rem;
            margin: 8px 0 0 0;
        }

        /* Main Form Card */
        .form-card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .form-header {
            background: #f8fafc;
            padding: 24px 30px;
            border-bottom: 1px solid var(--border);
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Form Styles */
        .form-content {
            padding: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text);
            font-size: 0.95rem;
        }

        .form-label .required {
            color: var(--danger);
            margin-left: 2px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: var(--card-bg);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px 12px;
            padding-right: 40px;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        /* Info Box */
        .info-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 16px 20px;
            margin-top: 20px;
        }

        .info-box-content {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .info-icon {
            color: #0369a1;
            font-size: 1.2rem;
            margin-top: 2px;
        }

        .info-text {
            color: #075985;
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }

        /* Department Badges */
        .department-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .department-badge {
            padding: 4px 8px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 0.8rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Back Button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #f1f5f9;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #e2e8f0;
            transform: translateX(-3px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px 15px;
            }
            
            .dashboard-header {
                padding: 20px;
            }
            
            .dashboard-title {
                font-size: 1.6rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .form-content {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .btn {
                justify-content: center;
            }
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-card {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Back Button -->
        <a href="{{ url()->previous() }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Back to Employees
        </a>

        <!-- Header -->
        <div class="dashboard-header">
            <h1 class="dashboard-title">
                <i class="fas fa-user-plus"></i>
                Employee Setup
            </h1>
            <p class="dashboard-subtitle">Add new employee to the system and configure initial settings</p>
        </div>

        <!-- Main Form -->
        <div class="form-card">
            <div class="form-header">
                <h2 class="form-title">
                    <i class="fas fa-user-circle"></i>
                    Employee Information
                </h2>
            </div>

            <form method="POST" action="{{ route('employees.store') }}">
                @csrf
                <div class="form-content">
                    <div class="form-grid">
                        <!-- Basic Information -->
                        <div class="form-group">
                            <label class="form-label">
                                Full Name <span class="required">*</span>
                            </label>
                            <input 
                                class="form-input" 
                                type="text" 
                                name="name" 
                                value="{{ old('name') }}" 
                                placeholder="Enter employee full name"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Employee ID <span class="required">*</span>
                            </label>
                            <input 
                                class="form-input" 
                                type="text" 
                                name="employee_id" 
                                value="{{ old('employee_id') }}" 
                                placeholder="Enter unique employee ID"
                                required
                            >
                        </div>

                        <!-- Department Selection -->
                        <div class="form-group">
                            <label class="form-label">
                                Department / Division <span class="required">*</span>
                            </label>
                            <select class="form-input form-select" name="department" required>
                                <option value="">Select Department</option>
                                <option value="OES" {{ old('department') == 'OES' ? 'selected' : '' }}>
                                    Ocentra Engineering Service (OES)
                                </option>
                                <option value="OG" {{ old('department') == 'OG' ? 'selected' : '' }}>
                                    Ocentra Group (OG)
                                </option>
                                <option value="AT" {{ old('department') == 'AT' ? 'selected' : '' }}>
                                    Abdullah Traders (AT)
                                </option>
                                <option value="OT" {{ old('department') == 'OT' ? 'selected' : '' }}>
                                    Ocentra Technologies (OT)
                                </option>
                                <option value="OTR" {{ old('department') == 'OTR' ? 'selected' : '' }}>
                                    Ocentra Training (OTR)
                                </option>
                            </select>
                            
                            <div class="department-badges">
                                <span class="department-badge">OES</span>
                                <span class="department-badge">OG</span>
                                <span class="department-badge">AT</span>
                                <span class="department-badge">OT</span>
                                <span class="department-badge">OTR</span>
                            </div>
                        </div>

                        <!-- Financial Information -->
                        <div class="form-group">
                            <label class="form-label">
                                Initial Balance (PKR) <span class="required">*</span>
                            </label>
                            <input 
                                class="form-input" 
                                type="number" 
                                step="0.01" 
                                min="0" 
                                name="initial_balance" 
                                value="{{ old('initial_balance', 0) }}" 
                                placeholder="0.00"
                                required
                            >
                        </div>

                        <!-- Team Lead Selection -->
                        <div class="form-group">
                            <label class="form-label">
                                Team Lead <span class="required">*</span>
                            </label>
                            <select class="form-input form-select" name="team_lead_id" required>
                                <option value="">Select Team Lead</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('team_lead_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Employee Email Selection -->
                        <div class="form-group">
                            <label class="form-label">
                                Employee Account <span class="required">*</span>
                            </label>
                            <select class="form-input form-select" name="employee_email" required>
                                <option value="">Select Employee Account</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->email }}" {{ old('employee_email') == $user->email ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Important Note -->
                    <div class="info-box">
                        <div class="info-box-content">
                            <i class="fas fa-info-circle info-icon"></i>
                            <p class="info-text">
                                <strong>Important:</strong> Employee details, initial balance, and team lead assignment 
                                are permanent after creation and cannot be modified later. Please verify all information 
                                before submitting.
                            </p>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                            Cancel
                        </a>
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-user-plus"></i>
                            Create Employee
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add form validation and enhancements
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const initialBalanceInput = document.querySelector('input[name="initial_balance"]');
            
            // Format initial balance input
            if (initialBalanceInput) {
                initialBalanceInput.addEventListener('blur', function() {
                    if (this.value) {
                        this.value = parseFloat(this.value).toFixed(2);
                    }
                });
            }
            
            // Form submission validation
            if (form) {
                form.addEventListener('submit', function(e) {
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.style.borderColor = 'var(--danger)';
                        } else {
                            field.style.borderColor = '';
                        }
                    });
                    
                    if (!isValid) {
                        e.preventDefault();
                        alert('Please fill in all required fields marked with *');
                    }
                });
            }
            
            // Add real-time validation
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.borderColor = 'var(--success)';
                    } else {
                        this.style.borderColor = '';
                    }
                });
            });
        });
    </script>
</body>
</html>