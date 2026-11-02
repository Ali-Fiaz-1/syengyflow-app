<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow - Assign Knowledge of Skill</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    @media (max-width: 355px) {
      .form-container {
        padding: 1rem !important;
      }
      .form-header h3 {
        font-size: 1rem !important;
      }
      input, select, textarea, button {
        font-size: 0.875rem !important;
      }
    }
  </style>
</head>
<body >

@extends('employeeheader')

@section('title', 'Assign Knowledge of Skill - syergyflow ')

@section('content')
<div class=" min-h-screen flex items-center justify-center">
    
<div class="w-full max-w-4xl bg-white shadow-lg rounded-lg overflow-hidden mx-3 form-container">
  
  <!-- Header -->
  <div class="bg-blue-600 text-white py-4 px-6 form-header">
    <h3 class="text-xl font-semibold flex items-center gap-2">
      <i class="fas fa-brain"></i> Assign Knowledge of Skill
    </h3>
  </div>

  <!-- Form Body -->
  <div class="p-6">
    @include('ai-form-helper', ['formType' => 'skill'])
    <form action="{{ route('designation_skills.store') }}" method="POST" class="space-y-6">
      @csrf

      <!-- Division / Employee / Designation -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Select Division *</label>
          <select name="division" required
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option value="">Select Division</option>
            @foreach($divisions as $division)
              <option value="{{ $division }}">{{ $division }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-gray-700 font-semibold mb-1">Select Employee *</label>
          <select name="employee_id" required
                  class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option value="">Select Employee</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-gray-700 font-semibold mb-1">Designation *</label>
          <input type="text" name="designation" required placeholder="e.g., Sales Executive"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
      </div>

      <!-- Knowledge Percentage / Comment -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Knowledge Percentage *</label>
          <input type="number" name="knowledge_percentage" required placeholder="e.g., 85"
                 class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>
        <div>
          <label class="block text-gray-700 font-semibold mb-1">Comment</label>
          <textarea name="comment" rows="2" placeholder="Optional remarks..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
        </div>
      </div>

      <!-- Submit -->
      <div class="text-right">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg shadow transition">
          <i class="fas fa-save"></i> Save Record
        </button>
      </div>
    </form>
  </div>
</div>
    </div>

@endsection

</body>
</html>
