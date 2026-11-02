<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reject Leave Application</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-6 text-center text-red-600">Reject Leave Application</h2>

            <div class="mb-6 p-4 bg-gray-50 rounded-md">
                <h3 class="font-bold text-gray-800">Application Details:</h3>
                <p><strong>Employee:</strong> {{ $leave->employee_name }} ({{ $leave->employee_email }})</p>
                <p><strong>Department:</strong> {{ $leave->department }}</p>
                <p><strong>Leave Type:</strong> {{ ucfirst($leave->leave_type) }}</p>
                <p><strong>Dates:</strong> {{ $leave->start_date->format('M d, Y') }} - {{ $leave->end_date->format('M d, Y') }}</p>
                <p><strong>Total Days:</strong> {{ $leave->total_days }}</p>
                <p><strong>Reason:</strong> {{ $leave->reason }}</p>
                
                @if($leave->attachment)
                <p><strong>Attachment:</strong> 
                    <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" 
                       class="text-blue-600 hover:text-blue-800">
                        View Document
                    </a>
                </p>
                @endif
            </div>

            <form action="{{ route('leave.reject', $leave->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="admin_remarks">
                        Reason for Rejection *
                    </label>
                    <textarea name="admin_remarks" id="admin_remarks" rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                              placeholder="Please provide reason for rejecting this leave application..."
                              required></textarea>
                    @error('admin_remarks')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between items-center">
                    <a href="{{ url('/leave/applications') }}" 
                       class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Back to List
                    </a>
                    
                    <button type="submit" 
                            class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>