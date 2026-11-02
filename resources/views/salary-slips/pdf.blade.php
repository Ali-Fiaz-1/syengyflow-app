<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Salary Slip - {{ $salarySlip->employee_name ?? $salarySlip->user->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .company-header { 
            background-color: #003366; 
            color: white; 
            padding: 15px 0; 
            text-align: center; 
        }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; }
        .table th { background-color: #f8f9fa; text-align: left; }
        .text-right { text-align: right; }
        .table-active { background-color: rgba(0,0,0,0.05); }
        .signature-line { border-top: 1px solid #333; width: 80%; margin: 0 auto; }
        .net-salary-highlight { 
            background-color: #e6f7ff; 
            padding: 10px; 
            border-radius: 5px; 
            border-left: 4px solid #1890ff; 
            text-align: center;
            margin: 20px 0;
        }
        .section { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="company-header">
        <h2>syergyflow Engineering Services</h2>
        <h3>Salary Slip</h3>
        <h4>syergyflow</h4>
    </div>

    <div class="section">
        <div style="width: 50%; float: left;">
            <h4>Employee Details</h4>
            <p><strong>Name:</strong> {{ $salarySlip->employee_name ?? $salarySlip->user->name }}</p>
            <p><strong>Designation:</strong> {{ $salarySlip->designation ?? ($salarySlip->user->designation ?? 'N/A') }}</p>
            <p><strong>Department:</strong> {{ $salarySlip->department ?? ($salarySlip->user->department ?? 'N/A') }}</p>
            <p><strong>Employee ID:</strong> {{ $salarySlip->employee_id ?? ($salarySlip->user->employee_id ?? 'N/A') }}</p>
        </div>
        <div style="width: 50%; float: left; text-align: right;">
            <p><strong>Month:</strong> {{ date('F Y', strtotime($salarySlip->month)) }}</p>
            <p><strong>Issue Date:</strong> {{ date('d-m-Y') }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <div class="section">
        <div style="width: 48%; float: left;">
            <h4>Earnings</h4>
            <table class="table">
                <thead>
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

        <div style="width: 48%; float: right;">
            <h4>Deductions</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Deduction Type</th>
                        <th class="text-right">Amount (PKR)</th>
                    </tr>
                </thead>
                <tbody>

                <div class="flex">

                
                </div>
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

            <h4>Reimbursements</h4>
            <table class="table">
                <thead>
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
        <div style="clear: both;"></div>
    </div>

    <div class="net-salary-highlight">
        <h3>Net Salary: PKR {{ number_format($salarySlip->net_salary, 2) }}</h3>
        <p>(In Words: {{ $salaryInWords }})</p>
    </div>

    <div style="margin-top: 40px;">
        <div style="width: 33%; float: left; text-align: center;">
            <div class="signature-line"></div>
            <p style="margin-top: 10px;">Prepared By</p>
        </div>
        <div style="width: 33%; float: left; text-align: center;">
            <div class="signature-line"></div>
            <p style="margin-top: 10px;">Checked By</p>
        </div>
        <div style="width: 33%; float: left; text-align: center;">
            <div class="signature-line"></div>
            <p style="margin-top: 10px;">Authorised by</p>
        </div>
        <div style="clear: both;"></div>
    </div>
</body>
</html>