<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - {{ $user->name }} | syergyflow </title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        
        .dashboard-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .back-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
            transform: translateX(-2px);
        }
        
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .form-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .form-body {
            padding: 2rem;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .user-info h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 0.25rem 0;
        }
        
        .user-info p {
            color: #6b7280;
            margin: 0;
            font-size: 0.875rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.2s;
            background: white;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .form-select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.875rem;
            background: white;
            transition: all 0.2s;
        }
        
        .form-select:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .form-select[multiple] {
            height: 120px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e40af, #1e3a8a);
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
        }
        
        .current-roles {
            margin-top: 0.5rem;
        }
        
        .role-badge {
            background: linear-gradient(135deg, #059669, #047857);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        @media (max-width: 640px) {
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
   <div class="dashboard-container">
    <!-- Back Button -->
    <a href="{{ route('users.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Users
    </a>

    <!-- Main Form -->
    <div class="form-card">
        <div class="form-header">
            <h1 class="form-title">
                <i class="fas fa-user-edit"></i>
                Edit User
            </h1>
        </div>

        <div class="form-body">
            <!-- User Profile -->
            <div class="user-profile">
                <div class="user-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="user-info">
                    <h3>{{ $user->name }}</h3>
                    <p>User ID: #{{ $user->id }}</p>
                </div>
            </div>

            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Basic Info Section -->
                <div class="form-section">
                    <h2 class="section-title">Basic Information</h2>

                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input class="form-input" type="text" name="name" value="{{ $user->name }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input class="form-input" type="email" name="email" value="{{ $user->email }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input class="form-input" type="tel" name="phone" value="{{ $user->phone }}">
                    </div>
                </div>

                <!-- 🆕 Employee Details Section -->
                <div class="form-section">
                    <h2 class="section-title">Employee Details</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Employee ID</label>
                            <input class="form-input" type="text" name="employee_id" value="{{ $user->employee_id }}">
                        </div>

                    <div class="form-group">
    <label class="form-label">Division</label>
    <select class="form-select" name="division" required>
        <option value="">-- Select Division --</option>
        <option value="OT" {{ $user->division == 'OT' ? 'selected' : '' }}>OT</option>
        <option value="OTT" {{ $user->division == 'OTT' ? 'selected' : '' }}>OTT</option>
        <option value="OTC" {{ $user->division == 'OTC' ? 'selected' : '' }}>OTC</option>
        <option value="AT" {{ $user->division == 'AT' ? 'selected' : '' }}>AT</option>
        <option value="OES" {{ $user->division == 'OES' ? 'selected' : '' }}>OES</option>
        <option value="OG" {{ $user->division == 'OG' ? 'selected' : '' }}>OG</option>
    </select>
</div>

                        <div class="form-group">
                            <label class="form-label">Department</label>
                            <input class="form-input" type="text" name="department" value="{{ $user->department }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Designation</label>
                            <input class="form-input" type="text" name="designation" value="{{ $user->designation }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Basic Salary</label>
                            <input class="form-input" type="number" name="basic_salary" value="{{ $user->basic_salary }}" step="0.01">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mobile Allowance</label>
                            <input class="form-input" type="number" name="mobile_allowance" value="{{ $user->mobile_allowance }}" step="0.01">
                        </div>
                    </div>
                </div>

                <!-- Roles Section -->
                <div class="form-section">
                    <h2 class="section-title">User Roles</h2>

                    <div class="form-group">
                        <select class="form-select" name="roles[]" multiple>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-gray-500">Hold Ctrl (Windows) or Cmd (Mac) to select multiple roles</small>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-save"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


    <script>
        // Add form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const nameInput = document.querySelector('input[name="name"]');
            const emailInput = document.querySelector('input[name="email"]');
            
            // Real-time validation
            nameInput.addEventListener('input', function() {
                if (this.value.trim().length < 2) {
                    this.style.borderColor = '#dc2626';
                } else {
                    this.style.borderColor = '#059669';
                }
            });
            
            emailInput.addEventListener('input', function() {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(this.value)) {
                    this.style.borderColor = '#dc2626';
                } else {
                    this.style.borderColor = '#059669';
                }
            });
            
            // Form submission validation
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                if (nameInput.value.trim().length < 2) {
                    isValid = false;
                    nameInput.style.borderColor = '#dc2626';
                    nameInput.focus();
                }
                
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(emailInput.value)) {
                    isValid = false;
                    emailInput.style.borderColor = '#dc2626';
                    if (isValid) emailInput.focus();
                }
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please check the form for errors. Name must be at least 2 characters and email must be valid.');
                }
            });
        });
    </script>
</body>
</html>