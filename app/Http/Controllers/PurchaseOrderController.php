<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PendingPurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\PurchaseOrderApprovalRequest;
use App\Mail\PurchaseOrderStatusNotification;
use PDF; // Import PDF facade

class PurchaseOrderController extends Controller
{
    public function __construct()
{
    $this->middleware('permission:purchase-list')->only(['index', 'show']);
    $this->middleware('permission:purchase-create')->only(['create', 'store']);
    $this->middleware('permission:purchase-edit')->only(['edit', 'update']);
    $this->middleware('permission:purchase-delete')->only(['destroy']);
    $this->middleware('permission:purchase-approve')->only(['approve']);
    $this->middleware('permission:purchase-reject')->only(['reject']);
        $this->middleware('permission:purchaseorder-oes')->only(['oes']);
    $this->middleware('permission:purchaseorder-ott')->only(['ott']);
    $this->middleware('permission:purchaseorder-at')->only(['at']);
    $this->middleware('permission:purchaseorder-ot')->only(['ot']);
    $this->middleware('permission:purchaseorder-otr')->only(['otr']);
}
public function downloadPDF($id)
    {
        $po = PurchaseOrder::findOrFail($id);

        // Load view file and pass PO data
        $pdf = PDF::loadView('purchase-orders.pdf', compact('po'))
            ->setPaper('A4', 'portrait');

        // Filename like: PO-2025-10-001.pdf
        $fileName = 'PO-' . $po->po_number . '.pdf';

        // Return as download
        return $pdf->download($fileName);
    }
    // Display purchase order form
    public function create()
    {
        $departments = [
          'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
        ];

        return view('purchase-orders.create', compact('departments'));
    }

