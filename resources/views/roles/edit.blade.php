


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

<section class="min-h-screen bg-gray-100 py-10 px-4">
  <div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl overflow-hidden">
    <!-- Header -->
    <div class="flex items-center justify-between bg-gradient-to-r from-blue-700 to-blue-500 text-white px-6 py-4">
      <h2 class="text-xl font-semibold flex items-center gap-2">
        <i class="fas fa-user-shield"></i> Edit Role
      </h2>
      <a href="{{ route('roles.index') }}"
         class="bg-white text-blue-600 font-medium px-4 py-2 rounded-lg hover:bg-blue-50 transition-all">
        <i class="fas fa-arrow-left"></i> Back
      </a>
    </div>

    <!-- Form -->
    <div class="p-6 bg-gray-50">
      <form action="{{ route('roles.update', $role->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Role Name -->
        <div>
          <label for="name" class="block font-semibold text-gray-700 mb-2">Role Name:</label>
          <input type="text" id="name" name="name" value="{{ $role->name }}" required
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>

        <!-- Permissions -->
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

        <div>
          <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-lock"></i> Assign Permissions
          </h3>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($groupedPermissions as $category => $permissionNames)
              <div class="bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition p-4">
                <div class="flex justify-between items-center mb-3">
                  <h4 class="font-semibold text-blue-700 flex items-center gap-2">
                    <i class="fas fa-folder-open"></i> {{ $category }}
                  </h4>
                  <div class="flex items-center space-x-2">
                    <input type="checkbox" id="checkAll_{{ Str::slug($category) }}"
                           class="select-all w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label class="text-sm text-gray-500">All</label>
                  </div>
                </div>

                <div class="max-h-56 overflow-y-auto space-y-2">
                  @foreach ($permissions->whereIn('name', $permissionNames) as $permission)
                    <div class="flex items-center space-x-2">
                      <input type="checkbox"
                             id="perm_{{ $permission->id }}"
                             name="permissions[]"
                             value="{{ $permission->id }}"
                             class="perm_{{ Str::slug($category) }} w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                             {{ $role->permissions->contains($permission) ? 'checked' : '' }}>
                      <label for="perm_{{ $permission->id }}" class="text-gray-700 text-sm">
                        {{ ucwords(str_replace('-', ' ', $permission->name)) }}
                      </label>
                    </div>
                  @endforeach
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center pt-6">
          <button type="submit"
                  class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-all">
            <i class="fas fa-save mr-1"></i> Update Role
          </button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- Select All Script -->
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




