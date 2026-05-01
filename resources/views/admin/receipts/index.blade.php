<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Receipts Management | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
        
        /* Main Content - Extended layout (wider table area) */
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
        .card { 
            border: none; 
            border-radius: 24px; 
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 28px;
            overflow: hidden;
        }
        .card-header {
            background: white;
            border-bottom: 1px solid #eef2f6;
            padding: 1.25rem 1.8rem;
            border-radius: 24px 24px 0 0;
            font-weight: 600;
        }
        .card-body {
            padding: 1.5rem 1.8rem;
        }
        .btn-primary { 
            background: #0066FF; 
            border: none;
            border-radius: 40px;
            padding: 0.55rem 1.6rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary:hover { 
            background: #0052CC;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0,102,255,0.3);
        }
        .btn-success {
            background: #10b981;
            border: none;
            border-radius: 40px;
            padding: 0.45rem 1.2rem;
            transition: all 0.2s;
        }
        .btn-success:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        .btn-warning {
            background: #f59e0b;
            border: none;
            border-radius: 40px;
            padding: 0.45rem 1.2rem;
            color: white;
            transition: all 0.2s;
        }
        .btn-warning:hover {
            background: #d97706;
            transform: translateY(-1px);
            color: white;
        }
        .btn-info {
            background: #0ea5e9;
            border: none;
            border-radius: 40px;
            padding: 0.45rem 1.2rem;
            color: white;
            transition: all 0.2s;
        }
        .btn-info:hover {
            background: #0284c7;
            transform: translateY(-1px);
            color: white;
        }
        .btn-outline-danger {
            border-radius: 40px;
        }
        
        /* Table Styles - Extended & Modern */
        .table {
            margin-bottom: 0;
        }
        .table th { 
            font-weight: 700; 
            background: #f8fafc;
            border-top: none;
            padding: 1rem 1rem;
            color: #1e293b;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table td {
            vertical-align: middle;
            padding: 1rem 1rem;
            border-bottom: 1px solid #f0f2f5;
        }
        .table tbody tr:hover {
            background: #fafcff;
        }
        
        /* Receipt number badge */
        .receipt-badge {
            background: #eef2ff;
            color: #0066FF;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 40px;
            font-size: 0.85rem;
            display: inline-block;
            font-family: monospace;
        }
        
        /* Amount styling */
        .amount-text {
            font-weight: 700;
            color: #065f46;
            background: #ecfdf5;
            padding: 4px 10px;
            border-radius: 30px;
            display: inline-block;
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
            width: 280px;
            background: #fefefe;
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
        
        /* Mobile table responsiveness */
        @media (max-width: 768px) {
            .table thead {
                display: none;
            }
            .table tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid #eef2f6;
                border-radius: 20px;
                background: white;
                padding: 12px;
            }
            .table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 12px;
                border: none;
                border-bottom: 1px solid #f0f0f0;
            }
            .table tbody td:last-child {
                border-bottom: none;
            }
            .table tbody td:before {
                content: attr(data-label);
                font-weight: 700;
                color: #0066FF;
                width: 40%;
                font-size: 0.8rem;
            }
            .card-header {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start !important;
            }
        }
        
        /* Action buttons group */
        .action-buttons-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            border-radius: 40px;
        }
        
        /* Pagination styling */
        .pagination {
            margin-top: 20px;
            justify-content: flex-end;
        }
        .page-link {
            border-radius: 40px;
            margin: 0 3px;
            color: #0066FF;
        }
        .page-item.active .page-link {
            background: #0066FF;
            border-color: #0066FF;
        }
    </style>
