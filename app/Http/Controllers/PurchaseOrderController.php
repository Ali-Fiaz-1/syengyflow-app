<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PendingPurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\PurchaseOrderApprovalRequest;
use App\Mail\PurchaseOrderStatusNotification;

class PurchaseOrderController extends Controller
{
    // Display purchase order form
    public function create()
    {
        $departments = [
            'OES' => 'Ocentra Engineering Service (OES)',
            'OG'  => 'Ocentra Group (OG)',
            'AT'  => 'Abdullah Traders (AT)',
            'OT'  => 'Ocentra Technologies (OT)',
            'OTR' => 'Ocentra Training (OTR)'
        ];

        return view('purchase-orders.create', compact('departments'));
    }

    // Store new purchase order (pending only)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'department'             => 'required|in:OES,OG,AT,OT,OTR',
            'project_name'           => 'required|string|max:255',
            'client_name'            => 'required|string|max:255',
            'user_email'             => 'required|email|max:255',
            'description'            => 'nullable|string',
            'amount'                 => 'required|numeric|min:0',
            'po_date'                => 'required|date',
            'expected_delivery_date' => 'nullable|date|after:po_date',
            'notes'                  => 'nullable|string'
        ]);

        // Save into pending table
        $pending = PendingPurchaseOrder::create($validated);

        // Send email to Admin for approval
        Mail::to("ahmadalikamboh0325@gmail.com")
            ->send(new PurchaseOrderApprovalRequest($pending));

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

        $po = PendingPurchaseOrder::findOrFail($id);

        // Option 1: Delete after rejection
        $po->delete();

        // Option 2 (if you want to keep record): 
        // $po->update(['status' => 'rejected', 'notes' => $request->reason]);

        // Notify user
        Mail::to($po->user_email)->send(new PurchaseOrderStatusNotification($po, 'rejected'));

        return redirect()->route('purchase-orders.create')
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
        'OES' => 'Ocentra Engineering Service (OES)',
        'OG'  => 'Ocentra Group (OG)',
        'AT'  => 'Abdullah Traders (AT)',
        'OT'  => 'Ocentra Technologies (OT)',
        'OTR' => 'Ocentra Training (OTR)',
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


public function index()
{
    
    // Approved POs from purchase_orders table
    $approvedPOsList = PurchaseOrder::where('status', 'approved')
        ->orderBy('created_at', 'desc')
        ->get();

    // Pending POs from pending_purchase_orders table
    $pendingPOsList = PendingPurchaseOrder::orderBy('created_at', 'desc')->get();

    // Rejected POs - you might need to adjust this based on your implementation
    $rejectedPOsList = collect(); // Adjust based on how you track rejected POs

    $stats = [
        'totalPOs' => $approvedPOsList->count() + $pendingPOsList->count() + $rejectedPOsList->count(),
        'approvedPOs' => $approvedPOsList->count(),
        'pendingPOs' => $pendingPOsList->count(),
        'rejectedPOs' => $rejectedPOsList->count(),
    ];

    return view('purchase-orders.index', array_merge($stats, [
        'approvedPOsList' => $approvedPOsList,
        'pendingPOsList' => $pendingPOsList,
        'rejectedPOsList' => $rejectedPOsList,
    ]));
}
}
