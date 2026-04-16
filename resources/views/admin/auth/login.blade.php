<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 48px;
            width: 100%;
            max-width: 500px;
            transition: transform 0.3s ease;
        }
        
        .login-card:hover {
            transform: translateY(-5px);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }
        
        .login-header img {
            height: 70px;
            margin-bottom: 20px;
        }
        
        .login-header h3 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        
        .login-header p {
            color: #6c6c6c;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }
        
        .input-group {
            display: flex;
            align-items: stretch;
            border: 1.5px solid #e8e8e8;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: white;
        }
        
        .input-group:focus-within {
            border-color: #0066FF;
            box-shadow: 0 0 0 3px rgba(0, 102, 255, 0.1);
        }
        
        .input-group-text {
            background: #f8f9fa;
            border: none;
            border-radius: 12px 0 0 12px;
            padding: 12px 16px;
            color: #0066FF;
        }
        
        .form-control {
            border: none;
            padding: 12px 16px;
            font-size: 15px;
            border-radius: 0 12px 12px 0;
            background: transparent;
        }
        
        .form-control:focus {
            outline: none;
            box-shadow: none;
        }
        
        .btn-login {
            background: #0066FF;
            border: none;
            padding: 14px;
            font-weight: 600;
            font-size: 16px;
            border-radius: 12px;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            background: #0052CC;
            transform: translateY(-2px);
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        
        .checkbox-group input {
            width: 18px;
            height: 18px;
            accent-color: #0066FF;
            cursor: pointer;
        }
        
        .checkbox-group label {
            color: #555;
            font-size: 14px;
            cursor: pointer;
        }
        
        .divider {
            text-align: center;
            margin: 24px 0;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e8e8e8;
        }
        
        .divider span {
            background: white;
            padding: 0 16px;
            position: relative;
            color: #999;
            font-size: 13px;
        }
        
        .alert {
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        
        .alert-danger {
            background: #fee2e2;
            color: #DC2626;
            border-left: 4px solid #DC2626;
        }
        
        .alert-success {
            background: #e6f4ea;
            color: #2b7a4b;
            border-left: 4px solid #2b7a4b;
        }
        
        .links {
            text-align: center;
            margin-top: 24px;
        }
        
        .links a {
            color: #0066FF;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .links a:hover {
            color: #0052CC;
            text-decoration: underline;
        }
        
        .separator {
            margin: 0 8px;
            color: #ddd;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e8e8e8;
        }
        
        .back-link a {
            color: #888;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link a:hover {
            color: #0066FF;
        }
        
        @media (max-width: 576px) {
            .login-card {
                padding: 32px 24px;
            }
            
            .login-header h3 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo">
                <h3>Admin Login</h3>
                <p>Access the admin dashboard</p>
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
            
            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Username or Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="login" class="form-control" 
                               placeholder="Enter username or email" value="{{ old('login') }}" required>
                    </div>
                    @error('login')
                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control" 
                               placeholder="Enter your password" required>
                    </div>
                    @error('password')
                        <small class="text-danger mt-1 d-block">{{ $message }}</small>
                    @enderror
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember Me</label>
                </div>
                
                <button type="submit" class="btn btn-primary btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
            </form>
            
            <div class="divider">
                <span>New Admin?</span>
            </div>
            
            <div class="links">
                <a href="{{ route('admin.register') }}">Register Here</a>
                <span class="separator">|</span>
                <a href="{{ route('admin.password.request') }}">Forgot Password?</a>
            </div>
            
            <div class="back-link">
                <a href="{{ url('/') }}">
                    <i class="fas fa-arrow-left me-2"></i> Back to Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>