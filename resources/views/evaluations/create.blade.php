


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10">
  @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif    <div class="text-center mb-8">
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


@endsection




