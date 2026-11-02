<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\EmployeeDetailController;
use App\Http\Controllers\EmployeeImageController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SalarySlipController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SessionVerifyController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SalesmanTaskController;
use Illuminate\Http\Request;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BiometricRegistrationController;
use App\Http\Controllers\DesignationSkillController;
use App\Http\Controllers\EmployeeEvaluationController;
use App\Http\Controllers\AdminPerformanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\SnakeGameController;
use App\Http\Controllers\AIFormController;
Route::get('/logo', function () {
    return response()->file(public_path('ocentr.png'));
});
Route::get('/get-employee/{id}', [App\Http\Controllers\UserController::class, 'getEmployee']);
Route::get('/get-attendance/{user_id}', [App\Http\Controllers\AttendanceController::class, 'getAttendance']);

Route::get('/users/oes', [SalesmanTaskController::class, 'oesUsers'])->name('users.oes');
Route::get('/users/ott', [SalesmanTaskController::class, 'ottUsers'])->name('users.ott');
Route::get('/users/ot', [SalesmanTaskController::class, 'otUsers'])->name('users.ot');
Route::get('/users/at', [SalesmanTaskController::class, 'atUsers'])->name('users.at');
Route::get('/users/otr', [SalesmanTaskController::class, 'otrUsers'])->name('users.otr');


Route::get('/employees/oes', [EmployeeDetailController::class, 'oesEmployees'])->name('employees.oes');
Route::get('/employees/ott', [EmployeeDetailController::class, 'ottEmployees'])->name('employees.ott');
Route::get('/employees/ot', [EmployeeDetailController::class, 'otEmployees'])->name('employees.ot');
Route::get('/employees/at', [EmployeeDetailController::class, 'atEmployees'])->name('employees.at');
Route::get('/employees/otr', [EmployeeDetailController::class, 'otrEmployees'])->name('employees.otr');


Route::get('/expenses/oes', [ExpenseController::class, 'oes'])->name('expenses.oes');
Route::get('/expenses/ott', [ExpenseController::class, 'ott'])->name('expenses.ott');
Route::get('/expenses/at', [ExpenseController::class, 'at'])->name('expenses.at');
Route::get('/expenses/ot', [ExpenseController::class, 'ot'])->name('expenses.ot');
Route::get('/expenses/otr', [ExpenseController::class, 'otr'])->name('expenses.otr');

Route::get('/purchase-orders/oes', [PurchaseOrderController::class, 'oes'])->name('purchase-orders.oes');
Route::get('/purchase-orders/ott', [PurchaseOrderController::class, 'ott'])->name('purchase-orders.ott');
Route::get('/purchase-orders/at', [PurchaseOrderController::class, 'at'])->name('purchase-orders.at');
Route::get('/purchase-orders/ot', [PurchaseOrderController::class, 'ot'])->name('purchase-orders.ot');
Route::get('/purchase-orders/otr', [PurchaseOrderController::class, 'otr'])->name('purchase-orders.otr');
// Snake Game Routes
Route::get('/expenses/ot', [ExpenseController::class, 'otDepartment'])->name('expenses.ot');

Route::get('/invoices/oes', [InvoiceController::class, 'oes'])->name('invoices.oes');
Route::get('/invoices/ott', [InvoiceController::class, 'ott'])->name('invoices.ott');
Route::get('/invoices/at', [InvoiceController::class, 'at'])->name('invoices.at');
Route::get('/invoices/ot', [InvoiceController::class, 'ot'])->name('invoices.ot');
Route::get('/invoices/otr', [InvoiceController::class, 'otr'])->name('invoices.otr');

// Team lead projects by department
Route::get('/invoices/{department}/teamlead-projects', [InvoiceController::class, 'teamLeadProjects'])
    ->name('invoices.teamleadprojects');
 

Route::middleware(['auth', 'web'])->group(function () {
    Route::get('/snake-game', [SnakeGameController::class, 'showGame'])->name('snake.game');
    Route::get('/games/snake', function() {
        return redirect()->route('snake.game');
    });
    
    // Score saving route - yeh important hai
    Route::post('/save-snake-score', [SnakeGameController::class, 'saveScore'])->name('snake.saveScore');
    
    // Leaderboard
    Route::get('/snake-leaderboard', [SnakeGameController::class, 'getLeaderboard'])->name('snake.leaderboard');
    
    // User stats
    Route::get('/user-snake-stats', [SnakeGameController::class, 'getUserStats'])->name('snake.userStats');
});

