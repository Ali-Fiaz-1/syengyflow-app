@extends('layouts.app')

@section('content')
<style>
    .salary-slip-card {
        border: 2px solid #003366;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .company-header {
        background-color: #003366;
        color: white;
        padding: 15px 0;
        border-radius: 8px 8px 0 0;
    }
    .table-bordered {
        border-color: #dee2e6;
    }
    .table-active {
        background-color: rgba(0,0,0,0.05);
    }
    .signature-line {
        border-top: 1px solid #333;
        width: 80%;
        margin: 0 auto;
    }
    .net-salary-highlight {
        background-color: #e6f7ff;
        padding: 10px;
        border-radius: 5px;
        border-left: 4px solid #1890ff;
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
        }
        .container {
            width: 100%;
            max-width: 100%;
            padding: 0;
        }
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card salary-slip-card" id="salarySlipContent">
                <div class="card-header company-header text-center">
                    <h3>syergyflow Engineering Services</h3>
                    <h4>Salary Slip</h4>
                    <h5>syergyflow</h5>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Employee Details</h5>
                            <p><strong>Name:</strong> {{ $salarySlip->employee_name ?? $salarySlip->user->name }}</p>
                            <p><strong>Designation:</strong> {{ $salarySlip->designation ?? ($salarySlip->user->designation ?? 'N/A') }}</p>
                            <p><strong>Department:</strong> {{ $salarySlip->department ?? ($salarySlip->user->department ?? 'N/A') }}</p>
                            <p><strong>Employee ID:</strong> {{ $salarySlip->employee_id ?? ($salarySlip->user->employee_id ?? 'N/A') }}</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <p><strong>Month:</strong> {{ date('F Y', strtotime($salarySlip->month)) }}</p>
                            <p><strong>Issue Date:</strong> {{ date('d-m-Y') }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Earnings</h5>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Salary Component</th>
                                        <th class="text-right">Amount (PKR)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Basic Salary (A)</td>
                                        <td class="text-right">{{ number_format($salarySlip->basic_salary, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>House Rent Allowance (HRA)</td>
                                        <td class="text-right">{{ number_format($salarySlip->house_rent_allowance, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Transport Allowance</td>
                                        <td class="text-right">{{ number_format($salarySlip->transport_allowance, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Conveyance Allowance</td>
                                        <td class="text-right">{{ number_format($salarySlip->conveyance_allowance, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Mobile Allowance</td>
                                        <td class="text-right">{{ number_format($salarySlip->mobile_allowance, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Sales Allowance</td>
                                        <td class="text-right">{{ number_format($salarySlip->sales_allowance, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Other Allowance</td>
                                        <td class="text-right">{{ number_format($salarySlip->other_allowance, 2) }}</td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>Total Allowances</strong></td>
                                        <td class="text-right"><strong>{{ number_format($salarySlip->total_allowances, 2) }}</strong></td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>Gross Salary</strong></td>
                                        <td class="text-right"><strong>{{ number_format($salarySlip->gross_salary, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5>Deductions</h5>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Deduction Type</th>
                                        <th class="text-right">Amount (PKR)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Late Attendance Fine</td>
                                        <td class="text-right">{{ number_format($salarySlip->late_attendance_fine, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Extra Leave Fine</td>
                                        <td class="text-right">{{ number_format($salarySlip->extra_leave_fine, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Advance Payment Deduction</td>
                                        <td class="text-right">{{ number_format($salarySlip->advance_payment_deduction, 2) }}</td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>Total Deductions</strong></td>
                                        <td class="text-right"><strong>{{ number_format($salarySlip->total_deductions, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>

                            <h5 class="mt-4">Reimbursements</h5>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Reimbursement Type</th>
                                        <th class="text-right">Amount (PKR)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Medical Reimbursement</td>
                                        <td class="text-right">{{ number_format($salarySlip->medical_reimbursement, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Food Reimbursement</td>
                                        <td class="text-right">{{ number_format($salarySlip->food_reimbursement, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Telephone Reimbursement</td>
                                        <td class="text-right">{{ number_format($salarySlip->telephone_reimbursement, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Other Reimbursement</td>
                                        <td class="text-right">{{ number_format($salarySlip->other_reimbursement, 2) }}</td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>Total Reimbursements</strong></td>
                                        <td class="text-right"><strong>{{ number_format($salarySlip->total_reimbursements, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="net-salary-highlight text-center">
                                <h4>Net Salary: PKR {{ number_format($salarySlip->net_salary, 2) }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-md-4 text-center">
                            <div class="signature-line"></div>
                            <p class="mt-2">Prepared By</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="signature-line"></div>
                            <p class="mt-2">Checked By</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="signature-line"></div>
                            <p class="mt-2">Authorised by</p>
                        </div>
                    </div>

                  <div class="mt-4 text-center no-print">
    <a href="{{ route('salary-slips.index') }}" class="btn btn-secondary mr-2">
        <i class="fas fa-arrow-left"></i> Back to List
    </a>
    <a href="{{ route('salary-slips.pdf', $salarySlip->id) }}" class="btn btn-primary">
        <i class="fas fa-download"></i> Download PDF
    </a>
    <button class="btn btn-info ml-2" onclick="window.print()">
        <i class="fas fa-print"></i> Print
    </button>
</div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- jsPDF library for generating PDFs -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<!-- html2canvas for capturing HTML content -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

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
@endpush
@endsection