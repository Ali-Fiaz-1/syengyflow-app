


<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'syergyflow  Dashboard')</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>

@extends('dashboard-sidebar')

@section('title', 'Purchase Orders by Department')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10">
  <div class="bg-white dark:bg-gray-900 shadow-xl rounded-2xl border border-gray-200 dark:border-gray-700">
    
    <!-- Header -->
    <div class="flex justify-between items-center bg-gray-800 text-white px-6 py-4 rounded-t-2xl">
      <h2 class="text-lg font-semibold flex items-center gap-2">
        <i class="fas fa-user-shield"></i>
        Create New Role
      </h2>
      <a href="{{ route('roles.index') }}" 
         class="bg-gray-100 hover:bg-gray-200 text-gray-900 px-3 py-1.5 rounded-md text-sm font-medium transition">
        <i class="fas fa-arrow-left mr-1"></i> Back
      </a>
    </div>

    <!-- Body -->
    <div class="p-8">
      <form action="{{ route('roles.store') }}" method="POST" class="space-y-8">
        @csrf

        <!-- Role Name -->
        <div>
          <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Role Name:</label>
          <input type="text" id="name" name="name" placeholder="Enter role name"
                 class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none dark:bg-gray-800 dark:text-white" required>
        </div>

        <!-- Permissions Section -->
        <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
          <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-6">Assign Permissions</h3>

          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
          @php
$groupedPermissions = [
    'User Management' => [
        'user-list','user-create','user-edit','user-delete'
    ],
    'Role Management' => [
        'role-list','role-create','role-edit','role-delete'
    ],
    'Product Management' => [
        'product-list','product-create','product-edit','product-delete'
    ],
   'Salary Slip Management' => [
    'slip-list',
    'slip-create',
    'slip-edit',
    'slip-delete',
    'allUsers',
    'slip-view-pdf'   // <-- make sure no stray comma or quote here
],

    'Expense Management' => [
        'expense-list','expense-create','expense-edit','expense-delete',
        'expense-approve','expense-reject','expense-export'
    ],
    'Employee Management' => [
        'employee-list','employee-create','employee-edit','employee-delete',
        'employee-details-view','employee-details-edit','employee-image-edit'
    ],
    'Leave Management' => [
        'leave-list','leave-create','leave-approve','leave-reject','leave-balance-view'
    ],
    'Invoice Management' => [
        'invoice-list','invoice-create','invoice-edit','invoice-delete',
        'invoice-approve','invoice-reject','invoice-download'
    ],
    'Purchase Orders' => [
        'purchase-list','purchase-create','purchase-edit','purchase-delete',
        'purchase-approve','purchase-reject'
    ],
    'Target Management' => [
        'target-list','target-create','target-edit','target-delete','target-view-own'
    ],
    'Attendance Management' => [
        'attendance-list','attendance-create','attendance-edit','attendance-delete','attendance-view-own'
    ],
    'Designation & Skills' => [
        'designation-list','designation-create','designation-edit','designation-delete','designation-view-own'
    ],
    'Performance Management' => [
        'performance-list','performance-view-own','performance-best'
    ],
    'Evaluation Management' => [
        'evaluation-list','evaluation-create','evaluation-edit','evaluation-delete','evaluation-view-own'
    ],
    'Salesman Tasks' => [
        'task-list','task-create','task-edit','task-delete','task-approve','task-progress'
    ],
    'Fun & Extras' => [
        'snake-play','snake-save-score','snake-view-leaderboard','snake-view-stats'
    ],
    'Dashboard Access' => [
        'dashboard-view','dashboard-summary','dashboard-departments','all-routes'
    ],
    'Department Management' => [
        'department-list','purchase-department-list','invoice-department-list','expense-department-list'
    ],

    // ===========================
    // Division Team Lead Permissions
    // ===========================
    'Division Team Lead - Expense' => [
   
        'expense-oes',
        'expense-ott',
        'expense-at',
        'expense-ot',
        'expense-otr',
    ],
       'Select Team Member' => [
    'Division-Team-Lead',
    'Team-Lead',
       
    ],
    'Division Team Lead - Invoice' => [
        'invoice-oes',
        'invoice-ott',
        'invoice-at',
        'invoice-ot',
        'invoice-otr',
    ],
    'Division Team Lead - Employee' => [
        'employee-oes',
        'employee-ott',
        'employee-at',
        'employee-ot',
        'employee-otr',
    ],
    'Division Team Lead - Purchase Order' => [
        'purchaseorder-oes',
        'purchaseorder-ott',
        'purchaseorder-at',
        'purchaseorder-ot',
        'purchaseorder-otr',
    ],
    'Division Team Lead - Salesman Users' => [
        'salesman-oes-users',
        'salesman-ott-users',
        'salesman-at-users',
        'salesman-ot-users',
        'salesman-otr-users',
    ],
    
    
];
@endphp


            @foreach ($groupedPermissions as $category => $permissionNames)
              <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center mb-2">
                  <h4 class="font-semibold text-indigo-600 dark:text-indigo-400 text-sm flex items-center gap-2">
                    <i class="fas fa-folder"></i> {{ $category }}
                  </h4>
                  <label class="text-xs text-gray-600 dark:text-gray-400 flex items-center gap-1">
                    <input type="checkbox" class="select-all rounded border-gray-300 dark:border-gray-600" id="checkAll_{{ Str::slug($category) }}">
                    Select All
                  </label>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700 my-2"></div>
                <div class="space-y-2">
                  @foreach ($permissions->whereIn('name', $permissionNames) as $permission)
                    <label class="flex items-center text-sm text-gray-700 dark:text-gray-300 gap-2">
                      <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                             id="perm_{{ $permission->id }}" 
                             class="perm_{{ Str::slug($category) }} rounded border-gray-300 dark:border-gray-600 focus:ring-indigo-500">
                      {{ ucfirst(str_replace('-', ' ', $permission->name)) }}
                    </label>
                  @endforeach
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-center pt-6">
          <button type="submit" 
                  class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-2.5 rounded-lg font-medium shadow transition">
            <i class="fas fa-save mr-2"></i> Create Role
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Select All JS -->
<script>
  document.querySelectorAll('.select-all').forEach(selectAll => {
    selectAll.addEventListener('change', function() {
      const category = this.id.replace('checkAll_', '');
      const checkboxes = document.querySelectorAll('.perm_' + category);
      checkboxes.forEach(cb => cb.checked = this.checked);
    });
  });
</script>


@endsection