Route::prefix('leave')->middleware('auth')->group(function () {
    Route::get('/', [LeaveController::class, 'index'])->name('leave.index'); // all applications
    Route::get('/create', [LeaveController::class, 'create'])->name('leave.create');
    Route::post('/store', [LeaveController::class, 'store'])->name('leave.store');
    Route::get('/{id}/reject-form', [LeaveController::class, 'showRejectForm'])->name('leave.reject.form');
    Route::post('/{id}/approve', [LeaveController::class, 'approve'])->name('leave.approve');
    Route::post('/{id}/reject', [LeaveController::class, 'reject'])->name('leave.reject');
Route::get('/{id}/direct-approve', [LeaveController::class, 'directApprove'])->name('leave.direct.approve');
    Route::get('/{id}/direct-reject', [LeaveController::class, 'directReject'])->name('leave.direct.reject');
    Route::get('/balance/{email}', [LeaveController::class, 'leaveBalance'])->name('leave.balance');
    Route::get('/my', [LeaveController::class, 'myLeaves'])->name('leave.my');
});

    Route::get('/leave-dashboard', [LeaveController::class, 'leaveDashboard'])->name('leave.dashboard');
    Route::get('/leave-dashboard/user/{id}', [LeaveController::class, 'userLeaves'])->name('leave.user');

Route::middleware(['auth'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'dashboardDaily'])->name('attendance.dashboard-daily');

    // Daily Biometric Face Recognition Attendance
    Route::get('/attendance/biometric', function () {
        return view('attendance.biometric');
    })->name('attendance.biometric');
    Route::post('/attendance/biometric', [AttendanceController::class, 'verifyBiometrics']);

    Route::get('/api/attendance/biometric/verify', [AttendanceController::class, 'verifyBiometrics']);
    Route::post('/api/attendance/biometric/verify', [AttendanceController::class, 'verifyBiometrics'])->name('attendance.biometric.verify');

    Route::get('/chatbot/intent', [AttendanceController::class, 'processChatIntent']);
    Route::post('/chatbot/intent', [AttendanceController::class, 'processChatIntent'])->name('attendance.chatbot.intent');

    // Face Registration Onboarding
    Route::get('/attendance/register-biometric', function () {
        return view('attendance.register_biometric');
    })->name('attendance.register-biometric');
    Route::post('/api/biometric-registration/save', [BiometricRegistrationController::class, 'saveEmbedding'])->name('biometric.register.save');

    Route::post('/api/ai/parse-form', [AIFormController::class, 'parseForm'])->name('ai.parse-form');
   Route::post('/api/ai/parse-attendance-logs', [AIFormController::class, 'parseAttendanceLogs'])->name('ai.parse-attendance-logs');
   Route::post('/api/ai/chatbot', [AIFormController::class, 'chatbotMessage'])->name('ai.chatbot');
   Route::get('/performance', [AdminPerformanceController::class, 'index'])->name('performance.index');
Route::get('/performance/user/{id}', [AdminPerformanceController::class, 'userPerformance'])->name('performance.user');
Route::get('/my-performance', [AdminPerformanceController::class, 'myPerformance'])->name('performance.my');

Route::get('/performance/best-employees', [AdminPerformanceController::class, 'bestEmployees'])
    ->name('performance.best');
});
Route::middleware(['auth'])->group(function () {
 Route::get('/evaluations', [EmployeeEvaluationController::class, 'index'])->name('evaluations.index');
Route::get('/evaluations/user/{id}', [EmployeeEvaluationController::class, 'userEvaluations'])->name('evaluations.user');
Route::get('/evaluation/employeecreate', [EmployeeEvaluationController::class, 'employeecreate'])->name('evaluation.employeecreate');
    Route::get('/evaluations/create', [EmployeeEvaluationController::class, 'create'])->name('evaluations.create');
    Route::post('/evaluations', [EmployeeEvaluationController::class, 'store'])->name('evaluations.store');
    Route::get('/my-evaluations', [EmployeeEvaluationController::class, 'myEvaluations'])->name('evaluations.my');
});
// Public Route

