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
    background:;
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
  <style>
:root {
    --primary: #4361ee;
    --primary-dark: #3a56d4;
    --text: #2b2d42;
    --text-light: #8d99ae;
    --bg: #f8f9fa;
    --card-bg: rgba(255, 255, 255, 0.95);
    --border: #e9ecef;
    --error: #ef233c;
    --section-bg: rgba(67, 97, 238, 0.05);
}

.dark-mode {
    --primary: #4cc9f0;
    --primary-dark: #4895ef;
    --text: #f8f9fa;
    --text-light: #adb5bd;
    --bg: #121212;
    --card-bg: rgba(30, 30, 30, 0.95);
    --border: #333;
    --section-bg: rgba(76, 201, 240, 0.05);
}

/* Base Styles */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: var(--text);
    transition: background 0.3s ease;
    line-height: 1.6;
}

.employee-details-portal {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    padding: 2rem 0;
}

/* Animated Gradient Background */
.bg-gradient {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(-45deg, #4361ee, #3a0ca3, #7209b7, #f72585);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
    opacity: 0.1;
    z-index: -1;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Theme Toggle Button */
.theme-toggle {
    position: fixed;
    top: 20px;
    right: 20px;
    background: var(--card-bg);
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    z-index: 100;
    transition: all 0.3s ease;
}

.theme-toggle i {
    position: absolute;
    transition: opacity 0.3s ease;
}

.theme-toggle .fa-sun {
    opacity: 0;
}

.dark-mode .theme-toggle .fa-moon {
    opacity: 0;
}

.dark-mode .theme-toggle .fa-sun {
    opacity: 1;
}

/* Details Container */
.details-container {
    width: 90%;
    max-width: 1200px;
}

.details-card {
    background: var(--card-bg);
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Header Section */
.details-header {
    display: flex;
    align-items: center;
    padding: 2rem;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    position: relative;
}

.employee-badge {
    position: relative;
    margin-right: 2rem;
}

.profile-image {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.badge-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    text-align: center;
}

.edit-image-btn {
    background: rgba(255, 255, 255, 0.9);
    color: var(--primary-dark);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.edit-image-btn:hover {
    background: white;
    transform: translateY(-2px);
}

.employee-title h1 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 600;
}

.department-tag {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    margin: 0.5rem 0;
    font-size: 0.9rem;
}

.contact-info {
    font-size: 0.95rem;
    opacity: 0.9;
}

.contact-info i {
    margin-right: 0.5rem;
}

/* Details Content */
.details-content {
    padding: 2rem;
}

.details-section {
    margin-bottom: 2.5rem;
    background: var(--section-bg);
    border-radius: 12px;
    padding: 1.5rem;
    transition: transform 0.3s ease;
}

.details-section:hover {
    transform: translateY(-3px);
}

.section-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--border);
}

.section-header i {
    font-size: 1.5rem;
    margin-right: 1rem;
    color: var(--primary);
}

.section-header h2 {
    font-size: 1.4rem;
    margin: 0;
}

/* Info Grid Layout */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.info-item label {
    display: block;
    font-size: 0.85rem;
    color: var(--text-light);
    margin-bottom: 0.3rem;
}

.info-item p {
    margin: 0;
    font-size: 1rem;
    font-weight: 500;
}

.bank-info .info-item p {
    font-family: 'Courier New', monospace;
    background: rgba(0, 0, 0, 0.05);
    padding: 0.5rem;
    border-radius: 4px;
}

.dark-mode .bank-info .info-item p {
    background: rgba(255, 255, 255, 0.05);
}

/* Document Grid */
.document-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 1.5rem;
}

.document-card {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.document-preview {
    position: relative;
    height: 180px;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.document-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
    cursor: pointer;
}

.document-image.zoomed {
    transform: scale(1.5);
    z-index: 100;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(2);
    max-width: 90vw;
    max-height: 90vh;
}

.document-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 0.5rem;
    text-align: center;
    font-size: 0.9rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .details-header {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .employee-badge {
        margin-right: 0;
        margin-bottom: 1.5rem;
    }
    
    .details-content {
        padding: 1.5rem;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .employee-details-portal {
        padding: 1rem 0;
    }
    
    .details-container {
        width: 95%;
    }
    
    .profile-image {
        width: 100px;
        height: 100px;
    }
    
    .employee-title h1 {
        font-size: 1.5rem;
    }
}
</style>
<!-- Notification Icon -->

<script>
    // Function to update unread count
    function updateUnreadCount() {
        fetch('/messages/unread-count')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('unreadCount');
                badge.textContent = data.count;
                if (data.count > 0) {
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            });
    }

    // Update count on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateUnreadCount();
        
        // Update count every 30 seconds (optional)
        setInterval(updateUnreadCount, 30000);
    });
