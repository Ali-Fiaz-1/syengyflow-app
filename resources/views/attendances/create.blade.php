


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ' Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="max-w-5xl mx-auto bg-white shadow-xl rounded-2xl p-10 mt-10 border border-gray-100">
  <!-- Header -->
  <div class="flex items-center justify-between mb-8 border-b pb-4">
    <h2 class="text-2xl font-semibold text-gray-800 flex items-center gap-3">
      <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
      Create Attendance Report
    </h2>
  </div>

  <!-- Form -->
  @include('ai-form-helper', ['formType' => 'attendance'])
  <form action="{{ route('attendances.store') }}" method="POST" class="space-y-8">
    @csrf

    <!-- Employee Selection -->
    <div>
      <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Select Employee *</label>
      <select name="user_id" id="user_id" required
        class="w-full px-4 py-3 rounded-xl border border-gray-300 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 hover:bg-white transition-all">
        <option value="">Choose...</option>
        @foreach($users as $user)
          <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
        @endforeach
      </select>
    </div>

    <!-- Employee Info (auto-filled) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Employee ID</label>
        <input type="text" id="employee_id" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-100" readonly>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
        <input type="text" id="employee_name" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-100" readonly>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Division</label>
        <input type="text" id="employee_division" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-100" readonly>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Department</label>
        <input type="text" id="employee_department" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-100" readonly>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Basic Salary (PKR)</label>
        <input type="text" id="employee_salary" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-gray-100" readonly>
      </div>
    </div>

    <!-- 📅 New Date Fields -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
      <div>
        <label for="attendance_date" class="block text-sm font-medium text-gray-700 mb-2">Attendance Date</label>
        <input type="date" name="attendance_date" id="attendance_date" value="{{ date('Y-m-d') }}"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>

      <div>
        <label for="month" class="block text-sm font-medium text-gray-700 mb-2">Month</label>
        <select name="month" id="month"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
          <option value="">Select Month</option>
          @foreach ([
              'January', 'February', 'March', 'April', 'May', 'June',
              'July', 'August', 'September', 'October', 'November', 'December'
          ] as $m)
            <option value="{{ $m }}" {{ $m == date('F') ? 'selected' : '' }}>{{ $m }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label for="year" class="block text-sm font-medium text-gray-700 mb-2">Year</label>
        <input type="number" name="year" id="year" value="{{ date('Y') }}"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>
    </div>

    <!-- 📄 Raw Logs Input (AI integration) -->
    <div class="border-t pt-4">
      <label for="checkin_logs" class="block text-sm font-medium text-gray-700 mb-2">Raw Check-In Logs / Text (AI Parser)</label>
      <div class="relative">
        <textarea name="checkin_logs" id="checkin_logs" rows="5"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 text-gray-700 bg-gray-50 hover:bg-white transition-all text-sm font-mono"
          placeholder="Paste check-in log lines here...&#10;e.g. 2026-06-29 09:35 - check-in from IP 185.22.41.99 (Unusual Location)&#10;e.g. 2026-06-30 09:05 - check-in from IP 192.168.1.5 (Office)"></textarea>
        
        <button type="button" onclick="triggerAIScanLogs()"
          class="absolute bottom-3 right-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-2 px-4 rounded-xl shadow-md text-xs flex items-center gap-2 transition-all">
          <i class="fas fa-wand-magic-sparkles"></i> AI Scan Logs
        </button>
      </div>
      
      <!-- Anomaly notification box -->
      <div id="ai-anomalies-box" class="mt-3 hidden p-4 bg-amber-50 border border-amber-200 rounded-xl text-amber-800 text-xs">
        <div class="flex items-center gap-2 font-semibold mb-1">
          <i class="fas fa-exclamation-triangle"></i> AI Anomalies & Patterns Flagged:
        </div>
        <ul id="ai-anomalies-list" class="list-disc list-inside space-y-1"></ul>
      </div>
    </div>

    <!-- Row 1 -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
      <div>
        <label for="total_working_days" class="block text-sm font-medium text-gray-700 mb-2">Total Working Days</label>
        <input type="number" name="total_working_days" id="total_working_days" required
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>

      <div>
        <label for="on_time_days" class="block text-sm font-medium text-gray-700 mb-2">On Time Days</label>
        <input type="number" name="on_time_days" id="on_time_days" required
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>

      <div>
        <label for="late_less_15" class="block text-sm font-medium text-gray-700 mb-2">Late &lt; 15min</label>
        <input type="number" name="late_less_15" id="late_less_15" required
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>

      <div>
        <label for="late_more_15" class="block text-sm font-medium text-gray-700 mb-2">Late &gt; 15min</label>
        <input type="number" name="late_more_15" id="late_more_15" required
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>
    </div>

    <!-- Row 2 -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <label for="absent_days" class="block text-sm font-medium text-gray-700 mb-2">Absent Days</label>
        <input type="number" name="absent_days" id="absent_days" required
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all">
      </div>

      <div>
        <label for="deduction_remarks" class="block text-sm font-medium text-gray-700 mb-2">AI Salary Deduction Remarks (Editable)</label>
        <textarea name="deduction_remarks" id="deduction_remarks" rows="2"
          class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-700 bg-gray-50 hover:bg-white transition-all"
          placeholder="System drafted deductions details will be visible here..."></textarea>
      </div>
    </div>

    <!-- Submit Button -->
    <div class="pt-4">
      <button type="submit"
        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3.5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300">
        Save Attendance Report
      </button>
    </div>
  </form>
</div>

<script>
document.getElementById('user_id').addEventListener('change', function() {
  const userId = this.value;
  if (!userId) return;

  fetch(`/get-employee/${userId}`)
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        alert(data.error);
        return;
      }

      document.getElementById('employee_id').value = data.employee_id || '';
      document.getElementById('employee_name').value = data.name || '';
      document.getElementById('employee_division').value = data.division || '';
      document.getElementById('employee_department').value = data.department || '';
      document.getElementById('employee_salary').value = data.basic_salary || '';
    })
    .catch(error => console.error('Error fetching employee data:', error));
});

