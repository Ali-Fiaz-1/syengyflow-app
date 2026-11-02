@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Edit Task</h4>
                <div class="page-title-right">
                    <a href="{{ route('salesman-tasks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Tasks
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Task: {{ $task->title }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('salesman-tasks.update', $task->id) }}" method="POST" id="taskForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Task Title *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $task->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="task_type">Task Type *</label>
                                    <select class="form-control @error('task_type') is-invalid @enderror" 
                                            id="task_type" name="task_type" required>
                                        <option value="">Select Type</option>
                                        <option value="daily" {{ old('task_type', $task->task_type) == 'daily' ? 'selected' : '' }}>Daily</option>
                                        <option value="weekly" {{ old('task_type', $task->task_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                        <option value="monthly" {{ old('task_type', $task->task_type) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                        <option value="yearly" {{ old('task_type', $task->task_type) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                        <option value="special" {{ old('task_type', $task->task_type) == 'special' ? 'selected' : '' }}>Special</option>
                                    </select>
                                    @error('task_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $task->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_date">Start Date *</label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" value="{{ old('start_date', $task->start_date) }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_date">End Date *</label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" value="{{ old('end_date', $task->end_date) }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Task Details Section -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-tasks mr-2"></i>Task Details
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="tasks-container">
                                    @php
                                        $tasks = old('tasks', $task->tasks ?? []);
                                        $priorities = old('priorities', $task->task_priorities ?? []);
                                    @endphp
                                    
                                    @foreach($tasks as $index => $taskItem)
                                        <div class="task-item row mb-3 p-3 border rounded">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label>Task {{ $index + 1 }} *</label>
                                                    <input type="text" class="form-control" 
                                                           name="tasks[]" value="{{ $taskItem }}" 
                                                           placeholder="Enter task description" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Priority *</label>
                                                    <select class="form-control" name="priorities[]" required>
                                                        <option value="low" {{ ($priorities[$index] ?? '') == 'low' ? 'selected' : '' }}>Low</option>
                                                        <option value="medium" {{ ($priorities[$index] ?? '') == 'medium' ? 'selected' : '' }}>Medium</option>
                                                        <option value="high" {{ ($priorities[$index] ?? '') == 'high' ? 'selected' : '' }}>High</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    @if($index > 0)
                                                        <button type="button" class="btn btn-danger btn-block remove-task">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                
                                <button type="button" id="add-task" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus mr-1"></i> Add Another Task
                                </button>
                            </div>
                        </div>

                        <!-- Assignment Section -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-users mr-2"></i>Assignment
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="team_lead_id">Team Lead *</label>
                                            <select class="form-control @error('team_lead_id') is-invalid @enderror" 
                                                    id="team_lead_id" name="team_lead_id" required>
                                                <option value="">Select Team Lead</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" 
                                                        {{ old('team_lead_id', $task->team_lead_id) == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }} ({{ $user->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('team_lead_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="assigned_to">Assign To *</label>
                                            <select class="form-control select2-multiple @error('assigned_to') is-invalid @enderror" 
                                                    id="assigned_to" name="assigned_to[]" multiple required>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        {{ in_array($user->id, old('assigned_to', $task->assigned_to ?? [])) ? 'selected' : '' }}>
                                                        {{ $user->name }} ({{ $user->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('assigned_to')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Settings -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-cog mr-2"></i>Additional Settings
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="overall_priority">Overall Priority *</label>
                                            <select class="form-control @error('overall_priority') is-invalid @enderror" 
                                                    id="overall_priority" name="overall_priority" required>
                                                <option value="low" {{ old('overall_priority', $task->overall_priority) == 'low' ? 'selected' : '' }}>Low</option>
                                                <option value="medium" {{ old('overall_priority', $task->overall_priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                                <option value="high" {{ old('overall_priority', $task->overall_priority) == 'high' ? 'selected' : '' }}>High</option>
                                            </select>
                                            @error('overall_priority')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="target">Target</label>
                                            <input type="text" class="form-control @error('target') is-invalid @enderror" 
                                                   id="target" name="target" value="{{ old('target', $task->target) }}" 
                                                   placeholder="e.g., Complete 100 sales">
                                            @error('target')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="form-group mb-0">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check mr-1"></i> Update Task
                                    </button>
                                    <a href="{{ route('salesman-tasks.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times mr-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #d1d3e2;
        border-radius: 0.35rem;
    }
    
    .task-item {
        background-color: #f8f9fa;
        border-left: 4px solid #007bff !important;
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid #dee2e6;
    }
    
    .page-title-box {
        padding: 20px 0;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2-multiple').select2({
            placeholder: 'Select users',
            allowClear: true
        });

        // Add new task field
        $('#add-task').click(function() {
            const taskCount = $('#tasks-container .task-item').length;
            const newIndex = taskCount + 1;
            
            const newTaskHtml = `
                <div class="task-item row mb-3 p-3 border rounded">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Task ${newIndex} *</label>
                            <input type="text" class="form-control" 
                                   name="tasks[]" 
                                   placeholder="Enter task description" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Priority *</label>
                            <select class="form-control" name="priorities[]" required>
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-danger btn-block remove-task">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            $('#tasks-container').append(newTaskHtml);
            updateTaskLabels();
        });

        // Remove task field
        $(document).on('click', '.remove-task', function() {
            $(this).closest('.task-item').remove();
            updateTaskLabels();
        });

        // Update task labels
        function updateTaskLabels() {
            $('#tasks-container .task-item').each(function(index) {
                const taskNumber = index + 1;
                $(this).find('label').text(`Task ${taskNumber} *`);
            });
        }

        // Form validation
        $('#taskForm').on('submit', function(e) {
            const taskCount = $('#tasks-container .task-item').length;
            if (taskCount === 0) {
                e.preventDefault();
                alert('Please add at least one task.');
                return false;
            }

            const startDate = new Date($('#start_date').val());
            const endDate = new Date($('#end_date').val());
            
            if (endDate <= startDate) {
                e.preventDefault();
                alert('End date must be after start date.');
                return false;
            }

            return true;
        });

        // Date validation
        $('#start_date, #end_date').change(function() {
            const startDate = new Date($('#start_date').val());
            const endDate = new Date($('#end_date').val());
            
            if ($('#start_date').val() && $('#end_date').val() && endDate <= startDate) {
                alert('End date must be after start date.');
                $('#end_date').val('');
            }
        });

        // Ensure at least one task exists on page load
        if ($('#tasks-container .task-item').length === 0) {
            $('#add-task').click();
        }
    });
</script>
@endpush