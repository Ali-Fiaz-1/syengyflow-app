<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class=" font-sans">
@extends('dashboard-sidebar')

@section('title', 'Employee Management')

@section('content')
    <!-- Container -->
    <div class="max-w-6xl mx-auto p-6 md:p-10">
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">

            <!-- Header -->
            <div class="bg-gray-900 text-white flex justify-between items-center px-6 py-4">
                <h2 class="text-xl font-semibold flex items-center gap-2">
                    <i class="fas fa-user-edit text-blue-400"></i> Edit Employee Details
                </h2>
                <a href="{{ route('employee.index') }}" class="bg-white text-gray-800 text-sm font-medium px-3 py-1.5 rounded-md shadow hover:bg-gray-100 transition">
                    ← Back
                </a>
            </div>

            <!-- Form -->
            <form action="{{ route('employee.update', $employee->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
                @csrf
                @method('PUT')

                <!-- Employee Info -->
                <section>
                    <h3 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-6 flex items-center gap-2">
                        <i class="fas fa-id-card text-blue-500"></i> Employee Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Employee Name</label>
                            <input type="text" name="employee_name" value="{{ old('employee_name', $employee->employee_name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                            <input type="text" name="department" value="{{ old('department', $employee->department) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cell Number</label>
                            <input type="text" name="cell_number" value="{{ old('cell_number', $employee->cell_number) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Current Location</label>
                            <input type="text" name="current_location" value="{{ old('current_location', $employee->current_location) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Permanent Location</label>
                            <input type="text" name="permanent_location" value="{{ old('permanent_location', $employee->permanent_location) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                    </div>
                </section>

                <!-- Bank Info -->
                <section>
                    <h3 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-6 flex items-center gap-2">
                        <i class="fas fa-piggy-bank text-green-500"></i> Bank Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Title</label>
                            <input type="text" name="account_title" value="{{ old('account_title', $employee->account_title) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                            <input type="text" name="account_number" value="{{ old('account_number', $employee->account_number) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">IBAN</label>
                            <input type="text" name="iban" value="{{ old('iban', $employee->iban) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        </div>
                    </div>
                </section>

                <!-- Emergency Contact -->
                <section>
                    <h3 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-6 flex items-center gap-2">
                        <i class="fas fa-phone-volume text-red-500"></i> Emergency Contact
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                            <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Relation</label>
                            <input type="text" name="emergency_relation" value="{{ old('emergency_relation', $employee->emergency_relation) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cell Number</label>
                            <input type="text" name="emergency_cell_number" value="{{ old('emergency_cell_number', $employee->emergency_cell_number) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-red-500 focus:outline-none">
                        </div>
                    </div>
                </section>

                <!-- Uploads -->
                <section>
                    <h3 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-6 flex items-center gap-2">
                        <i class="fas fa-file-upload text-indigo-500"></i> Uploads
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Employee Image -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Employee Image</label>
                            <input type="file" name="employee_image" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                            @if($employee->employee_image_path)
                                <img src="{{ asset('storage/' . $employee->employee_image_path) }}" class="mt-3 w-28 h-28 object-cover rounded-lg border">
                            @endif
                        </div>

                        <!-- CNIC Front -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">CNIC Front</label>
                            <input type="file" name="cnic_front" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                            @if($employee->cnic_front_path)
                                <img src="{{ asset('storage/' . $employee->cnic_front_path) }}" class="mt-3 w-28 h-28 object-cover rounded-lg border">
                            @endif
                        </div>

                        <!-- CNIC Back -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">CNIC Back</label>
                            <input type="file" name="cnic_back" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                            @if($employee->cnic_back_path)
                                <img src="{{ asset('storage/' . $employee->cnic_back_path) }}" class="mt-3 w-28 h-28 object-cover rounded-lg border">
                            @endif
                        </div>

                        <!-- Emergency CNIC Front -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Emergency CNIC Front</label>
                            <input type="file" name="emergency_cnic_front" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                            @if($employee->emergency_cnic_front_path)
                                <img src="{{ asset('storage/' . $employee->emergency_cnic_front_path) }}" class="mt-3 w-28 h-28 object-cover rounded-lg border">
                            @endif
                        </div>

                        <!-- Emergency CNIC Back -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Emergency CNIC Back</label>
                            <input type="file" name="emergency_cnic_back" class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-50">
                            @if($employee->emergency_cnic_back_path)
                                <img src="{{ asset('storage/' . $employee->emergency_cnic_back_path) }}" class="mt-3 w-28 h-28 object-cover rounded-lg border">
                            @endif
                        </div>
                    </div>
                </section>

                <!-- Submit -->
                <div class="text-right">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold shadow transition duration-300">
                        <i class="fas fa-save mr-2"></i> Update Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
</body>
</html>
