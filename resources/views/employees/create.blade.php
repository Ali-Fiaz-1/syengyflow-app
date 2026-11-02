
@extends('dashboard-sidebar')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee Setup | syergyflow </title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2e0e6ad58.js" crossorigin="anonymous"></script>

  <style>
    body {
      background: linear-gradient(135deg, #eef2ff, #e0e7ff);
      font-family: 'Inter', sans-serif;
      min-height: 100vh;
      padding-bottom: 3rem;
    }

   

    .back-btn {
      display: inline-flex;
      align-items: center;
      font-weight: 600;
      color: #4f46e5;
      transition: all 0.3s ease;
      margin-bottom: 1rem;
    }

    .back-btn:hover {
      color: #4338ca;
      text-decoration: underline;
    }

    .dashboard-header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .dashboard-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #1e1b4b;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .dashboard-subtitle {
      color: #6b7280;
      margin-top: 0.4rem;
      font-size: 0.95rem;
    }

    .form-card {
      background: #f9fafb;
      border-radius: 1rem;
      overflow: hidden;
      border: 1px solid #e5e7eb;
    }

    .form-header {
      background: #4f46e5;
      color: white;
      padding: 1rem 1.5rem;
    }

    .form-title {
      font-size: 1.3rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .form-content {
      padding: 1.8rem;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
    }

    .form-label {
      font-weight: 600;
      color: #374151;
      margin-bottom: 0.4rem;
      display: block;
    }

    .form-input, .form-select {
      width: 100%;
      border: 1px solid #d1d5db;
      border-radius: 0.5rem;
      padding: 0.65rem 0.75rem;
      font-size: 0.95rem;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
      outline: none;
      background: white;
    }

    .form-input:focus, .form-select:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
    }

    .required {
      color: #ef4444;
    }

    .department-badges {
      margin-top: 0.4rem;
      display: flex;
      gap: 0.4rem;
      flex-wrap: wrap;
    }

    .department-badge {
      background: #eef2ff;
      color: #4338ca;
      font-weight: 600;
      font-size: 0.75rem;
      padding: 0.25rem 0.6rem;
      border-radius: 9999px;
      border: 1px solid #c7d2fe;
    }

    .info-box {
      background: #fef3c7;
      border: 1px solid #fde68a;
      border-radius: 0.75rem;
      padding: 1rem 1.2rem;
      margin-top: 2rem;
      display: flex;
      align-items: start;
      gap: 0.8rem;
    }

    .info-icon {
      color: #b45309;
      font-size: 1.2rem;
      margin-top: 0.2rem;
    }

    .info-text {
      color: #78350f;
      font-size: 0.9rem;
    }

    .form-actions {
      margin-top: 2rem;
      display: flex;
      justify-content: flex-end;
      gap: 0.8rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      border-radius: 0.5rem;
      padding: 0.65rem 1.2rem;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .btn i {
      margin-right: 0.4rem;
    }

    .btn-primary {
      background: #4f46e5;
      color: white;
    }

    .btn-primary:hover {
      background: #4338ca;
    }

    .btn-secondary {
      background: #e0e7ff;
      color: #3730a3;
    }

    .btn-secondary:hover {
      background: #c7d2fe;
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
      <p class="dashboard-subtitle">
        Add new employee to the system and configure initial settings
      </p>
    </div>

    <!-- Main Form -->
    <div class="form-card">
      <div class="form-header">
        <h2 class="form-title">
          <i class="fas fa-user-circle"></i>
          Employee Information
        </h2>
      </div>

      <form method="POST" action="{{ route('patty-cash.store') }}">
        @csrf
        <div class="form-content">

          <div class="form-grid">

            <!-- Full Name -->
            <div class="form-group">
              <label class="form-label">Full Name <span class="required">*</span></label>
              <input class="form-input" type="text" name="name" value="{{ old('name') }}" placeholder="Enter employee full name" required>
            </div>

            <!-- Employee ID -->
            <div class="form-group">
              <label class="form-label">Employee ID <span class="required">*</span></label>
              <input class="form-input" type="text" name="employee_id" value="{{ old('employee_id') }}" placeholder="Enter unique employee ID" required>
            </div>

            <!-- Department -->
            <div class="form-group">
              <label class="form-label">Department / Division <span class="required">*</span></label>
              <select class="form-input form-select" name="department" required>
                <option value="">Select Department</option>
                <option value="OES" {{ old('department') == 'OES' ? 'selected' : '' }}>syergyflow Engineering Service (OES)</option>
                <option value="OTT" {{ old('department') == 'OTT' ? 'selected' : '' }}>syergyflow Travel and Tourism (OTT)</option>
                <option value="AT" {{ old('department') == 'AT' ? 'selected' : '' }}>Abdullah Traders (AT)</option>
                <option value="OT" {{ old('department') == 'OT' ? 'selected' : '' }}>syergyflow Technologies (OT)</option>
                <option value="OTR" {{ old('department') == 'OTR' ? 'selected' : '' }}>syergyflow Training Center (OTC)</option>
              </select>

              <div class="department-badges">
                <span class="department-badge">OES</span>
                <span class="department-badge">OTT</span>
                <span class="department-badge">AT</span>
                <span class="department-badge">OT</span>
                <span class="department-badge">OTC</span>
              </div>
            </div>

            <!-- Initial Balance -->
            <div class="form-group">
              <label class="form-label">Initial Balance (PKR) <span class="required">*</span></label>
              <input class="form-input" type="number" step="0.01" min="0" name="initial_balance" value="{{ old('initial_balance', 0) }}" placeholder="0.00" required>
            </div>

            <!-- Team Lead -->
            <div class="form-group">
              <label class="form-label">Team Lead <span class="required">*</span></label>
              <select class="form-input form-select" name="team_lead_id" required>
                <option value="">Select Team Lead</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('team_lead_id') == $user->id ? 'selected' : '' }}>
                  {{ $user->name }} ({{ $user->email }})
                </option>
                @endforeach
              </select>
            </div>

            <!-- Employee Account -->
            <div class="form-group">
              <label class="form-label">Employee Account <span class="required">*</span></label>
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

          <!-- Info Box -->
          <div class="info-box">
            <i class="fas fa-info-circle info-icon"></i>
            <p class="info-text">
              <strong>Important:</strong> Employee details, initial balance, and team lead assignment are permanent after creation and cannot be modified later. Please verify all information before submitting.
            </p>
          </div>

          <!-- Actions -->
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

</body>
</html>


@endsection