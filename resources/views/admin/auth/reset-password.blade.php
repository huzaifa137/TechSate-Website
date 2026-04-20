<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .reset-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 450px;
        }
        .btn-reset {
            background: #0066FF;
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-reset:hover {
            background: #0052CC;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: none;
            border-radius: 10px;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="reset-card">
            <div class="text-center mb-4">
                <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" height="60">
                <h3 class="mt-3">Reset Password</h3>
                <p class="text-muted">Enter your new password</p>
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            
            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">
                
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Enter new password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Minimum 8 characters with 1 uppercase, 1 lowercase, and 1 number</small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" 
                           placeholder="Confirm new password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-reset w-100">
                    <i class="fas fa-key me-2"></i> Reset Password
                </button>
            </form>
            
            <div class="text-center mt-4">
                <a href="{{ route('admin.login') }}" class="text-muted">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>