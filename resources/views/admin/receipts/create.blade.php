<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Generate Receipt | Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        body {
            background: #f5f7fb;
        }
        
        /* ========== PERSISTENT SIDEBAR (FULL MENU - CONSISTENT WITH DASHBOARD) ========== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            scrollbar-width: thin;
        }
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 10px;
        }
        .sidebar-header { 
            padding: 25px 20px; 
            text-align: center; 
            border-bottom: 1px solid rgba(255,255,255,0.15); 
        }
        .sidebar-header img { 
            height: 48px; 
            margin-bottom: 10px;
            filter: brightness(0) invert(1);
        }
        .sidebar-header h4 { 
            font-size: 22px; 
            font-weight: 700; 
            margin: 0; 
            letter-spacing: -0.3px;
        }
        .sidebar-menu { 
            list-style: none; 
            padding: 20px 0; 
            margin: 0; 
        }
        .sidebar-menu li { 
            margin: 5px 16px; 
        }
        .sidebar-menu a { 
            display: flex; 
            align-items: center; 
            gap: 14px; 
            padding: 12px 18px; 
            border-radius: 14px; 
            color: rgba(255,255,255,0.85); 
            text-decoration: none; 
            transition: all 0.25s ease;
            font-weight: 500;
        }
        .sidebar-menu a:hover { 
            background: rgba(255,255,255,0.18); 
            color: white; 
            transform: translateX(4px);
        }
        .sidebar-menu li.active a { 
            background: rgba(255,255,255,0.28); 
            color: white; 
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .sidebar-menu i { 
            width: 24px; 
            font-size: 1.2rem; 
            text-align: center;
        }
        .menu-divider {
            height: 1px;
            background: rgba(255,255,255,0.2);
            margin: 12px 20px;
        }
        
        /* Main Content */
        .main-content { 
            margin-left: 280px; 
            padding: 20px 32px; 
            transition: all 0.3s; 
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar-custom { 
            background: white; 
            border-radius: 20px; 
            padding: 12px 28px; 
            margin-bottom: 28px; 
            box-shadow: 0 2px 12px rgba(0,0,0,0.04); 
        }
        
        /* Cards */
        .receipt-form-card, .preview-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            background: white;
            overflow: hidden;
        }
        .receipt-form-card:hover, .preview-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        }
        .card-header-custom {
            background: white;
            border-bottom: 1px solid #eef2f6;
            padding: 1.25rem 1.8rem;
        }
        .card-body-custom {
            padding: 1.8rem;
        }
        
        .btn-primary {
            background: #0066FF;
            border: none;
            border-radius: 40px;
            padding: 0.6rem 1.8rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background: #0052CC;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,102,255,0.3);
        }
        .btn-secondary {
            border-radius: 40px;
            padding: 0.6rem 1.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 0.7rem 1rem;
            transition: 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0066FF;
            box-shadow: 0 0 0 4px rgba(0,102,255,0.12);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
            color: #1e293b;
            letter-spacing: 0.3px;
        }
        
        /* Currency Toggle */
        .currency-toggle {
            display: inline-flex;
            background: #f1f5f9;
            border-radius: 40px;
            padding: 3px;
        }
        .currency-option {
            padding: 6px 20px;
            cursor: pointer;
            border-radius: 40px;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 0.85rem;
        }
        .currency-option.active {
            background: #0066FF;
            color: white;
        }
        
        /* Preview Card Styles */
        .preview-card {
            position: sticky;
            top: 24px;
        }
        .receipt-preview {
            font-family: 'Courier New', 'SF Mono', monospace;
            border: 1px solid #eef2f6;
            padding: 1.5rem;
            border-radius: 16px;
            background: #fefefe;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #0066FF;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .receipt-footer {
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
            margin-top: 16px;
            font-size: 0.7rem;
        }
        .preview-row {
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dotted #f0f2f5;
        }
        .preview-label {
            font-weight: 700;
            color: #0066FF;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .preview-value {
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }
        
        /* Avatar */
        .avatar-circle {
            width: 42px;
            height: 42px;
            background: #0066FF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
        }
        
        /* Footer */
        .footer { 
            background: white; 
            border-radius: 20px; 
            padding: 20px 28px; 
            text-align: center; 
            color: #6c757d; 
            margin-top: 28px;
            font-size: 0.9rem;
        }
        
        /* Search Box */
        .search-box {
            position: relative;
        }
        .search-box input {
            padding-left: 38px;
            border-radius: 40px;
            border: 1px solid #e2e8f0;
            width: 260px;
        }
        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        
        /* Responsive */
        @media (max-width: 992px) { 
            .sidebar { 
                transform: translateX(-100%); 
            } 
            .main-content { 
                margin-left: 0; 
                padding: 15px;
            } 
            .sidebar.show { 
                transform: translateX(0); 
            } 
            .menu-toggle { 
                display: block; 
            } 
        }
        @media (min-width: 993px) { 
            .menu-toggle { 
                display: none; 
            } 
        }
        @media (max-width: 768px) {
            .preview-card {
                margin-top: 20px;
                position: relative;
                top: 0;
            }
        }
        
        .input-group-text {
            border-radius: 12px 0 0 12px;
            background: #f8fafc;
        }
        textarea {
            resize: vertical;
        }
    </style>