Route::middleware(['auth'])->group(function () {
    Route::get('/designation-skills', [DesignationSkillController::class, 'index'])->name('designation_skills.index');
    Route::get('/designation-skills/create', [DesignationSkillController::class, 'create'])->name('designation_skills.create');
        Route::get('/designation-skills/teamleadcreate', [DesignationSkillController::class, 'teamleadcreate'])->name('designation_skills.teamleadcreate');
    Route::post('/designation-skills/store', [DesignationSkillController::class, 'store'])->name('designation_skills.store');
    Route::get('/my-designation', [DesignationSkillController::class, 'myDesignation'])->name('designation_skills.my_designation');
     Route::get('/designation-skills/{id}/edit', [DesignationSkillController::class, 'edit'])->name('designation_skills.edit');
    Route::put('/designation-skills/{id}', [DesignationSkillController::class, 'update'])->name('designation_skills.update');
    Route::delete('/designation-skills/{id}', [DesignationSkillController::class, 'destroy'])->name('designation_skills.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    Route::get('/attendances/create', [AttendanceController::class, 'create'])->name('attendances.create');
    Route::post('/attendances/store', [AttendanceController::class, 'store'])->name('attendances.store');
    Route::get('/my-attendance', [AttendanceController::class, 'myAttendance'])->name('attendances.my');
     Route::get('/attendances/{id}/edit', [AttendanceController::class, 'edit'])->name('attendances.edit');
    Route::put('/attendances/{id}', [AttendanceController::class, 'update'])->name('attendances.update');
    Route::delete('/attendances/{id}', [AttendanceController::class, 'destroy'])->name('attendances.destroy');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/targets', [TargetController::class, 'index'])->name('targets.index');
    Route::get('/targets/create', [TargetController::class, 'create'])->name('targets.create');
        Route::get('/targets/teamleadcreate', [TargetController::class, 'teamleadcreate'])->name('targets.teamleadcreate');
    Route::post('/targets', [TargetController::class, 'store'])->name('targets.store');
    Route::get('/my-targets', [TargetController::class, 'myTargets'])->name('targets.my');
    Route::get('/targets/{id}/edit', [TargetController::class, 'edit'])->name('targets.edit');
Route::put('/targets/{id}', [TargetController::class, 'update'])->name('targets.update');
Route::delete('/targets/{id}', [TargetController::class, 'destroy'])->name('targets.destroy');
});
Route::middleware(['auth'])->group(function() {
    Route::get('salesman-tasks/create', [SalesmanTaskController::class, 'create'])->name('salesman-tasks.create');
     Route::get('salesman-tasks/teamleadcreate', [SalesmanTaskController::class, 'teamleadcreate'])->name('salesman-tasks.teamleadcreate');
    Route::post('salesman-tasks/store', [SalesmanTaskController::class, 'store'])->name('salesman-tasks.store');
    Route::get('salesman-tasks/{task}', [SalesmanTaskController::class, 'show'])->name('salesman-tasks.show');
});
Route::get('task-approval/{progressId}/{action}', [SalesmanTaskController::class, 'taskApproval'])
    ->name('task.approval');

Route::get('/salesman-tasks', [SalesmanTaskController::class, 'index'])->name('salesman-tasks.index');
Route::get('/salesman-tasks/user/{id}', [SalesmanTaskController::class, 'userTasks'])->name('salesman-tasks.user');
Route::get('/salesman-tasks/{id}/edit', [SalesmanTaskController::class, 'edit'])->name('salesman-tasks.edit');

Route::put('/salesman-tasks/{id}', [SalesmanTaskController::class, 'update'])->name('salesman-tasks.update');

Route::delete('/salesman-tasks/{id}', [SalesmanTaskController::class, 'destroy'])->name('salesman-tasks.destroy');


Route::middleware(['auth'])->group(function() {
    Route::get('my-tasks', [SalesmanTaskController::class, 'myTasks'])->name('salesman-tasks.my-tasks'); // new function
    Route::post('my-tasks/{task}/progress', [SalesmanTaskController::class, 'progress'])->name('salesman-tasks.progress');
      Route::get('/all-routes', [App\Http\Controllers\DashboardController::class, 'allroutes'])
    ->name('all-routes');
    Route::get('/dashboard/summary', [App\Http\Controllers\DashboardController::class, 'summary'])
    ->name('dashboard.summary');
  

Route::get('/dashboard/departments', [App\Http\Controllers\DashboardController::class, 'departments'])
    ->name('dashboard.departments');
});



Auth::routes();

// Account locked security page (public, no auth required)
Route::get('/locked', function () {
    return view('auth.locked');
})->name('account.locked');

Route::middleware(['auth', 'locked'])->group(function () {
    Route::get('/salary-slips/{salarySlip}/adminshow', [SalarySlipController::class, 'adminShow'])
        ->name('salary-slips.adminshow');
});Route::get('salary-slips/{salarySlip}', [SalarySlipController::class, 'show'])
    ->name('salary-slips.show')
    ->middleware('auth')
    ->where('salarySlip', '[0-9]+');

Route::get('/expenses/departments', [ExpenseController::class, 'departments'])->name('expenses.departments');
Route::get('/employees/department/{department}', [EmployeeController::class, 'byDepartment'])
    ->name('employees.byDepartment');
Route::get('/home', function () {
    return view('home'); // apna dashboard ya home pag
})->name('home');
Route::get('/purchase-orders/financials/{poId}', [PurchaseOrderController::class, 'getPOFinancials'])->name('purchase-orders.financials');
Route::get('expenses/department/{department}', [ExpenseController::class, 'byDepartment'])
    ->name('expenses.byDepartment');
Route::get('/expenses/department/{department}/projects', [ExpenseController::class, 'projectsByDepartment'])->name('expenses.projectsByDepartment');
Route::get('/expenses/department/{department}/project/{project}', [ExpenseController::class, 'expensesByProject'])->name('expenses.byProject');
// web.php
Route::get('/purchase-orders/departments', [PurchaseOrderController::class, 'departments'])
    ->name('purchase-orders.departments');
    Route::get('/purchase-orders/department/{department}', [PurchaseOrderController::class, 'showDepartmentProjects'])
    ->name('purchase-orders.department-projects');
    Route::get('/purchase-orders/teamlead/{department}', [PurchaseOrderController::class, 'showTeamLeadProject'])
    ->name('purchase-orders.teamleadproject');
Route::get('/invoices/departments', [InvoiceController::class, 'departments'])->name('invoices.departments');
Route::get('/invoices/{dept}/projects', [InvoiceController::class, 'projectsByDepartment'])->name('invoices.projects');
Route::get('/invoices/projects/{projectName}', [InvoiceController::class, 'projectInvoices'])->name('invoices.projectInvoices');

Route::get('/invoices/project/{projectName}', [InvoiceController::class, 'projectInvoices'])->name('invoices.projectInvoices');
Route::middleware(['auth'])->group(function() {
    Route::get('/my-invoices', [InvoiceController::class, 'myHistory'])->name('invoices.myHistory');
});
Route::get('/my-invoices/project/{projectName}', [InvoiceController::class, 'myProjectInvoices'])->name('invoices.myProjectInvoices');
Route::get('/verify', [SessionVerifyController::class, 'show'])->name('verify.form');
Route::post('/verify', [SessionVerifyController::class, 'verify'])->name('verify.store');
Route::post('/logout-verification', [SessionVerifyController::class, 'logoutVerification'])->name('verify.logout');
Route::get('/invoices/create', function() {
    if (!session('verified_employee_id')) {
        return redirect()->route('verify.form', ['redirect' => route('invoices.create')]);
    }
    return app()->call('App\Http\Controllers\InvoiceController@create');
})->name('invoices.create');
Route::prefix('invoices')->name('invoices.')->group(function () {
    Route::get('/', [InvoiceController::class, 'index'])->name('index');
    Route::post('/', [InvoiceController::class, 'store'])->name('store');
Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
    // Specific actions first (approve/reject)
    Route::post('/{id}/approve', [InvoiceController::class, 'approve'])->name('approve'); 
    Route::get('/{id}/reject', [InvoiceController::class, 'rejectViaEmail'])->name('reject');
Route::get('/{id}/approve', [InvoiceController::class, 'approveViaEmail'])->name('approve');

    // Then generic actions
    Route::get('/{invoice}', [InvoiceController::class, 'show'])->name('show');
    Route::get('/{invoice}/edit', [InvoiceController::class, 'edit'])->name('edit');
    Route::put('/{invoice}', [InvoiceController::class, 'update'])->name('update');
    Route::delete('/{invoice}', [InvoiceController::class, 'destroy'])->name('destroy');
});

// Purchase Order filters
Route::get('purchase-orders/departments', [PurchaseOrderController::class, 'departments'])
    ->name('purchase-orders.departments');

Route::get('purchase-orders/department/{dept}', [PurchaseOrderController::class, 'projectsByDepartment'])
    ->name('purchase-orders.projectsByDepartment');

Route::get('purchase-orders/project/{projectName}', [PurchaseOrderController::class, 'projectPurchaseOrders'])
    ->name('purchase-orders.projectPurchaseOrders');


Route::get('purchase-orders/{id}/approve', [PurchaseOrderController::class, 'approve'])->name('purchase-orders.approve');
Route::get('purchase-orders/{id}/reject', [PurchaseOrderController::class, 'showRejectForm'])->name('purchase-orders.reject.form');
Route::post('purchase-orders/{id}/reject', [PurchaseOrderController::class, 'reject'])->name('purchase-orders.reject');
Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
// Purchase Order Routes (public API endpoints for AJAX)
Route::get('/purchase-orders/projects/{department}', [PurchaseOrderController::class, 'getProjectsByDepartment'])
    ->name('purchase-orders.projects');

Route::get('/purchase-orders/details/{projectName}', [PurchaseOrderController::class, 'getPODetails'])
    ->name('purchase-orders.details');
Route::get('/purchase-orders/{id}/edit', [PurchaseOrderController::class, 'edit'])->name('purchase-orders.edit');
Route::put('/purchase-orders/{id}', [PurchaseOrderController::class, 'update'])->name('purchase-orders.update');

// Delete
Route::delete('/purchase-orders/{id}', [PurchaseOrderController::class, 'destroy'])->name('purchase-orders.destroy');
// Form + store
Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])
    ->name('purchase-orders.create');

Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])
    ->name('purchase-orders.store');
