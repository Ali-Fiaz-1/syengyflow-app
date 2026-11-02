<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Font Awesome Icons CDN -->
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-uC2bVZ7bAJpU4w1ZVxTqk3F/fiU5dy2X6+FZL2ph9Y9V6q+K8sQyojxKIFgJqUVn3qL7vScH9XYM1f3U0Qh5mQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
/>

@extends('dashboard-sidebar')

@section('title', 'Employee Management')

@section('content')

    @if(session('success'))
        <div class="flex items-center bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-md rounded-lg" role="alert">
            <i class="fas fa-check-circle mr-3 text-xl"></i>
            <p class="font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow-xl rounded-xl overflow-hidden">
            
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-users mr-3 text-indigo-600"></i> Employee Management
                </h2>
                @can('create', App\Models\Employee::class)
                    <a href="{{ route('employee.details.form') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i> Add New Employee
                    </a>
                @endcan
            </div>

            <div class="p-6">


                <div class="overflow-x-auto shadow-md sm:rounded-lg border border-gray-200">
                    @if($employees->count() > 0)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-3/12">Employee Name</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">Department</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">Contact</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">User ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($employees as $index => $employee)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $employee->employee_name }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $employee->department }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $employee->cell_number }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $employee->user_id ?? 'N/A' }}
                                            @if($employee->user_id == Auth::id())
                                                <span class="ml-1 text-xs font-semibold text-green-600 bg-green-100 px-2 py-0.5 rounded-full">(You)</span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                
                                                @can('employee-details-view')
                                                   <a href="{{ route('employee.details.all') }}" 
   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
   👥 View All Employee Details
</a>

                                                @endcan

                                                @can('employee-edit')
                                                    <a href="{{ route('employee.edit', $employee->id) }}"
                                                        class="text-yellow-600 hover:text-yellow-800 p-2 rounded-md transition duration-150 ease-in-out hover:bg-yellow-50 border border-yellow-100"
                                                        title="Edit Employee">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan

                                                @can('employee-delete')
                                                    <form action="{{ route('employee.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee? This action cannot be undone.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-600 hover:text-red-800 p-2 rounded-md transition duration-150 ease-in-out hover:bg-red-50 border border-red-100"
                                                            title="Delete Employee">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                @endcan

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center text-gray-500 py-12 bg-white">
                            <i class="fas fa-users-slash text-5xl text-gray-300 mb-4"></i>
                            <p class="text-xl font-semibold mb-2">No Employees Recorded</p>
                            <p class="text-md">It looks like your employee list is empty. Click "Add New Employee" to get started.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection