



<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'synergyflow Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
        }
        
        .form-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .form-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        
        .form-header {
            background: #1e40af;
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
        }
        
        .form-input:focus {
            outline: none;
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.1);
        }
        
        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1rem;
        }
        
        .roles-container {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 1rem;
            max-height: 150px;
            overflow-y: auto;
            background: #f9fafb;
        }
        
        .role-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        
        .role-option:hover {
            background: #e5e7eb;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: #1e40af;
            color: white;
            flex: 1;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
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
        }
        
        .back-btn:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        
        .password-match {
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        
        .match-success {
            color: #059669;
        }
        
        .match-error {
            color: #dc2626;
        }
    </style>
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

 <div class="form-container">
    <a href="{{ route('users.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
        Back to Users
    </a>

    <div class="form-card">
        <div class="form-header">
            <h1 class="form-title">
                <i class="fas fa-user-plus"></i>
                Create New User
            </h1>
        </div>

        <div class="form-body">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                
                <!-- Name Field -->
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input 
                        class="form-input" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        placeholder="Enter full name"
                        required
                    >
                </div>

                <!-- Email Field -->
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input 
                        class="form-input" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="Enter email address"
                        required
                    >
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input 
                        class="form-input" 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Enter password"
                        required
                    >
                </div>

                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input 
                        class="form-input" 
                        type="password" 
                        name="password_confirmation" 
                        id="confirmPassword"
                        placeholder="Confirm password"
                        required
                    >
                    <div class="password-match" id="passwordMatch"></div>
                </div>

                <!-- Phone Field -->
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input 
                        class="form-input" 
                        type="tel" 
                        name="phone" 
                        value="{{ old('phone') }}" 
                        placeholder="Enter phone number"
                    >
                </div>

                <!-- 🧩 NEW EMPLOYEE INFORMATION FIELDS -->
                <hr class="my-6 border-gray-300">
                <h2 class="text-lg font-semibold mb-3 text-gray-800">
                    <i class="fas fa-id-card"></i> Employee Information
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Employee ID -->
                    <div class="form-group">
                        <label class="form-label">Employee ID</label>
                        <input 
                            class="form-input" 
                            type="text" 
                            name="employee_id" 
                            value="{{ old('employee_id') }}" 
                            placeholder="e.g. EMP-001"
                        >
                    </div>

                    <!-- Division -->
                <div class="form-group">
    <label class="form-label">Division</label>
    <select 
        class="form-select" 
        name="division" 
        required
    >
        <option value="">-- Select Division --</option>
        <option value="OT" {{ old('division', $user->division ?? '') == 'OT' ? 'selected' : '' }}>OT</option>
        <option value="OTT" {{ old('division', $user->division ?? '') == 'OTT' ? 'selected' : '' }}>OTT</option>
        <option value="OTC" {{ old('division', $user->division ?? '') == 'OTC' ? 'selected' : '' }}>OTC</option>
        <option value="AT" {{ old('division', $user->division ?? '') == 'AT' ? 'selected' : '' }}>AT</option>
        <option value="OES" {{ old('division', $user->division ?? '') == 'OES' ? 'selected' : '' }}>OES</option>
        <option value="OG" {{ old('division', $user->division ?? '') == 'OG' ? 'selected' : '' }}>OG</option>
    </select>
</div>


                    <!-- Department -->
                    <div class="form-group">
                        <label class="form-label">Department</label>
                        <input 
                            class="form-input" 
                            type="text" 
                            name="department" 
                            value="{{ old('department') }}" 
                            placeholder="e.g. Marketing, Finance"
                        >
                    </div>

                    <!-- Designation -->
                    <div class="form-group">
                        <label class="form-label">Designation</label>
                        <input 
                            class="form-input" 
                            type="text" 
                            name="designation" 
                            value="{{ old('designation') }}" 
                            placeholder="e.g. Manager, Developer"
                        >
                    </div>

                    <!-- Basic Salary -->
                    <div class="form-group">
                        <label class="form-label">Basic Salary (PKR)</label>
                        <input 
                            class="form-input" 
                            type="number" 
                            name="basic_salary" 
                            value="{{ old('basic_salary') }}" 
                            placeholder="e.g. 75000"
                            step="0.01"
                        >
                    </div>

                    <!-- Mobile Allowance -->
                    <div class="form-group">
                        <label class="form-label">Mobile Allowance (PKR)</label>
                        <input 
                            class="form-input" 
                            type="number" 
                            name="mobile_allowance" 
                            value="{{ old('mobile_allowance') }}" 
                            placeholder="e.g. 5000"
                            step="0.01"
                        >
                    </div>
                </div>

                <!-- Roles Selection -->
                <div class="form-group mt-6">
                    <label class="form-label">User Roles</label>
                    <div class="roles-container">
                        @foreach($roles as $role)
                            <div class="role-option">
                                <input 
                                    type="checkbox" 
                                    name="roles[]" 
                                    value="{{ $role->name }}" 
                                    id="role-{{ $role->id }}"
                                    {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}
                                >
                                <label for="role-{{ $role->id }}" style="cursor: pointer; margin: 0;">
                                    {{ $role->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions mt-6">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Cancel
                    </a>
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-user-plus"></i>
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


    <script>
        // Password confirmation validation
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('confirmPassword');
            const matchDiv = document.getElementById('passwordMatch');

            function checkPasswordMatch() {
                if (passwordInput.value && confirmInput.value) {
                    if (passwordInput.value === confirmInput.value) {
                        matchDiv.textContent = 'Passwords match';
                        matchDiv.className = 'password-match match-success';
                    } else {
                        matchDiv.textContent = 'Passwords do not match';
                        matchDiv.className = 'password-match match-error';
                    }
                } else {
                    matchDiv.textContent = '';
                }
            }

            passwordInput.addEventListener('input', checkPasswordMatch);
            confirmInput.addEventListener('input', checkPasswordMatch);

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirm = confirmInput.value;
                
                if (password !== confirm) {
                    e.preventDefault();
                    alert('Passwords do not match. Please check and try again.');
                    confirmInput.focus();
                }
            });
        });
    </script>

@endsection




