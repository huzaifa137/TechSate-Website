<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Edit Receipt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #f5f7fb;
            font-family: 'Inter', sans-serif;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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

        .cheque-field-hidden {
    display: none;
     }
    .cheque-field-visible {
    display: block;
    }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2 text-primary"></i> Edit Receipt #{{ $receipt->receipt_number }}
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.receipts.update', $receipt->id) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">RECEIVED WITH THANKS FROM</label>
                            <input type="text" name="client_name" class="form-control" 
                                   value="{{ $receipt->client_name }}" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Company/Organization (Optional)</label>
                            <input type="text" name="client_company" class="form-control" 
                                   value="{{ $receipt->client_company }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">BEING PAYMENT FOR</label>
                            <input type="text" name="payment_for" class="form-control" 
                                   value="{{ $receipt->payment_for }}" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">NUMERIC AMOUNT</label>
                            <div class="currency-toggle mb-2">
                                <span class="currency-option {{ $receipt->currency == 'UGX' ? 'active' : '' }}" data-currency="UGX">UGX</span>
                                <span class="currency-option {{ $receipt->currency == 'USD' ? 'active' : '' }}" data-currency="USD">US$</span>
                            </div>
                            <input type="hidden" name="currency" id="currency" value="{{ $receipt->currency }}">
                            <div class="input-group">
                                <span class="input-group-text" id="currencySymbol">{{ $receipt->currency }}</span>
                                <input type="number" step="0.01" name="amount" class="form-control" 
                                       value="{{ $receipt->amount }}" required>
                            </div>
                        </div>
                        
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">THE SUM IN WORDS</label>
                            <textarea name="amount_in_words" class="form-control" rows="2" required>{{ $receipt->amount_in_words }}</textarea>
                        </div>
                    </div>
                    
                    <div class="row">
        <div class="col-md-6 mb-3">
        <label class="form-label fw-bold">PAYMENT METHOD</label>
        <select name="payment_method" class="form-select" id="paymentMethod" required>
            <option value="CASH" {{ (old('payment_method', $receipt->payment_method) == 'CASH') ? 'selected' : '' }}>CASH</option>
            <option value="MOMO" {{ (old('payment_method', $receipt->payment_method) == 'MOMO') ? 'selected' : '' }}>MOMO (Mobile Money)</option>
            <option value="CHEQUE" {{ (old('payment_method', $receipt->payment_method) == 'CHEQUE') ? 'selected' : '' }}>CHEQUE</option>
            <option value="BANK TRANSFER" {{ (old('payment_method', $receipt->payment_method) == 'BANK TRANSFER') ? 'selected' : '' }}>BANK TRANSFER</option>
        </select>
       </div>
        <div class="col-md-6 mb-3 cheque-field" id="chequeField">
        <label class="form-label">Cheque Number</label>
        <input type="text" name="cheque_number" class="form-control" value="{{ old('cheque_number', $receipt->cheque_number) }}">
       </div>
     </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">BALANCE</label>
                            <input type="text" name="balance" class="form-control" value="{{ $receipt->balance ?? 'NULL' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">PAYMENT DATE</label>
                            <input type="date" name="payment_date" class="form-control" 
                                   value="{{ $receipt->payment_date->format('Y-m-d') }}" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Client Address (Optional)</label>
                            <textarea name="client_address" class="form-control" rows="2">{{ $receipt->client_address }}</textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="2">{{ $receipt->notes }}</textarea>
                        </div>
                    </div>
                    
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.receipts.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i> Update Receipt
                        </button>
                    </div>
                </form>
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

        // Initialize on page load
    $(document).ready(function() {
    if ($('#paymentMethod').val() !== 'CHEQUE') {
        $('#chequeField').hide();
    }
     });
    </script>
</body>
</html>