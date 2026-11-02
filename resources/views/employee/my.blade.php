@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>synergyflow</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
  /* ===============================
     ROOT VARIABLES
  =============================== */
  :root {
    --primary-color: #3498db;
    --secondary-color: #2c3e50;
    --accent-color: #e74c3c;
    --light-bg: #f8f9fa;
    --card-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  }

  /* ===============================
     BASE RESET
  =============================== */
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    background: #f8fafc;
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, system-ui, -apple-system, sans-serif;
    color: var(--secondary-color);
  }

  /* ===============================
     LAYOUT STRUCTURE
  =============================== */
  .layout {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  /* Header (fixed top) */
  header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 64px;
    z-index: 40;
    background: transparent;
  }

  /* Main wrapper below header */
  .content-wrapper {
    display: flex;
    margin-top: 64px;
    width: 100%;
    box-sizing: border-box;
  }

  /* ===============================
     SIDEBAR (LEFT)
  =============================== */
  @media (max-width: 1024px) {
    .sidebar {
      position: fixed;
      left: -260px;
      top: 64px;
      z-index: 50;
      height: calc(100vh - 64px);
    }

    .sidebar.active {
      left: 0;
    }

    .mobile-menu-toggle {
      display: block;
    }

    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 64px;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 40;
    }

    .sidebar-overlay.active {
      display: block;
    }
  }

  /* ===============================
     RIGHT PROFILE (STICKY SIDEBAR)
  =============================== */
  .right-profile {
    display: none;
  }


   ===============================
     MAIN CONTENT AREA
  =============================== */
 .main-content {
  flex: 1;
  padding: 2rem;
  background: #f8fafc;
  overflow-y: auto;
  margin: 0 auto;
  max-width: 100%;
    padding: 1.5rem;
  }


</style>
   <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .invoice-card {
            border-radius: 10px;
            box-shadow: var(--card-shadow);
            border: none;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem;
        }
        .verified-badge {
            background-color: #2ecc71;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .form-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
        }
        .btn-outline-secondary {
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
        }
        .balance-display {
            background-color: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }
        .section-title {
            color: var(--secondary-color);
            border-bottom: 2px solid #eee;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        .dynamic-field {
            animation: fadeIn 0.3s ease-in-out;
        }
        .error-message {
            color: var(--accent-color);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .is-invalid {
            border-color: var(--accent-color) !important;
        }
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }
        .btn-approval {
            background-color: #f39c12;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-approval:hover {
            background-color: #e67e22;
            transform: translateY(-2px);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .invoice-logo {
            max-height: 60px;
        }
        .invoice-number {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
  <div class="layout">
    <!-- Header -->
    <header class="bg-blue-900 text-white flex items-center">
      <div class="header-content flex items-center justify-between w-full h-16">
        <button class="mobile-menu-toggle lg:hidden text-white text-2xl mr-4">
          <i class="fas fa-bars"></i>
        </button>
        <div class="flex-1">
          @include('employee.header')
        </div>
      </div>
    </header>

    <div class="content-wrapper">
      <!-- Sidebar -->
      <aside class="sidebar">
        @include('employee.menu')
      </aside>

      <!-- ✅ Empty main area for your future content -->
      <main class="flex-1 p-6 bg-gray-50">
<div class="alert-container"></div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="invoice-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><i class="fas fa-file-invoice me-2"></i>syergyflow  - Invoice</h2>
                                <p class="mb-0 mt-1">Create a new invoice for client billing</p>
                            </div>
                            <div class="text-end">
                                <img src="https://via.placeholder.com/150x60?text=syergyflow+Group" alt="syergyflow  Logo" class="invoice-logo">
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Verification Status -->
                        <div class="balance-display mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="verified-badge me-2"><i class="fas fa-check-circle me-1"></i>Verified</span>
                                    <strong>{{ $verifiedEmployee->name }}</strong> 
                                    <span class="text-muted">({{ $verifiedEmployee->employee_id }})</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Department</small>
                                    <span class="badge bg-secondary">{{ $dept }}</span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Invoice Number</small>
                                    <span class="invoice-number">INV-{{ date('Ymd') }}-{{ strtoupper(Str::random(6)) }}</span>
                                </div>
                            </div>
                        </div>

                        <form id="invoiceForm" method="POST" action="{{ route('invoices.store') }}">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $verifiedEmployee->id }}">
                            <input type="hidden" name="employee_name" value="{{ $verifiedEmployee->name }}">
                            <input type="hidden" name="employee_email" value="{{ $verifiedEmployee->email }}">

                            <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Invoice Information</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Division</label>
                                    <input class="form-control" value="{{ $divisionNames[$dept] }} ({{ $dept }})" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Invoice Date & Time <span class="text-danger">*</span></label>
                                    <input class="form-control @error('invoice_datetime') is-invalid @enderror" type="datetime-local" name="invoice_datetime" value="{{ old('invoice_datetime', date('Y-m-d\TH:i')) }}" required>
                                    @error('invoice_datetime')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <h5 class="section-title"><i class="fas fa-project-diagram me-2"></i>Project Information</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Project Name <span class="text-danger">*</span></label>
                                    <select class="form-select @error('project_name') is-invalid @enderror" name="project_name" id="project_name" required>
                                        <option value="">Select Project</option>
                                    </select>
                                    @error('project_name')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Client Name</label>
                                    <input class="form-control auto-fill-field" id="client_name" name="client_name" readonly>
                                    <input type="hidden" name="po_id" id="po_id">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">PO Number</label>
                                    <input class="form-control auto-fill-field" id="po_number" name="po_number" readonly>
                                </div>
                            </div>

    <div class="col-md-4">
    <input type="hidden" class="form-control" id="po_amount_display" readonly>
    <input  type="hidden" name="po_amount" id="po_amount">
