<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $receipt->receipt_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .receipt-container {
            max-width: 800px;
            width: 100%;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
        }
        .receipt-header {
            background: #0066FF;
            color: white;
            padding: 25px;
            text-align: center;
        }
        .receipt-header .logo img {
            height: 60px;
            filter: brightness(0) invert(1);
            margin-bottom: 10px;
        }
        .receipt-header .company-name {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .receipt-header .company-details {
            font-size: 11px;
            opacity: 0.85;
            line-height: 1.4;
        }
        .receipt-body {
            padding: 30px;
        }
        .receipt-title {
            text-align: center;
            margin-bottom: 25px;
        }
        .receipt-title h1 {
            font-size: 28px;
            color: #0066FF;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }
        .receipt-title .divider {
            width: 60px;
            height: 3px;
            background: #0066FF;
            margin: 0 auto;
            border-radius: 2px;
        }
        .receipt-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            gap: 15px;
        }
        .receipt-meta-box {
            background: #f0f2f5;
            padding: 12px 20px;
            border-radius: 10px;
            text-align: center;
            flex: 1;
        }
        .receipt-meta-box .label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .receipt-meta-box .value {
            font-size: 16px;
            font-weight: bold;
            color: #0066FF;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
            padding: 10px 12px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .info-label {
            width: 160px;
            font-weight: bold;
            color: #0066FF;
            font-size: 12px;
        }
        .info-value {
            flex: 1;
            color: #333;
            font-size: 12px;
        }
        .amount-box {
            background: #0066FF;
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 25px 0;
        }
        .amount-box .amount-label {
            font-size: 12px;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
        }
        .amount-box .amount-value {
            font-size: 32px;
            font-weight: bold;
        }
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px dashed #ddd;
        }
        .signature-box {
            text-align: center;
            width: 45%;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 40px;
            padding-top: 8px;
            font-size: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 10px;
            color: #999;
        }
        .print-btn {
            display: block;
            width: 220px;
            margin: 20px auto;
            padding: 12px 24px;
            background: #0066FF;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            font-weight: bold;
            transition: background 0.3s;
        }
        .print-btn:hover {
            background: #0052CC;
        }
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .print-btn {
                display: none;
            }
            .receipt-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header">
            <div class="logo">
                <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo">
            </div>
            <div class="company-name">TECHSATE TECHNOLOGIES</div>
            <div class="company-details">
                Plot 923, Bwaise - Nabweru Rd, Kampala, Uganda<br>
                Tel: +256 (0) 393 23 61 68 | Email: info@techsate.com | www.techsate.com
            </div>
        </div>
        
        <div class="receipt-body">
            <div class="receipt-title">
                <h1>PAYMENT RECEIPT</h1>
                <div class="divider"></div>
            </div>
            
            <div class="receipt-meta">
                <div class="receipt-meta-box">
                    <div class="label">RECEIPT NUMBER</div>
                    <div class="value">{{ $receipt->receipt_number }}</div>
                </div>
                <div class="receipt-meta-box">
                    <div class="label">DATE</div>
                    <div class="value">{{ $receipt->payment_date->format('d/m/Y') }}</div>
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">BILLED TO:</div>
                <div class="info-value">
                    <strong>{{ strtoupper($receipt->client_name) }}</strong>
                    @if($receipt->client_company)<br>{{ $receipt->client_company }}@endif
                </div>
            </div>
            
            @if($receipt->client_address)
            <div class="info-row">
                <div class="info-label">ADDRESS:</div>
                <div class="info-value">{{ $receipt->client_address }}</div>
            </div>
            @endif
            
            <div class="info-row">
                <div class="info-label">PAYMENT DESCRIPTION:</div>
                <div class="info-value">{{ strtoupper($receipt->payment_for) }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">PAYMENT METHOD:</div>
                <div class="info-value">
                    {{ $receipt->payment_method }}
                    @if($receipt->cheque_number) - {{ $receipt->cheque_number }} @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">AMOUNT IN WORDS:</div>
                <div class="info-value">{{ $receipt->amount_in_words }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">BALANCE:</div>
                <div class="info-value">{{ $receipt->balance ?? 'NULL' }}</div>
            </div>
            
            <div class="amount-box">
                <div class="amount-label">TOTAL PAID</div>
                <div class="amount-value">{{ $receipt->currency }} {{ number_format($receipt->amount, 2) }}</div>
            </div>
            
            @if($receipt->notes)
            <div class="info-row">
                <div class="info-label">NOTES / TERMS:</div>
                <div class="info-value">{{ $receipt->notes }}</div>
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
    
    <button class="print-btn" onclick="window.print();">
        🖨️ Print / Save as PDF
    </button>
    
    <script>
        // Auto-open print dialog when page loads (optional - uncomment if desired)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // };
    </script>
</body>
</html>