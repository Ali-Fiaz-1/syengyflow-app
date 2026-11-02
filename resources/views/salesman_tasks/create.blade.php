@extends('layouts.app')
@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-tasks"></i> Create Salesman Task</h4>
        </div>
        <div class="card-body">
            @include('ai-form-helper', ['formType' => 'task'])
            <form action="{{ route('salesman-tasks.store') }}" method="POST" id="taskForm">
                @csrf
                <div class="form-group">
    <label class="font-weight-bold">Department *</label>
    <select name="department" class="form-control" required>
        <option value="">Select Department</option>
        <option value="OES" {{ old('department') == 'OES' ? 'selected' : '' }}>OES</option>
        <option value="OTT" {{ old('department') == 'OTT' ? 'selected' : '' }}>OTT</option>
        <option value="AT" {{ old('department') == 'AT' ? 'selected' : '' }}>AT</option>
        <option value="OT" {{ old('department') == 'OT' ? 'selected' : '' }}>OT</option>
        <option value="OTR" {{ old('department') == 'OTR' ? 'selected' : '' }}>OTR</option>
    </select>
</div>

                <!-- Basic Information -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Task Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., Monthly Sales Target" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Task Type *</label>
                            <select name="task_type" class="form-control" required>
                                <option value="daily">Daily Task</option>
                                <option value="weekly">Weekly Task</option>
                                <option value="monthly">Monthly Task</option>
                                <option value="quarterly">Quarterly Task</option>
                            </select>
                        </div>
                    </div>
                </div>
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
                <div class="form-group">
                    <label class="font-weight-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Task details and objectives..."></textarea>
                </div>

                <!-- Task List with Priorities -->
                <div class="form-group">
                    <label class="font-weight-bold">Task List with Priorities *</label>
                    <small class="form-text text-muted d-block mb-2">Add individual tasks and set their priority levels</small>
                    
                    <div id="tasks-container">
                        <div class="task-item card mb-2">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" name="tasks[]" class="form-control mb-2" placeholder="Task description" required>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="priorities[]" class="form-control" required>
                                            <option value="high">High Priority</option>
                                            <option value="medium">Medium Priority</option>
                                            <option value="low">Low Priority</option>
                                        </select>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger remove-task" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-success btn-sm" id="add-task">
                        <i class="fas fa-plus"></i> Add Another Task
                    </button>
                </div>

                <!-- Assignment & Dates -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Assign To *</label>
                            <select name="assigned_to[]" class="form-control select2" multiple required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->designation ?? 'Salesman' }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Overall Priority *</label>
                            <select name="overall_priority" class="form-control" required>
                                <option value="high">High Priority</option>
                                <option value="medium" selected>Medium Priority</option>
                                <option value="low">Low Priority</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Start Date *</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">End Date *</label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Target / Goal</label>
                    <input type="text" name="target" class="form-control" placeholder="e.g., Achieve 50K Sales, Visit 20 Clients">
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane"></i> Create Task
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.task-item {
    border-left: 4px solid #007bff;
    transition: all 0.3s;
}

.task-item:hover {
    transform: translateX(5px);
}

.select2 {
    width: 100% !important;
}

.priority-high {
    border-left-color: #dc3545 !important;
}

.priority-medium {
    border-left-color: #ffc107 !important;
}

.priority-low {
    border-left-color: #28a745 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let taskCount = 1;
    
    // Add new task
    document.getElementById('add-task').addEventListener('click', function() {
        taskCount++;
        const container = document.getElementById('tasks-container');
        const newTask = document.createElement('div');
        newTask.className = 'task-item card mb-2';
        newTask.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <input type="text" name="tasks[]" class="form-control mb-2" placeholder="Task description" required>
                    </div>
                    <div class="col-md-3">
                        <select name="priorities[]" class="form-control" required>
                            <option value="high">High Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="low">Low Priority</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-task">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(newTask);
        
        // Enable remove buttons when we have more than 1 task
        if (taskCount > 1) {
            document.querySelectorAll('.remove-task').forEach(btn => {
                btn.disabled = false;
            });
        }
    });
    
    // Remove task
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-task')) {
            const taskItem = e.target.closest('.task-item');
            taskItem.remove();
            taskCount--;
            
            // Disable remove button if only one task left
            if (taskCount === 1) {
                document.querySelector('.remove-task').disabled = true;
            }
        }
    });
    
    // Initialize Select2
    $('.select2').select2();
});
</script>
@endsection