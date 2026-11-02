



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
  /* ===============================
     ROOT VARIABLES
  =============================== */
  :root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
 
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, system-ui, -apple-system, sans-serif;
    color: var(--secondary-color);
  }

  /* ===============================
     LAYOUT STRUCTURE
  =============================== */
  .layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* Header (fixed top) */
  header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 64px;
    z-index: 40;
    background: transparent;
  }

  /* Main wrapper below header */
  .content-wrapper {
    display: flex;
    margin-top: 64px;
    width: 100%;
    box-sizing: border-box;
  }

  /* ===============================
     SIDEBAR (LEFT)
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      position: fixed;
      left: -260px;
      top: 64px;
      z-index: 50;
      height: calc(100vh - 64px);
    }

    .sidebar.active {
      left: 0;
    }

    .mobile-menu-toggle {
      display: block;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 64px;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 40;
    }

    .sidebar-overlay.active {
      display: block;
    }
  }

  /* ===============================
     RIGHT PROFILE (STICKY SIDEBAR)
  =============================== */
  .right-profile {
    display: none;
  }


   ===============================
     MAIN CONTENT AREA
  =============================== */
 .main-content {
  flex: 1;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
  max-width: 100%;
    padding: 1.5rem;
  }



</style>

<!-- Notification Icon -->


</head>
<body>
     @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')



 <div class="layout">
      <main class="flex-1 p-2 text-start ">
       <div class="max-w-6xl mx-auto px-2 py-10">
    <!-- Header -->
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Employee Performance Evaluation</h2>
        <p class="text-gray-500 mt-2">Please fill out this evaluation form based on the employee’s performance.</p>
    </div>

    <!-- Rating Legend -->
    <div class="bg-white shadow-md rounded-xl border border-gray-100 mb-8 p-6">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Rating Legend (10-Point Scale)</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-center border border-gray-200 rounded-lg">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="py-2 px-4 font-medium border-b">Attribute</th>
                        <th class="py-2 px-4 font-medium border-b">Score</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr><td class="py-2">Outstanding</td><td class="py-2">10</td></tr>
                    <tr><td class="py-2">Excellent</td><td class="py-2">9</td></tr>
                    <tr><td class="py-2">Very Good</td><td class="py-2">8</td></tr>
                    <tr><td class="py-2">Good</td><td class="py-2">7</td></tr>
                    <tr><td class="py-2">Above Average</td><td class="py-2">6</td></tr>
                    <tr><td class="py-2">Meets Requirements</td><td class="py-2">5</td></tr>
                    <tr><td class="py-2">Needs Improvement</td><td class="py-2">4</td></tr>
                    <tr><td class="py-2">Poor</td><td class="py-2">3</td></tr>
                    <tr><td class="py-2">Very Poor</td><td class="py-2">2</td></tr>
                    <tr><td class="py-2">Unsatisfactory</td><td class="py-2">1</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Evaluation Form -->
    <form action="{{ route('evaluations.store') }}" method="POST"
          class="bg-white shadow-lg rounded-xl border border-gray-100 p-8 space-y-6">
        @csrf
        @include('ai-form-helper', ['formType' => 'evaluation'])

        <!-- Date & Department -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Evaluation Date & Time *</label>
                <input type="datetime-local" name="evaluation_date"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       required>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Department *</label>
                <select name="department" id="department"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                    <option value="">-- Select Department --</option>
                    <option value="OES">OES</option>
                    <option value="OT">OT</option>
                    <option value="AT">AT</option>
                    <option value="OTT">OTT</option>
                    <option value="OTC">OTC</option>
                </select>
            </div>
        </div>

        <!-- Employee & Designation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Select Employee *</label>
                <select name="employee_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                    <option value="">-- Choose Employee --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-2">Designation *</label>
                <input type="text" name="designation" placeholder="Enter Designation"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       required>
            </div>
        </div>

        <!-- Attributes Section -->
        <div>
            <h5 class="text-lg font-semibold text-gray-800 mb-2">Performance Attributes (Score 1–10)</h5>
            <p class="text-gray-500 mb-4">Rate each attribute carefully. The total will be calculated after submission.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @php
                    $attributes = [
                        'quality_of_work' => 'Quality of Work',
                        'synchronization' => 'Synchronization with Organizational Goals',
                        'punctuality' => 'Punctuality and Attendance',
                        'job_knowledge' => 'Job Knowledge and Competency',
                        'learning_interest' => 'Interest in Learning and Improvement',
                        'problem_solving' => 'Problem Solving Ability',
                        'team_contribution' => 'Teamwork and Cooperation',
                        'feedback_response' => 'Response to Feedback and Instructions',
                        'innovation' => 'Innovative Thinking and Creativity',
                        'work_motivation' => 'Work Motivation and Dedication',
                    ];
                @endphp

                @foreach($attributes as $key => $label)
                    <div class="p-4 border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition">
                        <label class="block text-gray-700 font-medium mb-2">{{ $label }}</label>
                        <select name="{{ $key }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                required>
                            @for($i = 10; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Comments -->
        <div>
            <label class="block text-gray-700 font-medium mb-2">Additional Comments</label>
            <textarea name="comments" rows="4"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                      placeholder="Add evaluator remarks or improvement notes..."></textarea>
        </div>

        <!-- Submit Button -->
        <div class="text-right">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg transition">
                Submit Evaluation
            </button>
        </div>
    </form>
</div>
</main>

  </div>


@endsection
 
</body>
</html>


