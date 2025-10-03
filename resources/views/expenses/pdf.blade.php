<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Details - {{ $expense->tracking_number }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .section { margin-bottom: 15px; }
        .section h4 { border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .info-row { margin-bottom: 5px; }
        .info-label { font-weight: bold; display: inline-block; width: 160px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Expense Details</h1>
        <p>Tracking Number: {{ $expense->tracking_number }}</p>
    </div>
    
    <div class="section">
        <h4>Basic Information</h4>
        <div class="info-row"><span class="info-label">Date:</span> {{ $expense->created_at->format('d M Y h:i A') }}</div>
        <div class="info-row"><span class="info-label">Employee:</span> {{ $expense->employee->name }}</div>
        <div class="info-row"><span class="info-label">Department:</span> {{ $expense->division_code }}</div>
        <div class="info-row"><span class="info-label">Amount:</span> {{ number_format($expense->amount, 2) }}</div>
        <div class="info-row"><span class="info-label">Remaining Balance:</span> {{ number_format($expense->remaining_balance, 2) }}</div>
        <div class="info-row"><span class="info-label">Status:</span> {{ $expense->status }}</div>
    </div>
    
    <div class="section">
        <h4>Expense Details</h4>
        <div class="info-row"><span class="info-label">Category:</span> {{ $expense->category }}</div>
        <div class="info-row"><span class="info-label">Type:</span> {{ $expense->expense_type }}</div>
        <div class="info-row"><span class="info-label">Sub Type:</span> {{ $expense->expense_sub_type }}</div>
        @if($expense->client)
        <div class="info-row"><span class="info-label">Client:</span> {{ $expense->client }}</div>
        @endif
        @if($expense->project)
        <div class="info-row"><span class="info-label">Project:</span> {{ $expense->project }}</div>
        @endif
    </div>
    
    <div class="section">
        <h4>Payment Details</h4>
        <div class="info-row"><span class="info-label">Bill Status:</span> {{ $expense->bill_status }}</div>
        <div class="info-row"><span class="info-label">Payment Mode:</span> {{ $expense->mode_of_payment }}</div>
        <div class="info-row"><span class="info-label">Paid By:</span> {{ $expense->paid_by }}</div>
        @if($expense->approved_by)
        <div class="info-row"><span class="info-label">Approved By:</span> {{ $expense->approved_by }}</div>
        @endif
    </div>
    
    @if($expense->comment)
    <div class="section">
        <h4>Comments</h4>
        <p>{{ $expense->comment }}</p>
    </div>
    @endif
</body>
</html>