<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Generate Receipt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #f5f7fb;
            font-family: 'Inter', sans-serif;
        }
        .receipt-form-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .btn-primary {
            background: #0066FF;
            border: none;
        }
        .btn-primary:hover {
            background: #0052CC;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0066FF;
            box-shadow: 0 0 0 0.2rem rgba(0,102,255,0.25);
        }
        .preview-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
            position: sticky;
            top: 20px;
        }
        .receipt-preview {
            font-family: 'Courier New', monospace;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            background: #fff;
        }
        .currency-toggle {
            display: inline-flex;
            background: #f0f0f0;
            border-radius: 30px;
            padding: 3px;
        }
        .currency-option {
            padding: 8px 20px;
            cursor: pointer;
            border-radius: 30px;
            transition: all 0.3s;
        }
        .currency-option.active {
            background: #0066FF;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-4">
        <div class="row">
            <div class="col-lg-7">
                <div class="receipt-form-card">
                    <div class="card-header bg-white border-0 pt-4">
                        <h4 class="mb-0">
                            <i class="fas fa-receipt me-2 text-primary"></i> Official Receipt Generator
                        </h4>
                        <p class="text-muted mt-2">Fill in the details below to generate a receipt</p>
                    </div>
                    <div class="card-body">
                        <form id="receiptForm" method="POST" action="{{ route('admin.receipts.store') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">RECEIVED WITH THANKS FROM</label>
                                <input type="text" name="client_name" class="form-control form-control-lg" 
                                       placeholder="Enter client/organization name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Company/Organization (Optional)</label>
                                <input type="text" name="client_company" class="form-control" placeholder="e.g., UGANDA MUSLIM SUPREME COUNCIL (UMSC)">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">BEING PAYMENT FOR</label>
                                <input type="text" name="payment_for" class="form-control form-control-lg" 
                                       placeholder="e.g., SHARIA SYSTEM DEVELOPMENT" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">NUMERIC AMOUNT</label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="currency-toggle mb-2">
                                            <span class="currency-option active" data-currency="UGX">UGX</span>
                                            <span class="currency-option" data-currency="USD">US$</span>
                                        </div>
                                        <input type="hidden" name="currency" id="currency" value="UGX">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <span class="input-group-text" id="currencySymbol">UGX</span>
                                            <input type="number" step="0.01" name="amount" class="form-control form-control-lg" 
                                                   placeholder="0.00" id="amountInput" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">THE SUM IN WORDS</label>
                                <textarea name="amount_in_words" class="form-control" rows="2" 
                                          placeholder="e.g., Thirty Five Million Ugandan Shillings Only." required></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">PAYMENT METHOD</label>
                                    <select name="payment_method" class="form-select" id="paymentMethod" required>
                                        <option value="CASH">CASH</option>
                                        <option value="MOMO">MOMO (Mobile Money)</option>
                                        <option value="CHEQUE">CHEQUE</option>
                                        <option value="BANK TRANSFER">BANK TRANSFER</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3" id="chequeField" style="display: none;">
                                    <label class="form-label">Cheque Number</label>
                                    <input type="text" name="cheque_number" class="form-control" placeholder="Enter cheque number">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">BALANCE</label>
                                    <input type="text" name="balance" class="form-control" placeholder="NULL or amount">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">PAYMENT DATE</label>
                                    <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Client Address (Optional)</label>
                                <textarea name="client_address" class="form-control" rows="2" placeholder="Client address"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Notes (Optional)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Additional notes..."></textarea>
                            </div>
                            
                            <hr>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.receipts.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i> Generate & Save Receipt
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="preview-card">
                    <h5 class="mb-3"><i class="fas fa-eye me-2"></i> Preview Receipt</h5>
                    <div class="receipt-preview" id="previewReceipt">
                        <!-- Live preview will be updated via JavaScript -->
                         <div class="text-center mb-3">
        <div class="d-flex align-items-center justify-content-center mb-2">
            <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" style="height: 40px; margin-right: 10px;">
                        <div class="text-center mb-3">
                            <strong>TECHSATE TECHNOLOGIES</strong><br>
                            <small>Plot 923, BWAISE- Nabweru Rd, Kampala</small><br>
                            <small>Tel: +256 (0) 393 23 61 68</small>
                        </div>
                        <hr>
                        <div id="previewContent">
                            <p><strong>RECEIVED WITH THANKS FROM:</strong> <span id="previewClient">---</span></p>
                            <p><strong>BEING PAYMENT FOR:</strong> <span id="previewPaymentFor">---</span></p>
                            <p><strong>AMOUNT:</strong> <span id="previewAmount">---</span></p>
                            <p><strong>IN WORDS:</strong> <span id="previewWords">---</span></p>
                            <p><strong>PAYMENT METHOD:</strong> <span id="previewMethod">---</span></p>
                            <p><strong>BALANCE:</strong> <span id="previewBalance">NULL</span></p>
                        </div>
                        <hr>
                        <div class="text-center small text-muted">
                            Receipt will be generated in PDF format
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Currency toggle
        $('.currency-option').click(function() {
            $('.currency-option').removeClass('active');
            $(this).addClass('active');
            var currency = $(this).data('currency');
            $('#currency').val(currency);
            $('#currencySymbol').text(currency);
        });
        
        // Show/hide cheque field
        $('#paymentMethod').change(function() {
            if ($(this).val() === 'CHEQUE') {
                $('#chequeField').show();
            } else {
                $('#chequeField').hide();
            }
        });
        
        // Live preview
        $('input, textarea, select').on('keyup change', function() {
            $('#previewClient').text($('input[name="client_name"]').val() || '---');
            $('#previewPaymentFor').text($('input[name="payment_for"]').val() || '---');
            var amount = $('input[name="amount"]').val();
            var currency = $('#currency').val();
            $('#previewAmount').text(amount ? currency + ' ' + parseFloat(amount).toLocaleString() : '---');
            $('#previewWords').text($('textarea[name="amount_in_words"]').val() || '---');
            $('#previewMethod').text($('#paymentMethod').val() || '---');
            $('#previewBalance').text($('input[name="balance"]').val() || 'NULL');
        });
    </script>
</body>
</html>