<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocentra Group - Expense Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS remains the same */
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
        
        .expense-card {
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
        
        .balance-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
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
    </style>
</head>
<body>
    <!-- Alert Container for displaying messages -->
    <div class="alert-container"></div>
    
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card expense-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i>Add New Expense</h2>
                            <a href="{{ route('expenses.history') }}" class="btn btn-light">
                                <i class="fas fa-history me-2"></i>View My Expense History
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <!-- Display any form errors -->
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
                                    <small class="text-muted d-block">Remaining Balance</small>
                                    <span class="balance-amount">{{ number_format($verifiedEmployee->remaining_balance,2) }}</span>
                                </div>
                            </div>
                        </div>

                     <form id="expenseForm" method="POST" action="{{ route('expenses.submitForApproval') }}">

                            @csrf
                            
                            <!-- Hidden employee_id field (since only the verified employee can submit) -->
                            <input type="hidden" name="employee_id" value="{{ $verifiedEmployee->id }}">
                            <input type="hidden" name="team_lead_email" value="{{ $verifiedEmployee->teamLead->email ?? '' }}">
                            <input type="hidden" name="team_lead_name" value="{{ $verifiedEmployee->teamLead->name ?? '' }}">
                            
                            <!-- Basic Information Section -->
                            <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Division</label>
                                    <input class="form-control" value="{{ $divisionNames[$dept] }} ({{ $dept }})" disabled>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Date <span class="text-danger">*</span></label>
                                    <input class="form-control @error('date') is-invalid @enderror" type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                    @error('date')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Approved By</label>
                                    <input class="form-control @error('approved_by') is-invalid @enderror" name="approved_by" value="{{ old('approved_by') }}" placeholder="Manager/Director">
                                    @error('approved_by')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Project Information -->
                                <div class="col-md-4">
                                    <label class="form-label">Project Name <span class="text-danger">*</span></label>
                                    <select class="form-select @error('project_name') is-invalid @enderror" name="project_name" id="project_name" required>
                                        <option value="">Select Project</option>
                                        <!-- Projects will be loaded via AJAX -->
                                    </select>
                                    @error('project_name')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Client Name (Auto-filled) -->
                                <div class="col-md-4">
                                    <label class="form-label">Client Name</label>
                                    <input class="form-control auto-fill-field" id="client_name" name="client_name" readonly>
                                    <input type="hidden" name="po_id" id="po_id">
                                </div>

                                <!-- PO Number (Auto-filled) -->
                                <div class="col-md-4">
                                    <label class="form-label">PO Number</label>
                                    <input class="form-control auto-fill-field" id="po_number" name="po_number" readonly>
                                </div>
                            </div>

                            <!-- Employee and Team Lead Info -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Employee</small>
                                    <span class="badge bg-primary">
                                        {{ $verifiedEmployee->name ?? 'Not Assigned' }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $verifiedEmployee->employee_email ?? '' }}</small>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted d-block">Team Lead</small>
                                    <span class="badge bg-info">
                                        {{ $verifiedEmployee->teamLead->name ?? 'Not Assigned' }}
                                    </span>
                                    <br>
                                    <small class="text-muted">{{ $verifiedEmployee->teamLead->email ?? '' }}</small>
                                </div>
                            </div>

                            <!-- Expense Details Section -->
                            <h5 class="section-title"><i class="fas fa-receipt me-2"></i>Expense Category</h5>
                            <div class="expense-category">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Expense Category <span class="text-danger">*</span></label>
                                        <select class="form-select" name="expense_category" id="expense_category" required>
                                            <option value="">Select Category</option>
                                            <option value="Office_Expense">Office Expense</option>
                                            <option value="Project_Expense">Project Expense</option>
                                            <option value="Personal_Expense">Personal Expense</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Subcategory - Will be populated dynamically -->
                                <div class="row g-3 mb-3" id="subcategory-container" style="display: none;">
                                    <div class="col-md-12">
                                        <label class="form-label">Subcategory <span class="text-danger">*</span></label>
                                        <select class="form-select" name="expense_subcategory" id="expense_subcategory" required>
                                            <option value="">Select Subcategory</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Nested Subcategory - Will be populated dynamically -->
                                <div class="row g-3 mb-3" id="nested-subcategory-container" style="display: none;">
                                    <div class="col-md-12">
                                        <label class="form-label">Specific Expense <span class="text-danger">*</span></label>
                                        <select class="form-select" name="expense_nested_subcategory" id="expense_nested_subcategory" required>
                                            <option value="">Select Specific Expense</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Expense Amount and Details -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-3">
                                    <label class="form-label">Expense Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">PKR</span>
                                        <input class="form-control @error('amount') is-invalid @enderror" type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" required>
                                    </div>
                                    @error('amount')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Bill Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('bill_status') is-invalid @enderror" name="bill_status" required>
                                        <option value="Available" {{ old('bill_status') == 'Available' ? 'selected' : '' }}>Available</option>
                                        <option value="Not Available" {{ old('bill_status') == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                                        <option value="Pending" {{ old('bill_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                    @error('bill_status')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Mode of Payment <span class="text-danger">*</span></label>
                                    <select class="form-select @error('mode_of_payment') is-invalid @enderror" name="mode_of_payment" required>
                                        <option value="Cash" {{ old('mode_of_payment') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="Cheque" {{ old('mode_of_payment') == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                                        <option value="Online" {{ old('mode_of_payment') == 'Online' ? 'selected' : '' }}>Online</option>
                                    </select>
                                    @error('mode_of_payment')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                        <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                        <option value="Complete" {{ old('status') == 'Complete' ? 'selected' : '' }}>Complete</option>
                                    </select>
                                    @error('status')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Payment Details Section -->
                            <h5 class="section-title"><i class="fas fa-money-bill-wave me-2"></i>Payment Details</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Paid By <span class="text-danger">*</span></label>
                                    <select class="form-select @error('paid_by') is-invalid @enderror" name="paid_by" id="paid_by" required>
                                        <option value="">Select</option>
                                        <option {{ old('paid_by') == 'Qamar Hassan Iqbal' ? 'selected' : '' }}>Qamar Hassan Iqbal</option>
                                        <option {{ old('paid_by') == 'Account Handler' ? 'selected' : '' }}>Account Handler</option>
                                        <option {{ old('paid_by') == 'Office Boy' ? 'selected' : '' }}>Office Boy</option>
                                        <option {{ old('paid_by') == 'Receptionist' ? 'selected' : '' }}>Receptionist</option>
                                        <option {{ old('paid_by') == 'Ocentra Group' ? 'selected' : '' }}>Ocentra Group</option>
                                        <option {{ old('paid_by') == 'Abdullah Traders' ? 'selected' : '' }}>Abdullah Traders</option>
                                        <option {{ old('paid_by') == 'Ocentra Technologies' ? 'selected' : '' }}>Ocentra Technologies</option>
                                        <option {{ old('paid_by') == 'Ocentra Training' ? 'selected' : '' }}>Ocentra Training</option>
                                        <option value="other" {{ old('paid_by') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('paid_by')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 dynamic-field" id="paidByOtherWrap" style="display:{{ old('paid_by') == 'other' ? 'block' : 'none' }};">
                                    <label class="form-label">Specify Other Payer</label>
                                    <input class="form-control @error('paid_by_other') is-invalid @enderror" name="paid_by_other" value="{{ old('paid_by_other') }}" placeholder="Enter who made payment">
                                    @error('paid_by_other')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Comment</label>
                                    <textarea class="form-control @error('comment') is-invalid @enderror" name="comment" rows="3" placeholder="Optional comments about this expense">{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Form Actions -->
                            <div class="d-flex justify-content-between mt-4">
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="fas fa-undo me-2"></i>Reset Form
                                </button>
                                <button type="submit" class="btn btn-approval" id="submitBtn">
                                    <i class="fas fa-paper-plane me-2"></i>Submit for Approval
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
</body>
</html>