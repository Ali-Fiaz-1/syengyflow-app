
    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
 <style>
/* Base Styles & Utilities */
:root {
    --color-primary: #1e88e5; /* A vibrant, professional blue */
    --color-secondary: #546e7a;
    --color-success: #43a047;
    --color-background: #f8f9fa; /* Lighter background for a cleaner look */
    --color-card-bg: #ffffff;
    --color-border: #e0e0e0; /* Softer border color */
    --color-text-dark: #212529;
    --color-text-muted: #757575;
    --shadow-subtle: 0 6px 15px -3px rgba(0, 0, 0, 0.08), 0 3px 6px -4px rgba(0, 0, 0, 0.04);
    --radius-default: 0.75rem; /* More pronounced rounded corners */
}

body {
    font-family: 'Inter', sans-serif; /* Modern, readable font */
    background-color: var(--color-background);
    color: var(--color-text-dark);
}

.p-6 {
    padding: 1.5rem;
}

/* --- Card & Layout --- */

.container {
    max-width: 1000px; /* Slightly wider form for desktop professionalism */
    margin: 0 auto;
    padding: 2rem 0;
}

.invoice-card {
    background-color: var(--color-card-bg);
    border-radius: var(--radius-default);
    box-shadow: var(--shadow-subtle);
    overflow: hidden;
}

/* --- Header & Title Bar --- */

.card-header {
    background: linear-gradient(135deg, #e3f2fd, #bbdefb); /* Light gradient header */
    padding: 1.5rem;
    border-bottom: 2px solid var(--color-primary);
}

.card-header .d-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap; 
    gap: 1rem;
}

.invoice-logo {
    max-width: 150px;
    height: auto;
    border-radius: 0.5rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.card-header h2 {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--color-text-dark);
}

.card-header p {
    font-size: 0.95rem;
    color: var(--color-secondary);
}

/* --- Verification & Status Block --- */

.balance-display {
    padding: 1rem;
    background-color: #f5f5f5; /* Subtle separation */
    border-radius: var(--radius-default);
    margin-bottom: 1.5rem;
    border: 1px solid var(--color-border);
}

.balance-display .d-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap; 
    gap: 1rem;
}

.verified-badge {
    color: var(--color-success);
    font-weight: 600;
    font-size: 0.95rem;
}

.invoice-number {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--color-primary);
}

/* --- Section Titles --- */

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--color-primary);
    border-bottom: 2px solid var(--color-primary);
    padding-bottom: 0.5rem;
    margin-top: 2rem;
    margin-bottom: 1.5rem;
    display: block;
}

/* --- Form Grid & Responsiveness (Key to fully responsive design) --- */

.row.g-3 {
    display: grid;
    gap: 1.5rem;
    grid-template-columns: 1fr; /* Default: Single column for mobile */
}

/* Medium screens and up (Project/Payment sections: 3 columns) */
@media (min-width: 768px) {
    .row.g-3:has(.col-md-4) {
        grid-template-columns: repeat(3, 1fr);
    }
}

/* Medium screens and up (Invoice Info/Email sections: 2 columns) */
@media (min-width: 768px) {
    .row.g-3:has(.col-md-6) {
        grid-template-columns: repeat(2, 1fr);
    }
}

/* Full width element override */
.row.g-3 .col-12 {
    grid-column: 1 / -1; /* Spans all columns */
}

/* --- Form Controls --- */

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    font-size: 0.9rem;
    color: var(--color-text-dark);
}

.form-control, .form-select, select[name="payment_mode"] {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid var(--color-border);
    border-radius: 0.5rem;
    background-color: var(--color-card-bg);
    transition: all 0.3s ease;
    font-size: 1rem;
}

.form-control:focus, .form-select:focus, select[name="payment_mode"]:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.2);
    outline: none;
}

/* Input Group Styling for PKR */
.input-group {
    display: flex;
}
.input-group-text {
    background-color: #f0f0f0;
    border: 1px solid var(--color-border);
    border-right: none;
    padding: 0.75rem 1rem;
    border-top-left-radius: 0.5rem;
    border-bottom-left-radius: 0.5rem;
    color: var(--color-secondary);
}
.input-group input {
    border-left: none;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

/* --- Buttons --- */

.btn {
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    border: none;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.btn-outline-secondary {
    background-color: transparent;
    border: 1px solid var(--color-secondary);
    color: var(--color-secondary);
}

.btn-outline-secondary:hover {
    background-color: var(--color-secondary);
    color: var(--color-card-bg);
}

.btn-approval {
    background-color: var(--color-primary);
    color: var(--color-card-bg);
    box-shadow: 0 4px 10px rgba(30, 136, 229, 0.3);
}

.btn-approval:hover {
    background-color: #1565c0;
    box-shadow: 0 6px 15px rgba(30, 136, 229, 0.4);
}

/* --- Mobile Specific Overrides --- */

@media (max-width: 767px) {
    .p-6 {
        padding: 1rem;
    }
    
    /* Stacking Header Elements */
    .card-header .d-flex {
        flex-direction: column;
        text-align: center;
    }
    .card-header .text-end {
        text-align: center !important;
    }
    
    /* Stacking Status Block Elements */
    .balance-display .d-flex {
        flex-direction: column;
        align-items: flex-start;
    }
    .balance-display .d-flex > div {
        width: 100%;
        margin-top: 0.5rem;
    }
    .balance-display .text-end {
        text-align: left !important;
    }
    
    /* Full width buttons on small screens */
    .d-flex.justify-content-between.mt-4 {
        flex-direction: column;
        gap: 1rem;
    }
    .btn {
        width: 100%;
    }
}
  </style>
  <div class="layout">
   
<main class="flex-1 md:p-6 p-0">
    <div class="alert-container"></div>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="invoice-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><i class="fas fa-file-invoice me-2"></i>syergyflow  - Invoice</h2>
                                <p class="mb-0 mt-1">Create a new invoice for client billing</p>
                            </div>
                           
                        </div>
                    </div>
                    <div class="card-body p-4">
                        @include('ai-form-helper', ['formType' => 'invoice'])
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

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
                            
                            <input type="hidden" id="po_amount_display" readonly>
                            <input type="hidden" name="po_amount" id="po_amount">
                            <input type="hidden" id="total_received_display" readonly>
                            <input type="hidden" name="total_received" id="total_received">
                            <input type="hidden" id="remaining_amount_display" readonly>
                            <input type="hidden" name="remaining_amount" id="remaining_amount">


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
                                    <select class="form-select @error('payment_mode') is-invalid @enderror" name="payment_mode" required>
                                        <option value="Cash" {{ old('payment_mode') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="Cheque" {{ old('payment_mode') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                                        <option value="Online" {{ old('payment_mode') == 'Online' ? 'selected' : '' }}>Online</option>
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
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Your Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('user_email') is-invalid @enderror" name="user_email" value="{{ old('user_email') }}" required>
                                    @error('user_email')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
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
@endsection