</script>
<style>
    .notification-icon-container {
    position: relative;
    margin-right: 20px;
}

.notification-link {
    color: inherit;
    font-size: 1.2rem;
    position: relative;
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background: #ff4757;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: bold;
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .notification-link {
        color: #f1f1f1;
    }
}
</style>
</head>
<body>
  
@extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
 
   
<main class=" flex flex-col justify-center items-center">
 <div class="flex flex-col lg:flex-row gap-6 max-w-7xl mx-auto">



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

<div class="p-6  min-h-screen">
  <h2 class="text-2xl font-bold text-gray-800 mb-6"> My Tasks</h2>

  <div class="space-y-6">
    @foreach($tasks as $task)
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
        <!-- Header -->
        <div class="p-4 sm:p-6 flex flex-col lg:flex-row justify-between items-start lg:items-center border-b gap-4">
          <div class="flex items-start space-x-3 sm:space-x-4">
            <div class="w-3 h-3 sm:w-4 sm:h-4 mt-1 rounded-full 
              {{ $task->is_expired ? 'bg-red-600' : ($task->is_active ? 'bg-blue-600' : 'bg-green-600') }}"></div>

            <div>
              <h3 class="text-lg sm:text-xl font-semibold text-gray-800 break-words">{{ $task->title }}</h3>
              <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-gray-500 mt-1">
                <span class="px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-medium 
                  {{ $task->is_expired ? 'bg-red-200 text-red-800' : ($task->is_active ? 'bg-blue-200 text-blue-800' : 'bg-green-200 text-green-800') }}">
                  {{ $task->is_expired ? 'EXPIRED' : ($task->is_active ? 'ACTIVE' : 'COMPLETED') }}
                </span>
                <span class="flex items-center">
                  <i class="far fa-calendar mr-1"></i>
                  {{ \Carbon\Carbon::parse($task->start_date)->format('M j') }} - {{ \Carbon\Carbon::parse($task->end_date)->format('M j, Y') }}
                </span>
              </div>
            </div>
          </div>

          <!-- Circular Progress -->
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
            <!-- Info Cards -->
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
                  <div class="font-semibold text-gray-800" 
                       id="timer-{{ $task->id }}"
                       data-end-time="{{ \Carbon\Carbon::parse($task->end_date . ' ' . $task->end_time)->format('Y-m-d H:i:s') }}">
                    {{ $task->is_expired ? 'Expired' : 'Loading...' }}
                  </div>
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

            <!-- Checklist + Comment -->
            @if(!$task->is_expired)
              <form method="POST" action="{{ route('salesman-tasks.progress', $task->id) }}" class="space-y-3">
                @csrf
                <div class="bg-white border rounded-lg p-4 space-y-2 max-h-64 overflow-y-auto">
                  <h6 class="font-semibold text-gray-700 border-b pb-2 mb-2 text-sm">Task Checklist</h6>
                  @foreach($task->task_details as $index => $detail)
                    <label class="flex justify-between items-center bg-gray-50 p-2 rounded-md hover:bg-gray-100">
                      <div class="flex items-center space-x-3">
                        <input type="checkbox" 
                               name="task_completion[{{ $index }}]" 
                               value="1"
                               class="text-blue-600"
                               {{ $detail['completed'] ? 'checked' : '' }}>
                        <span class="{{ $detail['completed'] ? 'line-through text-gray-500' : '' }}">{{ $detail['name'] }}</span>
                      </div>
                      <span class="text-xs px-2 py-0.5 rounded-full 
                        {{ $detail['priority']=='high' ? 'bg-red-100 text-red-700' : ($detail['priority']=='medium' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700') }}">
                        {{ ucfirst($detail['priority']) }}
                      </span>
                    </label>
                  @endforeach
                </div>
                <textarea name="comment"
                  rows="2"
                  placeholder="Add comments..."
                  class="w-full p-2 sm:p-3 border rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">{{ $task->userProgress->comment ?? '' }}</textarea>
                <button type="submit"
                  class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center justify-center space-x-2 text-sm">
                  <i class="fas fa-save"></i><span>Update Progress</span>
                </button>
              </form>
            @else
              <div class="text-center py-6 text-red-600 font-semibold">Task Expired</div>
            @endif
          </div>

          <!-- Sidebar -->
          <div class="space-y-4">
            <div class="bg-white p-4 rounded-lg shadow-sm space-y-2">
              <h6 class="font-semibold text-gray-700 border-b pb-2 mb-2 text-sm">Task Overview</h6>
              <div class="flex justify-between text-sm"><span class="text-gray-600">Total:</span><span class="font-bold">{{ $task->total_tasks }}</span></div>
              <div class="flex justify-between text-sm"><span class="text-gray-600">Completed:</span><span class="font-bold text-green-600">{{ $task->completed_tasks }}</span></div>
              <div class="flex justify-between text-sm"><span class="text-gray-600">Pending:</span><span class="font-bold text-yellow-600">{{ $task->total_tasks - $task->completed_tasks }}</span></div>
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
  <script>
        const endTime{{ $task->id }} = new Date("{{ \Carbon\Carbon::parse($task->end_date . ' ' . $task->end_time)->format('Y-m-d H:i:s') }}").getTime();
        const timerEl{{ $task->id }} = document.getElementById('timer-{{ $task->id }}');

        function updateTimer{{ $task->id }}() {
            const now = new Date().getTime();
            const distance = endTime{{ $task->id }} - now;

            if (distance <= 0) {
                timerEl{{ $task->id }}.textContent = "Expired";
                timerEl{{ $task->id }}.classList.remove("text-indigo-600");
                timerEl{{ $task->id }}.classList.add("text-red-600");

                // Disable all checkboxes and buttons
                document.querySelectorAll('input[name^="task_completion"]').forEach(el => el.disabled = true);
                document.querySelectorAll('button[type="submit"]').forEach(el => {
                    el.disabled = true;
                    el.textContent = 'Expired';
                    el.classList.remove('bg-indigo-600');
                    el.classList.add('bg-gray-400', 'cursor-not-allowed');
                });
                clearInterval(interval{{ $task->id }});
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timerEl{{ $task->id }}.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        }

        const interval{{ $task->id }} = setInterval(updateTimer{{ $task->id }}, 1000);
        updateTimer{{ $task->id }}();
    </script>
   
    @endforeach
  </div>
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
@foreach($tasks as $task)
    <!-- Task HTML here -->

    <script>
        const endTime{{ $task->id }} = new Date("{{ \Carbon\Carbon::parse($task->end_date . ' ' . $task->end_time)->format('Y-m-d H:i:s') }}").getTime();
        const timerEl{{ $task->id }} = document.getElementById('timer-{{ $task->id }}');

        function updateTimer{{ $task->id }}() {
            const now = new Date().getTime();
            const distance = endTime{{ $task->id }} - now;

            if (distance <= 0) {
                timerEl{{ $task->id }}.textContent = "Expired";
                timerEl{{ $task->id }}.classList.remove("text-indigo-600");
                timerEl{{ $task->id }}.classList.add("text-red-600");
                clearInterval(interval{{ $task->id }});
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timerEl{{ $task->id }}.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        }

        const interval{{ $task->id }} = setInterval(updateTimer{{ $task->id }}, 1000);
        updateTimer{{ $task->id }}();
    </script>
@endforeach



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
<style>
/* Modern CSS Variables */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    --card-shadow-hover: 0 30px 60px rgba(0, 0, 0, 0.15);
}

/* Performance Dashboard */
.performance-dashboard {
    background: white;
    border-radius: 24px;
    box-shadow: var(--card-shadow);
    overflow: hidden;
}

/* Dashboard Header */
.dashboard-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 1rem 2rem;
    position: relative;
    overflow: hidden;
}

.dashboard-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
    opacity: 0.3;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    z-index: 2;
}

.title-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.animated-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
    animation: float 3s ease-in-out infinite;
}

.animated-icon i {
    font-size: 1.5rem;
    color: white;
}
@media (max-width: 500px) {
  .animated-icon,.live-stats  {
    display: none !important;
  }
}
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.text-content h3 {
    color: white;
    font-size: 1.75rem;
    font-weight: 700;
    margin: 0;
}

.text-content p {
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
    font-size: 0.9rem;
}

.live-stats .stat-badge {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
    font-weight: 600;
    font-size: 0.875rem;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    backdrop-filter: blur(10px);
}

.pulse-dot {
    width: 8px;
    height: 8px;
    background: #ff6b6b;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(1.2); }
}

/* Metrics Grid */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    padding: 2rem;
}

