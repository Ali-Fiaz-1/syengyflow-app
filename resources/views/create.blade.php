
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>salary slips create</title>

  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Optional: Configure Tailwind theme (colors, fonts, etc.) -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#2563eb', // blue-600
            secondary: '#1e40af',
          },
          fontFamily: {
            poppins: ['Poppins', 'sans-serif'],
          },
        },
      },
    };
  </script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome Icons (optional) -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <!-- Favicon (optional) -->
  <link rel="icon" type="image/png" href="favicon.png" />
</head>

<style>
    /* Custom styles for professional, clean design */
    .section-title {
        @apply text-xl font-bold text-gray-800 border-b border-blue-100 pb-2 mb-4 flex items-center gap-2;
    }
    .input-group {
        /* This class will ensure consistent spacing and flex for label/input */
        @apply space-y-1;
    }
    .input-field {
        @apply w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2.5 transition duration-150 ease-in-out;
    }
    .readonly-input {
        /* Style for non-editable auto-calculated fields */
        @apply w-full border-gray-200 bg-gray-50 rounded-lg shadow-inner p-2.5 text-gray-600 font-medium cursor-not-allowed;
    }
    /* Specific styles for total fields (Enhancing the original ones) */
    #total_allowances, #total_deductions, #total_reimbursements, #gross_salary, #net_salary {
        @apply font-bold text-lg !p-3; /* Increase padding and font size for totals */
    }
    #total_allowances {
        @apply bg-blue-50 text-blue-700 border-blue-200;
    }
    #total_deductions {
        @apply bg-red-50 text-red-700 border-red-200;
    }
    #total_reimbursements {
        @apply bg-teal-50 text-teal-700 border-teal-200;
    }
    #gross_salary {
        @apply bg-purple-50 text-purple-700 border-purple-200;
    }
    #net_salary {
        /* The most important field: Net Salary */
        @apply bg-blue-600 text-white border-blue-700 shadow-lg ring-4 ring-blue-200;
    }
</style>

