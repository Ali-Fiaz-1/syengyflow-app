    @extends('employeeheader')

@section('title', 'Employee Dashboard - syergyflow ')

@section('content')
<div class="card">
    <h2 style="margin:0;">Verify Employee (Step before Invoices)</h2>
    <form class="mt" method="POST" action="{{ route('expenses.verify') }}">
        @csrf
        <div class="row">
            <div class="c-4">
                <label class="label">Name</label>
                <input class="input" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="c-4">
                <label class="label">Employee ID</label>
                <input class="input" name="employee_id" value="{{ old('employee_id') }}" required>
            </div>
            <div class="c-4">
                <label class="label">Department</label>
                <select class="input" name="department" id="department" required>
                    <option value="">Select</option>
                    @foreach (['OES','OG','AT','OT','OTR'] as $d)
                        <option value="{{ $d }}" @selected(old('department')===$d)>
                            {{ $d }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt"><button class="btn" type="submit">Verify</button></div>
    </form>
</div>


    </div>
</div>
@endsection