.metric-card-wrapper {
    position: relative;
}

.metric-card {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(0, 0, 0, 0.05);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    height: 100%;
}

.metric-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--card-shadow-hover);
}

.card-glow {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-gradient);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.metric-card:hover .card-glow {
    opacity: 1;
}

/* Card-specific styles */
.daily-card { border-left: 4px solid #667eea; }
.weekly-card { border-left: 4px solid #4facfe; }
.monthly-card { border-left: 4px solid #43e97b; }
.yearly-card { border-left: 4px solid #fa709a; }

.metric-content {
    position: relative;
    z-index: 2;
}

.metric-header {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
    gap: 1rem;
}

.metric-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
}

.daily-card .metric-icon { background: var(--primary-gradient); }
.weekly-card .metric-icon { background: var(--success-gradient); }
.monthly-card .metric-icon { background: var(--warning-gradient); }
.yearly-card .metric-icon { background: var(--danger-gradient); }

.metric-info h4 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
    margin: 0;
}

.metric-info p {
    font-size: 0.875rem;
    color: #718096;
    margin: 0;
}

.metric-value {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
}

.percentage {
    font-size: 2.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #2d3748, #4a5568);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.change-badge {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 600;
}

.change-badge.negative {
    background: #fed7d7;
    color: #c53030;
}

.change-badge.positive {
    background: #c6f6d5;
    color: #276749;
}

/* Modern Progress Bar */
.progress-container {
    margin-bottom: 1.5rem;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    color: #718096;
}

.progress-text {
    font-weight: 600;
    color: #2d3748;
}

.modern-progress-bar {
    position: relative;
    height: 12px;
    background: #f7fafc;
    border-radius: 10px;
    overflow: hidden;
}

.progress-track {
    height: 100%;
    background: #e2e8f0;
    border-radius: 10px;
    position: relative;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    border-radius: 10px;
    position: relative;
    width: 0%;
    transition: width 1.5s ease-in-out;
}

.daily-card .progress-fill { background: var(--primary-gradient); }
.weekly-card .progress-fill { background: var(--success-gradient); }
.monthly-card .progress-fill { background: var(--warning-gradient); }
.yearly-card .progress-fill { background: var(--danger-gradient); }

.progress-shine {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shine 2s ease-in-out infinite;
}

.progress-pulse {
    position: absolute;
    top: 50%;
    right: 0;
    width: 20px;
    height: 20px;
    background: inherit;
    border-radius: 50%;
    transform: translate(50%, -50%);
    animation: pulse-glow 2s ease-in-out infinite;
}

@keyframes shine {
    0% { left: -100%; }
    100% { left: 100%; }
}

@keyframes pulse-glow {
    0%, 100% { 
        box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.4);
        transform: translate(50%, -50%) scale(1);
    }
    50% { 
        box-shadow: 0 0 0 10px rgba(102, 126, 234, 0);
        transform: translate(50%, -50%) scale(1.1);
    }
}

.progress-marker {
    position: absolute;
    top: -5px;
    transition: left 1.5s ease-in-out;
}

.marker-dot {
    width: 8px;
    height: 8px;
    background: white;
    border: 2px solid #2d3748;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

/* Metric Footer */
.metric-footer {
    border-top: 1px solid #f1f1f1;
    padding-top: 1rem;
}

.task-stats {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stat {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
}

.stat i.success { color: #48bb78; }
.stat i.primary { color: #4299e1; }
.stat i.danger { color: #f56565; }

/* Responsive Design */
@media (max-width: 768px) {
    .metrics-grid {
        grid-template-columns: 1fr;
        padding: 1rem;
    }
    
    .dashboard-header {
        padding: 1.5rem 1rem;
    }
    
    .header-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .title-section {
        flex-direction: column;
    }
    
    .metric-value {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .percentage {
        font-size: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate progress bars
    function animateProgressBars() {
        const progressFills = document.querySelectorAll('.progress-fill');
        
        progressFills.forEach(fill => {
            const percentage = fill.getAttribute('data-percentage');
            const progressText = fill.closest('.progress-container').querySelector('.progress-text');
            const percentageElement = fill.closest('.metric-card').querySelector('.percentage');
            
            // Reset to 0 for animation
            fill.style.width = '0%';
            progressText.textContent = '0%';
            
            // Animate to actual percentage
            setTimeout(() => {
                let current = 0;
                const target = parseInt(percentage);
                const duration = 1500; // 1.5 seconds
                const increment = target / (duration / 16); // 60fps
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    
                    fill.style.width = current + '%';
                    progressText.textContent = Math.round(current) + '%';
                    
                    // Update percentage element with counting animation
                    if (percentageElement) {
                        percentageElement.textContent = Math.round(current) + '%';
                    }
                    
                }, 16);
                
            }, 500); // Small delay before starting
        });
    }
    
    // Initialize animations
    animateProgressBars();
    
    // Add hover effects
    const metricCards = document.querySelectorAll('.metric-card');
    metricCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Simulate real-time updates (optional - for demo purposes)
    setInterval(() => {
        // You can add real-time update logic here
        // For now, we'll just add a subtle pulse effect
        metricCards.forEach(card => {
            card.style.boxShadow = '0 15px 35px rgba(0,0,0,0.1)';
            setTimeout(() => {
                card.style.boxShadow = '0 8px 25px rgba(0,0,0,0.1)';
            }, 300);
        });
    }, 5000);
});
</script>




{{-- Current Month Salary Card --}}

</main>


   

@endsection
       
</body>
</html>


