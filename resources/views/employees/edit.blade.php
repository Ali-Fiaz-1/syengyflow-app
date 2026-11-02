@extends('dashboard-sidebar')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Employee | syergyflow </title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2e0e6ad58.js" crossorigin="anonymous"></script>

  <style>
    body {
      background: linear-gradient(135deg, #eef2ff, #e0e7ff);
      min-height: 100vh;
      font-family: 'Inter', sans-serif;
    }
    .card {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      transition: transform .3s ease, box-shadow .3s ease;
    }
    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    .form-input, .form-select {
      width: 100%;
      border: 1px solid #cbd5e0;
      border-radius: 0.5rem;
      padding: 0.6rem 0.8rem;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }
    .form-input:focus, .form-select:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      border-radius: 0.5rem;
      padding: 0.6rem 1.2rem;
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
    .btn-danger {
      background: #ef4444;
      color: white;
    }
    .btn-danger:hover {
      background: #dc2626;
    }
  </style>
</head>

<body>
  <div class="container mx-auto px-6 py-10 max-w-2xl">

    <!-- Back Button -->
    <a href="{{ route('patty-cash.index') }}" class="btn btn-secondary mb-6">
      <i class="fas fa-arrow-left"></i> Back to List
    </a>

    <!-- Card -->
    <div class="card p-8">
      <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
        <i class="fas fa-user-edit text-indigo-600 mr-3"></i> Edit Employee
      </h2>

      <!-- Update Form -->
      <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
          <label class="block font-semibold text-gray-700 mb-2">Full Name</label>
          <input type="text" name="name" value="{{ $employee->name }}" class="form-input" placeholder="Enter full name" required>
        </div>

        <div class="mb-4">
          <label class="block font-semibold text-gray-700 mb-2">Employee ID</label>
          <input type="text" name="employee_id" value="{{ $employee->employee_id }}" class="form-input" placeholder="Enter employee ID" required>
        </div>

        <div class="mb-4">
          <label class="block font-semibold text-gray-700 mb-2">Email</label>
          <input type="email" name="employee_email" value="{{ $employee->employee_email }}" class="form-input" placeholder="Enter email address" required>
        </div>

        <div class="mb-4">
          <label class="block font-semibold text-gray-700 mb-2">Department</label>
          <select name="department" class="form-select" required>
            @foreach($departments as $key => $val)
              <option value="{{ $key }}" @if($employee->department == $key) selected @endif>{{ $val }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-4">
          <label class="block font-semibold text-gray-700 mb-2">Initial Balance</label>
          <input type="number" name="initial_balance" value="{{ $employee->initial_balance }}" class="form-input" placeholder="Enter balance amount" required>
        </div>

        <div class="mb-6">
          <label class="block font-semibold text-gray-700 mb-2">Team Lead</label>
          <select name="team_lead_id" class="form-select" required>
            @foreach($users as $user)
              <option value="{{ $user->id }}" @if($employee->team_lead_id == $user->id) selected @endif>{{ $user->name }}</option>
            @endforeach
          </select>
        </div>

        <!-- Buttons -->
        <div class="flex items-center gap-3">
          <button type="submit" class="btn btn-primary flex items-center">
            <i class="fas fa-save"></i> Update
          </button>

          <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');" class="inline-block">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger flex items-center">
              <i class="fas fa-trash"></i> Delete
            </button>
          </form>
        </div>
      </form>
    </div>
  </div>
</body>
</html>

@endsection
