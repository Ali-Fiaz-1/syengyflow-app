<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order - {{ $po->po_number }}</title>
    <style>
        body {
            font-family: "DejaVu Sans", sans-serif;
            color: #333;
            line-height: 1.4;
            font-size: 14px;
        }
        .container {
            width: 100%;
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 22px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        th, td {
            padding: 8px 12px;
            border: 1px solid #ccc;
        }
        th {
            background: #f3f3f3;
            text-align: left;
        }
        .summary {
            margin-top: 30px;
            text-align: right;
        }
        .footer {
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 40px;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">

        <div class="header">
            <h1>Purchase Order</h1>
            <p><strong>PO Number:</strong> {{ $po->po_number }}</p>
            <p><strong>Date:</strong> {{ $po->po_date->format('d M Y') }}</p>
        </div>

        <table>
            <tr>
                <th>Department</th>
                <td>{{ $po->department }}</td>
            </tr>
            <tr>
                <th>Project Name</th>
                <td>{{ $po->project_name }}</td>
            </tr>
            <tr>
                <th>Client Name</th>
                <td>{{ $po->client_name }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $po->description }}</td>
            </tr>
            <tr>
                <th>Amount</th>
                <td><strong>PKR {{ number_format($po->amount, 2) }}</strong></td>
            </tr>
            <tr>
                <th>Expected Delivery</th>
                <td>{{ optional($po->expected_delivery_date)->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($po->status) }}</td>
            </tr>
            <tr>
                <th>Created By</th>
                <td>{{ $po->user_email }}</td>
            </tr>
            <tr>
                <th>Notes</th>
                <td>{{ $po->notes ?? 'N/A' }}</td>
            </tr>
        </table>

        <div class="summary">
            <p><strong>Total Amount:</strong> PKR {{ number_format($po->amount, 2) }}</p>
        </div>

        <div class="footer">
            <p>Generated on {{ now()->format('d M Y h:i A') }} | syergyflow </p>
        </div>
    </div>
</body>
</html>
