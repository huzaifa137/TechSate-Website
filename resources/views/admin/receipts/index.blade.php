<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Receipts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { background: #f5f7fb; font-family: 'Inter', sans-serif; }
        .card { border: none; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-primary { background: #0066FF; border: none; }
        .btn-primary:hover { background: #0052CC; }
    </style>
</head>
<body>
    <div class="container-fluid p-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-receipt me-2 text-primary"></i> Receipts</h5>
                <a href="{{ route('admin.receipts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> New Receipt
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Receipt No.</th><th>Client</th><th>Payment For</th><th>Amount</th><th>Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            @forelse($receipts as $receipt)
                            <tr>
                                <td><strong>{{ $receipt->receipt_number }}</strong></td>
                                <td>{{ $receipt->client_name }}</td>
                                <td>{{ $receipt->payment_for }}</td>
                                <td>{{ $receipt->currency }} {{ number_format($receipt->amount, 2) }}</td>
                                <td>{{ $receipt->payment_date->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.receipts.download-pdf', $receipt->id) }}" class="btn btn-sm btn-success" title="Download PDF">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center">No receipts found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $receipts->links() }}
            </div>
        </div>
    </div>
</body>
</html>