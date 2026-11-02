<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>syergyflow  - Expense Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
       /* --- Amazing & Modern Design Palette --- */
:root {
    --color-neutral-dark: #2c3e50; /* Deep navy for primary text and elements */
    --color-neutral-light: #ecf0f1; /* Off-white/light grey for backgrounds */
    --color-accent: #e67e22; /* A warm, sophisticated orange for primary actions */
    --color-success: #27ae60;
    --color-card-bg: #ffffff;
    --color-border: #dcdde1; /* Very subtle border */
    --color-text-muted: #95a5a6;
    --shadow-elevated: 0 10px 30px -5px rgba(0, 0, 0, 0.1), 0 5px 15px -3px rgba(0, 0, 0, 0.05);
    --radius-large: 1.25rem; /* Smoother, larger radius */
}

body {
    font-family: 'Montserrat', sans-serif; /* A more modern, geometric font */
    background-color: var(--color-neutral-light);
    color: var(--color-neutral-dark);
}



/* --- Card & Layout --- */

.container {
    max-width: 1100px; /* Slightly wider */
    padding: 3rem 0;
}

.expense-card { 
    background-color: var(--color-card-bg);
    border-radius: var(--radius-large);
    box-shadow: var(--shadow-elevated); /* Elevated, subtle shadow */
    overflow: hidden;
}

/* --- Header & Title Bar --- */

.card-header {
    background: var(--color-neutral-dark); 
    padding: 2rem;
    border-bottom: 5px solid var(--color-accent);
    color: white;
}

.card-header h2 {
    font-size: 1.8rem;
    font-weight: 700;
}

/* History Button Styling */
.btn-light {
    color: white;
    background-color: transparent;
    border: 2px solid white;
    padding: 0.75rem 1.5rem;
    border-radius: 0.75rem;
    transition: all 0.3s ease;
}

.btn-light:hover {
    background-color: white;
    color: var(--color-neutral-dark);
}

/* --- Verification & Balance Block --- */

.balance-display {
    padding: 1.5rem 2rem;
    background-color: #f6f7f8; /* Soft background contrast */
    border-radius: var(--radius-large);
    margin-bottom: 2rem;
    border: 1px solid var(--color-border);
}

.verified-badge {
    color: var(--color-success);
    font-weight: 700;
}

.balance-amount {
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--color-accent);
}

/* --- Section Titles --- */

.section-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--color-neutral-dark);
    padding-bottom: 0.5rem;
    margin-top: 2rem;
    margin-bottom: 1.5rem;
    border-bottom: 1px dashed var(--color-border); /* Subtle line */
}

/* --- Form Controls --- */

.form-label {
    font-weight: 600;
    font-size: 0.95rem;
    color: var(--color-neutral-dark);
    opacity: 0.8;
}

.form-control, .form-select {
    padding: 1rem;
    border: 2px solid var(--color-border);
    border-radius: 0.75rem;
    background-color: #fdfdfd;
}

.form-control:focus, .form-select:focus {
    border-color: var(--color-accent);
    box-shadow: 0 0 0 4px rgba(230, 126, 34, 0.15);
}

/* Input Group Styling for PKR */
.input-group-text {
    background-color: var(--color-accent);
    color: white;
    border: 2px solid var(--color-accent);
    padding: 1rem;
    border-top-left-radius: 0.75rem;
    border-bottom-left-radius: 0.75rem;
    font-weight: 700;
}
.input-group input {
    border-left: none;
}

/* --- Buttons --- */

