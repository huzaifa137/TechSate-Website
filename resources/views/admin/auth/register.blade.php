@extends('layouts.master2')
@section('css')
@endsection
@section('content')
    <!-- TechSate Header with Logo -->
    <div style="text-align: center; padding: 40px 20px 30px; background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%); border-radius: 0 0 30px 30px;">
        <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" style="max-width: 120px; margin-bottom: 15px;">
        <h1 style="color: white; font-size: 1.8rem; margin: 10px 0 5px; font-weight: 700;">TechSate</h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 0.9rem;">Smart Solutions, Smarter Future</p>
    </div>

    <!-- Mobile-Optimized Form Container -->
    <div style="max-width: 500px; margin: -20px auto 0; padding: 0 16px 40px 16px;">
        <div style="background: white; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden;">
            <div style="padding: 30px 24px 35px;">
                <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 8px; color: #0066FF;">Admin Registration</h2>
                <p style="color: #6c6c6c; font-size: 0.85rem; margin-bottom: 28px; border-bottom: 1px solid #f0f0f0; padding-bottom: 12px;">
                    <i class="fas fa-info-circle"></i> Create your admin account
                </p>

                <form action="{{ route('admin.register.submit') }}" method="POST" id="registerForm">
                    @csrf

                    <!-- Full Name Field -->
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Full Name <span style="color: #DC2626;">*</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-user" style="color: #0066FF;"></i>
                            </div>
                            <input type="text" id="fullname" name="name" placeholder="Enter your full name" value="{{ old('name') }}" style="flex: 1; padding: 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; transition: all 0.2s; font-family: inherit;">
                        </div>
                    </div>

                    <!-- Username Field -->
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Username <span style="color: #DC2626;">*</span>
                            <span style="font-size: 0.7rem; color: #6c6c6c; font-weight: normal;">(used for login)</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-at" style="color: #0066FF;"></i>
                            </div>
                            <input type="text" id="username" name="username" placeholder="Choose a username" value="{{ old('username') }}" style="flex: 1; padding: 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; transition: all 0.2s; font-family: inherit;">
                        </div>
                        <small style="font-size: 0.7rem; color: #6c6c6c; margin-left: 12px;">Letters, numbers, and underscores only</small>
                    </div>

                    <!-- Email Field -->
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Email Address <span style="color: #DC2626;">*</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-envelope" style="color: #0066FF;"></i>
                            </div>
                            <input type="email" id="email" name="email" placeholder="Enter your email address" value="{{ old('email') }}" style="flex: 1; padding: 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; transition: all 0.2s; font-family: inherit;">
                        </div>
                    </div>

                    <!-- Phone Number Field -->
                    <div style="margin-bottom: 18px;">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Phone Number <span style="color: #DC2626;">*</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-phone" style="color: #0066FF;"></i>
                            </div>
                            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="{{ old('phone') }}" style="flex: 1; padding: 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; transition: all 0.2s; font-family: inherit;">
                        </div>
                        <small style="font-size: 0.7rem; color: #6c6c6c; margin-left: 12px;">Format: +256 700 123456</small>
                    </div>

                    <!-- Role Selection (Only visible to Super Admin, hidden for now) -->
                    <div style="margin-bottom: 18px; display: none;" id="roleField">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Assign Role <span style="color: #DC2626;">*</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-tag" style="color: #0066FF;"></i>
                            </div>
                            <select name="role" id="role" style="flex: 1; padding: 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; font-family: inherit; background: white;">
                                <option value="2">Admin</option>
                                <option value="3">Staff</option>
                            </select>
                        </div>
                        <small style="font-size: 0.7rem; color: #6c6c6c; margin-left: 12px;">Only Super Admin can assign roles</small>
                    </div>

                    <!-- Password Field -->
                    <div style="margin-bottom: 8px;">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Password <span style="color: #DC2626;">*</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-lock" style="color: #0066FF;"></i>
                            </div>
                            <div style="flex: 1; position: relative;">
                                <input type="password" id="password" name="password" placeholder="Create a strong password" style="width: 100%; padding: 12px 40px 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; font-family: inherit;">
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('password')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888;"></i>
                            </div>
                        </div>
                    </div>
                    <div id="passwordStrength" style="font-size: 11px; margin-bottom: 15px; margin-left: 12px;"></div>
                    <small style="font-size: 0.7rem; color: #6c6c6c; margin-left: 12px; display: block; margin-top: -8px; margin-bottom: 12px;">
                        Requirements: 8+ chars, 1 uppercase, 1 lowercase, 1 number
                    </small>

                    <!-- Confirm Password Field -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-size: 0.85rem; font-weight: 500; color: #333;">
                            Confirm Password <span style="color: #DC2626;">*</span>
                        </label>
                        <div style="display: flex; align-items: stretch;">
                            <div style="padding: 12px 14px; background: #f5f5f5; border: 1.5px solid #e8e8e8; border-right: none; border-radius: 30px 0 0 30px; display: flex; align-items: center;">
                                <i class="fas fa-lock" style="color: #0066FF;"></i>
                            </div>
                            <div style="flex: 1; position: relative;">
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" style="width: 100%; padding: 12px 40px 12px 15px; border: 1.5px solid #e8e8e8; border-left: none; border-radius: 0 30px 30px 0; font-size: 15px; outline: none; font-family: inherit;">
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('password_confirmation')" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #888;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Terms Checkbox -->
                    <div style="margin: 20px 0 25px;">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" id="termsCheckbox" name="terms" value="1" style="width: 18px; height: 18px; accent-color: #0066FF;">
                            <span style="color: #555; font-size: 0.85rem;">I agree to the <a href="#" style="color: #0066FF; text-decoration: none; font-weight: 500;">Terms and Conditions</a></span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn" style="width: 100%; padding: 15px; background: #0066FF; color: white; border: none; border-radius: 50px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-bottom: 20px;">
                        <i class="fas fa-user-plus"></i> Register as Admin
                    </button>
                </form>

                <!-- Login Link -->
                <div style="text-align: center; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                    <span style="color: #6c6c6c;">Already have an account?</span>
                    <a href="{{ route('admin.login') }}" style="color: #0066FF; font-weight: 600; text-decoration: none; margin-left: 5px;">Login Here</a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .toggle-password {
            cursor: pointer;
        }
        .toggle-password:hover {
            color: #0066FF !important;
        }
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
        input:focus {
            border-color: #0066FF !important;
            box-shadow: 0 0 0 2px rgba(0, 102, 255, 0.1);
        }
        .is-valid {
            border-color: #28a745 !important;
        }
        .is-invalid {
            border-color: #dc3545 !important;
        }
        #submitBtn:hover {
            background: #0052CC !important;
            transform: scale(0.98);
        }
    </style>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = input.nextElementSibling;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function checkPasswordStrength(password) {
            let strength = 0;
            let message = '';
            let className = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                    message = '⚠️ Weak';
                    className = 'strength-weak';
                    break;
                case 2:
                    message = '⚠️ Weak';
                    className = 'strength-weak';
                    break;
                case 3:
                    message = '📈 Medium';
                    className = 'strength-medium';
                    break;
                case 4:
                    message = '✅ Strong';
                    className = 'strength-strong';
                    break;
            }
            
            if (password.length === 0) {
                message = '';
                className = '';
            }
            
            return { message, className };
        }

        function validatePhoneNumber(phone) {
            const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,15}$/;
            return phoneRegex.test(phone);
        }

        $(document).ready(function() {
            // Real-time password strength
            $('#password').on('keyup', function() {
                const password = $(this).val();
                const strength = checkPasswordStrength(password);
                $('#passwordStrength').html(`<span class="${strength.className}">${strength.message}</span>`);
                
                const confirm = $('#password_confirmation').val();
                if (confirm) {
                    if (password === confirm) {
                        $('#password_confirmation').removeClass('is-invalid').addClass('is-valid');
                    } else {
                        $('#password_confirmation').removeClass('is-valid').addClass('is-invalid');
                    }
                }
            });
            
            $('#password_confirmation').on('keyup', function() {
                const password = $('#password').val();
                const confirm = $(this).val();
                if (password === confirm && password !== '') {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            // Real-time validation for other fields
            $('#fullname').on('keyup', function() {
                if ($(this).val().length >= 3) {
                    $(this).addClass('is-valid').removeClass('is-invalid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            $('#username').on('keyup', function() {
                const username = $(this).val();
                if (username.length >= 3 && /^[a-zA-Z0-9_]+$/.test(username)) {
                    $(this).addClass('is-valid').removeClass('is-invalid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            $('#email').on('keyup', function() {
                const email = $(this).val();
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (emailRegex.test(email)) {
                    $(this).addClass('is-valid').removeClass('is-invalid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            $('#phone').on('keyup', function() {
                if (validatePhoneNumber($(this).val())) {
                    $(this).addClass('is-valid').removeClass('is-invalid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            // Form submission
            $('#registerForm').on('submit', function(e) {
                e.preventDefault();
                
                const fullname = $('#fullname').val().trim();
                const username = $('#username').val().trim();
                const email = $('#email').val().trim();
                const phone = $('#phone').val().trim();
                const password = $('#password').val();
                const confirmPassword = $('#password_confirmation').val();
                const termsAccepted = $('#termsCheckbox').is(':checked');
                
                let errors = [];
                
                if (!fullname) errors.push('Full Name is required');
                else if (fullname.length < 3) errors.push('Full Name must be at least 3 characters');
                
                if (!username) errors.push('Username is required');
                else if (username.length < 3) errors.push('Username must be at least 3 characters');
                else if (!/^[a-zA-Z0-9_]+$/.test(username)) errors.push('Username can only contain letters, numbers, and underscores');
                
                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!email) errors.push('Email is required');
                else if (!emailRegex.test(email)) errors.push('Please enter a valid email address');
                
                if (!phone) errors.push('Phone number is required');
                else if (!validatePhoneNumber(phone)) errors.push('Please enter a valid phone number');
                
                const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
                if (!password) errors.push('Password is required');
                else if (!passwordRegex.test(password)) errors.push('Password must be at least 8 characters with 1 uppercase, 1 lowercase, and 1 number');
                
                if (!confirmPassword) errors.push('Please confirm your password');
                else if (password !== confirmPassword) errors.push('Passwords do not match');
                
                if (!termsAccepted) errors.push('You must agree to the Terms and Conditions');
                
                if (errors.length > 0) {
                    let errorHtml = '<ul style="text-align: left;">';
                    errors.forEach(error => {
                        errorHtml += '<li>' + error + '</li>';
                    });
                    errorHtml += '</ul>';
                    
                    Swal.fire({
                        title: 'Validation Error!',
                        html: errorHtml,
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0066FF'
                    });
                    return;
                }
                
                const submitBtn = $('#submitBtn');
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating account...');
                
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration Successful!',
                                html: response.message + '<br>Your role: <strong>' + response.role + '</strong>',
                                confirmButtonText: 'Go to Dashboard',
                                confirmButtonColor: '#0066FF'
                            }).then(() => {
                                window.location.href = response.redirect;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Registration Failed',
                                html: response.message || 'Something went wrong. Please try again.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#0066FF'
                            });
                            submitBtn.prop('disabled', false).html('<i class="fas fa-user-plus"></i> Register as Admin');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'An unexpected error occurred. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errorList = '<ul>';
                            Object.values(xhr.responseJSON.errors).forEach(error => {
                                errorList += '<li>' + error + '</li>';
                            });
                            errorList += '</ul>';
                            errorMessage = errorList;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: errorMessage,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#0066FF'
                        });
                        submitBtn.prop('disabled', false).html('<i class="fas fa-user-plus"></i> Register as Admin');
                    }
                });
            });
        });
    </script>
@endsection