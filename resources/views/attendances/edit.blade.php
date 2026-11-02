@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4><i class="fas fa-edit"></i> Edit Attendance Record</h4>
        </div>

        <div class="card-body">
            <form id="attendanceForm" action="{{ route('attendances.update', $attendance->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Employee (readonly) -->
                <div class="mb-3">
                    <label class="form-label">Employee</label>
                    <input type="text" class="form-control" value="{{ $attendance->user->name ?? 'N/A' }}" readonly>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Total Working Days</label>
                        <input type="number" name="total_working_days" id="total_working_days" class="form-control"
                               value="{{ old('total_working_days', $attendance->total_working_days) }}" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">On Time Days</label>
                        <input type="number" name="on_time_days" id="on_time_days" class="form-control"
                               value="{{ old('on_time_days', $attendance->on_time_days ?? 0) }}" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Late &lt; 15min</label>
                        <input type="number" name="late_less_15" id="late_less_15" class="form-control"
                               value="{{ old('late_less_15', $attendance->late_less_15 ?? 0) }}" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Late &gt; 15min</label>
                        <input type="number" name="late_more_15" id="late_more_15" class="form-control"
                               value="{{ old('late_more_15', $attendance->late_more_15 ?? 0) }}" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Absent Days</label>
                        <input type="number" name="absent_days" id="absent_days" class="form-control"
                               value="{{ old('absent_days', $attendance->absent_days) }}" min="0" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Total Salary (PKR)</label>
                        <input type="number" name="total_salary" id="total_salary" class="form-control"
                               value="{{ old('total_salary', $attendance->total_salary) }}" step="0.01" min="0" required>
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label font-weight-bold"><i class="fas fa-file-alt"></i> Raw Check-In Logs</label>
                        <textarea name="checkin_logs" rows="3" class="form-control font-monospace" placeholder="Attendance checkin entries...">{{ old('checkin_logs', $attendance->checkin_logs) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label font-weight-bold"><i class="fas fa-magic text-purple"></i> AI Deduction Remarks (Editable)</label>
                        <textarea name="deduction_remarks" rows="3" class="form-control" placeholder="Remarks regarding salary paycut policies...">{{ old('deduction_remarks', $attendance->deduction_remarks) }}</textarea>
                    </div>
                </div>

                <hr class="my-3">

                <!-- Derived values (readonly) -->
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Leave Count (auto)</label>
                        <input type="number" id="leave_count_display" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Salary Deduction (PKR)</label>
                        <input type="text" id="salary_deduction_display" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Final Salary (PKR)</label>
                        <input type="text" id="final_salary_display" class="form-control" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Attendance %</label>
                        <input type="text" id="attendance_percentage_display" class="form-control" readonly>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Small JS to recalc live -->
<!-- Small JS to recalc live -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const totalWorking = document.getElementById('total_working_days');
    const onTime = document.getElementById('on_time_days');
    const lateLess = document.getElementById('late_less_15');
    const lateMore = document.getElementById('late_more_15');
    const absent = document.getElementById('absent_days');
    const totalSalary = document.getElementById('total_salary');

    const leaveDisplay = document.getElementById('leave_count_display');
    const salaryDeductionDisplay = document.getElementById('salary_deduction_display');
    const finalSalaryDisplay = document.getElementById('final_salary_display');
    const attendancePercDisplay = document.getElementById('attendance_percentage_display');

    function calculateAndShow() {
        const twd = Number(totalWorking.value) || 0;
        const lateL = Number(lateLess.value) || 0;
        const lateM = Number(lateMore.value) || 0;
        const abs = Number(absent.value) || 0;
        const totSal = Number(totalSalary.value) || 0;

        // ✅ Updated business rules:
        // - late_less_15 → no leave
        // - 2 late_more_15 = 1 absent
        // - Total deduction days = absent_days + (late_more_15 / 2)

        const leaveCount = 0; // ignore late_less_15 completely
        const effectiveAbsent = abs + (lateM / 2);

        const salaryPerDay = twd > 0 ? (totSal / twd) : 0;
        const salaryDeduction = salaryPerDay * effectiveAbsent;
        const finalSalary = totSal - salaryDeduction;
        const attendancePercentage = twd > 0 ? ((twd - effectiveAbsent) / twd) * 100 : 0;

        // Display results
        leaveDisplay.value = leaveCount;
        salaryDeductionDisplay.value = isFinite(salaryDeduction) ? salaryDeduction.toFixed(2) : '0.00';
        finalSalaryDisplay.value = isFinite(finalSalary) ? finalSalary.toFixed(2) : '0.00';
        attendancePercDisplay.value = isFinite(attendancePercentage) ? attendancePercentage.toFixed(2) + '%' : '0.00%';
    }

    // initial fill with current values
    calculateAndShow();

    // recalc on input change
    [totalWorking, onTime, lateLess, lateMore, absent, totalSalary].forEach(el => {
        el.addEventListener('input', calculateAndShow);
    });
});
</script>

@endsection
