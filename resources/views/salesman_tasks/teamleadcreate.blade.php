

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Salesman Task</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a2e0e6ad58.js" crossorigin="anonymous"></script>

    <style>
        @media (max-width: 355px) {
            .custom-card {
                padding: 1rem !important;
                border-radius: 0.75rem !important;
            }
            .form-label {
                font-size: 0.85rem !important;
            }
            input, select, textarea {
                font-size: 0.85rem !important;
                padding: 0.5rem !important;
            }
            button {
                font-size: 0.8rem !important;
            }
            h4 {
                font-size: 1rem !important;
            }
        }
    </style>
</head>
<body class="">
@extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<div class="flex justify-center items-center">
        <div class="w-full max-w-5xl bg-white shadow-2xl rounded-2xl border border-gray-200 custom-card">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-5 px-6 flex items-center justify-between">
            <h4 class="text-2xl font-bold flex items-center">
                <i class="fas fa-tasks mr-2"></i> Create Salesman Task
            </h4>
            <span class="text-sm opacity-80 font-medium">Sales Department</span>
        </div>

        <!-- Form -->
        <div class="p-6 md:p-8">
            @include('ai-form-helper', ['formType' => 'task'])
            <form action="{{ route('salesman-tasks.store') }}" method="POST" id="taskForm" class="space-y-6">
                @csrf

                <!-- Department -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 form-label">Department *</label>
                    <select name="department" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3" required>
                        <option value="">Select Department</option>
                        <option value="OES">OES</option>
                        <option value="OTT">OTT</option>
                        <option value="AT">AT</option>
                        <option value="OT">OT</option>
                        <option value="OTR">OTR</option>
                    </select>
                </div>

                <!-- Basic Info -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 form-label">Task Title *</label>
                        <input type="text" name="title" placeholder="e.g., Monthly Sales Target" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 form-label">Task Type *</label>
                        <select name="task_type" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="daily">Daily Task</option>
                            <option value="weekly">Weekly Task</option>
                            <option value="monthly">Monthly Task</option>
                            <option value="quarterly">Quarterly Task</option>
                        </select>
                    </div>
                </div>

                <!-- Team Lead -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 form-label">Team Lead *</label>
                    <select name="team_lead_id" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Select Team Lead</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 form-label">Description</label>
                    <textarea name="description" rows="3" placeholder="Task details and objectives..." class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <!-- Task List -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 form-label">Task List with Priorities *</label>
                    <small class="text-gray-500 block mb-3 text-sm">Add individual tasks and set their priority levels</small>

                    <div id="tasks-container" class="space-y-3">
                        <div class="bg-slate-50 border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col md:flex-row md:items-center gap-3">
                            <input type="text" name="tasks[]" placeholder="Task description" class="flex-1 border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500" required>

                            <select name="priorities[]" class="border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                                <option value="high">High Priority</option>
                                <option value="medium">Medium Priority</option>
                                <option value="low">Low Priority</option>
                            </select>

                            <button type="button" class="remove-task bg-red-500 hover:bg-red-600 text-white rounded-lg px-3 py-2 transition disabled:opacity-40" disabled>
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <button type="button" id="add-task" class="mt-3 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        <i class="fas fa-plus mr-1"></i> Add Another Task
                    </button>
                </div>

                <!-- Assignments -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 form-label">Assign To *</label>
                        <select name="assigned_to[]" multiple class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->designation ?? 'Salesman' }}</option>
                            @endforeach
                        </select>
                        <small class="text-gray-500 text-xs">Hold CTRL or CMD to select multiple users.</small>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 form-label">Overall Priority *</label>
                        <select name="overall_priority" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="high">High Priority</option>
                            <option value="medium" selected>Medium Priority</option>
                            <option value="low">Low Priority</option>
                        </select>
                    </div>
                </div>

                <!-- Dates -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 form-label">Start Date *</label>
                        <input type="date" name="start_date" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2 form-label">End Date *</label>
                        <input type="date" name="end_date" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                </div>

                <!-- Target -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2 form-label">Target / Goal</label>
                    <input type="text" name="target" placeholder="e.g., Achieve 50K Sales, Visit 20 Clients" class="w-full border-gray-300 rounded-lg shadow-sm p-3 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Submit -->
                <div class="pt-4 text-center">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-8 rounded-lg shadow-md transition transform hover:-translate-y-1">
                        <i class="fas fa-paper-plane mr-2"></i> Create Task
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>


    <script>
        // Add/Remove Task Script
        const addTaskBtn = document.getElementById('add-task');
        const tasksContainer = document.getElementById('tasks-container');

        addTaskBtn.addEventListener('click', () => {
            const newTask = document.createElement('div');
            newTask.className = 'bg-slate-50 border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col md:flex-row md:items-center gap-3';

            newTask.innerHTML = `
                <input type="text" name="tasks[]" placeholder="Task description"
                    class="flex-1 border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500" required>

                <select name="priorities[]" class="border-gray-300 rounded-lg shadow-sm p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="high">High Priority</option>
                    <option value="medium">Medium Priority</option>
                    <option value="low">Low Priority</option>
                </select>

                <button type="button" class="remove-task bg-red-500 hover:bg-red-600 text-white rounded-lg px-3 py-2 transition">
                    <i class="fas fa-times"></i>
                </button>
            `;
            tasksContainer.appendChild(newTask);
            updateRemoveButtons();
        });

        function updateRemoveButtons() {
            document.querySelectorAll('.remove-task').forEach(btn => {
                btn.disabled = false;
                btn.addEventListener('click', () => btn.parentElement.remove());
            });
        }
    </script>

</body>
</html>



@endsection
