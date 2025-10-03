@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Edit Salary Slip') }}</div>

                <div class="card-body">
                    <a href="{{ route('salary-slips.index') }}" class="btn btn-success mb-3">Back</a>

                    <form action="{{ route('salary-slips.update', $salarySlip->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h4>Employee Details</h4>
                                <div class="form-group">
                                    <label for="user_id">Employee</label>
                                    <select name="user_id" id="user_id" class="form-control" required>
                                        <option value="">Select Employee</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" 
                                                data-designation="{{ $user->designation }}" 
                                                data-department="{{ $user->department }}" 
                                                data-employee-id="{{ $user->employee_id }}"
                                                {{ $salarySlip->user_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="employee_name">Employee Name</label>
                                    <input type="text" name="employee_name" id="employee_name" 
                                           class="form-control" value="{{ $salarySlip->employee_name }}" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <label for="employee_id">Employee ID</label>
                                    <input type="text" name="employee_id" id="employee_id" 
                                           class="form-control" value="{{ $salarySlip->employee_id }}" readonly>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="designation">Designation</label>
                                    <input type="text" name="designation" id="designation" 
                                           class="form-control" value="{{ $salarySlip->designation }}" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <label for="department">Department</label>
                                    <input type="text" name="department" id="department" 
                                           class="form-control" value="{{ $salarySlip->department }}" readonly>
                                </div>
                                
                                <div class="form-group">
                                    <label for="month">Month</label>
                                    <input type="month" name="month" id="month" 
                                           class="form-control" required value="{{ $salarySlip->month }}">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <h4>Earnings</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="basic_salary">Basic Salary (A)</label>
                                    <input type="number" step="0.01" name="basic_salary" id="basic_salary" 
                                           class="form-control" required value="{{ $salarySlip->basic_salary }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="house_rent_allowance">House Rent Allowance (HRA)</label>
                                    <input type="number" step="0.01" name="house_rent_allowance" id="house_rent_allowance" 
                                           class="form-control" value="{{ $salarySlip->house_rent_allowance }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="transport_allowance">Transport Allowance</label>
                                    <input type="number" step="0.01" name="transport_allowance" id="transport_allowance" 
                                           class="form-control" value="{{ $salarySlip->transport_allowance }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="conveyance_allowance">Conveyance Allowance</label>
                                    <input type="number" step="0.01" name="conveyance_allowance" id="conveyance_allowance" 
                                           class="form-control" value="{{ $salarySlip->conveyance_allowance }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile_allowance">Mobile Allowance</label>
                                    <input type="number" step="0.01" name="mobile_allowance" id="mobile_allowance" 
                                           class="form-control" value="{{ $salarySlip->mobile_allowance }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="sales_allowance">Sales Allowance</label>
                                    <input type="number" step="0.01" name="sales_allowance" id="sales_allowance" 
                                           class="form-control" value="{{ $salarySlip->sales_allowance }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="other_allowance">Other Allowance</label>
                                    <input type="number" step="0.01" name="other_allowance" id="other_allowance" 
                                           class="form-control" value="{{ $salarySlip->other_allowance }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="total_allowances">Total Allowances</label>
                                    <input type="number" step="0.01" name="total_allowances" id="total_allowances" 
                                           class="form-control" readonly value="{{ $salarySlip->total_allowances }}">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <h4>Deductions</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="late_attendance_fine">Late Attendance Fine</label>
                                    <input type="number" step="0.01" name="late_attendance_fine" id="late_attendance_fine" 
                                           class="form-control" value="{{ $salarySlip->late_attendance_fine }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="extra_leave_fine">Extra Leave Fine</label>
                                    <input type="number" step="0.01" name="extra_leave_fine" id="extra_leave_fine" 
                                           class="form-control" value="{{ $salarySlip->extra_leave_fine }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="advance_payment_deduction">Advance Payment Deduction</label>
                                    <input type="number" step="0.01" name="advance_payment_deduction" id="advance_payment_deduction" 
                                           class="form-control" value="{{ $salarySlip->advance_payment_deduction }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="total_deductions">Total Deductions</label>
                                    <input type="number" step="0.01" name="total_deductions" id="total_deductions" 
                                           class="form-control" readonly value="{{ $salarySlip->total_deductions }}">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <h4>Reimbursements</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="medical_reimbursement">Medical Reimbursement</label>
                                    <input type="number" step="0.01" name="medical_reimbursement" id="medical_reimbursement" 
                                           class="form-control" value="{{ $salarySlip->medical_reimbursement }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="food_reimbursement">Food Reimbursement</label>
                                    <input type="number" step="0.01" name="food_reimbursement" id="food_reimbursement" 
                                           class="form-control" value="{{ $salarySlip->food_reimbursement }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telephone_reimbursement">Telephone Reimbursement</label>
                                    <input type="number" step="0.01" name="telephone_reimbursement" id="telephone_reimbursement" 
                                           class="form-control" value="{{ $salarySlip->telephone_reimbursement }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="other_reimbursement">Other Reimbursement</label>
                                    <input type="number" step="0.01" name="other_reimbursement" id="other_reimbursement" 
                                           class="form-control" value="{{ $salarySlip->other_reimbursement }}">
                                </div>
                                
                                <div class="form-group">
                                    <label for="total_reimbursements">Total Reimbursements</label>
                                    <input type="number" step="0.01" name="total_reimbursements" id="total_reimbursements" 
                                           class="form-control" readonly value="{{ $salarySlip->total_reimbursements }}">
                                </div>
                            </div>
                        </div>

                        <hr>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gross_salary">Gross Salary</label>
                                    <input type="number" step="0.01" name="gross_salary" id="gross_salary" 
                                           class="form-control" readonly value="{{ $salarySlip->gross_salary }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="net_salary">Net Salary</label>
                                    <input type="number" step="0.01" name="net_salary" id="net_salary" 
                                           class="form-control" readonly value="{{ $salarySlip->net_salary }}">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get all input fields that affect calculations
    const inputs = [
        'basic_salary', 'house_rent_allowance', 'transport_allowance', 
        'conveyance_allowance', 'mobile_allowance', 'sales_allowance', 
        'other_allowance', 'late_attendance_fine', 'extra_leave_fine', 
        'advance_payment_deduction', 'medical_reimbursement', 
        'food_reimbursement', 'telephone_reimbursement', 'other_reimbursement'
    ];
    
    // Add event listeners to all relevant inputs
    inputs.forEach(id => {
        document.getElementById(id).addEventListener('input', calculateSalary);
    });
    
    // Add event listener for employee selection
    document.getElementById('user_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        document.getElementById('employee_name').value = selectedOption.text;
        document.getElementById('designation').value = selectedOption.getAttribute('data-designation');
        document.getElementById('department').value = selectedOption.getAttribute('data-department');
        document.getElementById('employee_id').value = selectedOption.getAttribute('data-employee-id');
    });
    
    function calculateSalary() {
        // Calculate total allowances
        const basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
        const houseRent = parseFloat(document.getElementById('house_rent_allowance').value) || 0;
        const transport = parseFloat(document.getElementById('transport_allowance').value) || 0;
        const conveyance = parseFloat(document.getElementById('conveyance_allowance').value) || 0;
        const mobile = parseFloat(document.getElementById('mobile_allowance').value) || 0;
        const sales = parseFloat(document.getElementById('sales_allowance').value) || 0;
        const otherAllowance = parseFloat(document.getElementById('other_allowance').value) || 0;
        
        const totalAllowances = houseRent + transport + conveyance + mobile + sales + otherAllowance;
        document.getElementById('total_allowances').value = totalAllowances.toFixed(2);
        
        // Calculate total deductions
        const lateFine = parseFloat(document.getElementById('late_attendance_fine').value) || 0;
        const leaveFine = parseFloat(document.getElementById('extra_leave_fine').value) || 0;
        const advanceDeduction = parseFloat(document.getElementById('advance_payment_deduction').value) || 0;
        
        const totalDeductions = lateFine + leaveFine + advanceDeduction;
        document.getElementById('total_deductions').value = totalDeductions.toFixed(2);
        
        // Calculate total reimbursements
        const medical = parseFloat(document.getElementById('medical_reimbursement').value) || 0;
        const food = parseFloat(document.getElementById('food_reimbursement').value) || 0;
        const telephone = parseFloat(document.getElementById('telephone_reimbursement').value) || 0;
        const otherReimbursement = parseFloat(document.getElementById('other_reimbursement').value) || 0;
        
        const totalReimbursements = medical + food + telephone + otherReimbursement;
        document.getElementById('total_reimbursements').value = totalReimbursements.toFixed(2);
        
        // Calculate gross and net salary
        const grossSalary = basicSalary + totalAllowances;
        document.getElementById('gross_salary').value = grossSalary.toFixed(2);
        
        const netSalary = grossSalary - totalDeductions + totalReimbursements;
        document.getElementById('net_salary').value = netSalary.toFixed(2);
    }
});
</script>
@endsection