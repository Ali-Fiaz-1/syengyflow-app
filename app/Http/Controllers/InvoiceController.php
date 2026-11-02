<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PendingInvoice;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\InvoiceApprovalRequest;
use App\Mail\InvoiceStatusNotification;

class InvoiceController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:invoice-list')->only(['index', 'show']);
    $this->middleware('permission:invoice-create')->only(['create', 'store']);
    $this->middleware('permission:invoice-edit')->only(['edit', 'update']);
    $this->middleware('permission:invoice-delete')->only(['destroy']);
    $this->middleware('permission:invoice-approve')->only(['approve']);
    $this->middleware('permission:invoice-reject')->only(['reject']);
    $this->middleware('permission:invoice-download')->only(['downloadPDF']);
       $this->middleware('permission:invoice-oes')->only(['oes']);
    $this->middleware('permission:invoice-ott')->only(['ott']);
    $this->middleware('permission:invoice-at')->only(['at']);
    $this->middleware('permission:invoice-ot')->only(['ot']);
    $this->middleware('permission:invoice-otr')->only(['otr']);
}

    // List all invoices (approved only)
   public function index()
{
    // Approved invoices
    $approvedInvoicesList = Invoice::all();
    $approvedInvoices = $approvedInvoicesList->count();
    $approvedTotalAmount = $approvedInvoicesList->sum('amount'); // <-- total amount

    // Pending invoices
    $pendingInvoicesList = PendingInvoice::all();
    $pendingInvoices = $pendingInvoicesList->count();
    $pendingTotalAmount = $pendingInvoicesList->sum('amount'); // <-- total amount

    // Rejected invoices (filhal none)
    $rejectedInvoicesList = collect();
    $rejectedInvoices = 0;
    $rejectedTotalAmount = 0;

    // Total
    $totalInvoices = $approvedInvoices + $pendingInvoices + $rejectedInvoices;
    $totalAmount = $approvedTotalAmount + $pendingTotalAmount + $rejectedTotalAmount;

    // Stats array
    $stats = [
        [
            'name'        => 'Invoices',
            'totalInvoices' => $totalInvoices,
            'approved'    => $approvedInvoices,
            'pending'     => $pendingInvoices,
            'rejected'    => $rejectedInvoices,
            'totalAmount' => $totalAmount,
             'totalPOs'    => $totalInvoices,
        ]
    ];

    return view('invoices.index', compact(
        'totalInvoices',
        'approvedInvoices',
        'approvedInvoicesList',
        'pendingInvoices',
        
        'pendingInvoicesList',
        'rejectedInvoices',
        'rejectedInvoicesList',
        'stats'
    ));
}

public function projectInvoices($projectName)
{
    $projectName = urldecode($projectName);

    $invoices = Invoice::where('project_name', $projectName)
        ->orderBy('date', 'desc')
        ->get();

    // Total invoice amount (sum of all invoices for project)
    $totalInvoiceAmount = (float) $invoices->sum('amount');

    // Try to find a PO row for this project (approved or existing PO)
    $po = \DB::table('purchase_orders')->where('project_name', $projectName)->first();

    // purchase_orders table might store PO total in 'amount' or 'po_amount' column.
    // Handle both to be safe.
    if ($po) {
        if (isset($po->amount) && $po->amount !== null) {
            $poAmount = (float) $po->amount;
        } elseif (isset($po->po_amount) && $po->po_amount !== null) {
            $poAmount = (float) $po->po_amount;
        } else {
            $poAmount = 0;
        }
    } else {
        $poAmount = 0;
    }

    // Remaining = PO amount - sum of invoices (this is what you asked for)
    $remainingAmount = $poAmount - $totalInvoiceAmount;

    // If your purchase_orders table has a 'total_received' field, use it; otherwise
    // fallback to totalInvoiceAmount (or set 0). Adjust as needed.
    $totalReceived = isset($po->total_received) ? (float)$po->total_received : $totalInvoiceAmount;

    return view('invoices.project-invoices', compact(
        'invoices',
        'projectName',
        'totalInvoiceAmount',
        'poAmount',
        'totalReceived',
        'remainingAmount'
    ));
}

