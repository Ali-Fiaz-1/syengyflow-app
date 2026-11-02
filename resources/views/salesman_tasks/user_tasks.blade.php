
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
    --light-bg: #f8f9fa;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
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
  
</head>
<body>
    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')

  <div class="layout">
 

    <main class="flex-1 p-4 min-h-screen ">
  <div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="mb-6 text-center sm:text-left">
      <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Dashboard</h1>
      <p class="text-gray-500 mt-1 text-sm sm:text-base">Overview of your tasks and performance metrics</p>
    </div>

    <!-- Performance Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
      @foreach(['daily'=>'Daily','weekly'=>'Weekly','monthly'=>'Monthly','yearly'=>'Yearly'] as $key=>$label)
        @php
          $stats = $progressStats[$key] ?? [];
          $progress = $stats['adjusted_progress'] ?? 0;
          $totalTasks = $stats['total'] ?? 0;
          $completed = $stats['completed'] ?? 0;
          $expired = $stats['expired_count'] ?? 0;
        @endphp
        <div class="bg-white rounded-xl shadow-md p-4 sm:p-5 flex flex-col">
          <div class="flex flex-wrap items-center justify-between mb-4 gap-3">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center rounded-full 
                {{ $key=='daily' ? 'bg-blue-100 text-blue-600' : ($key=='weekly' ? 'bg-green-100 text-green-600' : ($key=='monthly' ? 'bg-indigo-100 text-indigo-600' : 'bg-yellow-100 text-yellow-600')) }}">
                <i class="fas fa-calendar"></i>
              </div>
              <div>
                <h3 class="text-gray-700 font-semibold text-sm sm:text-base">{{ $label }} Progress</h3>
                <p class="text-xs sm:text-sm text-gray-400">{{ $completed }}/{{ $totalTasks }} Tasks</p>
              </div>
            </div>
            <span class="text-gray-800 font-bold text-sm sm:text-lg">{{ $progress }}%</span>
          </div>
          <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden mb-2">
            <div class="h-2 rounded-full {{ $key=='daily' ? 'bg-blue-600' : ($key=='weekly' ? 'bg-green-600' : ($key=='monthly' ? 'bg-indigo-600' : 'bg-yellow-500')) }}" style="width: {{ $progress }}%"></div>
          </div>
          @if($expired > 0)
            <span class="text-xs text-red-600 font-medium mt-1">• {{ $expired }} Expired</span>
          @endif
        </div>
      @endforeach
    </div>

    <!-- Task Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
      @foreach([
        ['icon'=>'play-circle','color'=>'blue','label'=>'Active Tasks','value'=>$tasks->where('is_active',true)->count(),'status'=>'In Progress','statusColor'=>'green'],
        ['icon'=>'check-circle','color'=>'green','label'=>'Completed','value'=>$tasks->where('progress',100)->count(),'status'=>'Achieved','statusColor'=>'green'],
        ['icon'=>'clock','color'=>'red','label'=>'Expired','value'=>$tasks->where('is_expired',true)->where('progress','<',100)->count(),'status'=>'Attention','statusColor'=>'red'],
        ['icon'=>'exclamation-triangle','color'=>'yellow','label'=>'Penalty Points','value'=>-(($progressStats['daily']['expired_penalty']??0)+($progressStats['weekly']['expired_penalty']??0)+($progressStats['monthly']['expired_penalty']??0)+($progressStats['yearly']['expired_penalty']??0)),'status'=>'Deducted','statusColor'=>'red']
      ] as $stat)
        <div class="bg-white p-4 sm:p-5 rounded-xl shadow-md flex items-center space-x-4">
          <div class="p-3 bg-{{ $stat['color'] }}-100 text-{{ $stat['color'] }}-600 rounded-full">
            <i class="fas fa-{{ $stat['icon'] }}"></i>
          </div>
          <div>
            <p class="text-gray-500 text-sm">{{ $stat['label'] }}</p>
            <h3 class="text-gray-800 font-bold text-lg sm:text-xl">{{ $stat['value'] }}</h3>
            <span class="text-{{ $stat['statusColor'] }}-500 text-xs sm:text-sm flex items-center">
              <i class="fas fa-arrow-{{ $stat['statusColor']=='red'?'down':'up' }} mr-1"></i>{{ $stat['status'] }}
            </span>
          </div>
        </div>
      @endforeach
    </div>

    <!-- Task Management -->
    <div class="space-y-6">
      @foreach($tasks as $task)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
          <div class="p-4 sm:p-6 flex flex-col lg:flex-row justify-between items-start lg:items-center border-b gap-4">
            <div class="flex items-start space-x-3 sm:space-x-4">
              <div class="w-3 h-3 sm:w-4 sm:h-4 mt-1 rounded-full {{ $task->is_expired ? 'bg-red-600' : ($task->is_active ? 'bg-blue-600' : 'bg-green-600') }}"></div>
              <div>
                <h3 class="text-lg sm:text-xl font-semibold text-gray-800 break-words">{{ $task->title }}</h3>
                <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-gray-500 mt-1">
                  <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium {{ $task->is_expired ? 'bg-red-200 text-red-800' : ($task->is_active ? 'bg-blue-200 text-blue-800' : 'bg-green-200 text-green-800') }}">
                    {{ $task->is_expired ? 'EXPIRED' : ($task->is_active ? 'ACTIVE' : 'COMPLETED') }}
                  </span>
                  <span class="flex items-center">
                    <i class="far fa-calendar mr-1"></i>{{ \Carbon\Carbon::parse($task->start_date)->format('M j') }} - {{ \Carbon\Carbon::parse($task->end_date)->format('M j, Y') }}
                  </span>
                </div>
              </div>
            </div>
            <div class="w-14 h-14 sm:w-16 sm:h-16 relative mx-auto lg:mx-0">
              <svg viewBox="0 0 36 36" class="w-full h-full transform -rotate-90">
                <path class="text-gray-200" fill="none" stroke="currentColor" stroke-width="3"
                      d="M18 2.0845a15.9155 15.9155 0 0 1 0 31.831a15.9155 15.9155 0 0 1 0 -31.831"/>
                <path class="{{ $task->is_expired ? 'text-red-600' : ($task->is_active ? 'text-blue-600' : 'text-green-600') }}"
                      fill="none" stroke="currentColor" stroke-width="3"
                      stroke-dasharray="{{ $task->progress }},100"
                      d="M18 2.0845a15.9155 15.9155 0 0 1 0 31.831a15.9155 15.9155 0 0 1 0 -31.831"/>
              </svg>
              <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-xs font-bold text-gray-800">{{ $task->progress }}%</span>
              </div>
            </div>
          </div>

          <!-- Task Details -->
          <div class="p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-4 bg-gray-50">
            <div class="lg:col-span-2 space-y-3">
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="flex items-center p-3 bg-white rounded-lg shadow-sm space-x-2">
                  <i class="fas fa-bullseye text-blue-500"></i>
                  <div>
                    <div class="text-xs text-gray-500">Target</div>
                    <div class="font-semibold text-gray-800">{{ $task->target ?? 'Not Set' }}</div>
                  </div>
                </div>
                <div class="flex items-center p-3 bg-white rounded-lg shadow-sm space-x-2">
                  <i class="fas fa-clock text-yellow-500"></i>
                  <div>
                    <div class="text-xs text-gray-500">Time Left</div>
                    <div class="font-semibold text-gray-800">{{ $task->time_remaining ?? 0 }} days</div>
                  </div>
                </div>
                <div class="flex items-center p-3 bg-white rounded-lg shadow-sm space-x-2">
                  <i class="fas fa-chart-bar text-indigo-500"></i>
                  <div>
                    <div class="text-xs text-gray-500">Sub-Tasks</div>
                    <div class="font-semibold text-gray-800">{{ $task->completed_tasks }}/{{ $task->total_tasks }}</div>
                  </div>
                </div>
              </div>

              @if($task->is_active)
                <form action="{{ route('salesman-tasks.progress', $task->id) }}" method="POST" class="space-y-3">
                  @csrf
                  <div class="bg-white border rounded-lg p-4 space-y-2 max-h-64 overflow-y-auto">
                    <h6 class="font-semibold text-gray-700 border-b pb-2 mb-2 text-sm">Task Checklist</h6>
                    @foreach($task->task_details as $detail)
                      <label class="flex justify-between items-center bg-gray-50 p-2 rounded-md hover:bg-gray-100">
                        <div class="flex items-center space-x-3">
                          <input type="checkbox" name="task_completion[{{ $detail['index'] }}]" value="1" class="text-blue-600" {{ $detail['completed'] ? 'checked' : '' }}>
                          <span class="{{ $detail['completed'] ? 'line-through text-gray-500' : '' }}">{{ $detail['name'] }}</span>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $detail['priority']=='high' ? 'bg-red-100 text-red-700' : ($detail['priority']=='medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700') }}">
                          {{ ucfirst($detail['priority']) }}
                        </span>
                      </label>
                    @endforeach
                  </div>
                  <textarea name="comment" placeholder="Add comments..." class="w-full p-2 sm:p-3 border rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">{{ $task->userProgress->comment ?? '' }}</textarea>
                  <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center justify-center space-x-2 text-sm">
                    <i class="fas fa-save"></i><span>Update Progress</span>
                  </button>
                </form>
              @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-4">
              <div class="bg-white p-4 rounded-lg shadow-sm space-y-2">
                <h6 class="font-semibold text-gray-700 border-b pb-2 mb-2 text-sm">Task Overview</h6>
                <div class="flex justify-between text-sm"><span class="text-gray-600">Total:</span><span class="font-bold">{{ $task->total_tasks }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-600">Completed:</span><span class="font-bold text-green-600">{{ $task->completed_tasks }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-gray-600">Pending:</span><span class="font-bold text-yellow-600">{{ $task->total_tasks - $task->completed_tasks }}</span></div>
                    <div class="task-actions mb-4">
                                                  <div class="flex gap-2">
    <!-- Edit Button -->
    <a href="{{ route('salesman-tasks.edit', $task->id) }}"
       class="inline-flex items-center gap-2 px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold rounded-lg shadow transition">
        <i class="fas fa-edit"></i> Edit Task
    </a>

    <!-- Delete Button -->
    <form action="{{ route('salesman-tasks.destroy', $task->id) }}" method="POST"
          onsubmit="return confirm('Are you sure you want to delete this task?');">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center gap-2 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow transition">
            <i class="fas fa-trash"></i> Delete Task
        </button>
    </form>
</div>

              </div>

              @if($task->userProgress && $task->userProgress->comment)
                <div class="bg-white p-4 rounded-lg shadow-sm">
                  <h6 class="font-semibold text-gray-700 border-b pb-2 mb-2 text-sm">Latest Comment</h6>
                  <p class="text-sm italic text-gray-700 break-words">"{{ Str::limit($task->userProgress->comment, 120) }}"</p>
                  <small class="text-xs text-gray-500 block text-right">Last updated</small>
                </div>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</main>

<!-- Additional Mobile Tweaks -->
<style>
@media (max-width: 640px) {
  main {
    padding: 1rem;
  }
  h1 { font-size: 1.5rem; }
  .task-details { font-size: 0.9rem; }
  textarea { font-size: 0.85rem; }
}
</style>



  
    </div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas for capturing HTML content -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <!-- Sidebar Toggle Script -->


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

</body>
</html>



