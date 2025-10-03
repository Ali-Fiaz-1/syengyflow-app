<h2>Expenses for {{ $department }} / {{ $project }}</h2>

<form method="GET" class="mb-3">
    <input type="date" name="start_date" value="{{ request('start_date') }}">
    <input type="date" name="end_date" value="{{ request('end_date') }}">
    <button type="submit">Filter</button>
</form>
<a href="{{ route('expenses.exportExcel', [
        'department' => $department,
        'project' => $project,
        'start_date' => request('start_date'),
        'end_date' => request('end_date')
    ]) }}" class="btn btn-success">
    Download Excel
</a>

@foreach($expenses as $category => $items)
    <h3>{{ $category }}</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>Tracking #</th>
                <th>Date</th>
                <th>Employee</th>
                <th>Project</th>
                <th>Client</th>
                <th>PO #</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Nested Subcategory</th>
                <th>Amount</th>
                <th>Bill Status</th>
                <th>Payment Mode</th>
                <th>Paid By</th>
                <th>Approved By</th>
                <th>Comment</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $exp)
            <tr>
                <td>{{ $exp->tracking_number }}</td>
                <td>{{ $exp->date }}</td>
                <td>{{ $exp->employee->name ?? 'N/A' }}</td>
                <td>{{ $exp->project_name }}</td>
                <td>{{ $exp->client_name ?? '-' }}</td>
                <td>{{ $exp->po_number ?? '-' }}</td>
                <td>{{ $exp->expense_category }}</td>
                <td>{{ $exp->expense_subcategory ?? '-' }}</td>
                <td>{{ $exp->expense_nested_subcategory ?? '-' }}</td>
                <td>{{ number_format($exp->amount, 2) }}</td>
                <td>{{ $exp->bill_status }}</td>
                <td>{{ $exp->mode_of_payment }}</td>
                <td>{{ $exp->paid_by }} {{ $exp->paid_by_other ? '(' . $exp->paid_by_other . ')' : '' }}</td>
                <td>{{ $exp->approved_by ?? '-' }}</td>
                <td>{{ $exp->comment ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endforeach


<h3>Summary</h3>
<ul>
<h3>Summary</h3>
<ul>
    <li>Office: {{ $totals['office'] ?? 0 }}</li>
    <li>Project: {{ $totals['project'] ?? 0 }}</li>
    <li>Personal: {{ $totals['personal'] ?? 0 }}</li>
    <li><strong>Total: {{ $totals['overall'] ?? 0 }}</strong></li>
</ul>

</ul>