Route::get('/expenses/download-pdf/{id}', [ExpenseController::class, 'downloadPDF'])->name('expenses.downloadPDF');
Route::get('/purchase-orders/{id}/download', [PurchaseOrderController::class, 'downloadPDF'])
    ->name('purchase-orders.download');
Auth::routes();

// All other routes require authentication
Route::middleware(['auth'])->group(function () {
// Purchase Order Routes
Route::get('/expenses/{department}/{project}/export-excel', 
    [ExpenseController::class, 'exportExcel']
)->name('expenses.exportExcel');

    // Employees
    Route::resource('patty-cash', EmployeeController::class)->only(['index','create','store']);
    Route::get('employees/{employee}/funds', [EmployeeController::class, 'addFundsForm'])->name('employees.funds.form');
    Route::post('employees/{employee}/funds', [EmployeeController::class, 'addFunds'])->name('employees.funds.add');
    Route::get('/employees/department/{department}', [EmployeeController::class, 'byDepartment'])->name('employees.byDepartment');
 Route::get('/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
    Route::put('/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
    Route::delete('/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::get('/funds/{fund}/edit', [EmployeeController::class, 'editFund'])->name('employees.funds.edit');
    Route::put('/funds/{fund}', [EmployeeController::class, 'updateFund'])->name('employees.funds.update');
    Route::delete('/funds/{fund}', [EmployeeController::class, 'deleteFund'])->name('employees.funds.delete');
Route::get('/employee/details/all', [EmployeeDetailController::class, 'viewAllDetails'])
    ->name('employee.details.all'); // emicolon added

// Employee Details
Route::get('/employee', [EmployeeDetailController::class, 'index'])->name('employee.index');
Route::get('/employee/details/form', [EmployeeDetailController::class, 'showForm'])->name('employee.details.form');
Route::post('/employee/details/store', [EmployeeDetailController::class, 'store'])->name('employee.details.store');
Route::get('/employee/details/view', [EmployeeDetailController::class, 'viewDetails'])->name('employee.details.view');

    // Employee Image
    Route::get('/employee/image/edit', [EmployeeImageController::class, 'edit'])->name('employee.image.edit');
    Route::post('/employee/image/update', [EmployeeImageController::class, 'update'])->name('employee.image.update');

    // Employee edit & update
    Route::get('/employee/{id}/edit', [EmployeeDetailController::class, 'edit'])->name('employee.edit')->where('id', '[0-9]+');
    Route::put('/employee/{id}', [EmployeeDetailController::class, 'update'])->name('employee.update')->where('id', '[0-9]+');
    Route::delete('/employee/{id}', [EmployeeDetailController::class, 'destroy'])->name('employee.destroy')->where('id', '[0-9]+');

    // Dashboard & Policy
   Route::get('/home', [App\Http\Controllers\EmployeeDetailController::class, 'dashboard'])->name('home');


    Route::get('employee/dashboard', [EmployeeDetailController::class, 'dashboard'])->name('employee.dashboard');

    
    Route::get('create', [SalarySlipController::class, 'create'])->name('create');


Route::middleware(['auth'])->group(function () {
    Route::get('/salary-slips/{salarySlip}/edit', [SalarySlipController::class, 'edit'])->name('salary-slips.edit')->where('salarySlip', '[0-9]+');
    Route::put('/salary-slips/{salarySlip}', [SalarySlipController::class, 'update'])->name('salary-slips.update')->where('salarySlip', '[0-9]+');

    // Delete route
    Route::delete('/salary-slips/{salarySlip}', [SalarySlipController::class, 'destroy'])->name('salary-slips.destroy')->where('salarySlip', '[0-9]+');
    Route::get('/salary-slips/make', [SalarySlipController::class, 'make'])->name('salary-slips.make');
    Route::post('/salary-slips', [SalarySlipController::class, 'store'])->name('salary-slips.store');
    Route::get('/salary-slips/{salarySlip}', [SalarySlipController::class, 'show'])->name('salary-slips.show')->where('salarySlip', '[0-9]+');
    Route::get('/salary-slips', [SalarySlipController::class, 'index'])->name('salary-slips.index');
});


    Route::get('/all-users', [SalarySlipController::class, 'allUsers'])->name('salary-slips.users');
    Route::get('/user/{user}/salary-slips', [SalarySlipController::class, 'userSlips'])->name('salary-slips.user');
    Route::get('/salary-slips/{id}/pdf', [SalarySlipController::class, 'downloadPDF'])->name('salary-slips.pdf');

    // Expenses
    Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses/ocr-parse', [ExpenseController::class, 'ocrParse'])->name('expenses.ocr-parse');
   Route::get('/expenses/create', function() {
    if (!session('verified_employee_id')) {
        return redirect()->route('verify.form', ['redirect' => route('expenses.create')]);
    }
    return app()->call('App\Http\Controllers\ExpenseController@create');
})->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/expenses/submit-for-approval', [ExpenseController::class, 'submitForApproval'])->name('expenses.submitForApproval');
    Route::get('/expenses/{id}/pdf', [ExpenseController::class, 'downloadPDF'])->name('expenses.pdf');
    Route::get('/my-expense-history', [ExpenseController::class, 'my'])->name('expenses.history');
        Route::get('/my', [ExpenseController::class, 'my'])->name('my');

    Route::get('/expense/history/{token}', [ExpenseController::class, 'publicHistory'])->name('expense.public.history');
    Route::get('/expenses/approve/{token}', [ExpenseController::class, 'approve'])->name('expenses.approve');
    Route::get('/expenses/reject/{token}', [ExpenseController::class, 'reject'])->name('expenses.reject');
Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('expenses.update');

    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');


    // Admin resources
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::resource('roles', RoleController::class);
    Route::get('sidebar', function () {
    return view('dashboard-sidebar');
});
Route::get('employeeheader', function () {
        return view('employeeheader'); 
    });
// policy routes
Route::get('/', function () {
        return redirect()->route('login'); 
    });
Route::get('/policy', function () {
    return view('policy'); 
})->name('policy');
Route::post('/policy/acknowledge', [App\Http\Controllers\ComplianceController::class, 'acknowledge'])->name('policy.acknowledge');
});