</div>

<div class="col-md-4">
    <input type="hidden" class="form-control" id="total_received_display" readonly>
    <input type="hidden" name="total_received" id="total_received">
</div>

<div class="col-md-4">
    <input type="hidden" class="form-control" id="remaining_amount_display" readonly>
    <input type="hidden" name="remaining_amount" id="remaining_amount">
</div>



                            <h5 class="section-title"><i class="fas fa-money-bill-wave me-2"></i>Payment Information</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4">
                                    <label class="form-label">Invoice Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">PKR</span>
                                        <input class="form-control @error('amount') is-invalid @enderror" type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" required>
                                    </div>
                                    @error('amount')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Mode of Payment <span class="text-danger">*</span></label>
                                    <select name="payment_mode" required>
                                        <option value="Cash">Cash</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Online">Online</option>
                                    </select>
                                    @error('payment_mode')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Due Date</label>
                                    <input class="form-control" type="date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="user_email" value="{{ old('user_email') }}" required>
                                @error('user_email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label class="form-label">Description / Services Rendered</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4" placeholder="Describe the services or products being invoiced">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-undo me-2"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-approval" id="submitBtn">
                                    <i class="fas fa-file-invoice me-2"></i>Create Invoice
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

      </main>

      <!-- Right Profile -->
      <aside class="right-profile hidden lg:block">
        <div class="mt-2 sticky top-6">
          @include('employee.profile')
        </div>
      </aside>
    </div>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay"></div>
  </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas for capturing HTML content -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <!-- Sidebar Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const department = "{{ $dept }}";
    const projectSelect = document.getElementById('project_name');
    const clientNameField = document.getElementById('client_name');
    const poNumberField = document.getElementById('po_number');
    const poIdField = document.getElementById('po_id');

    // Display fields
    const poAmountDisplay = document.getElementById('po_amount_display');
    const totalReceivedDisplay = document.getElementById('total_received_display');
    const remainingAmountDisplay = document.getElementById('remaining_amount_display');

    // Hidden form fields
    const poAmountField = document.getElementById('po_amount');
    const totalReceivedField = document.getElementById('total_received');
    const remainingAmountField = document.getElementById('remaining_amount');

    const invoiceAmountInput = document.querySelector('input[name="amount"]'); 

    let baseReceived = 0;
    let poAmount = 0;

    const projectsBaseUrl = @json(url('/purchase-orders/projects'));
    const poDetailsBaseUrl = @json(url('/purchase-orders/details'));

    // Format currency for display
    const formatCurrency = (value) => {
        if (value === null || value === undefined || value === '') return '';
        const n = parseFloat(value);
        if (isNaN(n)) return '';
        return n.toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    // Update totals based on current values
    function updateTotals() {
        const invoiceAmount = parseFloat(invoiceAmountInput.value) || 0;
        const totalReceived = baseReceived + invoiceAmount;
        const remaining = Math.max(poAmount - totalReceived, 0);

        console.log('Updating totals:', {
            poAmount,
            baseReceived,
            invoiceAmount,
            totalReceived,
            remaining
        });

        // Update display fields (formatted)
        poAmountDisplay.value = formatCurrency(poAmount);
        totalReceivedDisplay.value = formatCurrency(totalReceived);
        remainingAmountDisplay.value = formatCurrency(remaining);

        // Update hidden form fields (raw numeric values)
        poAmountField.value = poAmount.toFixed(2);
        totalReceivedField.value = totalReceived.toFixed(2);
        remainingAmountField.value = remaining.toFixed(2);

        console.log('Hidden values set to:', {
            po_amount: poAmountField.value,
            total_received: totalReceivedField.value,
            remaining_amount: remainingAmountField.value
        });
    }

    // Reset all fields
    function resetFields() {
        clientNameField.value = '';
        poNumberField.value = '';
        poIdField.value = '';
        
        poAmountDisplay.value = '';
        totalReceivedDisplay.value = '';
        remainingAmountDisplay.value = '';
        
        poAmountField.value = '0.00';
        totalReceivedField.value = '0.00';
        remainingAmountField.value = '0.00';
        
        baseReceived = 0;
        poAmount = 0;
    }

    // Load projects
    function loadProjects() {
        if (!department) {
            console.error('No department found');
            return;
        }

        const apiUrl = `${projectsBaseUrl}/${department}`;
        console.log('Loading projects from:', apiUrl);
        
        fetch(apiUrl)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(projects => {
                console.log('Projects loaded:', projects);
                projectSelect.innerHTML = '<option value="">Select Project</option>';
                
                if (Array.isArray(projects) && projects.length > 0) {
                    projects.forEach(project => {
                        if (project && project.trim() !== '') {
                            const option = document.createElement('option');
                            option.value = project;
                            option.textContent = project;
                            projectSelect.appendChild(option);
                        }
                    });
                } else {
                    console.warn('No projects found for department:', department);
                }
            })
            .catch(error => {
                console.error('Error loading projects:', error);
                projectSelect.innerHTML = '<option value="">Error loading projects</option>';
            });
    }

    // Handle project selection
    projectSelect.addEventListener('change', function() {
        const projectName = this.value;
        console.log('Project selected:', projectName);
        
        if (!projectName) {
            resetFields();
            return;
        }

        const apiUrl = `${poDetailsBaseUrl}/${encodeURIComponent(projectName)}`;
        console.log('Fetching PO details from:', apiUrl);

        fetch(apiUrl)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(poDetails => {
                console.log('PO Details received:', poDetails);

                // Update basic fields
                clientNameField.value = poDetails?.client_name || '';
                poNumberField.value = poDetails?.po_number || '';
                poIdField.value = poDetails?.po_id || '';

                // Parse numeric values
                poAmount = parseFloat(poDetails.po_amount || poDetails.amount || 0);
                baseReceived = parseFloat(poDetails.total_received || poDetails.received || 0);

                console.log('Parsed values:', {
                    poAmount,
                    baseReceived
                });

                // Update the totals
                updateTotals();
            })
            .catch(error => {
                console.error('Error loading PO details:', error);
                alert('Error loading project details. Please try again.');
                resetFields();
            });
    });

    // Handle invoice amount changes
    invoiceAmountInput.addEventListener('input', function() {
        console.log('Invoice amount changed to:', this.value);
        updateTotals();
    });

    // Handle form submission for debugging
    document.getElementById('invoiceForm').addEventListener('submit', function(e) {
        console.log('Form submission - Hidden values:', {
            po_amount: poAmountField.value,
            total_received: totalReceivedField.value,
            remaining_amount: remainingAmountField.value
        });
        
        // You can remove this after debugging
        // e.preventDefault(); // Uncomment to debug form data
    });

    // Initialize
    loadProjects();
});
</script>


</body>
</html>
@endpush
@endsection