<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt - {{ $receipt->receipt_number }}</title>
    <style>
        /* CRITICAL: Force everything on one page */
        @page {
            size: A4;
            margin: 0.2in;
        }
        
        html, body {
            margin: 0;
            padding: 0;
            height: auto;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            background: white;
            font-size: 10px;
            line-height: 1.3;
        }
        
        /* Single page container */
        .page {
            width: 100%;
            max-width: 100%;
            page-break-after: avoid;
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        /* Header */
        .header {
            background: #0066FF;
            padding: 10px 15px;
            color: white;
            margin-bottom: 10px;
        }
        
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .title h1 {
            font-size: 18px;
            margin: 0;
        }
        
        .title p {
            font-size: 7px;
            margin: 2px 0 0;
        }
        
        .paid {
            background: rgba(255,255,255,0.2);
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .address {
            font-size: 6px;
            text-align: center;
            margin-top: 8px;
            padding-top: 6px;
            border-top: 1px solid rgba(255,255,255,0.2);
        }
        
        /* Meta info */
        .meta {
            display: flex;
            justify-content: space-between;
            background: #f5f5f5;
            padding: 6px 15px;
            margin-bottom: 10px;
        }
        
        .meta-box {
            text-align: left;
        }
        
        .meta-label {
            font-size: 6px;
            color: #666;
            text-transform: uppercase;
        }
        
        .meta-value {
            font-size: 11px;
            font-weight: bold;
            color: #0066FF;
        }
        
        /* Content */
        .content {
            padding: 0 15px;
        }
        
        /* Two columns */
        .two-cols {
            display: flex;
            gap: 15px;
            margin-bottom: 12px;
        }
        
        .col {
            flex: 1;
        }
        
        /* Boxes */
        .box {
            background: #f8f9fa;
            padding: 8px 10px;
            border-radius: 6px;
        }
        
        .box-title {
            font-size: 8px;
            font-weight: bold;
            color: #0066FF;
            text-transform: uppercase;
            margin-bottom: 6px;
            border-left: 2px solid #0066FF;
            padding-left: 6px;
        }
        
        .info {
            display: flex;
            margin-bottom: 4px;
        }
        
        .info-label {
            width: 45px;
            font-size: 7px;
            font-weight: bold;
            color: #666;
        }
        
        .info-value {
            font-size: 8px;
            color: #333;
            flex: 1;
        }
        
        /* Summary box */
        .summary {
            background: linear-gradient(135deg, #0066FF, #0044aa);
            color: white;
            padding: 8px 10px;
            border-radius: 6px;
            text-align: center;
            height: 100%;
        }
        
        .summary-item {
            margin-bottom: 8px;
        }
        
        .summary-item:last-child {
            margin-bottom: 0;
        }
        
        .summary-label {
            font-size: 6px;
            text-transform: uppercase;
            opacity: 0.8;
        }
        
        .summary-value {
            font-size: 14px;
            font-weight: bold;
        }
        
        .summary-small {
            font-size: 9px;
        }
        
        /* Table */
        .table {
            width: 100%;
            margin: 10px 0;
            border-collapse: collapse;
        }
        
        .table th {
            text-align: left;
            padding: 5px 0;
            border-bottom: 1px solid #ddd;
            font-size: 7px;
            text-transform: uppercase;
            color: #666;
        }
        
        .table td {
            padding: 5px 0;
            border-bottom: 1px solid #eee;
            font-size: 9px;
        }
        
        .table td:last-child,
        .table th:last-child {
            text-align: right;
        }
        
        .total td {
            font-weight: bold;
            border-top: 1px solid #ddd;
            border-bottom: none;
            padding-top: 6px;
        }
        
        /* Info rows */
        .info-row {
            background: #f8f9fa;
            padding: 5px 8px;
            margin: 6px 0;
            border-radius: 4px;
            font-size: 8px;
        }
        
        .info-row strong {
            color: #0066FF;
        }
        
        /* Signatures */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin: 15px 0 10px;
        }
        
        .sign-left, .sign-right {
            width: 45%;
        }
        
        .sign-right {
            text-align: right;
        }
        
        .sign-name {
            font-weight: bold;
            font-size: 9px;
        }
        
        .sign-title {
            font-size: 6px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .sign-line {
            border-bottom: 1px solid #333;
            width: 100%;
            margin-bottom: 4px;
        }
        
        .sign-caption {
            font-size: 6px;
            color: #999;
        }
        
        /* Footer */
        .thankyou {
            text-align: center;
            padding: 8px 0;
            border-top: 1px solid #eee;
            margin-top: 5px;
        }
        
        .thankyou h4 {
            color: #0066FF;
            font-size: 9px;
            margin-bottom: 2px;
        }
        
        .thankyou p {
            font-size: 6px;
            color: #666;
        }
        
        .footer {
            text-align: center;
            font-size: 6px;
            color: #999;
            padding: 6px;
            border-top: 1px solid #eee;
            margin-top: 5px;
        }
        
        /* Prevent any page breaks */
        .header, .meta, .content, .two-cols, .box, .summary, .table, .signatures, .thankyou, .footer {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        /* Force everything to stay together */
        .page {
            page-break-after: avoid;
            page-break-before: avoid;
        }
    </style>
</head>
<body>
<div class="page">
    <!-- HEADER -->
    <div class="header">
        <div class="header-row">
            <div class="title">
                <h1>PAYMENT RECEIPT</h1>
                <p>Official Payment Confirmation</p>
            </div>
            <div class="paid">✓ PAID</div>
        </div>
        <div class="address">
            SKYCITY, Bwaise - Nabweru Rd, Kampala | Tel: +256 (0) 393 23 61 68
        </div>
    </div>
    
    <!-- META -->
    <div class="meta">
        <div class="meta-box">
            <div class="meta-label">RECEIPT NUMBER</div>
            <div class="meta-value">{{ $receipt->receipt_number }}</div>
        </div>
        <div class="meta-box">
            <div class="meta-label">DATE</div>
            <div class="meta-value">{{ $receipt->payment_date->format('d M Y') }}</div>
        </div>
    </div>
    
    <!-- CONTENT -->
    <div class="content">
        <!-- TWO COLUMNS -->
        <div class="two-cols">
            <div class="col">
                <div class="box">
                    <div class="box-title">BILLED TO</div>
                    <div class="info">
                        <span class="info-label">Name:</span>
                        <span class="info-value">{{ $receipt->client_name }}</span>
                    </div>
                    @if($receipt->client_company)
                    <div class="info">
                        <span class="info-label">Company:</span>
                        <span class="info-value">{{ $receipt->client_company }}</span>
                    </div>
                    @endif
                    @if($receipt->client_address)
                    <div class="info">
                        <span class="info-label">Address:</span>
                        <span class="info-value">{{ $receipt->client_address }}</span>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col">
                <div class="summary">
                    <div class="summary-item">
                        <div class="summary-label">TOTAL PAID</div>
                        <div class="summary-value">{{ $receipt->currency }} {{ number_format($receipt->amount, 2) }}</div>
                    </div>
                    <div class="summary-item">
                        <div class="summary-label">PAYMENT METHOD</div>
                        <div class="summary-small">
                            @if($receipt->payment_method == 'CASH') 💵 CASH
                            @elseif($receipt->payment_method == 'MOMO') 📱 MOMO
                            @elseif($receipt->payment_method == 'CHEQUE') 📝 CHEQUE
                            @else 🏦 BANK TRANSFER
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- TABLE -->
        <table class="table">
            <thead>
                <tr>
                    <th>DESCRIPTION</th>
                    <th>AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $receipt->payment_for }}</td>
                    <td>{{ $receipt->currency }} {{ number_format($receipt->amount, 2) }}</td>
                </tr>
                <tr class="total">
                    <td><strong>TOTAL</strong></td>
                    <td><strong>{{ $receipt->currency }} {{ number_format($receipt->amount, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>
        
        <!-- AMOUNT IN WORDS -->
        <div class="info-row">
            <strong>Amount in Words:</strong> {{ $receipt->amount_in_words }}
        </div>
        
        <!-- PAYMENT TERMS -->
        <div class="info-row">
            <strong>Payment Terms:</strong> info@techsate.com | Tel: +256 (0) 393 23 61 68
        </div>
        
        @if($receipt->notes)
        <div class="info-row">
            <strong>Notes:</strong> {{ $receipt->notes }}
        </div>
        @endif
        
        <!-- SIGNATURES -->
        <div class="signatures">
            <div class="sign-left">
                <div class="sign-name">Richard Sanchez</div>
                <div class="sign-title">Accounts Manager</div>
                <div class="sign-line"></div>
                <div class="sign-caption">Authorized Signatory</div>
            </div>
            <div class="sign-right">
                <div class="sign-name">TechSate Technologies</div>
                <div class="sign-title">Official Stamp</div>
                <div class="sign-line"></div>
                <div class="sign-caption">Company Seal</div>
            </div>
        </div>
        
        <!-- THANK YOU -->
        <div class="thankyou">
            <h4>Thank You for Your Payment!</h4>
            <p>This is a computer-generated official receipt.</p>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            TechSate Technologies - www.techsate.com
        </div>
    </div>
</div>
</body>
</html>