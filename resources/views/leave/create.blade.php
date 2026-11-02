<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    
              @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')

        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Leave Application Form</h2>
            @include('ai-form-helper', ['formType' => 'leave'])

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('leave.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="employee_name">
                            Employee Name *
                        </label>
                        <input type="text" name="employee_name" id="employee_name" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('employee_name') }}" required>
                        @error('employee_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="employee_email">
                            Employee Email *
                        </label>
                        <input type="email" name="employee_email" id="employee_email" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('employee_email') }}" required>
                        @error('employee_email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="department">
                        Department *
                    </label>
                    <input type="text" name="department" id="department" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           value="{{ old('department') }}" required>
                    @error('department')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="leave_type">
                        Leave Type *
                    </label>
                    <select name="leave_type" id="leave_type" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select Leave Type</option>
                        <option value="sick" {{ old('leave_type') == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                        <option value="casual" {{ old('leave_type') == 'casual' ? 'selected' : '' }}>Casual Leave</option>
                        <option value="maternity" {{ old('leave_type') == 'maternity' ? 'selected' : '' }}>Maternity Leave</option>
                        <option value="other" {{ old('leave_type') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('leave_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="reason">
                        Reason for Leave *
                    </label>
                    <textarea name="reason" id="reason" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="start_date">
                            Start Date *
                        </label>
                        <input type="date" name="start_date" id="start_date" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('start_date') }}" required>
                        @error('start_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="end_date">
                            End Date *
                        </label>
                        <input type="date" name="end_date" id="end_date" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               value="{{ old('end_date') }}" required>
                        @error('end_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="total_days">
                        How Many Leaves? *
                    </label>
                    <select name="total_days" id="total_days" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Select Number of Days</option>
                        <option value="1" {{ old('total_days') == '1' ? 'selected' : '' }}>1 Day</option>
                        <option value="2" {{ old('total_days') == '2' ? 'selected' : '' }}>2 Days</option>
                        <option value="3" {{ old('total_days') == '3' ? 'selected' : '' }}>3 Days</option>
                        <option value="other" {{ old('total_days') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('total_days')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="custom_days_container" class="mb-4 hidden">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="custom_days">
                        Enter Number of Days *
                    </label>
                    <input type="number" name="custom_days" id="custom_days" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           min="1" value="{{ old('custom_days') }}">
                </div>

                <div id="attachment_container" class="mb-4 hidden">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="attachment">
                        Attachment (PDF, JPG, PNG) *
                    </label>
                    <input type="file" name="attachment" id="attachment" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           accept=".pdf,.jpg,.jpeg,.png">
                    <p class="text-sm text-gray-600 mt-1">Required for leaves more than 1 day</p>
                    @error('attachment')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4 p-4 bg-blue-50 rounded-md">
                    <h3 class="font-bold text-blue-800">Leave Balance Information</h3>
                    <div id="leave_balance_info" class="mt-2">
                        <p class="text-sm text-gray-600">Enter your email and check leave balance</p>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <button type="button" onclick="checkLeaveBalance()" 
                            class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Check Leave Balance
                    </button>
                    
                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Submit Leave Application
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('total_days').addEventListener('change', function() {
            const selectedValue = this.value;
            const customContainer = document.getElementById('custom_days_container');
            const attachmentContainer = document.getElementById('attachment_container');
            const customDaysInput = document.getElementById('custom_days');

            if (selectedValue === 'other') {
                customContainer.classList.remove('hidden');
                customDaysInput.required = true;
            } else {
                customContainer.classList.add('hidden');
                customDaysInput.required = false;
                customDaysInput.value = '';
            }

            if (selectedValue === '1') {
                attachmentContainer.classList.add('hidden');
                document.getElementById('attachment').required = false;
            } else if (selectedValue !== '' && selectedValue !== 'other') {
                attachmentContainer.classList.remove('hidden');
                document.getElementById('attachment').required = true;
            } else if (selectedValue === 'other') {
                attachmentContainer.classList.remove('hidden');
                document.getElementById('attachment').required = true;
            } else {
                attachmentContainer.classList.add('hidden');
                document.getElementById('attachment').required = false;
            }
        });

        document.getElementById('custom_days').addEventListener('input', function() {
            if (this.value > 1) {
                document.getElementById('attachment_container').classList.remove('hidden');
                document.getElementById('attachment').required = true;
            } else {
                document.getElementById('attachment_container').classList.add('hidden');
                document.getElementById('attachment').required = false;
            }
        });

        function checkLeaveBalance() {
            const email = document.getElementById('employee_email').value;
            
            if (!email) {
                alert('Please enter your email first');
                return;
            }

            fetch(`/leave-balance/${encodeURIComponent(email)}`)
                .then(response => response.json())
                .then(data => {
                    const balanceInfo = document.getElementById('leave_balance_info');
                    balanceInfo.innerHTML = `
                        <p class="text-sm"><strong>Total Leaves:</strong> ${data.total_leaves}</p>
                        <p class="text-sm"><strong>Used Leaves:</strong> ${data.used_leaves}</p>
                        <p class="text-sm"><strong>Remaining Leaves:</strong> ${data.remaining_leaves}</p>
                    `;
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error checking leave balance');
                });
        }

        // Set minimum date to today for date inputs
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('start_date').min = today;
        document.getElementById('end_date').min = today;
    </script>
@endsection
  
</body>
</html>

