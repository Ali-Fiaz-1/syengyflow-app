<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            // ===========================
            //  User Management
            // ===========================
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',

            // ===========================
            //  Role Management
            // ===========================
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',

            // ===========================
            //  Product Management
            // ===========================
            'product-list',
            'product-create',
            'product-edit',
            'product-delete',

            // ===========================
            //  Salary Slip Management
            // ===========================
            'slip-list',
            'slip-create',
            'slip-edit',
            'slip-delete',
            'slip-view-pdf',
            'allUsers',

            // ===========================
            //  Expense Management
            // ===========================
            'expense-list',
            'expense-create',
            'expense-edit',
            'expense-delete',
            'expense-approve',
            'expense-reject',
            'expense-export',

            // ===========================
            //  Employee Management
            // ===========================
            'employee-list',
            'employee-create',
            'employee-edit',
            'employee-delete',
            'employee-details-view',
            'employee-details-edit',
            'employee-image-edit',

            // ===========================
            //  Leave Management
            // ===========================
            'leave-list',
            'leave-create',
            'leave-approve',
            'leave-reject',
            'leave-balance-view',

            // ===========================
            //  Invoice Management
            // ===========================
            'invoice-list',
            'invoice-create',
            'invoice-edit',
            'invoice-delete',
            'invoice-approve',
            'invoice-reject',
            'invoice-download',

            // ===========================
            //  Purchase Order Management
            // ===========================
            'purchase-list',
            'purchase-create',
            'purchase-edit',
            'purchase-delete',
            'purchase-approve',
            'purchase-reject',

            // ===========================
            //  Target Management
            // ===========================
            'target-list',
            'target-create',
            'target-edit',
            'target-delete',
            'target-view-own',

            // ===========================
            // Attendance Management
            // ===========================
            'attendance-list',
            'attendance-create',
            'attendance-edit',
            'attendance-delete',
            'attendance-view-own',

            // ===========================
            //  Designation & Skill
            // ===========================
            'designation-list',
            'designation-create',
            'designation-edit',
            'designation-delete',
            'designation-view-own',

            // ===========================
            // Performance Management
            // ===========================
            'performance-list',
            'performance-view-own',
            'performance-best',

            // ===========================
            //  Evaluation Management
            // ===========================
            'evaluation-list',
            'evaluation-create',
            'evaluation-edit',
            'evaluation-delete',
            'evaluation-view-own',

            // ===========================
            //  Salesman Tasks
            // ===========================
            'task-list',
            'task-create',
            'task-edit',
            'task-delete',
            'task-approve',
            'task-progress',

            // ===========================
            //  Snake Game (fun feature)
            // ===========================
            'snake-play',
            'snake-save-score',
            'snake-view-leaderboard',
            'snake-view-stats',

            // ===========================
            // Admin / Dashboard
            // ===========================
            'dashboard-view',
            'dashboard-summary',
            'dashboard-departments',
               'all-routes',

   // ===========================
            //  Expense Permissions
            // ===========================
            'expense-oes',
            'expense-ott',
            'expense-at',
            'expense-ot',
            'expense-otr',

            // ===========================
            //  Invoice Permissions
            // ===========================
            'invoice-oes',
            'invoice-ott',
            'invoice-at',
            'invoice-ot',
            'invoice-otr',
                // -------- All Department Access --------

            'employee-oes',
'employee-ott',
'employee-at',
'employee-ot',
'employee-otr',
'employee-form-view',

'purchaseorder-oes',
            'purchaseorder-ott',
            'purchaseorder-at',
            'purchaseorder-ot',
            'purchaseorder-otr',
                // -------- All Department Access --------

            'salesman-oes-users',
            'salesman-ott-users',
            'salesman-at-users',
            'salesman-ot-users',
            'salesman-otr-users',
            'salesman-all-users', 
            
    // -------- All Department Access --------
    'department-list', 
    'purchase-department-list',
    'invoice-department-list',
    'expense-department-list',
'Division-Team-Lead',
'Team-Lead',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
                // Role find karen (example: Division Team Lead role)
$role = Role::firstOrCreate(['name' => 'Division Team Lead', 'guard_name' => 'web']);

// Permissions assign karen
$role->givePermissionTo(['Division-Team-Lead', 'Team-Lead']);
            ]);
        }
    }
}