</head>
<body>
    <!-- ========== PERSISTENT SIDEBAR - FULL MENU ========== -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo">
            <h4>TechSate</h4>
        </div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i><span>Staff Management</span></a></li>
            <li class="active"><a href="{{ route('admin.receipts.index') }}"><i class="fas fa-receipt"></i><span>Receipts</span></a></li>
            <li><a href="{{ route('admin.projects.index') }}"><i class="fas fa-project-diagram"></i><span>Projects</span></a></li>
            <li><a href="{{ route('admin.blogs.index') }}"><i class="fas fa-blog"></i><span>Blog</span></a></li>
            <li><a href="{{ route('admin.messages.index') }}"><i class="fas fa-envelope"></i><span>Messages</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            
            <div class="menu-divider"></div>
            <li><a href="{{ route('admin.backup.index') }}"><i class="fas fa-database"></i><span>Backup</span></a></li>
            <li><a href="{{ route('admin.system.index') }}"><i class="fas fa-server"></i><span>System</span></a></li>
            
            <div class="menu-divider"></div>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-link text-dark menu-toggle" id="menuToggle">
                        <i class="fas fa-bars fs-4"></i>
                    </button>
                </div>
                <div class="search-box d-none d-md-block">
                    <i class="fas fa-search"></i>
                    <input type="text" id="globalSearch" class="form-control" placeholder="Search...">
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <a href="#" class="text-dark position-relative" data-bs-toggle="dropdown">
                            <i class="fas fa-bell fs-5"></i>
                            <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 10px;">3</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2">
                            <h6 class="dropdown-header fw-semibold">Notifications</h6>
                            <a class="dropdown-item" href="#"><small>🧾 New receipt generated</small><br><small class="text-muted">5 min ago</small></a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#"><small>✅ Receipt #001 downloaded</small><br><small class="text-muted">1 hour ago</small></a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-center text-primary" href="#">View all</a>
                        </div>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-dark text-decoration-none" data-bs-toggle="dropdown">
                            <div class="avatar-circle">
                                <span>{{ substr(Auth::user()->name ?? 'KM', 0, 1) }}</span>
                            </div>
                            <span class="d-none d-md-block fw-semibold">{{ Auth::user()->name ?? 'Kanaabi Sserwadda' }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 mt-2">
                            <a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> My Profile</a>
                            <a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Receipt Generator Row -->
        <div class="row g-4">
            <!-- Form Column -->
            <div class="col-lg-7">
                <div class="receipt-form-card">
                    <div class="card-header-custom">
                        <h4 class="mb-0">
                            <i class="fas fa-receipt me-2 text-primary"></i> Official Receipt Generator
                        </h4>
                        <p class="text-muted mt-2 mb-0">Fill in the details below to generate a professional receipt</p>
                    </div>
                    <div class="card-body-custom">
                        <form id="receiptForm" method="POST" action="{{ route('admin.receipts.store') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label"><i class="fas fa-user-check me-1 text-primary"></i> RECEIVED WITH THANKS FROM <span class="text-danger">*</span></label>
                                <input type="text" name="client_name" id="clientName" class="form-control form-control-lg" 
                                       placeholder="Enter client/organization name" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-building me-1 text-primary"></i> Company/Organization (Optional)</label>
                                <input type="text" name="client_company" id="clientCompany" class="form-control" placeholder="e.g., UGANDA MUSLIM SUPREME COUNCIL (UMSC)">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-money-bill-wave me-1 text-primary"></i> BEING PAYMENT FOR <span class="text-danger">*</span></label>
                                <input type="text" name="payment_for" id="paymentFor" class="form-control form-control-lg" 
                                       placeholder="e.g., SHARIA SYSTEM DEVELOPMENT" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-chart-line me-1 text-primary"></i> NUMERIC AMOUNT <span class="text-danger">*</span></label>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <div class="currency-toggle mb-2">
                                            <span class="currency-option active" data-currency="UGX">UGX</span>
                                            <span class="currency-option" data-currency="USD">US$</span>
                                            <span class="currency-option" data-currency="EUR">€</span>
                                        </div>
                                        <input type="hidden" name="currency" id="currency" value="UGX">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="input-group">
                                            <span class="input-group-text" id="currencySymbol">UGX</span>
                                            <input type="number" step="0.01" name="amount" id="amountInput" class="form-control form-control-lg" 
                                                   placeholder="0.00" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-pen-fancy me-1 text-primary"></i> THE SUM IN WORDS <span class="text-danger">*</span></label>
                                <textarea name="amount_in_words" id="amountWords" class="form-control" rows="3" 
                                          placeholder="Amount in words will appear automatically" required readonly style="background-color: #f8f9fa; cursor: default;"></textarea>
                                <small class="text-muted mt-1">Automatically generated from numeric amount above</small>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-credit-card me-1 text-primary"></i> PAYMENT METHOD <span class="text-danger">*</span></label>
                                    <select name="payment_method" id="paymentMethod" class="form-select" required>
                                        <option value="CASH">💵 CASH</option>
                                        <option value="MOMO">📱 MOMO (Mobile Money)</option>
                                        <option value="CHEQUE">📝 CHEQUE</option>
                                        <option value="BANK TRANSFER">🏦 BANK TRANSFER</option>
                                    </select>
                                </div>
                                <div class="col-md-6" id="chequeField" style="display: none;">
                                    <label class="form-label"><i class="fas fa-file-invoice me-1"></i> Cheque Number</label>
                                    <input type="text" name="cheque_number" id="chequeNumber" class="form-control" placeholder="Enter cheque number">
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-balance-scale me-1 text-primary"></i> BALANCE</label>
                                    <input type="text" name="balance" id="balance" class="form-control" placeholder="NULL or amount">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-calendar-alt me-1 text-primary"></i> PAYMENT DATE <span class="text-danger">*</span></label>
                                    <input type="date" name="payment_date" id="paymentDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                            
                            <div class="mb-3 mt-3">
                                <label class="form-label"><i class="fas fa-map-marker-alt me-1 text-primary"></i> Client Address (Optional)</label>
                                <textarea name="client_address" id="clientAddress" class="form-control" rows="2" placeholder="Client address"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-sticky-note me-1 text-primary"></i> Notes (Optional)</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Additional notes..."></textarea>
                            </div>
                            
                            <hr class="my-4">
                            <div class="d-flex justify-content-end gap-3">
                                <a href="{{ route('admin.receipts.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i> Generate & Save Receipt
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Preview Column -->
            <div class="col-lg-5">
                <div class="preview-card">
                    <div class="card-header-custom border-0 pb-0">
                        <h5 class="mb-0"><i class="fas fa-eye me-2 text-primary"></i> Live Receipt Preview</h5>
                        <p class="text-muted small mt-1">Updates as you type</p>
                    </div>
                    <div class="card-body-custom pt-2">
                        <div class="receipt-preview" id="previewReceipt">
                            <div class="receipt-header">
                                <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                                    <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" style="height: 40px;">
                                    <strong style="font-size: 1.1rem;">TECHSATE TECHNOLOGIES</strong>
                                </div>
                                <div class="small text-muted">
                                    Plot 923, BWAISE- Nabweru Rd, Kampala<br>
                                    Tel: +256 (0) 393 23 61 68 | Email: info@techsate.com
                                </div>
                            </div>
                            
                            <div class="preview-row">
                                <div class="preview-label">RECEIVED WITH THANKS FROM</div>
                                <div class="preview-value" id="previewClient">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">COMPANY</div>
                                <div class="preview-value" id="previewCompany">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">BEING PAYMENT FOR</div>
                                <div class="preview-value" id="previewPaymentFor">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">AMOUNT</div>
                                <div class="preview-value" id="previewAmount">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">IN WORDS</div>
                                <div class="preview-value" id="previewWords">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">PAYMENT METHOD</div>
                                <div class="preview-value" id="previewMethod">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">CHEQUE NUMBER</div>
                                <div class="preview-value" id="previewCheque">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">BALANCE</div>
                                <div class="preview-value" id="previewBalance">NULL</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">PAYMENT DATE</div>
                                <div class="preview-value" id="previewDate">—</div>
                            </div>
                            <div class="preview-row">
                                <div class="preview-label">NOTES</div>
                                <div class="preview-value" id="previewNotes">—</div>
                            </div>
                            
                            <div class="receipt-footer text-center">
                                <small>Official Receipt • Generated by TechSate System</small><br>
                                <small class="text-muted">Valid with authorized signature & stamp</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <footer class="footer">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div>Copyright © {{ date('Y') }} <a href="{{ url('/') }}" class="text-primary text-decoration-none fw-semibold">TechSate</a>. All rights reserved.</div>
                <div class="mt-2 mt-md-0">
                    <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-muted text-decoration-none">Support</a>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Number to Words Conversion Function
        function numberToWords(num, currency) {
            if (num === null || num === undefined || num === '') return '';
            
            // Parse the number
            let amount = parseFloat(num);
            if (isNaN(amount) || amount === 0) return '';
            
            // Split into integer and decimal parts
            let integerPart = Math.floor(amount);
            let decimalPart = Math.round((amount - integerPart) * 100);
            
            // Define words for numbers
            const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
                'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
            const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
            
            function convertHundreds(n) {
                let word = '';
                if (n >= 100) {
                    word += ones[Math.floor(n / 100)] + ' Hundred ';
                    n %= 100;
                }
                if (n >= 20) {
                    word += tens[Math.floor(n / 10)] + ' ';
                    n %= 10;
                }
                if (n > 0) {
                    word += ones[n] + ' ';
                }
                return word.trim();
            }
            
            function convertNumberToWords(n) {
                if (n === 0) return 'Zero';
                
                let word = '';
                
                // Billions
                if (n >= 1000000000) {
                    word += convertHundreds(Math.floor(n / 1000000000)) + ' Billion ';
                    n %= 1000000000;
                }
                // Millions
                if (n >= 1000000) {
                    word += convertHundreds(Math.floor(n / 1000000)) + ' Million ';
                    n %= 1000000;
                }
                // Thousands
                if (n >= 1000) {
                    word += convertHundreds(Math.floor(n / 1000)) + ' Thousand ';
                    n %= 1000;
                }
                // Hundreds and below
                if (n > 0) {
                    word += convertHundreds(n);
                }
                
                return word.trim();
            }
            
            // Build the complete words
            let words = '';
            
            // Convert integer part
            if (integerPart > 0) {
                words += convertNumberToWords(integerPart);
                
                // Add currency name
                if (currency === 'UGX') {
                    words += ' Ugandan Shillings';
                } else if (currency === 'USD') {
                    words += ' US Dollars';
                } else if (currency === 'EUR') {
                    words += ' Euros';
                }
            }
            
            // Convert decimal part
            if (decimalPart > 0) {
                words += ' and ' + convertNumberToWords(decimalPart);
                words += ' Cents';
            }
            
            words += ' Only.';
            
            // Capitalize first letter
            return words.charAt(0).toUpperCase() + words.slice(1);
        }
        
        // Function to update amount in words
        function updateAmountInWords() {
            const amount = $('#amountInput').val();
            const currency = $('#currency').val();
            
            if (amount && amount > 0) {
                const words = numberToWords(amount, currency);
                $('#amountWords').val(words);
                $('#previewWords').text(words || '—');
            } else {
                $('#amountWords').val('');
                $('#previewWords').text('—');
            }
        }
        
        // Menu Toggle for Mobile
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 992) {
                const sidebar = document.getElementById('sidebar');
                const toggleBtn = document.getElementById('menuToggle');
                if (sidebar && !sidebar.contains(event.target) && !toggleBtn?.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
        
        // Currency toggle functionality
        $('.currency-option').click(function() {
            $('.currency-option').removeClass('active');
            $(this).addClass('active');
            var currency = $(this).data('currency');
            $('#currency').val(currency);
            $('#currencySymbol').text(currency);
            updatePreviewAmount();
            updateAmountInWords(); // Update words when currency changes
        });
        
        // Show/hide cheque field based on payment method
        $('#paymentMethod').change(function() {
            if ($(this).val() === 'CHEQUE') {
                $('#chequeField').show();
                $('#previewCheque').parent().show();
            } else {
                $('#chequeField').hide();
                $('#previewCheque').text('—');
                $('#previewCheque').parent().hide();
            }
            updatePreviewMethod();
        });
        
        // Format amount with commas
        function formatAmount(amount, currency) {
            if (!amount && amount !== 0) return '—';
            const num = parseFloat(amount);
            if (isNaN(num)) return '—';
            const formatted = num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            return `${currency} ${formatted}`;
        }
        
        function updatePreviewAmount() {
            const amount = $('#amountInput').val();
            const currency = $('#currency').val();
            $('#previewAmount').text(amount ? formatAmount(amount, currency) : '—');
        }
        
        function updatePreviewMethod() {
            const method = $('#paymentMethod').val();
            let displayMethod = method;
            if (method === 'CASH') displayMethod = '💵 CASH';
            else if (method === 'MOMO') displayMethod = '📱 MOMO (Mobile Money)';
            else if (method === 'CHEQUE') displayMethod = '📝 CHEQUE';
            else if (method === 'BANK TRANSFER') displayMethod = '🏦 BANK TRANSFER';
            $('#previewMethod').text(displayMethod);
            
            if (method === 'CHEQUE') {
                const chequeVal = $('#chequeNumber').val();
                $('#previewCheque').text(chequeVal || '—');
                $('#previewCheque').parent().show();
            } else {
                $('#previewCheque').text('—');
                $('#previewCheque').parent().hide();
            }
        }
        
        // Live preview updates for all fields
        $('#clientName').on('input', function() {
            $('#previewClient').text($(this).val() || '—');
        });
        $('#clientCompany').on('input', function() {
            $('#previewCompany').text($(this).val() || '—');
        });
        $('#paymentFor').on('input', function() {
            $('#previewPaymentFor').text($(this).val() || '—');
        });
        
        // Update amount and words when amount changes
        $('#amountInput').on('input', function() {
            updatePreviewAmount();
            updateAmountInWords();
        });
        
        // Update words when currency changes via the updateAmountInWords function already handles this
        
        $('#paymentMethod').on('change', updatePreviewMethod);
        $('#chequeNumber').on('input', function() {
            if ($('#paymentMethod').val() === 'CHEQUE') {
                $('#previewCheque').text($(this).val() || '—');
            }
        });
        $('#balance').on('input', function() {
            $('#previewBalance').text($(this).val() || 'NULL');
        });
        $('#paymentDate').on('change', function() {
            if ($(this).val()) {
                const date = new Date($(this).val());
                $('#previewDate').text(date.toLocaleDateString('en-GB'));
            } else {
                $('#previewDate').text('—');
            }
        });
        $('#notes').on('input', function() {
            $('#previewNotes').text($(this).val() || '—');
        });
        
        // Initial preview updates
        $('#paymentDate').trigger('change');
        updatePreviewMethod();
        
        // Form validation before submit
        $('#receiptForm').on('submit', function(e) {
            const clientName = $('#clientName').val().trim();
            const paymentFor = $('#paymentFor').val().trim();
            const amount = $('#amountInput').val();
            const amountWords = $('#amountWords').val().trim();
            
            if (!clientName) {
                e.preventDefault();
                Swal.fire('Missing Field', 'Please enter client name', 'error');
                return false;
            }
            if (!paymentFor) {
                e.preventDefault();
                Swal.fire('Missing Field', 'Please enter payment description', 'error');
                return false;
            }
            if (!amount || amount <= 0) {
                e.preventDefault();
                Swal.fire('Invalid Amount', 'Please enter a valid amount', 'error');
                return false;
            }
            if (!amountWords) {
                e.preventDefault();
                Swal.fire('Missing Field', 'Amount in words is required', 'error');
                return false;
            }
            
            // Show success loading indicator
            Swal.fire({
                title: 'Generating Receipt...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            return true;
        });
        
        // Auto-hide any flash messages if present (simulated)
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 3000);
            });
        }, 500);
    </script>
</body>
</html>