<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="flex items-center justify-between mb-10 border-b pb-5">
        <div>
            <h1 class="text-4xl font-extrabold text-gray-900 flex items-center gap-3">
                <i class="fas fa-file-invoice-dollar text-blue-600"></i>
                Create Salary Slip
            </h1>
            <p class="text-gray-500 mt-2 text-lg">Generate a detailed salary slip with auto-calculated earnings and deductions.</p>
        </div>
        <a href="{{ route('salary-slips.index') }}"
           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-semibold shadow-xl transition transform hover:scale-105 hover:shadow-2xl">
            <i class="fas fa-arrow-left mr-2"></i> Back to Slips
        </a>
    </div>

    <form action="{{ route('salary-slips.store') }}" method="POST"
          class="bg-white rounded-3xl shadow-2xl p-8 lg:p-12 border border-gray-100 space-y-12">
        @csrf

        <div class="space-y-6 bg-blue-50/50 p-6 rounded-xl border border-blue-100">
            <h2 class="section-title text-blue-700">
                <i class="fas fa-id-card-alt text-blue-600"></i> Employee & Pay Period
            </h2>
            <div class="grid md:grid-cols-2 gap-6">
                <div class="input-group">
                    <label for="user_id" class="text-sm font-semibold text-gray-700 block">Select Employee *</label>
                    <select name="user_id" id="user_id"
                            class="input-field shadow-md">
                        <option value="">Choose Employee...</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="input-group">
                    <label for="month" class="text-sm font-semibold text-gray-700 block">Pay Month *</label>
                    <input type="month" name="month" id="month"
                           class="input-field shadow-md" required>
                </div>
            </div>

            <h3 class="text-md font-semibold text-gray-700 pt-4 border-t border-blue-100">Fetched Details (Auto-Populated)</h3>
            <div class="grid md:grid-cols-4 gap-4">
               <input id="employee_id" name="employee_id" placeholder="Employee ID" readonly class="readonly-input">
               <input id="employee_name" name="employee_name" placeholder="Employee Name" readonly class="readonly-input">
               <input id="employee_division" name="division" placeholder="Division" readonly class="readonly-input">
               <input id="employee_department" name="department" placeholder="Department" readonly class="readonly-input">
            </div>

            <div class="grid md:grid-cols-4 gap-4 mt-2">
                <input id="employee_salary" name="basic_salary" placeholder="Basic Salary" readonly class="readonly-input">
                <input id="salary_deduction" name="salary_deduction" placeholder="Attendance Deduction" readonly class="readonly-input">
                <input id="attendance_percentage" name="attendance_percentage" placeholder="Attendance %" readonly class="readonly-input">
                <input id="final_salary" name="net_salary_auto" placeholder="Net Pay (Based on Basic)" readonly class="readonly-input bg-gray-200 text-gray-800 font-bold">
            </div>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-8">
            <div class="space-y-6 p-6 rounded-xl border border-green-100 shadow-lg">
                <h2 class="section-title text-green-700">
                    <i class="fas fa-wallet text-green-600"></i> Allowances (Earnings)
                </h2>
                <div class="grid sm:grid-cols-2 gap-6">
                    @foreach(['house_rent_allowance' => 'House Rent Allowance', 'transport_allowance' => 'Transport Allowance', 'conveyance_allowance' => 'Conveyance Allowance', 'mobile_allowance' => 'Mobile Allowance', 'sales_allowance' => 'Sales Allowance', 'other_allowance' => 'Other Allowance'] as $id => $label)
                        <div class="input-group">
                            <label for="{{ $id }}" class="text-sm font-medium text-gray-700">{{ $label }}</label>
                            <input type="number" step="0.01" name="{{ $id }}" id="{{ $id }}" value="0.00" class="input-field text-green-700">
                        </div>
                    @endforeach
                </div>
                <div class="pt-4 border-t border-green-200">
                    <label class="text-sm font-bold text-gray-800 block">Total Allowances</label>
                    <input type="number" id="total_allowances" name="total_allowances" readonly class="readonly-input">
                </div>
            </div>

            <div class="space-y-6 p-6 rounded-xl border border-red-100 shadow-lg">
                <h2 class="section-title text-red-700">
                    <i class="fas fa-minus-circle text-red-600"></i> Additional Deductions
                </h2>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="input-group">
                        <label for="advance_payment_deduction" class="text-sm font-medium text-gray-700">Advance Payment / Loan</label>
                        <input type="number" step="0.01" name="advance_payment_deduction" id="advance_payment_deduction" value="0.00" class="input-field text-red-700">
                    </div>
                    <div class="input-group">
                        <label for="other_deduction" class="text-sm font-medium text-gray-700">Other Deduction (Manual)</label>
                        <input type="number" step="0.01" name="other_deduction" id="other_deduction" value="0.00" class="input-field text-red-700">
                    </div>
                </div>
                <div class="pt-4 border-t border-red-200">
                    <label class="text-sm font-bold text-gray-800 block">Total Deductions</label>
                    <input type="number" id="total_deductions" name="total_deductions" readonly class="readonly-input">
                </div>
            </div>
        </div>

        <div class="space-y-6 p-6 rounded-xl border border-teal-100 shadow-lg">
            <h2 class="section-title text-teal-700">
                <i class="fas fa-hand-holding-usd text-teal-600"></i> Reimbursements (Non-Taxable)
            </h2>
            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach(['medical_reimbursement' => 'Medical', 'food_reimbursement' => 'Food', 'telephone_reimbursement' => 'Telephone', 'other_reimbursement' => 'Other'] as $id => $label)
                    <div class="input-group">
                        <label for="{{ $id }}" class="text-sm font-medium text-gray-700">{{ $label }} Reimbursement</label>
                        <input type="number" step="0.01" name="{{ $id }}" id="{{ $id }}" value="0.00" class="input-field text-teal-700">
                    </div>
                @endforeach
            </div>
            <div class="md:w-1/4 pt-4 border-t border-teal-200">
                <label class="text-sm font-bold text-gray-800 block">Total Reimbursements</label>
                <input type="number" id="total_reimbursements" name="total_reimbursements" readonly class="readonly-input">
            </div>
        </div>

        <div class="space-y-6 bg-blue-50 p-6 rounded-xl border border-blue-200 shadow-inner">
            <h2 class="section-title text-purple-700">
                <i class="fas fa-calculator text-purple-600"></i> Final Salary Summary
            </h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="input-group">
                    <label class="text-sm font-bold text-gray-700 block">Gross Salary (Basic + Allowances)</label>
                    <input type="number" id="gross_salary" name="gross_salary" readonly class="readonly-input">
                </div>
                <div class="input-group lg:col-span-2">
                    <label class="text-sm font-bold text-gray-700 block">Net Pay (Total Payable)</label>
                    <input type="number" id="net_salary" name="net_salary" readonly class="readonly-input">
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-gray-200 text-right">
            <button type="submit"
                    class="px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-full text-lg shadow-2xl transition transform hover:scale-[1.03] focus:outline-none focus:ring-4 focus:ring-blue-300">
                <i class="fas fa-print mr-3"></i> Generate & Save Salary Slip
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
