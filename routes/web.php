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

// Public Route
Route::middleware(['auth'])->group(function() {
    Route::get('salesman-tasks/create', [SalesmanTaskController::class, 'create'])->name('salesman-tasks.create');
    Route::post('salesman-tasks/store', [SalesmanTaskController::class, 'store'])->name('salesman-tasks.store');
    Route::get('salesman-tasks/{task}', [SalesmanTaskController::class, 'show'])->name('salesman-tasks.show');
});
Route::get('task-approval/{progressId}/{action}', [SalesmanTaskController::class, 'taskApproval'])
    ->name('task.approval');

Route::get('/salesman-tasks', [SalesmanTaskController::class, 'index'])->name('salesman-tasks.index');
Route::get('/salesman-tasks/user/{id}', [SalesmanTaskController::class, 'userTasks'])->name('salesman-tasks.user');


Route::middleware(['auth'])->group(function() {
    Route::get('my-tasks', [SalesmanTaskController::class, 'myTasks'])->name('salesman-tasks.my-tasks'); // new function
    Route::post('my-tasks/{task}/progress', [SalesmanTaskController::class, 'progress'])->name('salesman-tasks.progress');
});
Route::get('/all-routes', function () {
    $routeCollection = Route::getRoutes();
    return view('all-routes', compact('routeCollection'));
})->name('routes.all')->middleware('auth');

Route::get('/dashboard/summary', [App\Http\Controllers\DashboardController::class, 'summary'])
    ->name('dashboard.summary');

Route::get('/dashboard/departments', [App\Http\Controllers\DashboardController::class, 'departments'])
    ->name('dashboard.departments');
Auth::routes();
Route::middleware(['auth'])->group(function () {
    Route::get('/salary-slips/{salarySlip}/adminshow', [SalarySlipController::class, 'adminShow'])
        ->name('salary-slips.adminshow');
});
Route::get('/expenses/departments', [ExpenseController::class, 'departments'])->name('expenses.departments');
Route::get('/employees/department/{department}', [EmployeeController::class, 'byDepartment'])
    ->name('employees.byDepartment');
Route::get('/home', function () {
    return view('home'); // apna dashboard ya home page
})->name('home');
Route::get('/purchase-orders/financials/{poId}', [PurchaseOrderController::class, 'getPOFinancials'])->name('purchase-orders.financials');
Route::get('expenses/department/{department}', [ExpenseController::class, 'byDepartment'])
    ->name('expenses.byDepartment');
Route::get('/expenses/department/{department}/projects', [ExpenseController::class, 'projectsByDepartment'])->name('expenses.projectsByDepartment');
Route::get('/expenses/department/{department}/project/{project}', [ExpenseController::class, 'expensesByProject'])->name('expenses.byProject');
// web.php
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

// Form + store
Route::get('/purchase-orders/create', [PurchaseOrderController::class, 'create'])
    ->name('purchase-orders.create');

Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])
    ->name('purchase-orders.store');
Route::get('/expenses/download-pdf/{id}', [ExpenseController::class, 'downloadPDF'])->name('expenses.downloadPDF');

Auth::routes();

// All other routes require authentication
Route::middleware(['auth'])->group(function () {
// Purchase Order Routes
Route::get('/expenses/{department}/{project}/export-excel', 
    [ExpenseController::class, 'exportExcel']
)->name('expenses.exportExcel');

    // Employees
    Route::resource('employees', EmployeeController::class)->only(['index','create','store']);
    Route::get('employees/{employee}/funds', [EmployeeController::class, 'addFundsForm'])->name('employees.funds.form');
    Route::post('employees/{employee}/funds', [EmployeeController::class, 'addFunds'])->name('employees.funds.add');
    Route::get('/employees/department/{department}', [EmployeeController::class, 'byDepartment'])->name('employees.byDepartment');

    // Employee Details
     Route::get('/employee', [EmployeeDetailController::class, 'index'])->name('employee.index');
    Route::get('/employee/details/form', [EmployeeDetailController::class, 'showForm'])->name('employee.details.form');
    Route::post('/employee/details/store', [EmployeeDetailController::class, 'store'])->name('employee.details.store');
    Route::get('/employee/details/view', [EmployeeDetailController::class, 'viewDetails'])->name('employee.details.view');
    Route::get('/employees/{employee}/edit', [EmployeeDetailController::class, 'edit'])->name('employees.edit');
    Route::put('/employees/{employee}', [EmployeeDetailController::class, 'update'])->name('employees.update');
    Route::delete('/employees/{employee}', [EmployeeDetailController::class, 'destroy'])->name('employees.destroy');

    // Employee Image
    Route::get('/employee/image/edit', [EmployeeImageController::class, 'edit'])->name('employee.image.edit');
    Route::post('/employee/image/update', [EmployeeImageController::class, 'update'])->name('employee.image.update');

    // Dashboard & Policy
    Route::get('/home', fn() => view('employee.dashboard'))->name('home');

    Route::get('employee/dashboard', [EmployeeDetailController::class, 'dashboard'])->name('employee.dashboard');

    

    // Salary Slips
    Route::resource('salary-slips', SalarySlipController::class);
    Route::get('/salary-slips/create', [SalarySlipController::class, 'create'])
     ->name('salary-slips.create');

    Route::get('/all-users', [SalarySlipController::class, 'allUsers'])->name('salary-slips.users');
    Route::get('/user/{user}/salary-slips', [SalarySlipController::class, 'userSlips'])->name('salary-slips.user');
    Route::get('/salary-slips/{id}/pdf', [SalarySlipController::class, 'downloadPDF'])->name('salary-slips.pdf');

    // Expenses
    Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
   Route::get('/expenses/create', function() {
    if (!session('verified_employee_id')) {
        return redirect()->route('verify.form', ['redirect' => route('expenses.create')]);
    }
    return app()->call('App\Http\Controllers\ExpenseController@create');
})->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::post('/expenses/submit-for-approval', [ExpenseController::class, 'submitForApproval'])->name('expenses.submitForApproval');
    Route::get('/expenses/{id}/pdf', [ExpenseController::class, 'downloadPDF'])->name('expenses.pdf');
    Route::get('/my-expense-history', [ExpenseController::class, 'myHistory'])->name('expenses.history');
    Route::get('/expense/history/{token}', [ExpenseController::class, 'publicHistory'])->name('expense.public.history');
    Route::get('/expenses/approve/{token}', [ExpenseController::class, 'approve'])->name('expenses.approve');
    Route::get('/expenses/reject/{token}', [ExpenseController::class, 'reject'])->name('expenses.reject');

    

    // Admin resources
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    Route::resource('roles', RoleController::class);
});

// policy routes
Route::get('/', function () {
    if (session()->has('policy_accepted')) {
        return redirect()->route('login'); 
    }
    return redirect()->route('policy'); 
});
Route::get('/policy', function () {
    return view('policy'); 
})->name('policy');

Route::post('/policy/accept', function (Request $request) {
    $request->session()->put('policy_accepted', true);
    return redirect()->route('login'); 
})->name('policy.accept');