public function departments()
{
    $divisionNames = [
        'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    $stats = [];

    foreach ($divisionNames as $code => $name) {
        // Approved invoices from main invoices table
        $approved = Invoice::where('division_code', $code)->get();
        $approvedCount = $approved->count();
        $approvedAmount = $approved->sum('amount');

        // Pending invoices from pending_invoices table
        $pending = PendingInvoice::where('division_code', $code)->get();
        $pendingCount = $pending->count();
        $pendingAmount = $pending->sum('amount');

        // Rejected (for now empty / placeholder)
        $rejected = collect();
        $rejectedCount = 0;
        $rejectedAmount = 0;

        $stats[] = [
            'code'          => $code,
            'name'          => $name,
            'totalInvoices' => $approvedCount + $pendingCount + $rejectedCount,
            'approved'      => $approvedCount,
            'pending'       => $pendingCount,
            'rejected'      => $rejectedCount,
            'totalAmount'   => $approvedAmount + $pendingAmount + $rejectedAmount,
        ];
    }

    return view('invoices.departments', compact('stats'));
}

public function projectsByDepartment($dept)
{
    $projects = Invoice::where('division_code', $dept)
        ->select('project_name')
        ->distinct()
        ->orderBy('project_name', 'asc')
        ->get();

    return view('invoices.projects', compact('projects', 'dept'));
}

    // Show invoice creation form
    public function create()
    {
        $dept = session('verified_department');
        $vid  = session('verified_employee_id');
        if (!$dept || !$vid) {
            return redirect()->route('verify.form')->with('error','Please verify first.');
        }

        $employees = Employee::where('department', $dept)->orderBy('name')->get();
        $verifiedEmployee = Employee::with('teamLead')->findOrFail($vid);

        $divisionNames = [
            'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
        ];

        return view('invoices.create', compact('employees','verifiedEmployee','dept','divisionNames'));
    }
public function store(Request $request)
{
    $dept = session('verified_department');
    $employee = Employee::findOrFail($request->employee_id);

    // Enhanced validation with better error messages
    $validated = $request->validate([
        'employee_id'      => 'required|exists:employees,id',
        'po_id'            => 'nullable|exists:purchase_orders,id',
        'po_number'        => 'nullable|string|max:255',
        'project_name'     => 'required|string|max:255',
        'client_name'      => 'nullable|string|max:255',
        'invoice_datetime' => 'required|date',
        'payment_mode'     => 'required|in:Cash,Cheque,Online',
        'description'      => 'nullable|string',
        'amount'           => 'required|numeric|min:1',
        'due_date'         => 'nullable|date',
        'po_amount'        => 'required|numeric|min:0',
        'total_received'   => 'required|numeric|min:0',
        'remaining_amount' => 'required|numeric',
    ], [
        'po_amount.required' => 'PO Amount is required',
        'total_received.required' => 'Total Received is required',
        'remaining_amount.required' => 'Remaining Amount is required',
    ]);

    // Detailed logging
    \Log::info('=== INVOICE FORM SUBMISSION ===');
    \Log::info('All Request Data:', $request->all());
    \Log::info('Financial Fields:', [
        'po_amount' => $request->po_amount,
        'total_received' => $request->total_received,
        'remaining_amount' => $request->remaining_amount,
        'amount' => $request->amount,
    ]);
    \Log::info('Field Types:', [
        'po_amount_type' => gettype($request->po_amount),
        'total_received_type' => gettype($request->total_received),
        'remaining_amount_type' => gettype($request->remaining_amount),
    ]);
    \Log::info('Parsed Values:', [
        'po_amount_float' => (float) $request->po_amount,
        'total_received_float' => (float) $request->total_received,
        'remaining_amount_float' => (float) $request->remaining_amount,
    ]);

    try {
        $pending = PendingInvoice::create([
            'employee_id'      => $employee->id,
            'employee_name'    => $employee->name,
            'employee_email'   => $employee->email ?? $request->user_email,
            'division_code'    => $dept,
            'date'             => $request->invoice_datetime,
            'project_name'     => $request->project_name,
            'client_name'      => $request->client_name,
            'po_id'            => $request->po_id,
            'po_number'        => $request->po_number,
            'amount'           => (float) $request->amount,
            'mode_of_payment'  => $request->payment_mode,
            'comment'          => $request->description,

            // Direct assignment with fallback
            'po_amount'        => (float) ($request->po_amount ?? 0),
            'total_received'   => (float) ($request->total_received ?? 0),
            'remaining_amount' => (float) ($request->remaining_amount ?? 0),
        ]);

        \Log::info('Pending Invoice Created Successfully:', $pending->toArray());

        // Notify admin for approval
        Mail::to("itsalifiaz@gmail.com")
            ->send(new InvoiceApprovalRequest($pending));

        return redirect()->route('home')
            ->with('success', 'Invoice submitted for approval. Admin will review it.');

    } catch (\Exception $e) {
        \Log::error('Error creating pending invoice: ' . $e->getMessage());
        \Log::error('Exception Trace: ' . $e->getTraceAsString());

        return back()->with('error', 'There was an error submitting the invoice. Please try again.')
                    ->withInput();
    }
}

// =============================
// Department-wise Invoice Pages
// =============================

public function oes()
{
    $department = 'OES';
    $name = 'Oya Engineering Service';

    $approved = Invoice::where('division_code', $department)->get();
    $pending  = PendingInvoice::where('division_code', $department)->get();

    return view('invoices.oes', compact(
        'department',
        'name',
        'approved',
        'pending'
    ))->with([
        'totalInvoices'  => $approved->count() + $pending->count(),
        'approvedInvoices' => $approved->count(),
        'pendingInvoices'  => $pending->count(),
        'totalAmount'    => $approved->sum('amount') + $pending->sum('amount'),
    ]);
}

public function ott()
{
    $department = 'OTT';
    $name = 'Oya Travel and Tourism';

    $approved = Invoice::where('division_code', $department)->get();
    $pending  = PendingInvoice::where('division_code', $department)->get();

    return view('invoices.ott', compact(
        'department',
        'name',
        'approved',
        'pending'
    ))->with([
        'totalInvoices'  => $approved->count() + $pending->count(),
        'approvedInvoices' => $approved->count(),
        'pendingInvoices'  => $pending->count(),
        'totalAmount'    => $approved->sum('amount') + $pending->sum('amount'),
    ]);
}

public function at()
{
    $department = 'AT';
    $name = 'Abdullah Traders';

    $approved = Invoice::where('division_code', $department)->get();
    $pending  = PendingInvoice::where('division_code', $department)->get();

    return view('invoices.at', compact(
        'department',
        'name',
        'approved',
        'pending'
    ))->with([
        'totalInvoices'  => $approved->count() + $pending->count(),
        'approvedInvoices' => $approved->count(),
        'pendingInvoices'  => $pending->count(),
        'totalAmount'    => $approved->sum('amount') + $pending->sum('amount'),
    ]);
}

public function ot()
{
    $department = 'OT';
    $name = 'Oya Technologies';

    $approved = Invoice::where('division_code', $department)->get();
    $pending  = PendingInvoice::where('division_code', $department)->get();

    return view('invoices.ot', compact(
        'department',
        'name',
        'approved',
        'pending'
    ))->with([
        'totalInvoices'  => $approved->count() + $pending->count(),
        'approvedInvoices' => $approved->count(),
        'pendingInvoices'  => $pending->count(),
        'totalAmount'    => $approved->sum('amount') + $pending->sum('amount'),
    ]);
}

public function otr()
{
    $department = 'OTR';
    $name = 'Oya Training';

    $approved = Invoice::where('division_code', $department)->get();
    $pending  = PendingInvoice::where('division_code', $department)->get();

    return view('invoices.otr', compact(
        'department',
        'name',
        'approved',
        'pending'
    ))->with([
        'totalInvoices'  => $approved->count() + $pending->count(),
        'approvedInvoices' => $approved->count(),
        'pendingInvoices'  => $pending->count(),
        'totalAmount'    => $approved->sum('amount') + $pending->sum('amount'),
    ]);
}
public function teamLeadProjects($department)
{
    $projects = Invoice::where('division_code', $department)
        ->select('project_name')
        ->distinct()
        ->orderBy('project_name', 'asc')
        ->get();

    return view('invoices.teamlead-projects', compact('projects', 'department'));
}

    // Approve pending invoice
    public function approve($id)
    {
        $pending = PendingInvoice::findOrFail($id);

       $invoice = Invoice::create([
    'employee_id'     => $pending->employee_id,
    'employee_name'   => $pending->employee_name,
    'employee_email'  => $pending->employee_email,
    'division_code'   => $pending->division_code,
    'date'            => $pending->date,
    'project_name'    => $pending->project_name,
    'client_name'     => $pending->client_name,
    'po_id'           => $pending->po_id,
    'po_number'       => $pending->po_number,
   'po_amount'       => $pending->po_amount,
    'total_received'  => $pending->total_received,
    'remaining_amount'=> $pending->remaining_amount,
    'amount'          => $pending->amount,
    'mode_of_payment' => $pending->mode_of_payment,
    'comment'         => $pending->comment,
    'status'          => 'approved',
]);


        $pending->delete();

        // Notify employee
        Mail::to($invoice->employee_email)
            ->send(new InvoiceStatusNotification($invoice, 'approved'));

        return redirect()->route('invoices.index')->with('success', 'Invoice approved successfully.');
    }

    // Show reject form
    public function showRejectForm($id)
    {
        $pending = PendingInvoice::findOrFail($id);
        return view('invoices.reject', compact('pending'));
    }

    // Reject pending invoice
  // In InvoiceController.php

public function reject(Request $request, $id)
{
    $request->validate([
        'reason' => 'required|string|max:500'
    ]);

    $pending = PendingInvoice::findOrFail($id);

    // **********************************
    // 🛑 CHANGE: DO NOT DELETE, UPDATE STATUS
    // **********************************
    // Assuming PendingInvoice has a 'status' and 'rejection_reason' column
    $pending->update([
        'status' => 'rejected',
        'rejection_reason' => $request->reason, // You might need this column
    ]);

    // Notify employee
    Mail::to($pending->employee_email)
        ->send(new InvoiceStatusNotification($pending, 'rejected', $request->reason));

    return redirect()->route('invoices.index')->with('success', 'Invoice rejected.');
}

  public function getInvoicesByProject($projectName)
{
    try {
        $decodedProjectName = urldecode($projectName);

        // Try to find an approved Purchase Order for this project (if you use POs)
        $po = PurchaseOrder::where('project_name', $decodedProjectName)
            ->where('status', 'approved')
            ->first();

        // PO amount and basic PO info (may be null if no PO)
        $poAmount  = $po ? (float) $po->amount : null;
        $poNumber  = $po ? $po->po_number : null;
        $poId      = $po ? $po->id : null;
        $clientNameFromPO = $po ? $po->client_name : null;

        // Sum of all approved invoices for this project (received)
        $received = (float) Invoice::where('project_name', $decodedProjectName)
            ->where('status', 'approved')
            ->sum('amount');

        // remaining = PO amount - received (only if PO amount exists)
        $remaining = ($poAmount !== null) ? max($poAmount - $received, 0) : null;

        // Fallback client name: prefer PO client, else try to get from any invoice
        $clientName = $clientNameFromPO;
        if (!$clientName) {
            $inv = Invoice::where('project_name', $decodedProjectName)
                ->where('status', 'approved')
                ->first();
            $clientName = $inv ? $inv->client_name : null;
        }

        $details = [
            'client_name' => $clientName,
            'po_number'   => $poNumber,
            'po_id'       => $poId,
            'po_amount'   => $poAmount,   // PO total
            'received'    => $received,   // sum of invoices
            'remaining'   => $remaining,  // PO - received (or null if no PO)
        ];

        return response()->json($details);
    } catch (\Exception $e) {
        \Log::error("Error fetching invoice/PO details: " . $e->getMessage());
        return response()->json(['error' => 'Internal server error'], 500);
    }
}


    // Show single invoice
    public function show(Invoice $invoice)
    {
        return view('invoices.show', compact('invoice'));
    }

 public function edit(Invoice $invoice)
{
    $employees = Employee::all(); // import App\Models\Employee;
    return view('invoices.edit', compact('invoice', 'employees'));
}


    public function update(Request $request, Invoice $invoice)
{
    $invoice->update($request->all());

    return redirect()->route('invoices.index')
        ->with('success', 'Invoice updated successfully.');
}
public function destroy(Invoice $invoice)
{
    $invoice->delete();
    return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully.');
}



    public function approveViaEmail($id)
{
      $pending = PendingInvoice::findOrFail($id);

    // Invoice create karo aur pending se po_amount, total_received, remaining_amount le lo
    $invoice = Invoice::create([
        'employee_id'     => $pending->employee_id,
        'employee_name'   => $pending->employee_name,
        'employee_email'  => $pending->employee_email,
        'division_code'   => $pending->division_code,
        'date'            => $pending->date,
        'project_name'    => $pending->project_name,
        'client_name'     => $pending->client_name,
        'po_id'           => $pending->po_id,
        'po_number'       => $pending->po_number,
        'po_amount'       => $pending->po_amount ?? 0,
        'total_received'  => $pending->total_received ?? 0,
        'remaining_amount'=> $pending->remaining_amount ?? 0,
        'amount'          => $pending->amount,
        'mode_of_payment' => $pending->mode_of_payment,
        'comment'         => $pending->comment,
    ]);

    $pending->delete();
        
    // Send email notification to employee
    Mail::to($invoice->employee_email)
        ->send(new InvoiceStatusNotification($invoice, 'approved'));

      return redirect()->route('invoices.index')
    ->with('success', 'Invoice approval successfully. Email sent to employee.');
}
public function rejectViaEmail($id)
{
    $pending = PendingInvoice::findOrFail($id);

    // Send rejection email BEFORE deletion
    Mail::to($pending->employee_email)
        ->send(new InvoiceStatusNotification($pending, 'rejected', 'Rejected via email link'));

    // Delete pending invoice  
    $pending->delete();

  return redirect()->route('invoices.index')
    ->with('success', 'Invoice rejected successfully. Email sent to employee.');
}

// Employee invoice history: unique project names
public function myHistory()
{
    // Step 1: Get verified employee ID from session
    $employeeId = session('verified_employee_id');

    if (!$employeeId) {
        return redirect()->route('verify.form')->with('error', 'Please verify first.');
    }

    // Step 2: Fetch employee record
    $employee = Employee::find($employeeId);

    if (!$employee) {
        return back()->with('error', 'Employee record not found.');
    }

    // Step 3: Get unique project names for this employee
    $projects = Invoice::where('employee_id', $employee->id)
        ->select('project_name')
        ->distinct()
        ->orderBy('project_name', 'asc')
        ->get();

    // Step 4: Return the view
    return view('invoices.my-history', compact('employee', 'projects'));
}

// Show all invoices of selected project for this employee
public function myProjectInvoices($projectName)
{
    // Step 1: Get verified employee ID from session
    $employeeId = session('verified_employee_id');

    if (!$employeeId) {
        return redirect()->route('verify.form')->with('error', 'Please verify first.');
    }

    // Step 2: Fetch employee record
    $employee = Employee::find($employeeId);

    if (!$employee) {
        return back()->with('error', 'Employee record not found.');
    }

    // Step 3: Decode project name (in case of URL encoding)
    $projectName = urldecode($projectName);

    // Step 4: Fetch invoices for this employee and project
    $invoices = Invoice::where('employee_id', $employee->id)
        ->where('project_name', $projectName)
        ->orderBy('date', 'desc')
        ->get();

    // Step 5: Calculate total amount
    $totalAmount = $invoices->sum('amount');

    // Step 6: Return view
    return view('invoices.my-project-invoices', compact('employee', 'invoices', 'projectName', 'totalAmount'));
}



}

    

