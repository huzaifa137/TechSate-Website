<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Receipt Preview</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #f5f7fb;
            font-family: 'Inter', sans-serif;
        }
        .receipt-preview {
            background: white;
            border: 1px solid #ddd;
            padding: 30px;
            border-radius: 12px;
            max-width: 800px;
            margin: 20px auto;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 2px solid #0066FF;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .receipt-header h3 {
            color: #0066FF;
            font-weight: bold;
        }
        .amount-box {
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            margin: 15px 0;
        }
        .btn-primary {
            background: #0066FF;
            border: none;
        }
        .btn-primary:hover {
            background: #0052CC;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="receipt-preview">
            <div class="receipt-header">
                <div class="d-flex align-items-center justify-content-center mb-3">
        <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" style="height: 50px; margin-right: 15px;">
                <h3>TECHSATE TECHNOLOGIES</h3>
                <p class="mb-0">SKYCITY , Bwaise - Nabweru Rd, Kampala, Uganda</p>
                <p class="mb-0">Tel: +256 (0) 702 08 22 09 | +256 759999203</p>
                <p class="mb-0">Email: techsatetechnologies@gmail.com | Website: www.techsate.com</p>
            </div>
            
            <div class="text-end mb-3">
                <strong>No. {{ $data['receipt_number'] ?? '001' }}</strong><br>
                <strong>Date: {{ $data['payment_date'] ?? date('d/m/Y') }}</strong>
            </div>
            
            <h4 class="text-center mb-4">RECEIPT</h4>
            
            <table style="width: 100%;">
                <tr><td style="font-weight: bold; width: 180px;">RECEIVED with thanks from</td><td><strong>{{ strtoupper($data['client_name'] ?? '---') }}</strong></td></tr>
                @if(!empty($data['client_company']))
                <tr><td style="font-weight: bold;"></td><td><strong>{{ strtoupper($data['client_company']) }}</strong></td></tr>
                @endif
                <tr><td style="font-weight: bold;">The Sum of Shillings/ USD</td><td><strong>{{ $data['amount_in_words'] ?? '---' }}</strong></td></tr>
                <tr><td style="font-weight: bold;">Being Payment Of</td><td><strong>{{ strtoupper($data['payment_for'] ?? '---') }}</strong></td></tr>
                <tr><td style="font-weight: bold;">Cash/Cheque No.</td><td><strong>{{ $data['payment_method'] ?? '---' }} @if(!empty($data['cheque_number'])) - {{ $data['cheque_number'] }} @endif</strong></td></tr>
                <tr><td style="font-weight: bold;">Balance</td><td><strong>{{ $data['balance'] ?? 'NULL' }}</strong></td></tr>
            </table>
            
            <div class="amount-box">
                {{ $data['currency'] ?? 'UGX' }}: {{ number_format($data['amount'] ?? 0, 2) }}
            </div>
            
            <div class="row mt-5">
                <div class="col-6">
                    <div style="border-top: 1px solid #333; width: 200px; padding-top: 5px;">
                        Signature
                    </div>
                </div>
                <div class="col-6 text-end">
                    <div style="border-top: 1px solid #333; width: 200px; margin-left: auto; padding-top: 5px;">
                        For: TechSate Technologies
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 small text-muted">
                This is a computer-generated receipt and requires no signature.<br>
                Thank you for choosing TechSate Technologies - Smart Solutions, Smarter Future
            </div>
        </div>
        
        <div class="text-center mt-3">
            <a href="{{ route('admin.receipts.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to Receipts
            </a>
        </div>
    </div>
</body>
</html>