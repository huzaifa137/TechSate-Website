<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Forgot Password</title>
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
        .forgot-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 450px;
        }
        .btn-submit {
            background: #0066FF;
            border: none;
            padding: 12px;
            font-weight: 600;
        }
        .btn-submit:hover {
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
        <div class="forgot-card">
            <div class="text-center mb-4">
                <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" height="60">
                <h3 class="mt-3">Forgot Password?</h3>
                <p class="text-muted">Enter your email to reset your password</p>
            </div>
            
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                </div>
            @endif
            
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('admin.password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="admin@techsate.com" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary btn-submit w-100">
                    <i class="fas fa-paper-plane me-2"></i> Send Reset Link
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