.btn {
    padding: 1rem 2rem;
    font-weight: 700;
    border-radius: 0.75rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.btn-outline-secondary {
    background-color: transparent;
    border: 2px solid var(--color-text-muted);
    color: var(--color-text-muted);
}

.btn-outline-secondary:hover {
    background-color: var(--color-text-muted);
    color: white;
}

.btn-approval {
    background-color: var(--color-accent);
    color: white;
    box-shadow: 0 8px 20px rgba(230, 126, 34, 0.4);
}

.btn-approval:hover {
    background-color: #d35400; /* Darker shade of accent */
    box-shadow: 0 10px 25px rgba(230, 126, 34, 0.6);
    transform: translateY(-2px);
}

/* Info Badges */
.badge.bg-primary { background-color: var(--color-neutral-dark) !important; font-weight: 600; }
.badge.bg-secondary { background-color: var(--color-text-muted) !important; font-weight: 600; }
.badge.bg-info { background-color: #3498db !important; font-weight: 600; }

/* --- Responsiveness (CSS Grid rules are carried over) --- */

.row.g-3 {
    display: grid;
    gap: 1.5rem;
    grid-template-columns: 1fr; /* Default: Single column for mobile */
}

/* Desktop Grid Rules (Adjusting for the expense form structure) */
@media (min-width: 768px) {
    /* Basic Info Section: 2 wide + 1 + 1 columns */
    .row.g-3:has(> .col-md-6:first-child) {
        grid-template-columns: repeat(4, 1fr);
    }
    .row.g-3:has(> .col-md-6:first-child) > .col-md-6 {
        grid-column: span 2;
    }
    .row.g-3:has(> .col-md-6:first-child) > .col-md-3 {
        grid-column: span 1;
    }

    /* Project/Expense Details Sections: 3 columns */
    .row.g-3:has(> .col-md-4) {
        grid-template-columns: repeat(3, 1fr);
    }

    /* Payment Details Section: 2 columns */
    .row.g-3:has(> .col-md-6) {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Mobile Overrides for Clean Stacking */
@media (max-width: 767px) {
    .p-6 { padding: 1rem; }
    
    .card-header .d-flex,
    .balance-display .d-flex {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .btn-light {
        width: 100%;
        margin-top: 1rem;
    }
    .balance-display .text-end {
        text-align: center !important;
    }
    
    .d-flex.justify-content-between.mt-4 {
        flex-direction: column;
        gap: 1rem;
    }
    .btn {
        width: 100%;
    }
}
    </style>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5.0.0/dist/tesseract.min.js"></script>
</head>
<body>
    <!-- Alert Container for displaying messages -->
       @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')

    <!-- Header -->
      @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
<main class="flex-1 p-2 lg:p-10">
  <div class="max-w-6xl mx-auto">
    <div class="alert-container mb-6"></div>
    
    <div class="bg-white shadow-2xl rounded-xl border border-gray-100 overflow-hidden transform transition duration-300 hover:shadow-indigo-300/50">
      
      <div class="bg-indigo-700 p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
          <h2 class="text-xl md:text-3xl font-bold flex items-center gap-3 text-white">
            <i class="fas fa-file-invoice-dollar"></i> New Expense 
          </h2>
        </div>
        
        @if($verifiedEmployee->teamLead)
        <div class="bg-white/20 text-white px-3 py-1 rounded-full font-semibold text-sm flex items-center gap-2 border border-white/50">
          <i class="fas fa-user-tie"></i> Team Lead: {{ $verifiedEmployee->teamLead->name }}
        </div>
        @endif
      </div>

      <div class="p-6 sm:p-8 space-y-8">
        @include('ai-form-helper', ['formType' => 'expense'])
        @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg p-4 transition-all duration-300">
          <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif
        
        <div class="bg-indigo-50 p-5 rounded-xl border border-indigo-200 flex flex-col sm:flex-row sm:justify-between gap-4 items-start sm:items-center">
          <div class="flex items-center gap-3 flex-wrap">
            <span class="text-green-700 font-bold flex items-center gap-1 bg-green-100 px-3 py-1 rounded-full text-sm">
              <i class="fas fa-check-circle"></i> Verified Employee
            </span>
            <strong class="text-lg text-gray-800">{{ $verifiedEmployee->name }}</strong>
            <span class="text-gray-500 text-sm">({{ $verifiedEmployee->employee_id }})</span>
          </div>
          <div class="text-sm text-gray-600 flex gap-6 flex-wrap mt-2 sm:mt-0">
            <div>
              <div class="uppercase text-xs font-medium">Department</div>
              <span class="bg-indigo-200 text-indigo-800 px-3 py-1 rounded-lg font-semibold">{{ $dept }}</span>
            </div>
            <div>
              <div class="uppercase text-xs font-medium">Remaining Balance</div>
              <span class="font-mono text-xl text-indigo-700 font-bold">PKR {{ number_format($verifiedEmployee->remaining_balance,2) }}</span>
            </div>
          </div>
        </div>
        
        <form id="expenseForm" method="POST" action="{{ route('expenses.submitForApproval') }}" class="space-y-8">
          @csrf
          <input type="hidden" name="employee_id" value="{{ $verifiedEmployee->id }}">
          <input type="hidden" name="team_lead_email" value="{{ $verifiedEmployee->teamLead->email ?? '' }}">
          <input type="hidden" name="team_lead_name" value="{{ $verifiedEmployee->teamLead->name ?? '' }}">
          
          <!-- OCR Upload Box -->
          <div class="bg-indigo-50/50 p-5 rounded-xl border border-indigo-100 space-y-4 mb-6">
            <h5 class="font-bold text-lg text-indigo-900 flex items-center gap-2">
              <i class="fas fa-magic text-indigo-600"></i> Intelligent Expense Auto-Fill (OCR)
            </h5>
            <p class="text-sm text-indigo-700">
              Upload a bill photo to automatically extract fields like client name, date, invoice amount, and expense category.
            </p>
            <div class="flex flex-col sm:flex-row items-center gap-4">
              <div class="flex-1 w-full">
                <input type="file" id="ocr_file_input" class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-white transition focus:outline-none focus:ring-2 focus:ring-indigo-500" accept="image/*">
              </div>
              <button type="button" id="trigger_ocr_btn" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-2.5 rounded-lg transition duration-150 flex items-center justify-center gap-2">
                <i class="fas fa-print"></i> Run OCR Scan
              </button>
            </div>
            <!-- Progress Indicator -->
            <div id="ocr_status_wrapper" class="hidden mt-2">
              <div class="flex items-center gap-3 text-indigo-600 text-sm">
                <i class="fas fa-spinner fa-spin text-lg"></i>
                <span id="ocr_status_text">Reading bill contents...</span>
              </div>
            </div>
          </div>

          <div class="space-y-4">
            <h5 class="font-bold text-xl flex items-center gap-2 text-gray-800 border-b pb-2 mb-4">
              <i class="fas fa-info-circle text-indigo-600"></i> Basic Information
            </h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">Division</label>
                <input class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-gray-100 focus:outline-none" value="{{ $divisionNames[$dept] }} ({{ $dept }})" disabled>
              </div>
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">Date <span class="text-red-500">*</span></label>
                <input class="w-full border border-gray-300 rounded-lg px-4 py-2.5 transition duration-150 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('date') border-red-500 ring-1 ring-red-500 @enderror" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                @error('date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">Approved By</label>
                <input class="w-full border border-gray-300 rounded-lg px-4 py-2.5 transition duration-150 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('approved_by') border-red-500 ring-1 ring-red-500 @enderror" name="approved_by" value="{{ old('approved_by') }}" placeholder="Manager/Director">
                @error('approved_by') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
            </div>
          </div>
          
          <div class="space-y-4">
            <h5 class="font-bold text-xl flex items-center gap-2 text-gray-800 border-b pb-2 mb-4">
              <i class="fas fa-project-diagram text-indigo-600"></i> Project Information
            </h5>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">Project Name <span class="text-red-500">*</span></label>
                <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white transition duration-150 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('project_name') border-red-500 ring-1 ring-red-500 @enderror" name="project_name" id="project_name" required>
                  <option value="">Select Project</option>
                </select>
                @error('project_name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
              </div>
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">Client Name</label>
                <input class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-gray-100" id="client_name" name="client_name" readonly>
                <input type="hidden" name="po_id" id="po_id">
              </div>
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">PO Number</label>
                <input class="w-full border border-gray-300 rounded-lg px-4 py-2.5 bg-gray-100" id="po_number" name="po_number" readonly>
              </div>
            </div>
          </div>
          
          <div class="space-y-4">
            <h5 class="font-bold text-xl flex items-center gap-2 text-gray-800 border-b pb-2 mb-4">
              <i class="fas fa-receipt text-indigo-600"></i> Expense Category
            </h5>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
              <div>
                <label class="block text-start mb-1 font-medium text-gray-700">Expense Category <span class="text-red-500">*</span></label>
                <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="expense_category" id="expense_category" required>
                  <option value="">Select Category</option>
                  <option value="Office_Expense" {{ old('expense_category') == 'Office_Expense' ? 'selected' : '' }}>Office Expense</option>
                  <option value="Project_Expense" {{ old('expense_category') == 'Project_Expense' ? 'selected' : '' }}>Project Expense</option>
                  <option value="Personal_Expense" {{ old('expense_category') == 'Personal_Expense' ? 'selected' : '' }}>Personal Expense</option>
                </select>
              </div>
              <div id="subcategory-container" class="hidden">
                <label class="block text-start mb-1 font-medium text-gray-700">Subcategory <span class="text-red-500">*</span></label>
                <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="expense_subcategory" id="expense_subcategory" required>
                  <option value="">Select Subcategory</option>
                </select>
              </div>
              <div id="nested-subcategory-container" class="hidden">
                <label class="block text-start mb-1 font-medium text-gray-700">Specific Expense <span class="text-red-500">*</span></label>
                <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="expense_nested_subcategory" id="expense_nested_subcategory" required>
                  <option value="">Select Specific Expense</option>
                </select>
              </div>
            </div>
          </div>
          
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div>
              <label class="block text-start mb-1 font-medium text-gray-700">Expense Amount <span class="text-red-500">*</span></label>
              <div class="flex">
                <span class="inline-flex items-center px-4 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 text-gray-600 font-semibold">PKR</span>
                <input class="flex-1 border border-gray-300 rounded-r-lg px-4 py-2.5 transition duration-150 ease-in-out focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('amount') border-red-500 ring-1 ring-red-500 @enderror" type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" required>
              </div>
            </div>
            <div>
              <label class="block text-start mb-1 font-medium text-gray-700">Bill Status <span class="text-red-500">*</span></label>
              <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="bill_status" required>
                <option value="Available" {{ old('bill_status') == 'Available' ? 'selected' : '' }}>Available</option>
                <option value="Not Available" {{ old('bill_status') == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                <option value="Pending" {{ old('bill_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
              </select>
            </div>
            <div>
              <label class="block text-start mb-1 font-medium text-gray-700">Mode of Payment <span class="text-red-500">*</span></label>
              <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="mode_of_payment" required>
                <option value="Cash" {{ old('mode_of_payment') == 'Cash' ? 'selected' : '' }}>Cash</option>
                <option value="Cheque" {{ old('mode_of_payment') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                <option value="Online" {{ old('mode_of_payment') == 'Online' ? 'selected' : '' }}>Online</option>
              </select>
            </div>
            <div>
              <label class="block text-start mb-1 font-medium text-gray-700">Status <span class="text-red-500">*</span></label>
              <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="status" required>
                <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Complete" {{ old('status') == 'Complete' ? 'selected' : '' }}>Complete</option>
              </select>
            </div>
          </div>
          
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
              <label class="block text-start mb-1 font-medium text-gray-700">Paid By <span class="text-red-500">*</span></label>
              <select class="w-full border border-gray-300 rounded-lg px-4 py-2.5 appearance-none bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="paid_by" id="paid_by" required>
                <option value="">Select</option>
                <option {{ old('paid_by') == 'Qamar Hassan Iqbal' ? 'selected' : '' }}>Qamar Hassan Iqbal</option>
                <option {{ old('paid_by') == 'Account Handler' ? 'selected' : '' }}>Account Handler</option>
                <option {{ old('paid_by') == 'Office Boy' ? 'selected' : '' }}>Office Boy</option>
                <option {{ old('paid_by') == 'Receptionist' ? 'selected' : '' }}>Receptionist</option>
                <option {{ old('paid_by') == 'syergyflow ' ? 'selected' : '' }}>syergyflow </option>
                <option {{ old('paid_by') == 'Abdullah Traders' ? 'selected' : '' }}>Abdullah Traders</option>
                <option {{ old('paid_by') == 'syergyflow Technologies' ? 'selected' : '' }}>syergyflow Technologies</option>
                <option {{ old('paid_by') == 'syergyflow Training' ? 'selected' : '' }}>syergyflow Training</option>
                <option value="other" {{ old('paid_by') == 'other' ? 'selected' : '' }}>Other</option>
              </select>
            </div>
            <div id="paidByOtherWrap" class="dynamic-field hidden">
              <label class="block text-start mb-1 font-medium text-gray-700">Specify Other Payer</label>
              <input class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="paid_by_other" value="{{ old('paid_by_other') }}" placeholder="Enter who made payment">
            </div>
            
            <div class="col-span-1 sm:col-span-2">
              <label class="block text-start mb-1 font-medium text-gray-700">Comment</label>
              <textarea class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" name="comment" rows="3" placeholder="Optional comments about this expense">{{ old('comment') }}</textarea>
            </div>
          </div>
          
          <div class="flex flex-col sm:flex-row justify-end gap-4 pt-4 border-t border-gray-200">
            <button type="reset" class="w-full sm:w-auto px-8 py-3 border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-100 transition duration-150 ease-in-out flex items-center justify-center gap-2">
              <i class="fas fa-undo"></i> Reset Form
            </button>
            <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-150 ease-in-out shadow-md shadow-indigo-500/50 flex items-center justify-center gap-2">
              <i class="fas fa-paper-plane"></i> Submit for Approval
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>


  


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Expense category data structure
    const expenseCategories = {
        "Office_Expense": {
            "Admin_Office_Supplies_Consumables": [
                "Cleaning Supplies (mops, detergents)",
                "First Aid Kits",
                "Nameplates & Signboards",
                "Office Decor (plants, posters, etc.)",
                "Pantry (coffee, tea, snacks)",
                "Printing Supplies (ink, paper)",
                "Stationery (pens, papers, files)",
                "Team Building Events",
                "Birthday/Anniversary Gifts",
                "Festival Celebrations",
                "Client Visit Hospitality"
            ],
            "Auditing_Financial_Oversight": [
                "Internal Audit",
                "Statutory Audit",
                "Financial Modelling Tools",
                "Audit File Printing"
            ],
            "Courier_Communication": [
                "Bulk SMS/Email Tools",
                "Courier Services (TCS, OCS, etc)",
                "Government Correspondence",
                "Post Office Charges",
                "WhatsApp Business API Charges"
            ],
            "CSR_Donations": [
                "CSR Spending",
                "School Sponsorships",
                "Blood Camps/Health Drives",
                "Educational Donations",
                "Blood Camps",
                "Skill Development Funding"
            ],
            "Furniture_IT_Equipment": [
                "Asset Insurance",
                "Chairs, Desks, Filing Cabinets",
                "General Office Tools (screwdrivers, drills, testers for internal use)",
                "Laptops, Desktops, Monitors",
                "Office Furniture",
                "Printers & Scanners",
                "Projectors, Smart TVs",
                "Routers & Network Devices",
                "Software Subscriptions (MS Office, AutoCAD, CRM)",
                "UPS/Backup Systems",
                "Office Insurance",
                "Employee Group Insurance",
                "Equipment Insurance",
                "Solar Testing Equipment",
                "Lost/Damaged Goods"
            ],
            "HR_Salaries": [
                "Admin & Support Staff Salaries",
                "Attendance & Biometric Systems",
                "Employee Joining Kits",
                "HR Manager Salary",
                "HR Software",
                "Payroll Processing Charges",
                "Recruitment Expenses",
                "Uniforms (if any)",
                "Performance Bonuses",
                "CEO Coaching Programs"
            ],
            "Maintenance_Repairs": [
                "Building Maintenance",
                "IT Repair & Support",
                "Tool Servicing"
            ],
            "Marketing_Branding": [
                "Corporate Gifts",
                "Event Sponsorship",
                "Local Newspaper Ads",
                "Printing Brochures, Banners",
                "Social Media Campaigns",
                "Website Hosting & Maintenance"
            ],
            "Miscellaneous_Expenses": [
                "Rounding-Off Adjustments",
                "Cash Shortage/Overage",
                "Gifts to Govt Officials",
                "Event Sponsorship",
                "Insurance Premiums"
            ],
            "Office_Renovation_Improvements": [
                "Partition Installation",
                "Painting/Wallpaper",
                "Flooring & Carpeting",
                "Lighting Upgrades",
                "Plants/Office Greenery"
            ],
            "Professional_Services": [
                "Accounting & Audit Fees",
                "CA/CS Consultancy",
                "ISO/MSME Certifications",
                "Legal & Compliance",
                "Professional Registration fees",
                "Processing Fees"
            ],
            "Rent_Utilities_Maintenance": [
                "Accomodation Rent",
                "Electricity Bills",
                "Gas Bill",
                "Generator/DG Set Fuel & Maintenance",
                "Internet & Phone Bills",
                "Lift, AC, or Facility Maintenance",
                "Office Rent",
                "Pest Control",
                "Security Services",
                "Water Bill"
            ],
            "Software_Subscriptions": [
                "Accounting Software (Tally, Zoho Books)",
                "Adobe Suite, Design Tools",
                "Antivirus/Firewall Tools",
                "Cloud Storage (Google Drive, Dropbox)",
                "Communication Tools (Zoom, Slack, Microsoft Teams)",
                "CRM Tools (Zoho, Salesforce)",
                "Office 365 / Google Workspace"
            ],
            "Taxes_Statutory_Payments": [
                "GST Paid (Reverse Charge)",
                "TDS Paid",
                "Income Tax",
                "Professional Tax",
                "PF/ESI Contributions",
                "Import Duties/Customs",
                "Late Fees & Penalties",
                "Import Duty & Customs",
                "Stamp Duty / Notary Fees",
                "Late Fees/Penalties"
            ],
            "Travel_Local_Transport": [
                "Cab or Auto Fare (local)",
                "Fuel for Admin Use",
                "Local Transport Reimbursements",
                "Parking Fees, Tolls",
                "Vehicle Maintenance"
            ]
        },
        "Project_Expense": {
            "After_Sales_Expense": [
                "Alumni Networking Events",
                "Bug Fixes & Patch Releases",
                "Career Counseling",
                "Client Training (Webinars/Manuals)",
                "Complaint Handling Staff Cost",
                "Customer Support Software",
                "Documentation Updates",
                "Feedback Collection Tools",
                "Field Visits for Replacement",
                "Hosting Renewal & Backup Costs",
                "Loyalty Programs",
                "Monitoring Software Subscription",
                "On-Site Repair Visits",
                "Product Returns",
                "Re-training Sessions",
                "Refund Handling Charges",
                "Review Management Tools",
                "Service Team Salaries",
                "SLA-based Support Staff Cost",
                "Spare Inverters/Breakers for Warranty",
                "Student Portal Maintenance",
                "Student Support Chat Tools",
                "Travel/Fuel for Service Team",
                "Warranty Processing",
                "Staff Lunch/Subsidies",
                "Client Visit Hospitality"
            ],
            "Operations_Expense": [
                "Accommodation for Installation Team",
                "Activity Bookings (safaris, tickets)",
                "Cable, DC/AC Boxes",
                "Classroom Rent & Equipment",
                "Code Review Platforms",
                "Customer Support Software",
                "Developer Salaries",
                "Earthing Materials",
                "Exam Setup & Certification Printing",
                "Field Visits for Replacement",
                "Flight Bookings",
                "Food Packages",
                "Foreign Exchange Charges",
                "Guest Speaker Travel & Honorarium",
                "Handouts & Study Material",
                "Hotel & Accommodation for Client",
                "Insurance (trip/cancellation)",
                "Inverter Purchase",
                "Labor & Subcontractor Charges",
                "LMS Software (Moodle, Teachable)",
                "Mounting Structures",
                "Net metering Charges",
                "Nut-Bolt, Brackets",
                "Others",
                "Payment Gateway Fees (Razorpay, Stripe)",
                "Product Returns",
                "Server Costs (AWS, Azure)",
                "Service Team Salaries",
                "Site Civil Work",
                "Solar Panel Purchase",
                "Team Food",
                "Testing Tools (Clamp Meter, Tester, Earth Tester, etc)",
                "Tool Kit Purchase/Rental",
                "Tour Guide Fees",
                "Trainer Fees/Salaries",
                "Transportation (cabs, coaches)",
                "Transportation Charges",
                "UI/UX Tool Subscription (Figma, Adobe XD)",
                "Version Control (GitHub, GitLab)",
                "Visa Charges",
                "Warranty Processing",
                "Government Permits & Licenses",
                "Site Safety Compliance",
                "Testing & Commissioning Reports",
                "Statutory Filings",
                "Crane/Lifter Hire",
                "Loading/Unloading Costs",
                "Warehousing Rent (short-term)",
                "Packaging/Handling Material",
                "Damage/Loss During Transit",
                "Client Handover Sessions",
                "Manuals & Documentation Printing",
                "On-Site Training/Support",
                "Penalty Payments",
                "Staff Lunch/Subsidies",
                "Safety Equipment (PPE)",
                "Installation Costs",
                "Testing & Commissioning",
                "Medical Bills",
                "Client Visit Hospitality"
            ],
            "Project_Management": [
                "Project Manager Salaries",
                "Site Supervision/Coordination",
                "Planning Tools",
                "Quality Inspection",
                "Travel for Review & Monitoring",
                "Site Daily Expense Fund",
                "Client Visit Hospitality"
            ],
            "Sales_Expenses": [
                "Ads on Travel Platforms (MakeMyTrip, etc.)",
                "B2B Channel Promotion",
                "Business Development Salaries",
                "Client Meeting Refreshments",
                "CRM License Fee",
                "CRM Licenses",
                "Dealer Incentives",
                "Demo Class Refreshments",
                "Demo Server Hosting",
                "Drone Survey",
                "Facebook/Google Ads",
                "Influencer/Referral Commission",
                "Lead Generation Tools (Apollo, Lusha)",
                "POS/Display Material",
                "Pre-booking Service Charges",
                "Printing Prospectus & Flyers",
                "Promotional Flyers/Brochures",
                "Proposal Presentations",
                "Proposal/DTP Printing",
                "Seminar Venue Booking",
                "Site Feasibility Analysis",
                "Site Visit Fuel/Travel",
                "Tender/EMD Fee",
                "Trade Show Participation",
                "Travel Fairs & Exhibitions",
                "Travel for Client Demos",
                "Staff Lunch/Subsidies",
                "Client Visit Hospitality"
            ]
        },
        "Personal_Expense": {
            "Family_Gifting": [
                "Wedding Gifts",
                "Religious Offerings",
                "Charity (Non-Business)",
                "Festival Shopping",
                "Birthday Celebrations"
            ],
            "Capital_Expenditures": [
                "Land or Building Purchase",
                "Machinery or Equipment",
                "Furniture & Fixtures",
                "Vehicle Purchase",
                "Software Licenses (1-time)"
            ],
            "Director's_Welfare": [
                "Medical Insurance (Family)",
                "Education Fees",
                "Club Memberships",
                "Personal Coaching"
            ],
            "Personal_Investments_Through_Company": [
                "Real Estate Payments",
                "Loan EMI",
                "Mutual Funds/Shares",
                "Car Installement",
                "Plot Installement",
                "Shop Installement",
                "Down Payment"
            ],
            "Personal_Vehicle_Fuel": [
                "Fuel for Personal Travel",
                "Car Servicing",
                "Driver Salary (if mixed)",
                "Vehicle EMI"
            ],
            "Reimbursements": [
                "Grocery Purchases",
                "Pharmacy & Medical Bills",
                "Clothing & Accessories",
                "Credit Card Settlements",
                "Mobile Recharges",
                "OTT/Streaming Subscriptions"
            ],
            "Shared_Utilities": [
                "Electricity Bill",
                "Internet & Wi-Fi",
                "House Rent",
                "Water/Gas Charges",
                "Cable TV / DTH",
                "School Fee",
                "Tuition Fee",
                "Credit Card Personal Charges",
                "Medical Bills"
            ],
            "Travel_Lodging": [
                "Personal Flights/Trains",
                "Personal Hotel Bookings",
                "Outstation Meals",
                "Travel Insurance",
                "Visa/Passport Fees"
            ]
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        // ========== EXPENSE CATEGORY HANDLING ==========
        const expenseCategorySelect = document.getElementById('expense_category');
        const subcategoryContainer = document.getElementById('subcategory-container');
        const subcategorySelect = document.getElementById('expense_subcategory');
        const nestedSubcategoryContainer = document.getElementById('nested-subcategory-container');
        const nestedSubcategorySelect = document.getElementById('expense_nested_subcategory');

        // Handle category selection
        expenseCategorySelect.addEventListener('change', function() {
            const selectedCategory = this.value;
            
            // Reset subcategory and nested subcategory
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            nestedSubcategorySelect.innerHTML = '<option value="">Select Specific Expense</option>';
            subcategorySelect.required = false;
            nestedSubcategorySelect.required = false;
            
            if (selectedCategory && expenseCategories[selectedCategory]) {
                // Show subcategory container
                subcategoryContainer.style.display = 'block';
                subcategorySelect.required = true;
                
                // Populate subcategory options
                for (const subcategory in expenseCategories[selectedCategory]) {
                    const option = document.createElement('option');
                    option.value = subcategory;
                    option.textContent = subcategory.replace(/_/g, ' ');
                    subcategorySelect.appendChild(option);
                }
                
                // Hide nested subcategory container
                nestedSubcategoryContainer.style.display = 'none';
            } else {
                // Hide both containers if no category selected
                subcategoryContainer.style.display = 'none';
                nestedSubcategoryContainer.style.display = 'none';
            }
        });

        // Handle subcategory selection
        subcategorySelect.addEventListener('change', function() {
            const selectedCategory = expenseCategorySelect.value;
            const selectedSubcategory = this.value;
            
            // Reset nested subcategory
            nestedSubcategorySelect.innerHTML = '<option value="">Select Specific Expense</option>';
            nestedSubcategorySelect.required = false;
            
            if (selectedCategory && selectedSubcategory && 
                expenseCategories[selectedCategory] && 
                expenseCategories[selectedCategory][selectedSubcategory]) {
                
                // Show nested subcategory container
                nestedSubcategoryContainer.style.display = 'block';
                nestedSubcategorySelect.required = true;
                
                // Populate nested subcategory options
                expenseCategories[selectedCategory][selectedSubcategory].forEach(item => {
                    const option = document.createElement('option');
                    option.value = item;
                    option.textContent = item;
                    nestedSubcategorySelect.appendChild(option);
                });
            } else {
                // Hide nested subcategory container
                nestedSubcategoryContainer.style.display = 'none';
            }
        });

        // ========== DYNAMIC FIELD HANDLING ==========
        // Paid by other toggle
        const paidBy = document.getElementById('paid_by');
        const paidByOtherWrap = document.getElementById('paidByOtherWrap');
        
        paidBy.addEventListener('change', function() {
            paidByOtherWrap.style.display = this.value === 'other' ? 'block' : 'none';
            if(this.value !== 'other') {
                document.querySelector('[name="paid_by_other"]').value = '';
            }
        });

        // ========== FORM VALIDATION AND SUBMISSION ==========
        const form = document.getElementById('expenseForm');
        const submitBtn = document.getElementById('submitBtn');
        
        form.addEventListener('submit', function(e) {
            console.log('Form submission started...');
            
            // Basic required field validation
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            let firstInvalidField = null;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            // Check if category fields are properly selected
            const category = expenseCategorySelect.value;
            const subcategory = subcategorySelect.value;
            const nestedSubcategory = nestedSubcategorySelect.value;

            if (!category) {
                isValid = false;
                expenseCategorySelect.classList.add('is-invalid');
                if (!firstInvalidField) firstInvalidField = expenseCategorySelect;
            } else {
                expenseCategorySelect.classList.remove('is-invalid');
            }

            if (category && !subcategory && subcategoryContainer.style.display !== 'none') {
                isValid = false;
                subcategorySelect.classList.add('is-invalid');
                if (!firstInvalidField) firstInvalidField = subcategorySelect;
            } else {
                subcategorySelect.classList.remove('is-invalid');
            }

            if (subcategory && !nestedSubcategory && nestedSubcategoryContainer.style.display !== 'none') {
                isValid = false;
                nestedSubcategorySelect.classList.add('is-invalid');
                if (!firstInvalidField) firstInvalidField = nestedSubcategorySelect;
            } else {
                nestedSubcategorySelect.classList.remove('is-invalid');
            }

            // Amount validation against balance
            const amountInput = document.querySelector('[name="amount"]');
            const remainingBalance = parseFloat("{{ $verifiedEmployee->remaining_balance }}");
            const enteredAmount = parseFloat(amountInput.value);

            if (enteredAmount > remainingBalance) {
                isValid = false;
                amountInput.classList.add('is-invalid');
                showAlert('Error: Expense amount cannot exceed remaining balance of PKR ' + remainingBalance.toFixed(2), 'danger');
                if (!firstInvalidField) firstInvalidField = amountInput;
            }

            if (!isValid) {
                e.preventDefault();
                if (firstInvalidField) {
                    firstInvalidField.focus();
                }
                showAlert('Please fill in all required fields correctly.', 'danger');
                return false;
            }

            // If all validations pass, allow form submission
            console.log('All validations passed, submitting form...');
            
            // Disable submit button to prevent double submission
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
            
            // Form will now submit normally to the server
        });

        // ========== ALERT FUNCTION ==========
        function showAlert(message, type) {
            const alertContainer = document.querySelector('.alert-container');
            const alertId = 'alert-' + Date.now();
            
            const alertDiv = document.createElement('div');
            alertDiv.id = alertId;
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            alertContainer.appendChild(alertDiv);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                const alert = document.getElementById(alertId);
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }

        // ========== REAL-TIME VALIDATION ==========
        // Real-time amount validation
        const amountInput = document.querySelector('[name="amount"]');
        amountInput.addEventListener('input', function() {
            const remainingBalance = parseFloat("{{ $verifiedEmployee->remaining_balance }}");
            const enteredAmount = parseFloat(this.value);
            
            if (enteredAmount > remainingBalance) {
                this.classList.add('is-invalid');
                const errorDiv = this.parentElement.querySelector('.amount-error') || document.createElement('div');
                errorDiv.className = 'error-message amount-error';
                errorDiv.textContent = `Amount exceeds remaining balance of PKR ${remainingBalance.toFixed(2)}`;
                if (!this.parentElement.querySelector('.amount-error')) {
                    this.parentElement.appendChild(errorDiv);
                }
            } else {
                this.classList.remove('is-invalid');
                const errorDiv = this.parentElement.querySelector('.amount-error');
                if (errorDiv) {
                    errorDiv.remove();
                }
            }
        });

        // Real-time required field validation
        form.querySelectorAll('[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        });

        // ========== FORM RESET HANDLING ==========
        form.addEventListener('reset', function() {
            // Reset dynamic fields
            subcategoryContainer.style.display = 'none';
            nestedSubcategoryContainer.style.display = 'none';
            paidByOtherWrap.style.display = 'none';
            
            // Reset category selects
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            nestedSubcategorySelect.innerHTML = '<option value="">Select Specific Expense</option>';
            
            // Remove validation classes
            form.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            
            // Remove custom error messages
            form.querySelectorAll('.amount-error').forEach(el => {
                el.remove();
            });
            
            // Re-enable submit button if it was disabled
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Submit for Approval';
        });

        console.log('JavaScript loaded successfully');
    });
</script>

<script>
    // ========== PROJECT AND PO HANDLING ==========
    document.addEventListener('DOMContentLoaded', function() {
        const department = "{{ $dept }}";
        const projectSelect = document.getElementById('project_name');
        const clientNameField = document.getElementById('client_name');
        const poNumberField = document.getElementById('po_number');
        const poIdField = document.getElementById('po_id');

        // ✅ Always use Laravel to generate correct URLs
        const projectsBaseUrl = @json(url('/purchase-orders/projects'));
        const poDetailsBaseUrl = @json(url('/purchase-orders/details'));

        console.log("Current Department:", department);

        // Load projects for the selected department
        function loadProjects() {
            if (department && department !== '') {
                const apiUrl = `${projectsBaseUrl}/${department}`;
                console.log("Fetching projects from:", apiUrl);

                fetch(apiUrl)
                    .then(response => {
                        console.log("Response Status:", response.status);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(projects => {
                        console.log("Projects received:", projects);

                        projectSelect.innerHTML = '<option value="">Select Project</option>';

                        if (projects && Array.isArray(projects) && projects.length > 0) {
                            projects.forEach(project => {
                                if (project && project.trim() !== '') {
                                    const option = document.createElement('option');
                                    option.value = project;
                                    option.textContent = project;
                                    projectSelect.appendChild(option);
                                }
                            });
                        } else {
                            const option = document.createElement('option');
                            option.value = '';
                            option.textContent = 'No projects found for this department';
                            option.disabled = true;
                            projectSelect.appendChild(option);
                        }
                    })
                    .catch(error => {
                        console.error('Error loading projects:', error);
                        projectSelect.innerHTML = '<option value="">Error loading projects</option>';
                    });
            } else {
                projectSelect.innerHTML = '<option value="">Please select department first</option>';
            }
        }

        // Load PO details when project is selected
        projectSelect.addEventListener('change', function() {
            const projectName = this.value;
            if (projectName && projectName !== '') {
                const apiUrl = `${poDetailsBaseUrl}/${encodeURIComponent(projectName)}`;
                console.log("Fetching PO details from:", apiUrl);

                fetch(apiUrl)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(poDetails => {
                        console.log("PO Details received:", poDetails);
                        clientNameField.value = poDetails?.client_name || '';
                        poNumberField.value = poDetails?.po_number || '';
                        poIdField.value = poDetails?.po_id || '';
                    })
                    .catch(error => {
                        console.error('Error loading PO details:', error);
                        clientNameField.value = '';
                        poNumberField.value = '';
                        poIdField.value = '';
                    });
            } else {
                clientNameField.value = '';
                poNumberField.value = '';
                poIdField.value = '';
            }
        });

        // Debug function
        window.debugPurchaseOrder = function() {
            console.log("=== DEBUG INFORMATION ===");
            console.log("Department:", department);
            console.log("Project Select Element:", projectSelect);
            console.log("Current URL:", window.location.href);

            const testUrl = `${projectsBaseUrl}/OES`;
            fetch(testUrl)
                .then(r => {
                    console.log("Test Response Status:", r.status);
                    return r.json();
                })
                .then(d => console.log("Test Response Data:", d))
                .catch(e => console.error("Test Error:", e));
        };

        // Load projects when page loads
        loadProjects();
    });
</script>

<script>
    // ========== OCR HANDLING ==========
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('ocr_file_input');
        const triggerBtn = document.getElementById('trigger_ocr_btn');
        const statusWrapper = document.getElementById('ocr_status_wrapper');
        const statusText = document.getElementById('ocr_status_text');
        
        triggerBtn.addEventListener('click', function() {
            const file = fileInput.files[0];
            if (!file) {
                alert('Please select an image file first.');
                return;
            }
            
            statusWrapper.classList.remove('hidden');
            statusText.textContent = 'Initializing OCR Engine...';
            triggerBtn.disabled = true;
            
            // First run client side OCR via Tesseract.js
            statusText.textContent = 'Scanning document text (this might take a few seconds)...';
            
            const reader = new FileReader();
            reader.onload = function() {
                const imageSrc = reader.result;
                
                // Let's also prepare FormData to send to server for backend classification & backup parser
                const formData = new FormData();
                formData.append('bill_photo', file);
                formData.append('_token', "{{ csrf_token() }}");
                
                // Check if Tesseract is defined
                if (typeof Tesseract !== 'undefined') {
                    Tesseract.recognize(
                        imageSrc,
                        'eng',
                        { logger: m => {
                            if (m.status === 'recognizing text') {
                                statusText.textContent = `Scanning: ${Math.round(m.progress * 100)}%`;
                            } else {
                                statusText.textContent = m.status;
                            }
                        }}
                    ).then(({ data: { text } }) => {
                        console.log('OCR Text extracted locally:', text);
                        formData.append('ocr_text', text);
                        
                        // Send to backend endpoint for validation & category classification
                        statusText.textContent = 'Parsing and classifying fields...';
                        return fetch("{{ route('expenses.ocr-parse') }}", {
                            method: 'POST',
                            body: formData
                        });
                    }).then(response => response.json())
                    .then(res => {
                        if (res.success && res.data) {
                            populateFields(res.data);
                        } else {
                            statusText.textContent = 'Failed to parse fields. Please enter manually.';
                        }
                    }).catch(err => {
                        console.error('OCR Error:', err);
                        runBackendFallback(formData);
                    });
                } else {
                    console.log('Tesseract not found, running backend OCR fallback...');
                    runBackendFallback(formData);
                }
            };
            reader.readAsDataURL(file);
        });

        function runBackendFallback(formData) {
            statusText.textContent = 'OCR system offline (CDN blocked or network error). Attempting backend fallback...';
            fetch("{{ route('expenses.ocr-parse') }}", {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(res => {
                if (res.success && res.data) {
                    populateFields(res.data);
                } else {
                    statusText.textContent = 'Parsing failed. Please enter manually.';
                }
            })
            .catch(e => {
                console.error('OCR Fallback Error:', e);
                statusText.textContent = 'OCR failed. Please enter details manually.';
            });
        }

        function populateFields(data) {
            console.log('Populating Fields:', data);
            if (data.client_name) {
                document.getElementById('client_name').value = data.client_name;
            }
            if (data.date) {
                document.querySelector('[name="date"]').value = data.date;
            }
            if (data.amount) {
                document.querySelector('[name="amount"]').value = data.amount;
                document.querySelector('[name="amount"]').dispatchEvent(new Event('input'));
            }
            if (data.expense_category) {
                const catSelect = document.getElementById('expense_category');
                catSelect.value = data.expense_category;
                catSelect.dispatchEvent(new Event('change'));
                
                setTimeout(() => {
                    if (data.expense_subcategory) {
                        const subSelect = document.getElementById('expense_subcategory');
                        subSelect.value = data.expense_subcategory;
                        subSelect.dispatchEvent(new Event('change'));
                        
                        setTimeout(() => {
                            if (data.expense_nested_subcategory) {
                                const nestSelect = document.getElementById('expense_nested_subcategory');
                                nestSelect.value = data.expense_nested_subcategory;
                            }
                        }, 150);
                    }
                }, 150);
            }
            
            const commentField = document.querySelector('[name="comment"]');
            commentField.value = `[Auto-filled via OCR: ${data.parsed_by || 'Verified'}]\n` + commentField.value;
            
            statusText.textContent = 'Successfully scanned! Fields populated.';
            setTimeout(() => statusWrapper.classList.add('hidden'), 3000);
            triggerBtn.disabled = false;
        }
    });
</script>
@endsection

</body>
</html>

