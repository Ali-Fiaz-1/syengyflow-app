@extends('dashboard-sidebar')

@section('title', 'Create Salary Slip')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <!-- Header -->
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-blue-600"></i>
                Create Salary Slip
            </h1>
            <p class="text-gray-500 mt-1">Generate a detailed salary slip for your employee with auto-calculated deductions and allowances.</p>
        </div>
        <a href="{{ route('salary-slips.index') }}"
           class="inline-flex items-center bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-5 py-2.5 rounded-xl font-semibold shadow-lg transition">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <!-- Form -->
    <form action="{{ route('salary-slips.store') }}" method="POST"
          class="bg-white rounded-2xl shadow-xl p-8 border border-gray-200 space-y-10">
        @csrf

        <!-- Employee Info -->
        <div class="space-y-6">
            <h2 class="text-xl font-semibold text-gray-800 border-b pb-2 flex items-center gap-2">
                <i class="fas fa-user-tie text-blue-600"></i> Employee Details
            </h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-700">Select Employee</label>
                    <select name="user_id" id="user_id"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 mt-1">
                        <option value="">Choose...</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Month</label>
                    <input type="month" name="month" id="month"
                           class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 mt-1" required>
                </div>
            </div>

            <!-- Fetched Details -->
            <div class="grid md:grid-cols-4 gap-4 mt-4">
               <input id="employee_id" name="employee_id" placeholder="Employee ID" readonly class="readonly-input">
<input id="employee_name" name="employee_name" placeholder="Employee Name" readonly class="readonly-input">
<input id="employee_division" name="division" placeholder="Division" readonly class="readonly-input">
<input id="employee_department" name="department" placeholder="Department" readonly class="readonly-input">

            </div>

            <div class="grid md:grid-cols-4 gap-4 mt-2">
                <input id="employee_salary" name="basic_salary" placeholder="Basic Salary" readonly class="readonly-input">
                <input id="salary_deduction" name="salary_deduction" placeholder="Deduction (Auto)" readonly class="readonly-input">
                <input id="final_salary" name="net_salary" placeholder="Final Salary (Auto)" readonly class="readonly-input">
                <input id="attendance_percentage" name="attendance_percentage" placeholder="Attendance %" readonly class="readonly-input">
            </div>
        </div>

        <!-- Earnings -->
        <div>
            <h2 class="section-title"><i class="fas fa-wallet text-green-600"></i> Earnings</h2>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach(['house_rent_allowance' => 'House Rent Allowance', 'transport_allowance' => 'Transport Allowance', 'conveyance_allowance' => 'Conveyance Allowance', 'mobile_allowance' => 'Mobile Allowance', 'sales_allowance' => 'Sales Allowance', 'other_allowance' => 'Other Allowance'] as $id => $label)
                    <div>
                        <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
                        <input type="number" step="0.01" name="{{ $id }}" id="{{ $id }}" value="0" class="input-field">
                    </div>
                @endforeach
                <div>
                    <label class="text-sm font-medium text-gray-700">Total Allowances</label>
                    <input type="number" id="total_allowances" name="total_allowances" readonly class="readonly-input bg-blue-50 text-blue-700 font-semibold">
                </div>
            </div>
        </div>

        <!-- Deductions -->
        <div>
            <h2 class="section-title"><i class="fas fa-minus-circle text-red-600"></i> Deductions</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-700">Advance Payment Deduction</label>
                    <input type="number" step="0.01" name="advance_payment_deduction" id="advance_payment_deduction" value="0" class="input-field">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Total Deductions</label>
                    <input type="number" id="total_deductions" name="total_deductions" readonly class="readonly-input bg-red-50 text-red-700 font-semibold">
                </div>
            </div>
        </div>

        <!-- Reimbursements -->
        <div>
            <h2 class="section-title"><i class="fas fa-hand-holding-usd text-teal-600"></i> Reimbursements</h2>
            <div class="grid md:grid-cols-2 gap-6">
                @foreach(['medical_reimbursement' => 'Medical', 'food_reimbursement' => 'Food', 'telephone_reimbursement' => 'Telephone', 'other_reimbursement' => 'Other'] as $id => $label)
                    <div>
                        <label class="text-sm font-medium text-gray-700">{{ $label }} Reimbursement</label>
                        <input type="number" step="0.01" name="{{ $id }}" id="{{ $id }}" value="0" class="input-field">
                    </div>
                @endforeach
                <div>
                    <label class="text-sm font-medium text-gray-700">Total Reimbursements</label>
                    <input type="number" id="total_reimbursements" name="total_reimbursements" readonly class="readonly-input bg-teal-50 text-teal-700 font-semibold">
                </div>
            </div>
        </div>

        <!-- Final Summary -->
        <div>
            <h2 class="section-title"><i class="fas fa-calculator text-purple-600"></i> Final Summary</h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="text-sm font-medium text-gray-700">Gross Salary</label>
                    <input type="number" id="gross_salary" name="gross_salary" readonly class="readonly-input font-semibold">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Net Salary</label>
                    <input type="number" id="net_salary" name="net_salary" readonly class="readonly-input bg-green-50 text-green-700 font-bold">
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="pt-6 border-t text-right">
            <button type="submit"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-md transition transform hover:scale-[1.02]">
                <i class="fas fa-save mr-2"></i> Generate Salary Slip
            </button>
        </div>
    </form>
