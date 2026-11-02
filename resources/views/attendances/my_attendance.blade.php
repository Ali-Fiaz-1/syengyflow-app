<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Salary Statement | Employee Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Use Inter font for clean, professional data display */
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Enhanced Glass Effect */
        .glass {
            background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        /* Highlight Color (Your blue-600 brand) */
        .brand-accent {
            color: #2563EB; /* blue-600 */
        }
    </style>
</head>
<body class="">
    
    
@extends('employeeheader')

@section('title', 'Purchase Orders by Department')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 sm:p-12" >  
    <div class="max-w-4xl w-full glass rounded-3xl p-8 sm:p-12 space-y-10 text-white">
        
        <header class="text-center space-y-1 pb-6 border-b border-blue-800/60">
            <h1 class="text-3xl sm:text-4xl font-extrabold brand-accent tracking-widest uppercase">
                Salary Statement
            </h1>
            <p class="text-gray-300 text-lg">Detailed Monthly Pay and Deduction Overview</p>
        </header>

        <section class="grid md:grid-cols-3 gap-6">
            
            <div class="bg-slate-800/70 p-6 rounded-xl border-l-4 border-blue-600 shadow-lg col-span-1">
                <p class="text-gray-400 mb-2 text-sm uppercase tracking-wider">Basic Salary</p>
                <p class="text-4xl font-extrabold text-white">
                    PKR {{ number_format($attendance->total_salary, 2) }}
                </p>
            </div>

            <div class="bg-slate-800/70 p-6 rounded-xl border-l-4 border-blue-700 shadow-lg">
                <p class="text-gray-400 mb-2 text-sm uppercase tracking-wider">Working Days</p>
                <p class="text-4xl font-extrabold brand-accent">
                    {{ $attendance->total_working_days }}
                </p>
            </div>

            <div class="bg-red-900/40 p-6 rounded-xl border-l-4 border-red-500 shadow-lg">
                <p class="text-red-300 mb-2 text-sm uppercase tracking-wider">Total Deductions</p>
                <p class="text-4xl font-extrabold text-red-400">
                    - PKR {{ number_format($totalDeductionAmount, 2) }}
                </p>
            </div>
        </section>

        <section class="bg-slate-800/60 p-6 rounded-xl border border-blue-900 shadow-inner">
             <h2 class="text-xl font-semibold brand-accent mb-4 border-b border-blue-800/50 pb-3">Attendance Analysis (Days)</h2>
            <div class="grid grid-cols-3 gap-6 text-center">
                
                <div class="p-3 rounded-lg bg-green-900/20">
                    <p class="text-2xl font-bold text-green-300">{{ $attendance->on_time_days }}</p>
                    <p class="text-gray-400 text-sm mt-1">On-Time</p>
                </div>
                
                <div class="p-3 rounded-lg bg-yellow-900/20">
                    <p class="text-2xl font-bold text-yellow-300">{{ $attendance->late_less_15 }}</p>
                    <p class="text-gray-400 text-sm mt-1">Minor Late</p>
                </div>
                
                <div class="p-3 rounded-lg bg-red-900/20">
                    <p class="text-2xl font-bold text-red-300">{{ $attendance->late_more_15 }}</p>
                    <p class="text-gray-400 text-sm mt-1">Major Late</p>
                </div>
            </div>
        </section>

        <section class="bg-slate-800/60 p-8 rounded-xl border border-red-900 shadow-lg">
            <h2 class="text-xl font-semibold text-red-400 mb-5">Deduction Details</h2>

            <table class="min-w-full text-left text-sm">
                <thead class="uppercase text-gray-400 border-b border-blue-700/50">
                    <tr>
                        <th scope="col" class="py-3 font-medium">Description</th>
                        <th scope="col" class="py-3 font-medium text-center">Qty / Days</th>
                        <th scope="col" class="py-3 font-medium text-right">Amount (PKR)</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    
                    <tr class="border-b border-blue-800/50">
                        <td class="py-3">Absent Days Deduction</td>
                        <td class="py-3 text-center text-lg font-semibold">{{ $attendance->absent_days }}</td>
                        <td class="py-3 text-right text-red-400 font-semibold">
                            - {{ number_format($absentDeductionAmount, 2) }}
                        </td>
                    </tr>

                    @if($extraLatePenaltyDays > 0)
                    <tr class="border-b border-blue-800/50">
                        <td class="py-3">Major Late Penalty ({{ $attendance->late_more_15 }} incidents)</td>
                        <td class="py-3 text-center text-lg font-semibold text-orange-400">{{ $extraLatePenaltyDays }}</td>
                        <td class="py-3 text-right text-orange-400 font-semibold">
                            - {{ number_format($extraLatePenaltyAmount, 2) }}
                        </td>
                    </tr>
                    @endif

                    <tr>
                        <td colspan="3" class="pt-4"></td>
                    </tr>
                    
                    <tr class="border-t-2 border-red-600">
                        <td class="py-4 text-lg font-bold">TOTAL DEDUCTION</td>
                        <td class="py-4 text-center"></td>
                        <td class="py-4 text-right text-xl font-extrabold text-red-500">
                            PKR {{ number_format($totalDeductionAmount, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <div class="bg-gradient-to-r from-blue-700 to-blue-600 p-8 rounded-xl text-center border-2 border-green-500/50 shadow-2xl">
            <p class="text-gray-200 text-lg uppercase font-medium">Net Payable Salary</p>
            <p class="text-6xl sm:text-7xl font-black text-green-300 mt-2 tracking-tight">
                PKR {{ number_format($finalSalaryAfterAll, 2) }}
            </p>
        </div>

        <footer class="text-center text-gray-500 text-xs sm:text-sm pt-4 border-t border-blue-800/50">
            <p>
                Statement generated by <span class="brand-accent font-semibold">Management System</span>
            </p>
        </footer>
    </div>
     </div>
@endsection
</body>
</html>