    // Store new purchase order (pending only)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department'             => 'required|in:OES,OTT,AT,OT,OTR',
            'project_name'           => 'required|string|max:255',
            'client_name'            => 'required|string|max:255',
            'user_email'             => 'required|email|max:255',
            'description'            => 'nullable|string',
            'amount'                 => 'required|numeric|min:0',
            'po_date'                => 'required|date',
            'expected_delivery_date' => 'nullable|date|after:po_date',
            'notes'                  => 'nullable|string'
        ]);

        // Audit for anomalous pricing spike
        $auditor = new \App\Services\POLedgerAuditor();
        $isAnomalous = $auditor->detectAnomaly(
            $validated['department'],
            (float) $validated['amount'],
            $validated['description'] ?? ''
        );

        // Save into pending table
        $pending = PendingPurchaseOrder::create(array_merge($validated, [
            'is_anomalous' => $isAnomalous
        ]));

        // Send email to Admin for approval
        Mail::to("itsalifiaz@gmail.com")
            ->send(new PurchaseOrderApprovalRequest($pending));

        if ($isAnomalous) {
            return redirect()->route('purchase-orders.create')
                ->with('success', 'Purchase Order submitted. ALERT: Anomalous pricing spike detected and routed to admin-pending status queue.');
        }

        return redirect()->route('purchase-orders.create')
            ->with('success', 'Purchase Order submitted for approval. Admin will review it.');
    }

    // Approve pending PO -> Move to purchase_orders
    public function approve($id)
    {
        $pending = PendingPurchaseOrder::findOrFail($id);

        $po = PurchaseOrder::create([
            'po_number'             => PurchaseOrder::generatePONumber(),
            'department'            => $pending->department,
            'project_name'          => $pending->project_name,
            'client_name'           => $pending->client_name,
            'user_email'            => $pending->user_email,
            'description'           => $pending->description,
            'amount'                => $pending->amount,
            'po_date'               => $pending->po_date,
            'expected_delivery_date'=> $pending->expected_delivery_date,
            'notes'                 => $pending->notes,
            'status'                => 'approved',
        ]);

        // Remove from pending table
        $pending->delete();

        // Notify user
        Mail::to($po->user_email)->send(new PurchaseOrderStatusNotification($po, 'approved'));

        return redirect()->route('purchase-orders.index')
            ->with('success', 'PO approved successfully.');
    }

    // Show reject form
    public function showRejectForm($id)
    {
        $po = PendingPurchaseOrder::findOrFail($id);
        return view('purchase-orders.reject', compact('po'));
    }

    // Reject PO with comment
   public function reject(Request $request, $id)
{
    $request->validate([
        'reason' => 'required|string|max:500'
    ]);

    $pending = PendingPurchaseOrder::findOrFail($id);

    // Move to main purchase_orders with rejected status
    $po = PurchaseOrder::create([
        'po_number'             => PurchaseOrder::generatePONumber(),
        'department'            => $pending->department,
        'project_name'          => $pending->project_name,
        'client_name'           => $pending->client_name,
        'user_email'            => $pending->user_email,
        'description'           => $pending->description,
        'amount'                => $pending->amount,
        'po_date'               => $pending->po_date,
        'expected_delivery_date'=> $pending->expected_delivery_date,
        'notes'                 => $request->reason,
        'status'                => 'rejected',
    ]);

    // Remove from pending table
    $pending->delete();

    // Notify user
    Mail::to($po->user_email)->send(new PurchaseOrderStatusNotification($po, 'rejected'));

    return redirect()->route('purchase-orders.index')
        ->with('success', 'PO rejected successfully.');
}


    // Get projects by department (AJAX) -> from approved POs only
    public function getProjectsByDepartment($department)
    {
        try {
            Log::info("Fetching projects for department: " . $department);

            $projects = PurchaseOrder::where('department', $department)
                ->where('status', 'approved')
                ->pluck('project_name')
                ->unique()
                ->values()
                ->toArray();

            Log::info("Found projects: " . json_encode($projects));

            return response()->json($projects);
        } catch (\Exception $e) {
            Log::error("Error in getProjectsByDepartment: " . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    // Get PO details by project name (AJAX) -> from approved POs only
    public function getPODetails($projectName)
    {
        try {
            $decodedProjectName = urldecode($projectName);
            Log::info("Fetching PO details for project: " . $decodedProjectName);

            $po = PurchaseOrder::where('project_name', $decodedProjectName)
                ->where('status', 'approved')
                ->first();

            if ($po) {
                $details = [
                    'client_name' => $po->client_name,
                    'po_number'   => $po->po_number,
                    'po_id'       => $po->id,
                      'amount'      => $po->amount,
                ];
                Log::info("PO details found: " . json_encode($details));
                return response()->json($details);
            }

            Log::info("No PO found for project: " . $decodedProjectName);
            return response()->json(null);
        } catch (\Exception $e) {
            Log::error("Error in getPODetails: " . $e->getMessage());
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }


     public function departments()
{
    $departments = [
        'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    $stats = [];

    foreach ($departments as $key => $name) {
        $approved = PurchaseOrder::where('department', $key)->where('status', 'approved')->get();
        $pending  = PendingPurchaseOrder::where('department', $key)->get();

        $stats[] = [
            'code'         => $key,
            'name'         => $name,
            'totalPOs'     => $approved->count() + $pending->count(),
            'approvedPOs'  => $approved->count(),
            'pendingPOs'   => $pending->count(),
            'totalAmount'  => $approved->sum('amount') + $pending->sum('amount'),
        ];
    }

    return view('purchase-orders.departments', compact('stats'));
}
public function oes()
{
    $department = 'OES';
    $name = 'Oya Engineering Service';

    $approved = PurchaseOrder::where('department', $department)
        ->where('status', 'approved')
        ->get();

    $pending = PendingPurchaseOrder::where('department', $department)->get();

    $totalPOs = $approved->count() + $pending->count();
    $approvedPOs = $approved->count();
    $pendingPOs = $pending->count();
    $totalAmount = $approved->sum('amount') + $pending->sum('amount');

    return view('purchase-orders.oes', compact(
        'department',
        'name',
        'approved',
        'pending',
        'totalPOs',
        'approvedPOs',
        'pendingPOs',
        'totalAmount'
    ));
}


public function ott()
{
    $department = 'OTT';
    $name = 'Oya Travel and Tourism';

    $approved = PurchaseOrder::where('department', $department)
        ->where('status', 'approved')
        ->get();

    $pending = PendingPurchaseOrder::where('department', $department)->get();

    $totalPOs = $approved->count() + $pending->count();
    $approvedPOs = $approved->count();
    $pendingPOs = $pending->count();
    $totalAmount = $approved->sum('amount') + $pending->sum('amount');

    return view('purchase-orders.ott', compact(
        'department',
        'name',
        'approved',
        'pending',
        'totalPOs',
        'approvedPOs',
        'pendingPOs',
        'totalAmount'
    ));
}


public function at()
{
    $department = 'AT';
    $name = 'Abdullah Traders';

    $approved = PurchaseOrder::where('department', $department)
        ->where('status', 'approved')
        ->get();

    $pending = PendingPurchaseOrder::where('department', $department)->get();

    $totalPOs = $approved->count() + $pending->count();
    $approvedPOs = $approved->count();
    $pendingPOs = $pending->count();
    $totalAmount = $approved->sum('amount') + $pending->sum('amount');

    return view('purchase-orders.at', compact(
        'department',
        'name',
        'approved',
        'pending',
        'totalPOs',
        'approvedPOs',
        'pendingPOs',
        'totalAmount'
    ));
}


public function ot()
{
    $department = 'OT';
    $name = 'Oya Technologies';

    $approved = PurchaseOrder::where('department', $department)
        ->where('status', 'approved')
        ->get();

    $pending = PendingPurchaseOrder::where('department', $department)->get();

    $totalPOs = $approved->count() + $pending->count();
    $approvedPOs = $approved->count();
    $pendingPOs = $pending->count();
    $totalAmount = $approved->sum('amount') + $pending->sum('amount');

    return view('purchase-orders.ot', compact(
        'department',
        'name',
        'approved',
        'pending',
        'totalPOs',
        'approvedPOs',
        'pendingPOs',
        'totalAmount'
    ));
}


public function otr()
{
    $department = 'OTR';
    $name = 'Oya Training';

    $approved = PurchaseOrder::where('department', $department)
        ->where('status', 'approved')
        ->get();

    $pending = PendingPurchaseOrder::where('department', $department)->get();

    $totalPOs = $approved->count() + $pending->count();
    $approvedPOs = $approved->count();
    $pendingPOs = $pending->count();
    $totalAmount = $approved->sum('amount') + $pending->sum('amount');

    return view('purchase-orders.otr', compact(
        'department',
        'name',
        'approved',
        'pending',
        'totalPOs',
        'approvedPOs',
        'pendingPOs',
        'totalAmount'
    ));
}

// Show all Purchase Orders for a specific department
public function showDepartmentProjects($department)
{
    $departments = [
      'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    // Validate department
    if (!array_key_exists($department, $departments)) {
        abort(404, 'Invalid department');
    }

    // Fetch all approved POs for the department
    $purchaseOrders = PurchaseOrder::where('department', $department)
        ->orderBy('created_at', 'desc')
        ->get();

    $departmentName = $departments[$department];

    return view('purchase-orders.department-projects', compact('purchaseOrders', 'department', 'departmentName'));
}
public function showTeamLeadProject($department)
{
   
    $departments = [
      'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    // Validate department
    if (!array_key_exists($department, $departments)) {
        abort(404, 'Invalid department');
    }

    // Fetch all approved POs for the department
    $purchaseOrders = PurchaseOrder::where('department', $department)
        ->orderBy('created_at', 'desc')
        ->get();

    $departmentName = $departments[$department];


    return view('purchase-orders.teamleadproject', compact('purchaseOrders', 'department', 'departmentName'));
}




public function index()
{
    $totalPOs = PurchaseOrder::count();
    $approvedPOsList = PurchaseOrder::where('status', 'approved')->get();
    $pendingPOsList = PendingPurchaseOrder::all();
    $rejectedPOsList = PurchaseOrder::where('status', 'rejected')->get();

    return view('purchase-orders.index', [
        'totalPOs' => $totalPOs,
        'approvedPOs' => $approvedPOsList->count(),
        'pendingPOs' => $pendingPOsList->count(),
        'rejectedPOs' => $rejectedPOsList->count(),
        'approvedPOsList' => $approvedPOsList,
        'pendingPOsList' => $pendingPOsList,
        'rejectedPOsList' => $rejectedPOsList,
    ]);
}

// Edit form for PO
public function edit($id)
{
    // Can edit only approved POs
    $po = PurchaseOrder::findOrFail($id);

    $departments = [
       'OES' => 'Oya Engineering Service ',
        'OTT'  => 'Oya Travel and Tourism',
        'AT'  => 'Abdullah Traders ',
        'OT'  => 'Oya Technologies ',
        'OTR' => 'Oya Training ',
    ];

    return view('purchase-orders.edit', compact('po', 'departments'));
}

// Update PO (no validation)
public function update(Request $request, $id)
{
    $po = PurchaseOrder::findOrFail($id);

    $po->update([
        'department'            => $request->department,
        'project_name'          => $request->project_name,
        'client_name'           => $request->client_name,
        'user_email'            => $request->user_email,
        'description'           => $request->description,
        'amount'                => $request->amount,
        'po_date'               => $request->po_date,
        'expected_delivery_date'=> $request->expected_delivery_date,
        'notes'                 => $request->notes,
    ]);

    return redirect()->route('purchase-orders.index')
        ->with('success', 'Purchase Order updated successfully.');
}

// Delete PO
public function destroy($id)
{
    $po = PurchaseOrder::findOrFail($id);
    $po->delete();

    return redirect()->route('purchase-orders.index')
        ->with('success', 'Purchase Order deleted successfully.');
}

}