function triggerAIScanLogs() {
  const logs = document.getElementById('checkin_logs').value.trim();
  if (!logs) {
      alert('Please paste some check-in logs first.');
      return;
  }
  
  const btn = document.querySelector('button[onclick="triggerAIScanLogs()"]');
  const origText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Scan...';

  fetch('/api/ai/parse-attendance-logs', {
      method: 'POST',
      headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ logs: logs })
  })
  .then(res => res.json())
  .then(response => {
      btn.disabled = false;
      btn.innerHTML = origText;

      if (response.success && response.data) {
          const data = response.data;
          
          document.getElementById('total_working_days').value = data.total_working_days;
          document.getElementById('on_time_days').value = data.on_time_days;
          document.getElementById('late_less_15').value = data.late_less_15;
          document.getElementById('late_more_15').value = data.late_more_15;
          document.getElementById('absent_days').value = data.absent_days;
          document.getElementById('deduction_remarks').value = data.deduction_remarks;

          const inputs = ['total_working_days', 'on_time_days', 'late_less_15', 'late_more_15', 'absent_days', 'deduction_remarks'];
          inputs.forEach(id => {
              const el = document.getElementById(id);
              if (el) {
                  el.style.transition = 'background-color 0.5s';
                  el.style.backgroundColor = '#f3e8ff';
                  setTimeout(() => el.style.backgroundColor = '', 1500);
              }
          });

          const anomaliesBox = document.getElementById('ai-anomalies-box');
          const listEl = document.getElementById('ai-anomalies-list');
          listEl.innerHTML = '';
          
          const allFlags = [...data.anomalies.map(a => a.description), ...data.patterns];
          
          if (allFlags.length > 0) {
              anomaliesBox.classList.remove('hidden');
              allFlags.forEach(txt => {
                  const li = document.createElement('li');
                  li.innerText = txt;
                  listEl.appendChild(li);
              });
          } else {
              anomaliesBox.classList.add('hidden');
          }
      }
  })
  .catch(err => {
      btn.disabled = false;
      btn.innerHTML = origText;
      console.error(err);
      alert('Failed parsing attendance logs.');
  });
}
</script>

@endsection




