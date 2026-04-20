<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Receipt Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #f5f7fb;
            font-family: 'Inter', sans-serif;
        }
        
        .receipt-container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .receipt-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .receipt-header {
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            padding: 25px 30px;
            text-align: center;
        }
        
        .receipt-header img {
            height: 60px;
            margin-bottom: 10px;
        }
        
        .receipt-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        
        .receipt-header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 12px;
        }
        
        .receipt-body {
            padding: 40px;
        }
        
        .receipt-title {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .receipt-title h1 {
            font-size: 32px;
            font-weight: 700;
            color: #0066FF;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }
        
        .receipt-title .divider {
            width: 80px;
            height: 3px;
            background: #0066FF;
            margin: 0 auto;
        }
        
        .receipt-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #e0e0e0;
        }
        
        .receipt-meta-box {
            background: #f8f9fa;
            padding: 12px 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .receipt-meta-box .label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .receipt-meta-box .value {
            font-size: 18px;
            font-weight: 700;
            color: #333;
        }
        
        .info-section {
            margin-bottom: 30px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .info-label {
            width: 200px;
            font-weight: 700;
            color: #555;
        }
        
        .info-value {
            flex: 1;
            font-weight: 600;
            color: #333;
        }
        
        .amount-box {
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin: 30px 0;
        }
        
        .amount-box .amount-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .amount-box .amount-value {
            font-size: 36px;
            font-weight: 800;
        }
        
        .address-section, .notes-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .address-section strong, .notes-section strong {
            color: #0066FF;
            display: block;
            margin-bottom: 8px;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px dashed #e0e0e0;
        }
        
        .signature-box {
            text-align: center;
            width: 45%;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            width: 100%;
            margin-top: 40px;
            padding-top: 8px;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
            font-size: 11px;
            color: #999;
        }
        
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding-bottom: 30px;
        }
        
        .btn-download {
            background: #28a745;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .btn-download:hover {
            background: #1e7e34;
            color: white;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }
        
        .btn-back:hover {
            background: #5a6268;
            color: white;
        }
        
        @media print {
            .action-buttons, .btn-back, .btn-download {
                display: none;
            }
            body {
                background: white;
            }
            .receipt-card {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-card">
            <div class="receipt-header">
                <div class="d-flex align-items-center justify-content-center">
                    <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo">
                </div>
                <h2>TECHSATE TECHNOLOGIES</h2>
                <p>SKYCITY , Bwaise - Nabweru Rd, Kampala, Uganda</p>
                <p>Tel: +256 (0) 702 08 22 09 | +256 759999203</p>
                <p>Email: techsatetechnologies@gmail.com | Website: www.techsate.com</p>
            </div>
            
            <div class="receipt-body">
                <div class="receipt-title">
                    <h1>RECEIPT</h1>
                    <div class="divider"></div>
                </div>
                
                <div class="receipt-meta">
                    <div class="receipt-meta-box">
                        <div class="label">Receipt Number</div>
                        <div class="value">{{ $receipt->receipt_number }}</div>
                    </div>
                    <div class="receipt-meta-box">
                        <div class="label">Payment Date</div>
                        <div class="value">{{ $receipt->payment_date->format('d/m/Y') }}</div>
                    </div>
                </div>
                
                <div class="info-section">
                    <div class="info-row">
                        <div class="info-label">RECEIVED with thanks from</div>
                        <div class="info-value">{{ strtoupper($receipt->client_name) }}</div>
                    </div>
                    @if($receipt->client_company)
                    <div class="info-row">
                        <div class="info-label">Company</div>
                        <div class="info-value">{{ strtoupper($receipt->client_company) }}</div>
                    </div>
                    @endif
                    <div class="info-row">
                        <div class="info-label">The Sum of Shillings/USD</div>
                        <div class="info-value">{{ $receipt->amount_in_words }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Being Payment Of</div>
                        <div class="info-value">{{ strtoupper($receipt->payment_for) }}</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Payment Method</div>
                        <div class="info-value">{{ $receipt->payment_method }} @if($receipt->cheque_number) - {{ $receipt->cheque_number }} @endif</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Balance</div>
                        <div class="info-value">{{ $receipt->balance ?? 'NULL' }}</div>
                    </div>
                </div>
                
                <div class="amount-box">
                    <div class="amount-label">TOTAL PAID</div>
                    <div class="amount-value">{{ $receipt->currency }}: {{ number_format($receipt->amount, 2) }}</div>
                </div>
                
                @if($receipt->client_address)
                <div class="address-section">
                    <strong><i class="fas fa-map-marker-alt me-2"></i> Client Address</strong>
                    <p class="mb-0">{{ $receipt->client_address }}</p>
                </div>
                @endif
                
                @if($receipt->notes)
                <div class="notes-section">
                    <strong><i class="fas fa-sticky-note me-2"></i> Notes</strong>
                    <p class="mb-0">{{ $receipt->notes }}</p>
                </div>
                @endif
                
                <div class="signature-section">
                    <div class="signature-box">
                        <div class="signature-line">Client Signature</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line">For: TechSate Technologies</div>
                    </div>
                </div>
                
                <div class="footer">
                    This is a computer-generated receipt and requires no signature.<br>
                    Thank you for choosing TechSate Technologies - Smart Solutions, Smarter Future
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <a href="{{ route('admin.receipts.download-pdf', $receipt->id) }}" class="btn-download">
                <i class="fas fa-download me-2"></i> Download PDF
            </a>
            <a href="{{ route('admin.receipts.index') }}" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i> Back to Receipts
            </a>
            <button onclick="window.print()" class="btn-download" style="background: #17a2b8;">
                <i class="fas fa-print me-2"></i> Print Receipt
            </button>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>