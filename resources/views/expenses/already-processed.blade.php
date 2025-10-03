<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Already Processed</title>
</head>
<body>
    <h2>Expense Request Already Processed</h2>
    <p>This expense request has already been 
       <strong>{{ ucfirst($pendingExpense->status) }}</strong> 
       @if($pendingExpense->approved_at)
           on {{ $pendingExpense->approved_at }}
       @elseif($pendingExpense->rejected_at)
           on {{ $pendingExpense->rejected_at }}
       @endif
    </p>
</body>
</html>
