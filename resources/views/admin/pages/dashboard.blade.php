<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Admin Dashboard</title>
    <meta name="description" content="TechSate Admin Dashboard" />
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('img/techsate_logo.png') }}" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: #f5f7fb;
        }
        
        /* Sidebar Styles - BLUE THEME */
        .layout-menu {
            position: fixed;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .app-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        
        .app-brand-link {
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .app-brand-logo img {
            height: 40px;
            filter: brightness(0) invert(1);
        }
        
        .app-brand-text {
            font-size: 20px;
            font-weight: 700;
            color: white;
        }
        
        .menu-inner {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }
        
        .menu-item {
            margin: 5px 15px;
        }
        
        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .menu-link:hover {
            background: rgba(255,255,255,0.15);
            color: white;
        }
        
        .menu-item.active .menu-link {
            background: rgba(255,255,255,0.25);
            color: white;
            font-weight: 500;
        }
        
        .menu-icon {
            font-size: 20px;
            width: 24px;
        }
        
        /* Layout Page */
        .layout-page {
            margin-left: 260px;
            min-height: 100vh;
        }
        
        /* Navbar */
        .layout-navbar {
            background: white;
            padding: 12px 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .navbar-nav-right {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
        }
        
        .stat-card .card-icon {
            font-size: 48px;
            opacity: 0.3;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
        }
        
        /* Avatar */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #0066FF;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        /* Responsive */
        @media (max-width: 1199px) {
            .layout-menu {
                transform: translateX(-100%);
            }
            .layout-page {
                margin-left: 0;
            }
            .menu-open .layout-menu {
                transform: translateX(0);
            }
        }
        
        /* Progress Bar */
        .progress {
            height: 8px;
            border-radius: 10px;
            background: #e9ecef;
        }
        
        .progress-bar {
            background: #0066FF;
            border-radius: 10px;
        }
        
        /* Dropdown */
        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .dropdown-item:hover {
            background: #f0f2f5;
        }
        
        /* Footer */
        .footer {
            background: white;
            padding: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 24px;
        }
        
        /* Table */
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
        
        /* Badge */
        .badge-active {
            background: #d4edda;
            color: #155724;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .badge-inactive {
            background: #f8d7da;
            color: #721c24;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        /* Menu Divider */
        .menu-divider {
            height: 1px;
            background: rgba(255,255,255,0.15);
            margin: 10px 15px;
        }
    </style>
</head>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper">
        <!-- Menu Sidebar - BLUE THEME -->
        <aside class="layout-menu">
            <div class="app-brand">
                <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
                    <div class="app-brand-logo">
                        <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo">
                    </div>
                    <span class="app-brand-text">TechSate</span>
                </a>
            </div>
            
            <ul class="menu-inner">
                <li class="menu-item active">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link">
                        <i class="menu-icon fas fa-tachometer-alt"></i>
                        <div>Dashboard</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="menu-icon fas fa-users"></i>
                        <div>Users</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="menu-icon fas fa-project-diagram"></i>
                        <div>Projects</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="menu-icon fas fa-blog"></i>
                        <div>Blog</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="menu-icon fas fa-envelope"></i>
                        <div>Messages</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="menu-icon fas fa-cog"></i>
                        <div>Settings</div>
                    </a>
                </li>
                
                <div class="menu-divider"></div>
                
                <li class="menu-item">
                    <a href="#" class="menu-link" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                        <i class="menu-icon fas fa-sign-out-alt"></i>
                        <div>Logout</div>
                    </a>
                    <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </aside>
        
        <!-- Layout container -->
        <div class="layout-page">
            <!-- Navbar -->
            <nav class="layout-navbar">
                <div class="container-fluid">
                    <div class="navbar-nav-right">
                        <div>
                            <button class="btn btn-link text-dark menu-toggle-btn" id="menuToggle">
                                <i class="fas fa-bars fs-5"></i>
                            </button>
                        </div>
                        
                        <div class="d-flex align-items-center gap-3">
                            <!-- Notifications -->
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="fas fa-bell fs-5 text-dark"></i>
                                    <span class="badge bg-danger rounded-pill" style="position: absolute; top: 0; right: 0; font-size: 10px;">3</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <h6 class="dropdown-header">Notifications</h6>
                                    <a class="dropdown-item" href="#">
                                        <small>New message from a client</small>
                                        <br>
                                        <small class="text-muted">5 min ago</small>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#">
                                        <small>Project completed</small>
                                        <br>
                                        <small class="text-muted">1 hour ago</small>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-center" href="#">View all</a>
                                </div>
                            </div>
                            
                            <!-- User Menu -->
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                    <div class="avatar">
                                        <span>{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    </div>
                                    <span class="d-none d-md-block">{{ Auth::user()->name }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-user me-2"></i> My Profile
                                    </a>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-cog me-2"></i> Settings
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="{{ route('admin.logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Content wrapper -->
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y p-4">
                    
                    <!-- Welcome Banner -->
                    <div class="welcome-banner">
                        <h3 class="mb-2">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                        <p class="mb-0 opacity-75">Here's what's happening with your website today.</p>
                    </div>
                    
                    <!-- Stats Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Total Visitors</h6>
                                            <h3 class="text-white mb-0">{{ number_format($totalVisitors ?? 12580) }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-arrow-up me-1"></i> +12.5%
                                            </small>
                                        </div>
                                        <div class="card-icon">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card stat-card" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Active Users</h6>
                                            <h3 class="text-white mb-0">{{ number_format($activeUsers ?? 8420) }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-arrow-up me-1"></i> +8.2%
                                            </small>
                                        </div>
                                        <div class="card-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Projects</h6>
                                            <h3 class="text-white mb-0">{{ $totalProjects ?? 24 }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-check-circle me-1"></i> 6 new
                                            </small>
                                        </div>
                                        <div class="card-icon">
                                            <i class="fas fa-project-diagram"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="card stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Messages</h6>
                                            <h3 class="text-white mb-0">{{ $messagesCount ?? 156 }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-clock me-1"></i> 12 unread
                                            </small>
                                        </div>
                                        <div class="card-icon">
                                            <i class="fas fa-envelope"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity -->
                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Recent Projects</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Project Name</th>
                                                    <th>Client</th>
                                                    <th>Status</th>
                                                    <th>Progress</th>
                                                    <th>Due Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>E-Commerce Platform</td>
                                                    <td>Mukasa Enterprises</td>
                                                    <td><span class="badge-active">Completed</span></td>
                                                    <td>
                                                        <div class="progress" style="width: 100px;">
                                                            <div class="progress-bar" style="width: 100%"></div>
                                                        </div>
                                                    </td>
                                                    <td>Dec 15, 2024</td>
                                                </tr>
                                                <tr>
                                                    <td>Banking Security System</td>
                                                    <td>Uganda Bank</td>
                                                    <td><span class="badge-active">In Progress</span></td>
                                                    <td>
                                                        <div class="progress" style="width: 100px;">
                                                            <div class="progress-bar" style="width: 75%"></div>
                                                        </div>
                                                    </td>
                                                    <td>Jan 20, 2025</td>
                                                </tr>
                                                <tr>
                                                    <td>Mobile Banking App</td>
                                                    <td>FinTech Solutions</td>
                                                    <td><span class="badge-active">In Progress</span></td>
                                                    <td>
                                                        <div class="progress" style="width: 100px;">
                                                            <div class="progress-bar" style="width: 60%"></div>
                                                        </div>
                                                    </td>
                                                    <td>Feb 10, 2025</td>
                                                </tr>
                                                <tr>
                                                    <td>Healthcare Portal</td>
                                                    <td>MediCare Uganda</td>
                                                    <td><span class="badge-active">Completed</span></td>
                                                    <td>
                                                        <div class="progress" style="width: 100px;">
                                                            <div class="progress-bar" style="width: 100%"></div>
                                                        </div>
                                                    </td>
                                                    <td>Nov 30, 2024</td>
                                                </tr>
                                                <tr>
                                                    <td>CRM Software</td>
                                                    <td>TechStart Inc.</td>
                                                    <td><span class="badge-active">Planning</span></td>
                                                    <td>
                                                        <div class="progress" style="width: 100px;">
                                                            <div class="progress-bar" style="width: 25%"></div>
                                                        </div>
                                                    </td>
                                                    <td>Mar 5, 2025</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-3">
                                        <a href="#" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Add New Project
                                        </a>
                                        <a href="#" class="btn btn-outline-primary">
                                            <i class="fas fa-user-plus me-2"></i> Add New User
                                        </a>
                                        <a href="#" class="btn btn-outline-primary">
                                            <i class="fas fa-blog me-2"></i> Write Blog Post
                                        </a>
                                        <a href="#" class="btn btn-outline-primary">
                                            <i class="fas fa-envelope me-2"></i> View Messages
                                        </a>
                                        <hr>
                                        <a href="{{ url('/') }}" class="btn btn-secondary" target="_blank">
                                            <i class="fas fa-eye me-2"></i> View Website
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Messages -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Recent Contact Messages</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Subject</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>John Mukasa</td>
                                                    <td>john@mukasa.com</td>
                                                    <td>Web Development Inquiry</td>
                                                    <td>Dec 10, 2024</td>
                                                    <td><span class="badge-active">New</span></td>
                                                </tr>
                                                <tr>
                                                    <td>Sarah Namutebi</td>
                                                    <td>sarah@namutebi.com</td>
                                                    <td>Cybersecurity Consultation</td>
                                                    <td>Dec 9, 2024</td>
                                                    <td><span class="badge-active">Read</span></td>
                                                </tr>
                                                <tr>
                                                    <td>James Okello</td>
                                                    <td>james@okello.com</td>
                                                    <td>Digital Marketing Quote</td>
                                                    <td>Dec 8, 2024</td>
                                                    <td><span class="badge-active">New</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <!-- Footer -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <div>
                                <span>Copyright © {{ date('Y') }} </span>
                                <a href="{{ url('/') }}" class="text-primary fw-semibold">TechSate</a>
                                <span>All rights reserved.</span>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="#" class="text-muted me-3">Terms</a>
                                <a href="#" class="text-muted me-3">Privacy</a>
                                <a href="#" class="text-muted">Support</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Menu Toggle Script -->
    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.body.classList.toggle('menu-open');
        });
    </script>
</body>
</html>