</div>

<style>
    .input-field {
        @apply w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 mt-1;
    }
    .readonly-input {
        @apply w-full border-gray-300 bg-gray-100 rounded-xl shadow-sm text-gray-700 focus:outline-none cursor-not-allowed mt-1;
    }
    .section-title {
        @apply text-xl font-semibold text-gray-800 mb-4 border-b pb-2 flex items-center gap-2;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fields = [
        'house_rent_allowance', 'transport_allowance', 'conveyance_allowance',
        'mobile_allowance', 'sales_allowance', 'other_allowance',
        'advance_payment_deduction',
        'medical_reimbursement', 'food_reimbursement', 'telephone_reimbursement', 'other_reimbursement'
    ];

    fields.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', calculateSalary);
    });

    document.getElementById('user_id').addEventListener('change', function() {
        const userId = this.value;
        if (!userId) return;
        fetch(`/get-attendance/${userId}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) { alert(data.error); clearInputs(); return; }
                document.getElementById('employee_id').value = data.employee_id || '';
                document.getElementById('employee_name').value = data.employee_name || '';
                document.getElementById('employee_division').value = data.division || '';
                document.getElementById('employee_department').value = data.department || '';
                document.getElementById('employee_salary').value = parseFloat(data.basic_salary || 0).toFixed(2);
                document.getElementById('salary_deduction').value = parseFloat(data.salary_deduction || 0).toFixed(2);
                document.getElementById('final_salary').value = parseFloat(data.final_salary || 0).toFixed(2);
                document.getElementById('attendance_percentage').value = parseFloat(data.attendance_percentage || 0).toFixed(2);
                calculateSalary();
            });
    });

    function calculateSalary() {
        const basic = parseFloat(document.getElementById('employee_salary').value) || 0;

        const allowances = ['house_rent_allowance', 'transport_allowance', 'conveyance_allowance', 'mobile_allowance', 'sales_allowance', 'other_allowance']
            .reduce((a, id) => a + (parseFloat(document.getElementById(id).value) || 0), 0);
        document.getElementById('total_allowances').value = allowances.toFixed(2);

        const manualDeductions = ['advance_payment_deduction']
            .reduce((a, id) => a + (parseFloat(document.getElementById(id).value) || 0), 0);
        const salaryDeduction = parseFloat(document.getElementById('salary_deduction').value) || 0;
        const totalDeductions = manualDeductions + salaryDeduction;
        document.getElementById('total_deductions').value = totalDeductions.toFixed(2);

        const reimbursements = ['medical_reimbursement', 'food_reimbursement', 'telephone_reimbursement', 'other_reimbursement']
            .reduce((a, id) => a + (parseFloat(document.getElementById(id).value) || 0), 0);
        document.getElementById('total_reimbursements').value = reimbursements.toFixed(2);

        const gross = basic + allowances;
        const net = gross - totalDeductions + reimbursements;

        document.getElementById('gross_salary').value = gross.toFixed(2);
        document.getElementById('net_salary').value = net.toFixed(2);
        document.getElementById('final_salary').value = net.toFixed(2);
    }

    function clearInputs() {
        document.querySelectorAll('input[type="number"], input[type="text"]').forEach(i => {
            if (!['user_id', '_token'].includes(i.id)) i.value = '';
        });
    }
});
</script>
@endsection
