<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $receipt->receipt_number }}</title>
    <style>
        @page {
            margin: 20px;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0066FF;
            padding-bottom: 15px;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #0066FF;
            margin-top: 10px;
        }
        .company-details {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
        .receipt-title {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
        }
        .receipt-number {
            text-align: right;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .receipt-date {
            text-align: right;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .content-table {
            width: 100%;
            margin: 20px 0;
        }
        .content-table td {
            padding: 8px 0;
        }
        .label {
            font-weight: bold;
            width: 35%;
        }
        .amount-box {
            background: #f5f5f5;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature-line {
            width: 200px;
            border-top: 1px solid #333;
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #666;
        }
        .with-thanks {
            text-align: right;
            margin-top: 20px;
            font-style: italic;
        }
        .logo {
            height: 50px;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <div style="text-align: center;">
                <img src="{{ public_path('img/techsate_logo.png') }}" alt="TechSate Logo" class="logo">
                <div class="company-name">TECHSATE TECHNOLOGIES</div>
            </div>
            <div class="company-details">
                {{ $company['po_box'] }}<br>
                {{ $company['address'] }}<br>
                Tel: {{ $company['phone'] }}<br>
                Email: {{ $company['email'] }} | Website: {{ $company['website'] }}
            </div>
        </div>
        
        <div class="receipt-number">No. {{ $receipt->receipt_number }}</div>
        <div class="receipt-date">Date: {{ $receipt->payment_date->format('d/m/Y') }}</div>
        
        <div class="receipt-title">RECEIPT</div>
        
        <table class="content-table">
            <tr><td class="label">RECEIVED with thanks from</td><td><strong>{{ strtoupper($receipt->client_name) }}</strong></td></tr>
            @if($receipt->client_company)
            <tr><td class="label"></td><td><strong>{{ strtoupper($receipt->client_company) }}</strong></td></tr>
            @endif
            <tr><td class="label">The Sum of Shillings/ USD</td><td><strong>{{ $receipt->amount_in_words }}</strong></td></tr>
            <tr><td class="label">Being Payment Of</td><td><strong>{{ strtoupper($receipt->payment_for) }}</strong></td></tr>
            <tr><td class="label">Cash/Cheque No.</td><td><strong>{{ $receipt->payment_method }} @if($receipt->cheque_number) - {{ $receipt->cheque_number }} @endif</strong></td></tr>
            <tr><td class="label">Balance</td><td><strong>{{ $receipt->balance ?? 'NULL' }}</strong></td></tr>
        </table>
        
        <div class="amount-box">
            {{ $receipt->currency }}: {{ number_format($receipt->amount, 2) }}
        </div>
        
        <div class="signature-section">
            <div class="signature-line">
                Signature
            </div>
            <div class="signature-line">
                For: TechSate Technologies
            </div>
        </div>
        
        <div class="with-thanks">
            <strong>With Thanks</strong>
        </div>
        
        <div class="footer">
            This is a computer-generated receipt and requires no signature.<br>
            Thank you for choosing TechSate Technologies - Smart Solutions, Smarter Future
        </div>
    </div>
</body>
</html>