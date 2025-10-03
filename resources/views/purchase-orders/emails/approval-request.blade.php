<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order Approval</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f7f9fc;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        .email-header {
            background: linear-gradient(135deg, #4f6df5 0%, #3a56d6 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .email-body {
            padding: 30px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #3a56d6;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f0f3ff;
        }
        .details-panel {
            background: #f8faff;
            border-left: 4px solid #4f6df5;
            padding: 18px;
            border-radius: 0 8px 8px 0;
            margin: 15px 0;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        .detail-label {
            font-weight: 600;
            min-width: 180px;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .highlight {
            color: #3a56d6;
            font-weight: 600;
        }
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #e0e7ff, transparent);
            margin: 25px 0;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            flex: 1;
            transition: all 0.3s ease;
        }
        .btn-approve {
            background: #28a745;
            color: white;
        }
        .btn-approve:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }
        .btn-reject {
            background: #dc3545;
            color: white;
        }
        .btn-reject:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
        }
        .footer {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            color: #6c757d;
            font-size: 14px;
        }
        .info-item {
            margin-bottom: 12px;
            padding-left: 15px;
            border-left: 3px solid #e0e7ff;
        }
        .amount {
            font-size: 20px;
            font-weight: 700;
            color: #28a745;
        }
        @media (max-width: 600px) {
            .action-buttons {
                flex-direction: column;
            }
            .detail-row {
                flex-direction: column;
            }
            .detail-label {
                min-width: auto;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>Purchase Order Approval Needed</h1>
        </div>
        
        <div class="email-body">
            <div class="section">
                <p>A new purchase order has been submitted and requires your review.</p>
            </div>
            
            <div class="divider"></div>
            
            <div class="section">
                <div class="section-title">Purchase Order Details</div>
                <div class="details-panel">
                    <div class="detail-row">
                        <div class="detail-label">PO Number</div>
                        <div class="detail-value">{{ $po->po_number ?? 'Auto-generated' }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Department / Division</div>
                        <div class="detail-value">{{ $po->department }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Project Name</div>
                        <div class="detail-value">{{ $po->project_name }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Client Name</div>
                        <div class="detail-value">{{ $po->client_name }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">PO Date</div>
                        <div class="detail-value">{{ \Carbon\Carbon::parse($po->po_date)->format('d M, Y') }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Expected Delivery</div>
                        <div class="detail-value">
                            {{ $po->expected_delivery_date ? \Carbon\Carbon::parse($po->expected_delivery_date)->format('d M, Y') : 'Not Specified' }}
                        </div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Amount</div>
                        <div class="detail-value amount">PKR {{ number_format($po->amount, 2) }}</div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Requested By</div>
                        <div class="detail-value">{{ $po->user_email }}</div>
                    </div>
                </div>
            </div>
            
            <div class="divider"></div>
            
            @if(!empty($po->description) || !empty($po->notes))
            <div class="section">
                <div class="section-title">Additional Information</div>
                @if(!empty($po->description))
                <div class="info-item">
                    <strong>Description:</strong><br>
                    {{ $po->description }}
                </div>
                @endif
                @if(!empty($po->notes))
                <div class="info-item">
                    <strong>Notes:</strong><br>
                    {{ $po->notes }}
                </div>
                @endif
            </div>
            <div class="divider"></div>
            @endif
            
            <div class="section">
                <div class="section-title">Action Required</div>
                <p>Please take action on this request:</p>
                
                <div class="action-buttons">
                    <a href="{{ route('purchase-orders.approve', $po->id) }}" class="btn btn-approve">Approve</a>
                    <a href="{{ route('purchase-orders.reject.form', $po->id) }}" class="btn btn-reject">Reject</a>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Thanks,<br><strong>{{ config('app.name') }} Team</strong></p>
        </div>
    </div>
</body>
</html>
