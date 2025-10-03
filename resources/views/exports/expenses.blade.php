<h2>Expenses for {{ $department }} / {{ $project }}</h2>

@if($start_date || $end_date)
    <p>
        Date Range:
        {{ $start_date ?? 'N/A' }} - {{ $end_date ?? 'N/A' }}
    </p>
@endif

@php
    // small helper to remove trailing .00 if you prefer integers when possible
    function fmt($n) {
        if ($n === null) return '0';
        // keep two decimals only when needed
        $s = number_format((float)$n, 2, '.', '');
        $s = rtrim(rtrim($s, '0'), '.');
        return $s;
    }
@endphp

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
                <td>{{ $exp->amount }}</td>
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
    <li>Office: {{ fmt($totals['office'] ?? 0) }}</li>
    <li>Project: {{ fmt($totals['project'] ?? 0) }}</li>
    <li>Personal: {{ fmt($totals['personal'] ?? 0) }}</li>
    <li><strong>Total: {{ fmt($totals['overall'] ?? 0) }}</strong></li>
</ul>
