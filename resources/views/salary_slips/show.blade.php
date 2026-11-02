@extends('layouts.app')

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
            --primary-color: #003366;
            --secondary-color: #1890ff;
            --accent-color: #e6f7ff;
            --light-gray: #f8f9fa;
            --border-color: #dee2e6;
            --text-dark: #333;
            --text-light: #6c757d;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
        }
        
        .salary-slip-container {
            max-width: 1000px;
            margin: 2rem auto;
        }
        
        .salary-slip-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            overflow: hidden;
            background: white;
        }
        
        .company-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #004080 100%);
            color: white;
            padding: 25px 0;
            text-align: center;
            position: relative;
        }
        
        .company-header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ffd700 0%, #ffed4e 100%);
        }
        
        .company-header h3 {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 1.8rem;
        }
        
        .company-header h4 {
            font-weight: 500;
            margin-bottom: 5px;
            font-size: 1.4rem;
        }
        
        .company-header h5 {
            font-weight: 400;
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .card-body {
            padding: 30px;
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--accent-color);
            font-size: 1.2rem;
        }
        
        .employee-details {
            background-color: var(--accent-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .detail-item {
            margin-bottom: 8px;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--primary-color);
            display: inline-block;
            width: 140px;
        }
        
        .earnings-table, .deductions-table, .reimbursements-table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .table thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        .table th {
            border: none;
            font-weight: 500;
            padding: 12px 15px;
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: var(--border-color);
        }
        
        .table tbody tr:nth-child(even) {
            background-color: rgba(0,0,0,0.02);
        }
        
        .table-active {
            background-color: rgba(0, 123, 255, 0.1) !important;
            font-weight: 600;
        }
        
        .net-salary-highlight {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #40a9ff 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
            box-shadow: 0 4px 12px rgba(24, 144, 255, 0.3);
        }
        
        .net-salary-highlight h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .signature-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed var(--border-color);
        }
        
        .signature-line {
            border-top: 1px solid var(--text-dark);
            width: 80%;
            margin: 0 auto 10px;
        }
        
        .signature-label {
            font-size: 0.9rem;
            color: var(--text-light);
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #00264d;
            border-color: #00264d;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        
        .btn-info {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .amount-cell {
            font-family: 'Courier New', monospace;
            font-weight: 500;
        }
        
        /* PDF-specific styles */
        @media print {
            .no-print {
                display: none !important;
            }
            .salary-slip-card {
                border: none;
                box-shadow: none;
            }
            body {
                background-color: white !important;
                font-size: 12px;
            }
            .container {
                width: 100%;
                max-width: 100%;
                padding: 0;
                margin: 0;
            }
            .net-salary-highlight {
                background: #e6f7ff !important;
                color: var(--text-dark) !important;
                -webkit-print-color-adjust: exact;
            }
            .company-header {
                background: var(--primary-color) !important;
                -webkit-print-color-adjust: exact;
            }
            .table thead {
                background: var(--primary-color) !important;
                -webkit-print-color-adjust: exact;
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 20px 15px;
            }
            
            .detail-label {
                width: 120px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
  <main class="flex-1 p-6 bg-gray-50">
    <div class="container salary-slip-container">
        <div class="card salary-slip-card" id="salarySlipContent">
            <div class="company-header text-center mb-6">
                <h3 class="text-xl font-bold">syergyflow Engineering Services</h3>
                <h4 class="text-lg font-semibold">Salary Slip</h4>
                <h5 class="text-sm font-medium">syergyflow</h5>
            </div>

            <div class="card-body space-y-6">
                <!-- Employee Details -->
                <div class="employee-details grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h5 class="font-semibold text-gray-700 mb-2">Employee Details</h5>
                        <div class="space-y-1">
                            <div><span class="font-medium">Name:</span> {{ $salarySlip->employee_name ?? $salarySlip->user->name }}</div>
                            <div><span class="font-medium">Employee ID:</span> {{ $salarySlip->employee_id ?? ($salarySlip->user->employee_id ?? 'N/A') }}</div>
                            <div><span class="font-medium">Division:</span> {{ $salarySlip->division ?? 'N/A' }}</div>
                            <div><span class="font-medium">Department:</span> {{ $salarySlip->department ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div>
                        <h5 class="font-semibold text-gray-700 mb-2">Payroll Details</h5>
                        <div class="space-y-1">
                            <div><span class="font-medium">Month:</span> {{ date('F Y', strtotime($salarySlip->month)) }}</div>
                            <div><span class="font-medium">Issue Date:</span> {{ date('d-m-Y') }}</div>
                            <div><span class="font-medium">Attendance %:</span> {{ number_format($salarySlip->attendance_percentage ?? 0, 2) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Earnings -->
                <div>
                    <h5 class="font-semibold text-gray-700 mb-2">Earnings</h5>
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Component</th>
                                <th class="px-4 py-2 text-right">Amount (PKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="px-4 py-2">Basic Salary (A)</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->basic_salary, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">House Rent Allowance (HRA)</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->house_rent_allowance, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Transport Allowance</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->transport_allowance, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Conveyance Allowance</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->conveyance_allowance, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Mobile Allowance</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->mobile_allowance, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Sales Allowance</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->sales_allowance, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Other Allowance</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->other_allowance, 2) }}</td></tr>
                            <tr class="font-semibold bg-gray-50"><td class="px-4 py-2">Total Allowances</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->total_allowances, 2) }}</td></tr>
                            <tr class="font-semibold bg-gray-50"><td class="px-4 py-2">Gross Salary</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->gross_salary, 2) }}</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Deductions -->
                <div>
                    <h5 class="font-semibold text-gray-700 mb-2">Deductions</h5>
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Deduction Type</th>
                                <th class="px-4 py-2 text-right">Amount (PKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="px-4 py-2">Advance Payment Deduction</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->advance_payment_deduction, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Salary Deduction</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->salary_deduction, 2) }}</td></tr>
                            <tr class="font-semibold bg-gray-50"><td class="px-4 py-2">Total Deductions</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->total_deductions, 2) }}</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Reimbursements -->
                <div>
                    <h5 class="font-semibold text-gray-700 mb-2">Reimbursements</h5>
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left">Type</th>
                                <th class="px-4 py-2 text-right">Amount (PKR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="px-4 py-2">Medical</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->medical_reimbursement, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Food</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->food_reimbursement, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Telephone</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->telephone_reimbursement, 2) }}</td></tr>
                            <tr><td class="px-4 py-2">Other</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->other_reimbursement, 2) }}</td></tr>
                            <tr class="font-semibold bg-gray-50"><td class="px-4 py-2">Total Reimbursements</td><td class="px-4 py-2 text-right">{{ number_format($salarySlip->total_reimbursements, 2) }}</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Net Salary Highlight -->
                <div class="mt-4 p-4 bg-green-50 text-green-700 font-bold text-lg text-center rounded">
                    Net Salary: PKR {{ number_format($salarySlip->net_salary, 2) }}
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-2 mt-6 justify-center no-print">
                    <a href="{{ route('salary-slips.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600"><i class="fas fa-arrow-left"></i> Back</a>
                    <a href="{{ route('salary-slips.pdf', $salarySlip->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"><i class="fas fa-download"></i> Download PDF</a>
                    <button onclick="window.print()" class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700"><i class="fas fa-print"></i> Print</button>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas for capturing HTML content -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <!-- Sidebar Toggle Script -->
  <script>
        // Initialize jsPDF
        const { jsPDF } = window.jspdf;

        function generatePDF() {
            // Get the salary slip content to convert to PDF
            const element = document.getElementById('salarySlipContent');
            
            // Use html2canvas to capture the content as an image
            html2canvas(element, {
                scale: 2, // Higher quality
                useCORS: true,
                logging: false
            }).then(canvas => {
                // Create PDF
                const imgData = canvas.toDataURL('image/jpeg', 1.0);
                const pdf = new jsPDF('p', 'mm', 'a4');
                const imgWidth = 190; // A4 width in mm
                const pageHeight = 295; // A4 height in mm
                const imgHeight = canvas.height * imgWidth / canvas.width;
                
                let heightLeft = imgHeight;
                let position = 10; // Start position
                
                // Add first page
                pdf.addImage(imgData, 'JPEG', 10, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;
                
                // Add more pages if needed
                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight;
                    pdf.addPage();
                    pdf.addImage(imgData, 'JPEG', 10, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }
                
                // Get employee name for filename
                const employeeName = "{{ $salarySlip->employee_name ?? $salarySlip->user->name }}";
                const month = "{{ date('F_Y', strtotime($salarySlip->month)) }}";
                
                // Save the PDF
                pdf.save('Salary_Slip_' + employeeName.replace(/\s+/g, '_') + '_' + month + '.pdf');
            });
        }
    </script>
</body>
</html>