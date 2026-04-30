<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Admin Dashboard</title>
    <meta name="description" content="TechSate Admin Dashboard" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logo-techsate.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f5f7fb;
        }

        /* Sidebar Styles */
        .layout-menu {
            position: fixed;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }

        .app-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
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
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .menu-item.active .menu-link {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            font-weight: 500;
        }

        .menu-icon {
            font-size: 20px;
            width: 24px;
        }

        .menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.15);
            margin: 10px 15px;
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 24px;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item:hover {
            background: #f0f2f5;
        }

        /* Footer */
        .footer {
            background: white;
            padding: 20px;
            border-top: 1px solid #e9ecef;
            border-radius: 16px;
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
            background: #f8f9fa;
        }

        /* Badges */
        .badge-completed {
            background: #d4edda;
            color: #155724;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-progress {
            background: #fff3cd;
            color: #856404;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-planning {
            background: #cce5ff;
            color: #004085;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-new {
            background: #f8d7da;
            color: #721c24;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .badge-read {
            background: #e2e3e5;
            color: #383d41;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Quick Action Buttons */
        .quick-action-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: #f8f9fa;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            margin-bottom: 10px;
        }

        .quick-action-btn:hover {
            background: #0066FF;
            color: white;
            transform: translateX(5px);
        }

        .quick-action-btn i {
            width: 24px;
            font-size: 18px;
        }

        /* Search Box */
        .search-box {
            position: relative;
        }

        .search-box input {
            padding-left: 40px;
            border-radius: 50px;
            border: 1px solid #e0e0e0;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 16px;
            border: none;
        }

        .modal-header {
            border-bottom: 1px solid #e9ecef;
            background: #f8f9fa;
            border-radius: 16px 16px 0 0;
        }

        /* Print Styles */
        @media print {

            .layout-menu,
            .layout-navbar,
            .footer,
            .quick-actions-section,
            .action-buttons {
                display: none;
            }

            .layout-page {
                margin-left: 0;
            }

            .card {
                box-shadow: none;
            }
        }

        /* Responsive Action Buttons */
        .action-buttons {
            gap: 8px;
        }

        .reply-btn,
        .view-btn {
            padding: 6px 12px;
            font-size: 13px;
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .reply-btn:hover,
        .view-btn:hover {
            transform: translateY(-2px);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
                gap: 6px !important;
            }

            .reply-btn,
            .view-btn {
                width: 100%;
                padding: 8px 12px;
                font-size: 12px;
                white-space: nowrap;
            }

            .table td[data-label] {
                display: block;
                width: 100%;
                padding-left: 45% !important;
                position: relative;
            }

            .table td[data-label]:before {
                content: attr(data-label);
                position: absolute;
                left: 12px;
                width: 40%;
                font-weight: 600;
                color: #0066FF;
            }

            .table thead {
                display: none;
            }

            .table tbody tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #e9ecef;
                border-radius: 12px;
                background: white;
            }

            .table tbody td {
                display: block;
                text-align: right;
                border: none;
                padding: 10px 12px;
            }

            .table tbody td:before {
                content: attr(data-label);
                float: left;
                font-weight: 600;
                color: #0066FF;
            }
        }

        /* Badge Styles */
        .badge-new {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-read {
            background: #6c757d;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }

        .badge-replied {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }
    </style>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper">
        <!-- Menu Sidebar -->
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
                    <a href="{{ route('admin.users.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-users"></i>
                        <div>Staff Management</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.receipts.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-receipt"></i>
                        <div>Receipts</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.projects.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-project-diagram"></i>
                        <div>Projects</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.blogs.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-blog"></i>
                        <div>Blog</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.messages.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-envelope"></i>
                        <div>Messages</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.settings.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-cog"></i>
                        <div>Settings</div>
                    </a>
                </li>

                <!-- ============================================= -->
                <!-- SUPER ADMIN ONLY MENU ITEMS (Separate, not under Settings) -->
                <!-- ============================================= -->
                @if(Auth::user()->isSuperAdmin())
                    <div class="menu-divider"></div>
                    <li class="menu-item">
                        <a href="{{ route('admin.backup.index') }}" class="menu-link">
                            <i class="menu-icon fas fa-database"></i>
                            <div>Backup</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('admin.system.index') }}" class="menu-link">
                            <i class="menu-icon fas fa-server"></i>
                            <div>System</div>
                        </a>
                    </li>
                @endif

                <div class="menu-divider"></div>
                <li class="menu-item">
                    <a href="#" class="menu-link"
                        onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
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

                        <div class="search-box d-none d-md-block">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" placeholder="Search..." style="width: 250px;">
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                    <i class="fas fa-bell fs-5 text-dark"></i>
                                    <span class="badge bg-danger rounded-pill"
                                        style="position: absolute; top: 0; right: 0; font-size: 10px;">3</span>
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

                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                                    data-bs-toggle="dropdown">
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
                                    <a class="dropdown-item" href="#"
                                        onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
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
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="mb-2">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                                <p class="mb-0 opacity-75">Here's what's happening with your website today.</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <button class="btn btn-light" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i> Print Report
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Total Visitors</h6>
                                            <h3 class="text-white mb-0">{{ number_format($totalVisitors ?? 12580) }}
                                            </h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-arrow-up me-1"></i> {{ $visitorsGrowth ?? '+12.5%' }}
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
                            <div class="card stat-card"
                                style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Active Users</h6>
                                            <h3 class="text-white mb-0">{{ number_format($activeUsers ?? 0) }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-users me-1"></i> Total:
                                                {{ number_format($totalUsers ?? 0) }}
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
                            <div class="card stat-card"
                                style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Projects</h6>
                                            <h3 class="text-white mb-0">{{ number_format($totalProjects ?? 0) }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-check-circle me-1"></i> {{ $completedProjects ?? 0 }}
                                                completed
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
                            <div class="card stat-card"
                                style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="text-white opacity-75 mb-1">Messages</h6>
                                            <h3 class="text-white mb-0">{{ number_format($totalMessages ?? 0) }}</h3>
                                            <small class="text-white opacity-75">
                                                <i class="fas fa-clock me-1"></i> {{ $newMessages ?? 0 }} unread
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

                    <!-- Recent Projects & Quick Actions Row -->
                    <div class="row g-4">
                        <!-- Recent Projects -->
                        <div class="col-xl-7">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-project-diagram me-2 text-primary"></i> Recent Projects
                                    </h5>
                                    <a href="{{ route('admin.projects.create') }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-plus me-1"></i> New Project
                                    </a>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Project Name</th>
                                                    <th>Client</th>
                                                    <th>Status</th>
                                                    <th>Progress</th>
                                                    <th>Due Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($recentProjects as $project)
                                                    <tr>
                                                        <td><strong>{{ $project->name }}</strong></td>
                                                        <td>{{ $project->client_name }}</td>
                                                        <td>
                                                            @if($project->status == 'Completed')
                                                                <span class="badge-completed">Completed</span>
                                                            @elseif($project->status == 'In Progress')
                                                                <span class="badge-progress">In Progress</span>
                                                            @elseif($project->status == 'Planning')
                                                                <span class="badge-planning">Planning</span>
                                                            @else
                                                                <span class="badge-secondary">On Hold</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div class="progress" style="width: 100px;">
                                                                <div class="progress-bar"
                                                                    style="width: {{ $project->progress }}%"></div>
                                                            </div>
                                                            <small>{{ $project->progress }}%</small>
                                                        </td>
                                                        <td>{{ $project->due_date->format('M d, Y') }}</td>
                                                        <td>
                                                            <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <i class="fas fa-inbox me-2"></i> No projects found.
                                                            <a href="{{ route('admin.projects.create') }}">Create your first
                                                                project</a>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-xl-5">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-bolt me-2 text-primary"></i> Quick Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <a href="{{ route('admin.projects.create') }}"
                                        class="quick-action-btn w-100 text-start">
                                        <i class="fas fa-plus-circle text-primary"></i>
                                        <span>Add New Project</span>
                                        <i class="fas fa-arrow-right ms-auto"></i>
                                    </a>

                                    <a href="{{ route('admin.users.create') }}"
                                        class="quick-action-btn w-100 text-start">
                                        <i class="fas fa-user-plus text-success"></i>
                                        <span>Add New Staff Member</span>
                                        <i class="fas fa-arrow-right ms-auto"></i>
                                    </a>

                                    <a href="{{ route('admin.blogs.create') }}"
                                        class="quick-action-btn w-100 text-start">
                                        <i class="fas fa-blog text-info"></i>
                                        <span>Write Blog Post</span>
                                        <i class="fas fa-arrow-right ms-auto"></i>
                                    </a>

                                    <a href="{{ route('admin.messages.index') }}"
                                        class="quick-action-btn w-100 text-start">
                                        <i class="fas fa-envelope text-warning"></i>
                                        <span>View Messages</span>
                                        <i class="fas fa-arrow-right ms-auto"></i>
                                    </a>

                                    <a href="{{ route('admin.receipts.create') }}"
                                        class="quick-action-btn w-100 text-start">
                                        <i class="fas fa-receipt text-danger"></i>
                                        <span>Generate Receipt</span>
                                        <i class="fas fa-arrow-right ms-auto"></i>
                                    </a>

                                    <a href="{{ url('/') }}" class="quick-action-btn w-100 text-start" target="_blank">
                                        <i class="fas fa-globe text-secondary"></i>
                                        <span>View Website</span>
                                        <i class="fas fa-external-link-alt ms-auto"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Messages -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-envelope me-2 text-primary"></i> Recent Contact Messages
                                    </h5>
                                    <a href="{{ route('admin.messages.index') }}"
                                        class="btn btn-sm btn-outline-primary">
                                        View All
                                    </a>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Subject</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($recentMessages as $message)
                                                    <tr>
                                                        <td data-label="Name"><strong>{{ $message->name }}</strong></td>
                                                        <td data-label="Email">{{ $message->email }}</td>
                                                        <td data-label="Subject">{{ $message->subject }}</td>
                                                        <td data-label="Date">{{ $message->created_at->format('M d, Y') }}
                                                        </td>
                                                        <td data-label="Status">
                                                            @if($message->status == 'New')
                                                                <span class="badge-new">New</span>
                                                            @elseif($message->status == 'Read')
                                                                <span class="badge-read">Read</span>
                                                            @else
                                                                <span class="badge-replied">Replied</span>
                                                            @endif
                                                        </td>
                                                        <td data-label="Action" class="text-center">
                                                            <div
                                                                class="d-flex gap-2 justify-content-center flex-wrap action-buttons">
                                                                @if($message->status == 'New' || $message->status == 'Read')
                                                                    <button
                                                                        onclick="openReplyModal({{ $message->id }}, '{{ addslashes($message->name) }}', '{{ addslashes($message->message) }}')"
                                                                        class="btn btn-sm btn-primary reply-btn">
                                                                        <i class="fas fa-reply me-1"></i> Reply
                                                                    </button>
                                                                @else
                                                                    <a href="{{ route('admin.messages.show', $message->id) }}"
                                                                        class="btn btn-sm btn-outline-secondary view-btn">
                                                                        <i class="fas fa-eye me-1"></i> View
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="text-center py-4">
                                                            <i class="fas fa-inbox me-2"></i> No messages found.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Reply Modal -->
                <div class="modal fade" id="replyModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <i class="fas fa-reply me-2 text-primary"></i> Reply to Message
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Replying to: <strong id="replyToName"></strong></label>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Original Message</label>
                                    <div class="alert alert-light" id="originalMessage"
                                        style="max-height: 150px; overflow-y: auto; background: #f8f9fa;"></div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Your Reply <span class="text-danger">*</span></label>
                                    <textarea id="replyMessage" class="form-control" rows="5"
                                        placeholder="Type your reply here..."></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="sendReply()">
                                    <i class="fas fa-paper-plane me-2"></i> Send Reply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="footer mt-4">
                    <div class="container-fluid">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                            <div>
                                <span>Copyright © {{ date('Y') }} </span>
                                <a href="{{ url('/') }}"
                                    class="text-primary fw-semibold text-decoration-none">TechSate</a>
                                <span>All rights reserved.</span>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <a href="#" class="text-muted text-decoration-none me-3">Terms</a>
                                <a href="#" class="text-muted text-decoration-none me-3">Privacy</a>
                                <a href="#" class="text-muted text-decoration-none">Support</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- New Project Modal -->
    <div class="modal fade" id="newProjectModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle me-2 text-primary"></i> Add New Project
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Enter project name"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client Name <span class="text-danger">*</span></label>
                            <input type="text" name="client_name" class="form-control" placeholder="Enter client name"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client Email</label>
                            <input type="email" name="client_email" class="form-control"
                                placeholder="client@example.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="Planning">Planning</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Completed">Completed</option>
                                <option value="On Hold">On Hold</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Progress (%)</label>
                            <input type="number" name="progress" class="form-control" value="0" min="0" max="100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Project description..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Technologies Used</label>
                            <input type="text" name="technologies" class="form-control"
                                placeholder="e.g., Laravel, Vue.js, MySQL">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Featured Image</label>
                            <input type="file" name="featured_image" class="form-control" accept="image/*">
                            <small class="text-muted">Optional. Recommended size: 800x600px</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- New Blog Post Modal -->
    <div class="modal fade" id="newBlogModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-blog me-2 text-primary"></i> Write New Blog Post
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" placeholder="Enter blog title">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select">
                                <option>Web Design</option>
                                <option>Development</option>
                                <option>Security</option>
                                <option>Digital Marketing</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" rows="6"
                                placeholder="Write your blog content here..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Featured Image</label>
                            <input type="file" class="form-control">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Save Draft</button>
                    <button type="button" class="btn btn-primary">Publish</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages Modal -->
    <div class="modal fade" id="messagesModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-envelope me-2 text-primary"></i> All Messages
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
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
                                    <td>Web Development</td>
                                    <td>Dec 10, 2024</td>
                                    <td><span class="badge-new">New</span></td>
                                </tr>
                                <tr>
                                    <td>Sarah Namutebi</td>
                                    <td>sarah@namutebi.com</td>
                                    <td>Cybersecurity</td>
                                    <td>Dec 9, 2024</td>
                                    <td><span class="badge-read">Read</span></td>
                                </tr>
                                <tr>
                                    <td>James Okello</td>
                                    <td>james@okello.com</td>
                                    <td>Digital Marketing</td>
                                    <td>Dec 8, 2024</td>
                                    <td><span class="badge-new">New</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // Menu Toggle
        document.getElementById('menuToggle')?.addEventListener('click', function () {
            document.body.classList.toggle('menu-open');
        });

        $(document).ready(function () {
            // Only initialize DataTables for tables that have the 'data-table' class
            $('.data-table').DataTable({
                responsive: true,
                pageLength: 10,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries"
                }
            });
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (event) {
            if (window.innerWidth <= 1199) {
                const sidebar = document.querySelector('.layout-menu');
                const toggleBtn = document.getElementById('menuToggle');
                if (sidebar && !sidebar.contains(event.target) && !toggleBtn?.contains(event.target)) {
                    document.body.classList.remove('menu-open');
                }
            }
        });

        let currentMessageId = null;

        function openReplyModal(id, name, message) {
            currentMessageId = id;
            document.getElementById('replyToName').innerText = name;
            document.getElementById('originalMessage').innerText = message;
            document.getElementById('replyMessage').value = '';
            new bootstrap.Modal(document.getElementById('replyModal')).show();
        }

        function sendReply() {
            const reply = document.getElementById('replyMessage').value.trim();

            if (!reply) {
                Swal.fire({
                    icon: 'error',
                    title: 'Empty Reply',
                    text: 'Please enter a reply message.',
                    confirmButtonColor: '#0066FF'
                });
                return;
            }

            $.ajax({
                url: '{{ url("admin/messages") }}/' + currentMessageId + '/reply',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    reply: reply
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reply Sent!',
                        text: 'Your reply has been sent successfully.',
                        confirmButtonColor: '#0066FF'
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to send reply. Please try again.',
                        confirmButtonColor: '#0066FF'
                    });
                }
            });
        }
    </script>
</body>

</html>