</head>
<body>
    <!-- ========== PERSISTENT SIDEBAR - FULL MENU (SAME AS DASHBOARD, NEVER DISAPPEARS) ========== -->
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
            
            <!-- Extra menu items for consistency (Backup & System) -->
            <div class="menu-divider"></div>
            <li><a href="{{ route('admin.backup.index') }}"><i class="fas fa-database"></i><span>Backup</span></a></li>
            <li><a href="{{ route('admin.system.index') }}"><i class="fas fa-server"></i><span>System</span></a></li>
            
            <div class="menu-divider"></div>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
    </div>

    <!-- Main Content Area - Extended Width -->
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
                    <input type="text" id="tableSearch" class="form-control" placeholder="Search receipts...">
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
                            <a class="dropdown-item" href="#"><small>📋 Project update</small><br><small class="text-muted">1 hour ago</small></a>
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

        <!-- Receipts Management Card - Extended Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h5 class="mb-0"><i class="fas fa-receipt me-2 text-primary"></i> Receipts Management</h5>
                <a href="{{ route('admin.receipts.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> New Receipt
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover" id="receiptsTable">
                        <thead>
                            <tr>
                                <th>Receipt No.</th>
                                <th>Client Name</th>
                                <th>Payment For</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($receipts as $receipt)
                            <tr>
                                <td data-label="Receipt No.">
                                    <span class="receipt-badge">
                                        <i class="fas fa-hashtag me-1"></i> {{ $receipt->receipt_number }}
                                    </span>
                                </td>
                                <td data-label="Client Name">
                                    <strong>{{ $receipt->client_name }}</strong>
                                    @if($receipt->client_company)
                                        <br><small class="text-muted">{{ $receipt->client_company }}</small>
                                    @endif
                                </td>
                                <td data-label="Payment For">{{ $receipt->payment_for }}</td>
                                <td data-label="Amount">
                                    <span class="amount-text">{{ $receipt->currency ?? 'UGX' }} {{ number_format($receipt->amount, 2) }}</span>
                                </td>
                                <td data-label="Date">{{ $receipt->payment_date->format('d/m/Y') }}</td>
                         <td data-label="Actions">
    <div class="action-buttons-group">
        <!-- View Button -->
        <a href="{{ route('admin.receipts.show', $receipt->id) }}" class="btn btn-sm btn-info" title="View Receipt">
            <i class="fas fa-eye me-1"></i> View
        </a>
        <!-- Edit Button -->
        <a href="{{ route('admin.receipts.edit', $receipt->id) }}" class="btn btn-sm btn-warning" title="Edit Receipt">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <!-- Delete Button -->
        <button onclick="confirmDelete({{ $receipt->id }}, '{{ addslashes($receipt->receipt_number) }}')" class="btn btn-sm btn-outline-danger" title="Delete">
            <i class="fas fa-trash"></i>
        </button>
        <form id="delete-form-{{ $receipt->id }}" action="{{ route('admin.receipts.destroy', $receipt->id) }}" method="POST" class="d-none">
            @csrf @method('DELETE')
        </form>
    </div>
</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-receipt fa-3x text-muted mb-3 d-block"></i>
                                    <h6>No receipts found</h6>
                                    <a href="{{ route('admin.receipts.create') }}" class="btn btn-sm btn-primary mt-2">Create your first receipt</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if(isset($receipts) && method_exists($receipts, 'links'))
                    <div class="d-flex justify-content-end mt-3">
                        {{ $receipts->links() }}
                    </div>
                @endif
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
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
        
        // SweetAlert Delete Confirmation
        function confirmDelete(receiptId, receiptNumber) {
            Swal.fire({
                title: 'Delete Receipt?',
                html: `Are you sure you want to delete receipt <strong>${receiptNumber}</strong>?<br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-2"></i>Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${receiptId}`).submit();
                }
            });
        }
        
        // Live search functionality
        document.getElementById('tableSearch')?.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#receiptsTable tbody tr');
            let hasVisible = false;
            
            tableRows.forEach(row => {
                // Skip if row is the "no data" row
                if (row.querySelector('td[colspan]')) return;
                const text = row.innerText.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    hasVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            const noResultMsg = document.querySelector('.no-search-message');
            if (!hasVisible && tableRows.length > 0 && !document.querySelector('#receiptsTable tbody tr td[colspan]')) {
                if (!noResultMsg) {
                    const msg = document.createElement('tr');
                    msg.className = 'no-search-message';
                    msg.innerHTML = `<td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-search me-2"></i>No receipts match "${this.value}"</td>`;
                    document.querySelector('#receiptsTable tbody').appendChild(msg);
                }
            } else {
                if (noResultMsg) noResultMsg.remove();
            }
        });
        
        // Auto-hide alerts after 4 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert && !alert.classList.contains('alert-permanent')) {
                    setTimeout(() => {
                        alert.style.transition = 'opacity 0.5s';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    }, 3000);
                }
            });
        }, 500);
        
        // Tooltips initialization
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
    
    <style>
        /* Additional styling for action buttons */
        .action-buttons-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
            border-radius: 40px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .btn-sm:hover {
            transform: translateY(-2px);
        }
        
        .btn-info {
            background: #0ea5e9;
            border: none;
            color: white;
        }
        
        .btn-info:hover {
            background: #0284c7;
            color: white;
        }
        
        .btn-warning {
            background: #f59e0b;
            border: none;
            color: white;
        }
        
        .btn-warning:hover {
            background: #d97706;
            color: white;
        }
        
        /* Receipt badge */
        .receipt-badge {
            background: #eef2ff;
            color: #1e40af;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-family: 'Courier New', monospace;
        }
        
        /* Amount text */
        .amount-text {
            font-weight: 700;
            color: #065f46;
            background: #ecfdf5;
            padding: 4px 10px;
            border-radius: 30px;
            display: inline-block;
        }
        
        /* Table row hover */
        .table tbody tr {
            transition: background 0.2s;
        }
    </style>
</body>
</html>