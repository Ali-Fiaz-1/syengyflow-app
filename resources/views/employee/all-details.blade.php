{{-- resources/views/employee/all-details.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Employee Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-7xl mx-auto py-10 px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-blue-600">All Employee Details</h1>
            <a href="{{ route('home') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                🏠 Back to Home
            </a>
        </div>

        <div class="overflow-x-auto bg-white shadow-lg rounded-lg">
            <table class="min-w-full border border-gray-200 divide-y divide-gray-200">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold">#</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Employee Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Department</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Cell Number</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Current Location</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Permanent Location</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Date of Birth</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Bank Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Account Title</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Account Number</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">IBAN</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Employee Image</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">CNIC Front</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">CNIC Back</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Emergency Contact</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Emergency Relation</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Emergency CNIC Front</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Emergency CNIC Back</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold">Emergency Cell</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($employees as $index => $employee)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-700">{{ $index + 1 }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->employee_name }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->department }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->cell_number }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->current_location }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->permanent_location }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->date_of_birth }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->bank_name }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->account_title }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->account_number }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->iban }}</td>
                            <td class="px-6 py-3">
                                @if($employee->employee_image_path)
                                    <img src="{{ asset('storage/' . $employee->employee_image_path) }}" 
                                         alt="Employee Image" 
                                         class="w-12 h-12 object-cover rounded-full border border-gray-300">
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                @if($employee->cnic_front_path)
                                    <img src="{{ asset('storage/' . $employee->cnic_front_path) }}" 
                                         alt="CNIC Front" 
                                         class="w-12 h-12 object-cover border border-gray-300">
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                @if($employee->cnic_back_path)
                                    <img src="{{ asset('storage/' . $employee->cnic_back_path) }}" 
                                         alt="CNIC Back" 
                                         class="w-12 h-12 object-cover border border-gray-300">
                                @endif
                            </td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->emergency_contact_name }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->emergency_relation }}</td>
                            <td class="px-6 py-3">
                                @if($employee->emergency_cnic_front_path)
                                    <img src="{{ asset('storage/' . $employee->emergency_cnic_front_path) }}" 
                                         alt="Emergency CNIC Front" 
                                         class="w-12 h-12 object-cover border border-gray-300">
                                @endif
                            </td>
                            <td class="px-6 py-3">
                                @if($employee->emergency_cnic_back_path)
                                    <img src="{{ asset('storage/' . $employee->emergency_cnic_back_path) }}" 
                                         alt="Emergency CNIC Back" 
                                         class="w-12 h-12 object-cover border border-gray-300">
                                @endif
                            </td>
                            <td class="px-6 py-3 text-gray-700">{{ $employee->emergency_cell_number }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="19" class="px-6 py-3 text-center text-gray-500">No employee details found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
