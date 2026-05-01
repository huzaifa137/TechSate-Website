<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Receipt Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f0f2f5;
            padding: 20px;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .receipt-wrapper {
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Main Receipt Card */
        .receipt-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        /* Header */
        .receipt-header {
            background: linear-gradient(135deg, #0066FF 0%, #0043b3 100%);
            padding: 16px 24px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .header-title h2 {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
        }
        
        .header-title p {
            font-size: 10px;
            opacity: 0.85;
            margin: 2px 0 0;
        }
        
        .paid-badge {
            background: rgba(255,255,255,0.2);
            padding: 4px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .logo-img {
            height: 35px;
            margin-bottom: 5px;
        }
        
        /* Meta Info */
        .meta-info {
            display: flex;
            justify-content: space-between;
            background: #f8f9fa;
            padding: 10px 24px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .meta-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 600;
        }
        
        .meta-value {
            font-size: 13px;
            font-weight: 700;
            color: #0066FF;
        }
        
        /* Body */
        .receipt-body {
            padding: 20px 24px;
        }
        
        /* Two Column Layout */
        .two-col {
            display: flex;
            gap: 20px;
            margin-bottom: 16px;
        }
        
        .col {
            flex: 1;
        }
        
        /* Billed To Box */
        .billed-box {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 12px 16px;
        }
        
        .box-title {
            font-size: 10px;
            font-weight: 700;
            color: #0066FF;
            text-transform: uppercase;
            margin-bottom: 10px;
            border-left: 3px solid #0066FF;
            padding-left: 8px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 6px;
            font-size: 11px;
        }
        
        .info-label {
            width: 55px;
            font-weight: 600;
            color: #6c757d;
        }
        
        .info-value {
            flex: 1;
            color: #2c3e50;
            font-weight: 500;
        }
        
        /* Summary Box */
        .summary-box {
            background: linear-gradient(135deg, #0066FF, #0044aa);
            color: white;
            border-radius: 12px;
            padding: 12px 16px;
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
            font-size: 8px;
            text-transform: uppercase;
            opacity: 0.8;
        }
        
        .summary-value {
            font-size: 18px;
            font-weight: 800;
        }
        
        .summary-small {
            font-size: 11px;
        }
        
        /* Table */
        .items-table {
            width: 100%;
            margin: 16px 0;
            border-collapse: collapse;
        }
        
        .items-table th {
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
            font-size: 10px;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 600;
        }
        
        .items-table td {
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
            font-size: 12px;
        }
        
        .items-table td:last-child,
        .items-table th:last-child {
            text-align: right;
        }
        
        .total-row td {
            font-weight: 800;
            border-top: 1px solid #e9ecef;
            border-bottom: none;
            padding-top: 10px;
            font-size: 13px;
        }
        
        /* Info Panels */
        .info-panel {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 8px 12px;
            margin: 10px 0;
            font-size: 10px;
        }
        
        .info-panel strong {
            color: #0066FF;
        }
        
        /* Signatures */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin: 20px 0 15px;
        }
        
        .sign-left, .sign-right {
            width: 45%;
        }
        
        .sign-right {
            text-align: right;
        }
        
        .sign-name {
            font-weight: 700;
            font-size: 11px;
            margin-bottom: 2px;
        }
        
        .sign-title {
            font-size: 8px;
            color: #6c757d;
            margin-bottom: 20px;
        }
        
        .sign-line {
            border-bottom: 1px solid #2c3e50;
            width: 100%;
            margin-bottom: 5px;
        }
        
        .sign-caption {
            font-size: 7px;
            color: #999;
        }
        
        /* Thank You */
        .thankyou {
            text-align: center;
            padding: 12px 0 8px;
            border-top: 1px solid #e9ecef;
            margin-top: 10px;
        }
        
        .thankyou h4 {
            color: #0066FF;
            font-size: 13px;
            margin-bottom: 4px;
        }
        
        .thankyou p {
            font-size: 8px;
            color: #6c757d;
        }
        
        .footer {
            text-align: center;
            font-size: 8px;
            color: #999;
            padding: 8px;
            border-top: 1px solid #e9ecef;
            background: #f8f9fa;
        }
        
        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn-action {
            padding: 10px 28px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }
        
        .btn-print {
            background: #0066FF;
            color: white;
        }
        
        .btn-print:hover {
            background: #0052CC;
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-back {
            background: #6c757d;
            color: white;
        }
        
        .btn-back:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
        }
        
        /* PRINT STYLES - CRITICAL FOR ONE PAGE */
        @media print {
            .action-buttons {
                display: none !important;
            }
            
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .receipt-wrapper {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }
            
            .receipt-card {
                box-shadow: none;
                border-radius: 0;
                margin: 0;
            }
            
            .receipt-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .summary-box {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            * {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-wrapper">
        <div class="receipt-card" id="receipt-container">
            <!-- Header -->
            <div class="receipt-header">
                <div>
                    <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate" class="logo-img">
                    <div class="header-title">
                        <h2>PAYMENT RECEIPT</h2>
                        <p>Official Payment Confirmation</p>
                    </div>
                </div>
                <div class="paid-badge">
                    <i class="fas fa-check-circle"></i> PAID
                </div>
            </div>
            
            <!-- Meta Info -->
            <div class="meta-info">
                <div>
                    <div class="meta-label">RECEIPT NUMBER</div>
                    <div class="meta-value">{{ $receipt->receipt_number }}</div>
                </div>
                <div>
                    <div class="meta-label">DATE</div>
                    <div class="meta-value">{{ $receipt->payment_date->format('d M Y') }}</div>
                </div>
            </div>
            
            <!-- Body -->
            <div class="receipt-body">
                <!-- Two Columns -->
                <div class="two-col">
                    <div class="col">
                        <div class="billed-box">
                            <div class="box-title">BILLED TO</div>
                            <div class="info-row">
                                <span class="info-label">Name:</span>
                                <span class="info-value">{{ $receipt->client_name }}</span>
                            </div>
                            @if($receipt->client_address)
                            <div class="info-row">
                                <span class="info-label">Address:</span>
                                <span class="info-value">{{ $receipt->client_address }}</span>
                            </div>
                            @endif
                            @if($receipt->client_company)
                            <div class="info-row">
                                <span class="info-label">Company:</span>
                                <span class="info-value">{{ $receipt->client_company }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="col">
                        <div class="summary-box">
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
                
                <!-- Items Table -->
                <table class="items-table">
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
                        <tr class="total-row">
                            <td><strong>TOTAL</strong></td>
                            <td><strong>{{ $receipt->currency }} {{ number_format($receipt->amount, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
                
                <!-- Amount in Words -->
                <div class="info-panel">
                    <strong>Amount in Words:</strong> {{ $receipt->amount_in_words }}
                </div>
                
                <!-- Payment Terms -->
                <div class="info-panel">
                    <strong>Payment Terms:</strong> info@techsate.com | Tel: +256 (0) 393 23 61 68
                </div>
                
                @if($receipt->notes)
                <div class="info-panel">
                    <strong>Notes:</strong> {{ $receipt->notes }}
                </div>
                @endif
                
                <!-- Signatures -->
                <div class="signatures">
                    <div class="sign-left">
                        <div class="sign-name">Bukenya Hudhaifah</div>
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
                
                <!-- Thank You -->
                <div class="thankyou">
                    <h4>Thank You for Your Payment!</h4>
                    <p>This is a computer-generated official receipt.</p>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            TechSate Technologies - www.techsate.com
        </div>
        
        <!-- Action Buttons - Only Save as PDF and Back -->
        <div class="action-buttons">
            <button onclick="saveAsPDF()" class="btn-action btn-print">
                <i class="fas fa-print"></i> Save as PDF
            </button>
            <a href="{{ route('admin.receipts.index') }}" class="btn-action btn-back">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <script>
        function saveAsPDF() {
            // Get the receipt HTML
            var receiptHTML = document.getElementById('receipt-container').cloneNode(true);
            
            // Create print window
            var printWindow = window.open('', '_blank');
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Receipt {{ $receipt->receipt_number }}</title>
                    <style>
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        body {
                            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                            background: white;
                            padding: 20px;
                            margin: 0;
                        }
                        .receipt-card {
                            max-width: 800px;
                            margin: 0 auto;
                            background: white;
                        }
                        .receipt-header {
                            background: linear-gradient(135deg, #0066FF 0%, #0043b3 100%);
                            padding: 16px 24px;
                            color: white;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        .header-title h2 {
                            font-size: 20px;
                            font-weight: 700;
                            margin: 0;
                        }
                        .header-title p {
                            font-size: 10px;
                            opacity: 0.85;
                        }
                        .paid-badge {
                            background: rgba(255,255,255,0.2);
                            padding: 4px 16px;
                            border-radius: 30px;
                            font-size: 11px;
                        }
                        .logo-img {
                            height: 35px;
                            margin-bottom: 5px;
                        }
                        .meta-info {
                            display: flex;
                            justify-content: space-between;
                            background: #f8f9fa;
                            padding: 10px 24px;
                            border-bottom: 1px solid #e9ecef;
                        }
                        .meta-label {
                            font-size: 9px;
                            text-transform: uppercase;
                            color: #6c757d;
                        }
                        .meta-value {
                            font-size: 13px;
                            font-weight: 700;
                            color: #0066FF;
                        }
                        .receipt-body {
                            padding: 20px 24px;
                        }
                        .two-col {
                            display: flex;
                            gap: 20px;
                            margin-bottom: 16px;
                        }
                        .col {
                            flex: 1;
                        }
                        .billed-box {
                            background: #f8f9fa;
                            border-radius: 12px;
                            padding: 12px 16px;
                        }
                        .box-title {
                            font-size: 10px;
                            font-weight: 700;
                            color: #0066FF;
                            text-transform: uppercase;
                            margin-bottom: 10px;
                            border-left: 3px solid #0066FF;
                            padding-left: 8px;
                        }
                        .info-row {
                            display: flex;
                            margin-bottom: 6px;
                            font-size: 11px;
                        }
                        .info-label {
                            width: 55px;
                            font-weight: 600;
                            color: #6c757d;
                        }
                        .info-value {
                            flex: 1;
                            color: #2c3e50;
                        }
                        .summary-box {
                            background: linear-gradient(135deg, #0066FF, #0044aa);
                            color: white;
                            border-radius: 12px;
                            padding: 12px 16px;
                            text-align: center;
                            height: 100%;
                            -webkit-print-color-adjust: exact;
                            print-color-adjust: exact;
                        }
                        .summary-label {
                            font-size: 8px;
                            text-transform: uppercase;
                            opacity: 0.8;
                        }
                        .summary-value {
                            font-size: 18px;
                            font-weight: 800;
                        }
                        .summary-small {
                            font-size: 11px;
                        }
                        .items-table {
                            width: 100%;
                            margin: 16px 0;
                            border-collapse: collapse;
                        }
                        .items-table th {
                            text-align: left;
                            padding: 8px 0;
                            border-bottom: 1px solid #e9ecef;
                            font-size: 10px;
                        }
                        .items-table td {
                            padding: 8px 0;
                            border-bottom: 1px solid #e9ecef;
                            font-size: 12px;
                        }
                        .items-table td:last-child,
                        .items-table th:last-child {
                            text-align: right;
                        }
                        .total-row td {
                            font-weight: 800;
                            border-top: 1px solid #e9ecef;
                            padding-top: 10px;
                        }
                        .info-panel {
                            background: #f8f9fa;
                            border-radius: 8px;
                            padding: 8px 12px;
                            margin: 10px 0;
                            font-size: 10px;
                        }
                        .info-panel strong {
                            color: #0066FF;
                        }
                        .signatures {
                            display: flex;
                            justify-content: space-between;
                            margin: 20px 0 15px;
                        }
                        .sign-left, .sign-right {
                            width: 45%;
                        }
                        .sign-right {
                            text-align: right;
                        }
                        .sign-name {
                            font-weight: 700;
                            font-size: 11px;
                        }
                        .sign-title {
                            font-size: 8px;
                            color: #6c757d;
                            margin-bottom: 20px;
                        }
                        .sign-line {
                            border-bottom: 1px solid #2c3e50;
                            width: 100%;
                            margin-bottom: 5px;
                        }
                        .sign-caption {
                            font-size: 7px;
                            color: #999;
                        }
                        .thankyou {
                            text-align: center;
                            padding: 12px 0 8px;
                            border-top: 1px solid #e9ecef;
                        }
                        .thankyou h4 {
                            color: #0066FF;
                            font-size: 13px;
                        }
                        .thankyou p {
                            font-size: 8px;
                            color: #6c757d;
                        }
                        .footer {
                            text-align: center;
                            font-size: 8px;
                            color: #999;
                            padding: 8px;
                            background: #f8f9fa;
                        }
                        @media print {
                            body {
                                padding: 0;
                                margin: 0;
                            }
                            * {
                                page-break-inside: avoid;
                                break-inside: avoid;
                            }
                        }
                    </style>
                </head>
                <body>
                    ${receiptHTML.outerHTML}
                    <script>
                        window.onload = function() {
                            setTimeout(function() {
                                window.print();
                                window.onafterprint = function() {
                                    window.close();
                                };
                            }, 100);
                        };
                    <\/script>
                </body>
                </html>
            `);
            
            printWindow.document.close();
        }
    </script>
</body>
</html>