@extends('layouts.app')
@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="dashboard-header bg-white shadow-sm border-bottom">
                <div class="row align-items-center py-4">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                          
                            <div>
                                <h1 class="h3 mb-1 text-gray-900">Sales Performance Dashboard</h1>
                                <p class="text-muted mb-0">Monitor your tasks, progress, and performance metrics</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-right">
                        <div class="user-info">
                            <div class="d-flex align-items-center justify-content-end">
                                <div class="text-right mr-3">
                                    <h6 class="mb-0 text-gray-900">{{ auth()->user()->name }}</h6>
                                    <small class="text-muted">Sales Executive</small>
                                </div>
                              
                            </div>
                            <div class="mt-2">
                                <span class="badge badge-success badge-pill">
                                    <i class="fas fa-circle mr-1"></i>Online
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-gray-900">
                        <i class="fas fa-analytics mr-2 text-primary"></i>Performance Overview
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Daily Progress -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="metric-card">
                                <div class="metric-header">
                                    <div class="metric-icon bg-primary">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <div class="metric-title">Daily Progress</div>
                                </div>
                                <div class="metric-value">
                                    {{ $progressStats['daily']['adjusted_progress'] ?? 0 }}%
                                    @if(($progressStats['daily']['adjusted_progress'] ?? 0) < ($progressStats['daily']['progress'] ?? 0))
                                        <span class="metric-change negative">-{{ ($progressStats['daily']['progress'] ?? 0) - ($progressStats['daily']['adjusted_progress'] ?? 0) }}%</span>
                                    @endif
                                </div>
                                <div class="metric-progress">
                                    <div class="progress">
                                        <div class="progress-bar bg-primary" style="width: {{ $progressStats['daily']['adjusted_progress'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="metric-footer">
                                    <span class="text-muted">{{ $progressStats['daily']['completed'] ?? 0 }}/{{ $progressStats['daily']['total'] ?? 0 }} Tasks</span>
                                    @if(($progressStats['daily']['expired_count'] ?? 0) > 0)
                                        <span class="metric-alert">• {{ $progressStats['daily']['expired_count'] ?? 0 }} expired</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Weekly Progress -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="metric-card">
                                <div class="metric-header">
                                    <div class="metric-icon bg-success">
                                        <i class="fas fa-calendar-week"></i>
                                    </div>
                                    <div class="metric-title">Weekly Progress</div>
                                </div>
                                <div class="metric-value">
                                    {{ $progressStats['weekly']['adjusted_progress'] ?? 0 }}%
                                    @if(($progressStats['weekly']['adjusted_progress'] ?? 0) < ($progressStats['weekly']['progress'] ?? 0))
                                        <span class="metric-change negative">-{{ ($progressStats['weekly']['progress'] ?? 0) - ($progressStats['weekly']['adjusted_progress'] ?? 0) }}%</span>
                                    @endif
                                </div>
                                <div class="metric-progress">
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: {{ $progressStats['weekly']['adjusted_progress'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="metric-footer">
                                    <span class="text-muted">{{ $progressStats['weekly']['completed'] ?? 0 }}/{{ $progressStats['weekly']['total'] ?? 0 }} Tasks</span>
                                    @if(($progressStats['weekly']['expired_count'] ?? 0) > 0)
                                        <span class="metric-alert">• {{ $progressStats['weekly']['expired_count'] ?? 0 }} expired</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Progress -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="metric-card">
                                <div class="metric-header">
                                    <div class="metric-icon bg-info">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div class="metric-title">Monthly Progress</div>
                                </div>
                                <div class="metric-value">
                                    {{ $progressStats['monthly']['adjusted_progress'] ?? 0 }}%
                                    @if(($progressStats['monthly']['adjusted_progress'] ?? 0) < ($progressStats['monthly']['progress'] ?? 0))
                                        <span class="metric-change negative">-{{ ($progressStats['monthly']['progress'] ?? 0) - ($progressStats['monthly']['adjusted_progress'] ?? 0) }}%</span>
                                    @endif
                                </div>
                                <div class="metric-progress">
                                    <div class="progress">
                                        <div class="progress-bar bg-info" style="width: {{ $progressStats['monthly']['adjusted_progress'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="metric-footer">
                                    <span class="text-muted">{{ $progressStats['monthly']['completed'] ?? 0 }}/{{ $progressStats['monthly']['total'] ?? 0 }} Tasks</span>
                                    @if(($progressStats['monthly']['expired_count'] ?? 0) > 0)
                                        <span class="metric-alert">• {{ $progressStats['monthly']['expired_count'] ?? 0 }} expired</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Yearly Progress -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="metric-card">
                                <div class="metric-header">
                                    <div class="metric-icon bg-warning">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <div class="metric-title">Yearly Progress</div>
                                </div>
                                <div class="metric-value">
                                    {{ $progressStats['yearly']['adjusted_progress'] ?? 0 }}%
                                    @if(($progressStats['yearly']['adjusted_progress'] ?? 0) < ($progressStats['yearly']['progress'] ?? 0))
                                        <span class="metric-change negative">-{{ ($progressStats['yearly']['progress'] ?? 0) - ($progressStats['yearly']['adjusted_progress'] ?? 0) }}%</span>
                                    @endif
                                </div>
                                <div class="metric-progress">
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" style="width: {{ $progressStats['yearly']['adjusted_progress'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                                <div class="metric-footer">
                                    <span class="text-muted">{{ $progressStats['yearly']['completed'] ?? 0 }}/{{ $progressStats['yearly']['total'] ?? 0 }} Tasks</span>
                                    @if(($progressStats['yearly']['expired_count'] ?? 0) > 0)
                                        <span class="metric-alert">• {{ $progressStats['yearly']['expired_count'] ?? 0 }} expired</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Statistics -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-primary">
                <div class="stat-icon">
                    <i class="fas fa-play-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" id="active-tasks-count">{{ $tasks->where('is_active', true)->count() }}</div>
                    <div class="stat-label">Active Tasks</div>
                    <div class="stat-trend positive">
                        <i class="fas fa-arrow-up"></i> In Progress
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-success">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" id="completed-tasks-count">{{ $tasks->where('progress', 100)->count() }}</div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-trend positive">
                        <i class="fas fa-check"></i> Achieved
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-danger">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number" id="expired-tasks-count">{{ $tasks->where('is_expired', true)->where('progress', '<', 100)->count() }}</div>
                    <div class="stat-label">Expired</div>
                    <div class="stat-trend negative">
                        <i class="fas fa-exclamation-triangle"></i> Attention Needed
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-warning">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-number">-{{ ($progressStats['daily']['expired_penalty'] ?? 0) + ($progressStats['weekly']['expired_penalty'] ?? 0) + ($progressStats['monthly']['expired_penalty'] ?? 0) + ($progressStats['yearly']['expired_penalty'] ?? 0) }}</div>
                    <div class="stat-label">Penalty Points</div>
                    <div class="stat-trend negative">
                        <i class="fas fa-arrow-down"></i> Deducted
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Management Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-gray-900">
                            <i class="fas fa-tasks mr-2 text-primary"></i>Task Management
                        </h5>
                        <div class="task-filters">
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-primary active" data-filter="all">
                                    All Tasks <span class="badge badge-light ml-1">{{ $tasks->count() }}</span>
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-filter="active">
                                    Active <span class="badge badge-primary ml-1">{{ $tasks->where('is_active', true)->count() }}</span>
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-filter="expired">
                                    Expired <span class="badge badge-danger ml-1">{{ $tasks->where('is_expired', true)->where('progress', '<', 100)->count() }}</span>
                                </button>
                                <button type="button" class="btn btn-outline-primary" data-filter="completed">
                                    Completed <span class="badge badge-success ml-1">{{ $tasks->where('progress', 100)->count() }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Tasks Container -->
                    <div id="tasks-container">
                        @foreach($tasks as $task)
                            <div class="task-item card border-0 shadow-sm mb-4" 
                                 data-status="{{ $task->is_expired ? 'expired' : ($task->is_active ? 'active' : 'completed') }}">
                                <div class="card-header bg-white border-0 pb-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="task-header">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="task-status-indicator status-{{ $task->is_expired ? 'expired' : ($task->is_active ? 'active' : 'completed') }} mr-3"></div>
                                                <h6 class="mb-0 text-gray-900">{{ $task->title }}</h6>
                                            </div>
                                            <div class="task-meta">
                                                <span class="badge badge-{{ $task->is_expired ? 'danger' : ($task->is_active ? 'primary' : 'success') }} badge-pill mr-2">
                                                    {{ $task->is_expired ? 'EXPIRED' : ($task->is_active ? 'ACTIVE' : 'COMPLETED') }}
                                                </span>
                                                <small class="text-muted">
                                                    <i class="far fa-calendar mr-1"></i>
                                                    {{ \Carbon\Carbon::parse($task->start_date)->format('M j, Y') }} - {{ \Carbon\Carbon::parse($task->end_date)->format('M j, Y') }}
                                                </small>
                                            </div>
                                        </div>
                                        <div class="task-progress-indicator">
                                            <div class="progress-circle" data-value="{{ $task->progress }}">
                                                <div class="progress-value">{{ $task->progress }}%</div>
                                                <div class="progress-label">Progress</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <!-- Task Details -->
                                            <div class="task-details">
                                                <div class="detail-grid mb-4">
                                                    <div class="detail-item">
                                                        <i class="fas fa-bullseye text-primary"></i>
                                                        <div>
                                                            <label>Target</label>
                                                            <span>{{ $task->target ?? 'Not Set' }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="detail-item">
                                                        <i class="fas fa-clock text-warning"></i>
                                                        <div>
                                                            <label>Time Remaining</label>
                                                            <span>{{ $task->time_remaining }} days</span>
                                                        </div>
                                                    </div>
                                                    <div class="detail-item">
                                                        <i class="fas fa-chart-bar text-info"></i>
                                                        <div>
                                                            <label>Completion</label>
                                                            <span>{{ $task->completed_tasks }}/{{ $task->total_tasks }} tasks</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if($task->is_active)
                                                <form action="{{ route('salesman-tasks.progress', $task->id) }}" method="POST" class="task-form">
                                                    @csrf
                                                    <div class="form-section">
                                                        <h6 class="section-title">Task Checklist</h6>
                                                        <div class="checklist-wrapper">
                                                            @foreach($task->task_details as $detail)
                                                            <div class="checklist-item">
                                                                <label class="checklist-label">
                                                                    <input type="checkbox" name="task_completion[{{ $detail['index'] }}]" value="1" 
                                                                           class="checklist-input" 
                                                                           {{ $detail['completed'] ? 'checked' : '' }}>
                                                                    <span class="checkmark"></span>
                                                                    <span class="checklist-text">{{ $detail['name'] }}</span>
                                                                    <span class="priority-tag priority-{{ $detail['priority'] }}">
                                                                        {{ ucfirst($detail['priority']) }}
                                                                    </span>
                                                                </label>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="form-section">
                                                        <h6 class="section-title">Progress Comments</h6>
                                                        <textarea name="comment" class="form-control comment-field" rows="3" placeholder="Add updates or comments about this task...">{{ $task->userProgress->comment ?? '' }}</textarea>
                                                    </div>
                                                    
                                                    <div class="form-actions">
                                                        <button type="submit" class="btn btn-primary btn-submit">
                                                            <i class="fas fa-save mr-2"></i>Update Progress
                                                        </button>
                                                        <div class="form-help">
                                                            <i class="fas fa-info-circle"></i> Changes are saved immediately
                                                        </div>
                                                    </div>
                                                </form>
                                                @elseif($task->is_expired)
                                                    <div class="status-alert alert-danger">
                                                        <div class="alert-icon">
                                                            <i class="fas fa-exclamation-triangle"></i>
                                                        </div>
                                                        <div class="alert-content">
                                                            <h6>Task Expired</h6>
                                                            <p class="mb-0">This task has passed its deadline and can no longer be updated.</p>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="status-alert alert-success">
                                                        <div class="alert-icon">
                                                            <i class="fas fa-check-circle"></i>
                                                        </div>
                                                        <div class="alert-content">
                                                            <h6>Task Completed</h6>
                                                            <p class="mb-0">This task has been successfully completed on time.</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <!-- Task Sidebar -->
                                            <div class="task-sidebar">
                                                <div class="sidebar-section">
                                                    <h6>Task Overview</h6>
                                                    <div class="sidebar-stats">
                                                        <div class="stat-row">
                                                            <span class="stat-label">Total Tasks:</span>
                                                            <span class="stat-value">{{ $task->total_tasks }}</span>
                                                        </div>
                                                        <div class="stat-row">
                                                            <span class="stat-label">Completed:</span>
                                                            <span class="stat-value text-success">{{ $task->completed_tasks }}</span>
                                                        </div>
                                                        <div class="stat-row">
                                                            <span class="stat-label">Pending:</span>
                                                            <span class="stat-value text-warning">{{ $task->total_tasks - $task->completed_tasks }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                @if($task->userProgress && $task->userProgress->comment)
                                                <div class="sidebar-section">
                                                    <h6>Latest Comment</h6>
                                                    <div class="comment-preview">
                                                        <p class="comment-text">{{ Str::limit($task->userProgress->comment, 120) }}</p>
                                                        <small class="text-muted">Last updated</small>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Empty States -->
                    <div id="no-active-tasks" class="empty-state d-none">
                        <div class="empty-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5>No Active Tasks</h5>
                        <p class="text-muted">All current tasks are either completed or require attention.</p>
                        <button class="btn btn-primary" data-filter="all">View All Tasks</button>
                    </div>

                    <div id="no-expired-tasks" class="empty-state d-none">
                        <div class="empty-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h5>No Expired Tasks</h5>
                        <p class="text-muted">Excellent! All tasks are being managed within their deadlines.</p>
                        <button class="btn btn-primary" data-filter="active">View Active Tasks</button>
                    </div>

                    <div id="no-completed-tasks" class="empty-state d-none">
                        <div class="empty-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h5>No Completed Tasks</h5>
                        <p class="text-muted">Focus on completing your current active tasks.</p>
                        <button class="btn btn-primary" data-filter="active">View Active Tasks</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Professional Design System */
:root {
    --primary: #2c7be5;
    --success: #00d97e;
    --danger: #e63757;
    --warning: #f6c343;
    --info: #39afd1;
    --gray-100: #f9fbfd;
    --gray-200: #edf2f9;
    --gray-300: #d8e2ef;
    --gray-600: #95aac9;
    --gray-900: #12263f;
}

/* Header Styles */
.dashboard-header {
    border-radius: 12px;
    background: linear-gradient(135deg, #fff 0%, #f8fafc 100%);
}

.header-icon {
    background: linear-gradient(135deg, var(--primary) 0%, #1a56db 100%);
    border-radius: 10px;
}

.user-avatar {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, var(--primary) 0%, #1a56db 100%);
}

/* Metric Cards */
.metric-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
    transition: all 0.3s ease;
}

.metric-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.metric-header {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
}

.metric-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    color: white;
}

.metric-title {
    font-weight: 600;
    color: var(--gray-900);
    font-size: 0.9rem;
}

.metric-value {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 0.5rem;
}

.metric-change {
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: 0.5rem;
}

.metric-change.negative {
    color: var(--danger);
}

.metric-change.positive {
    color: var(--success);
}

.metric-progress {
    margin-bottom: 0.5rem;
}

.metric-progress .progress {
    height: 6px;
    border-radius: 3px;
    background-color: var(--gray-200);
}

.metric-footer {
    display: flex;
    justify-content: space-between;
    font-size: 0.8rem;
}

.metric-alert {
    color: var(--danger);
    font-weight: 600;
}

/* Stat Cards */
.stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    border-left: 4px solid transparent;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.stat-primary { border-left-color: var(--primary); }
.stat-success { border-left-color: var(--success); }
.stat-danger { border-left-color: var(--danger); }
.stat-warning { border-left-color: var(--warning); }

.stat-card .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    color: white;
    font-size: 1.2rem;
}

.stat-primary .stat-icon { background: var(--primary); }
.stat-success .stat-icon { background: var(--success); }
.stat-danger .stat-icon { background: var(--danger); }
.stat-warning .stat-icon { background: var(--warning); }

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    line-height: 1;
}

.stat-label {
    color: var(--gray-600);
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.stat-trend {
    font-size: 0.8rem;
    font-weight: 600;
}

.stat-trend.positive { color: var(--success); }
.stat-trend.negative { color: var(--danger); }

/* Task Items */
.task-item {
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.task-item:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

.task-status-indicator {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.status-active { background: var(--success); }
.status-expired { background: var(--danger); }
.status-completed { background: var(--primary); }

.task-progress-indicator {
    position: relative;
}

.progress-circle {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: conic-gradient(var(--primary) 0% calc(var(--progress) * 1%), var(--gray-200) calc(var(--progress) * 1%) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.progress-circle::before {
    content: '';
    position: absolute;
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 50%;
}

.progress-value {
    position: relative;
    font-weight: 700;
    font-size: 1.1rem;
    color: var(--gray-900);
}

.progress-label {
    position: absolute;
    bottom: -20px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.7rem;
    color: var(--gray-600);
    white-space: nowrap;
}

/* Detail Grid */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.detail-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: var(--gray-100);
    border-radius: 8px;
    border-left: 3px solid var(--primary);
}

.detail-item i {
    font-size: 1.2rem;
    margin-right: 1rem;
    opacity: 0.8;
}

.detail-item label {
    display: block;
    font-size: 0.8rem;
    color: var(--gray-600);
    margin-bottom: 0.25rem;
}

.detail-item span {
    font-weight: 600;
    color: var(--gray-900);
}

/* Checklist */
.checklist-wrapper {
    background: var(--gray-100);
    border-radius: 8px;
    padding: 1.5rem;
}

.checklist-item {
    margin-bottom: 0.75rem;
}

.checklist-label {
    display: flex;
    align-items: center;
    padding: 0.75rem;
    background: white;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 1px solid var(--gray-200);
}

.checklist-label:hover {
    border-color: var(--primary);
    box-shadow: 0 2px 8px rgba(44, 123, 229, 0.1);
}

.checklist-input {
    display: none;
}

.checkmark {
    width: 18px;
    height: 18px;
    border: 2px solid var(--gray-300);
    border-radius: 4px;
    margin-right: 12px;
    position: relative;
    transition: all 0.2s ease;
}

.checklist-input:checked + .checkmark {
    background: var(--success);
    border-color: var(--success);
}

.checklist-input:checked + .checkmark::after {
    content: '✓';
    position: absolute;
    color: white;
    font-size: 12px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.checklist-text {
    flex: 1;
    font-weight: 500;
    color: var(--gray-900);
}

.priority-tag {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.priority-high { background: #ffe6e6; color: var(--danger); }
.priority-medium { background: #fff4e6; color: var(--warning); }
.priority-low { background: #e6f7ff; color: var(--info); }

/* Form Elements */
.form-section {
    margin-bottom: 2rem;
}

.section-title {
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--gray-200);
}

.comment-field {
    border-radius: 8px;
    border: 1px solid var(--gray-300);
    resize: none;
    transition: all 0.2s ease;
}

.comment-field:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.1);
}

.form-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.btn-submit {
    border-radius: 8px;
    padding: 0.75rem 2rem;
    font-weight: 600;
}

.form-help {
    font-size: 0.8rem;
    color: var(--gray-600);
}

.form-help i {
    margin-right: 0.5rem;
}

/* Status Alerts */
.status-alert {
    display: flex;
    align-items: flex-start;
    padding: 1.5rem;
    border-radius: 8px;
    margin: 1rem 0;
}

.alert-danger {
    background: #fff5f5;
    border: 1px solid #fed7d7;
}

.alert-success {
    background: #f0fff4;
    border: 1px solid #c6f6d5;
}

.alert-icon {
    font-size: 1.5rem;
    margin-right: 1rem;
    margin-top: 0.25rem;
}

.alert-danger .alert-icon { color: var(--danger); }
.alert-success .alert-icon { color: var(--success); }

.alert-content h6 {
    margin-bottom: 0.5rem;
    color: var(--gray-900);
}

.alert-content p {
    margin: 0;
    color: var(--gray-600);
}

/* Task Sidebar */
.task-sidebar {
    background: var(--gray-100);
    border-radius: 12px;
    padding: 1.5rem;
}

.sidebar-section {
    margin-bottom: 2rem;
}

.sidebar-section h6 {
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--gray-200);
}

.sidebar-stats {
    space-y: 0.75rem;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--gray-200);
}

.stat-row:last-child {
    border-bottom: none;
}

.stat-label {
    color: var(--gray-600);
    font-size: 0.9rem;
}

.stat-value {
    font-weight: 600;
    color: var(--gray-900);
}

.comment-preview {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    border-left: 3px solid var(--primary);
}

.comment-text {
    color: var(--gray-900);
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

/* Empty States */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    background: var(--gray-100);
    border-radius: 12px;
    margin: 2rem 0;
}

.empty-icon {
    font-size: 4rem;
    color: var(--gray-300);
    margin-bottom: 1.5rem;
}

.empty-state h5 {
    color: var(--gray-900);
    margin-bottom: 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .task-filters .btn-group {
        flex-wrap: wrap;
    }
    
    .task-filters .btn {
        margin-bottom: 0.5rem;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .form-help {
        text-align: center;
    }
}

/* Animation for progress circles */
@keyframes progressAnimation {
    from { transform: rotate(0deg); }
    to { transform: rotate(calc(var(--progress) * 3.6deg)); }
}

.progress-circle .progress-bar {
    animation: progressAnimation 1s ease-out;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Task filtering functionality
    const taskItems = document.querySelectorAll('.task-item');
    const filterButtons = document.querySelectorAll('[data-filter]');
    const emptyStates = {
        active: document.getElementById('no-active-tasks'),
        expired: document.getElementById('no-expired-tasks'),
        completed: document.getElementById('no-completed-tasks')
    };
    const tasksContainer = document.getElementById('tasks-container');

    function filterTasks(status) {
        let visibleCount = 0;
        
        taskItems.forEach(task => {
            const taskStatus = task.getAttribute('data-status');
            
            if (status === 'all' || taskStatus === status) {
                task.style.display = 'block';
                visibleCount++;
            } else {
                task.style.display = 'none';
            }
        });

        // Hide all empty state messages
        Object.values(emptyStates).forEach(state => {
            if (state) state.classList.add('d-none');
        });
        tasksContainer.style.display = 'block';

        // Show appropriate empty state message
        if (visibleCount === 0 && emptyStates[status]) {
            tasksContainer.style.display = 'none';
            emptyStates[status].classList.remove('d-none');
        }

        // Update URL hash
        window.location.hash = status === 'all' ? '' : status;
    }

    // Filter button event listeners
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            filterTasks(filter);
        });
    });

    // Check URL hash on page load
    function checkUrlHash() {
        const hash = window.location.hash.replace('#', '');
        if (hash && ['active', 'expired', 'completed'].includes(hash)) {
            const button = document.querySelector(`[data-filter="${hash}"]`);
            if (button) {
                button.click();
            }
        }
    }

    checkUrlHash();

    // Initialize progress circles
    function initializeProgressCircles() {
        document.querySelectorAll('.progress-circle').forEach(circle => {
            const value = parseInt(circle.getAttribute('data-value'));
            circle.style.setProperty('--progress', value);
        });
    }

    initializeProgressCircles();

    // Auto-save functionality for checkboxes
    const checkboxes = document.querySelectorAll('.checklist-input');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const taskItem = this.closest('.task-item');
            if (taskItem) {
                // Add visual feedback
                taskItem.style.boxShadow = '0 0 0 2px var(--success)';
                setTimeout(() => {
                    taskItem.style.boxShadow = '';
                }, 1000);
            }
        });
    });

    // Empty state button handlers
    document.querySelectorAll('.empty-state .btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            const button = document.querySelector(`[data-filter="${filter}"]`);
            if (button) {
                button.click();
            }
        });
    });

    // Show performance notification
    const expiredTasksCount = {{ $tasks->where('is_expired', true)->where('progress', '<', 100)->count() }};
    if (expiredTasksCount > 0) {
        // Create performance alert
        const alert = document.createElement('div');
        alert.className = 'alert alert-warning alert-dismissible fade show';
        alert.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
                <div class="flex-grow-1">
                    <h6 class="alert-heading mb-1">Attention Required</h6>
                    <p class="mb-0">You have ${expiredTasksCount} expired task(s) affecting your performance metrics.</p>
                </div>
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `;
        
        // Insert at the top of the card body
        const cardBody = document.querySelector('.card-body');
        if (cardBody) {
            cardBody.insertBefore(alert, cardBody.firstChild);
        }
    }

    // Add smooth scrolling for task items
    taskItems.forEach(item => {
        item.addEventListener('click', function(e) {
            if (!e.target.closest('input, textarea, button, a')) {
                this.classList.toggle('expanded');
            }
        });
    });
});
</script>

@endsection