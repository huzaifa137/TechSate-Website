<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Manage Staff</title>
    <meta name="description" content="TechSate Staff Management" />
    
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
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .app-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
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
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .menu-link:hover {
            background: rgba(0,102,255,0.2);
            color: white;
        }
        
        .menu-item.active .menu-link {
            background: #0066FF;
            color: white;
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
        
        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .btn-primary {
            background: #0066FF;
            border: none;
            padding: 10px 20px;
        }
        
        .btn-primary:hover {
            background: #0052CC;
        }
        
        .btn-outline-primary {
            border-color: #0066FF;
            color: #0066FF;
        }
        
        .btn-outline-primary:hover {
            background: #0066FF;
            border-color: #0066FF;
        }
        
        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .nav-pills .nav-link.active {
            background-color: #0066FF;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0066FF;
            box-shadow: 0 0 0 0.2rem rgba(0,102,255,0.25);
        }
        
        /* Footer */
        .footer {
            background: white;
            padding: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        @media (max-width: 1199px) {
            .layout-menu {
                transform: translateX(-100%);
            }
            .layout-page {
                margin-left: 0;
            }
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
                <li class="menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link">
                        <i class="menu-icon fas fa-tachometer-alt"></i>
                        <div>Dashboard</div>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="#" class="menu-link">
                        <i class="menu-icon fas fa-users"></i>
                        <div>Staff Management</div>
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
                <li class="menu-divider my-2"></li>
                <li class="menu-item">
                    <a href="#" class="menu-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="menu-icon fas fa-sign-out-alt"></i>
                        <div>Logout</div>
                    </a>
                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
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
                    <div class="d-flex justify-content-between align-items-center w-100">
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
                                        <small>New staff member registered</small>
                                        <br>
                                        <small class="text-muted">5 min ago</small>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#">
                                        <small>Project update available</small>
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
                                    <div class="avatar-sm" style="width: 40px; height: 40px; background: #0066FF; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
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
                                    <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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
                    
                    <!-- Page Header -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-1">Staff Management</h4>
                            <p class="text-muted mb-0">Manage company staff members, their roles, and permissions</p>
                        </div>
                        <a href="#" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Add New Staff
                        </a>
                    </div>
                    
                    <!-- Staff Table -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">All Staff Members</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Username</th>
                                            <th>Phone</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Joined</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="avatar-sm" style="width: 35px; height: 35px; background: #e9ecef; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                                        <span>{{ substr($user->name, 0, 1) }}</span>
                                                    </div>
                                                    {{ $user->name }}
                                                </div>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->username ?? '-' }}</td>
                                            <td>{{ $user->phone ?? '-' }}</td>
                                            <td>
                                                @if($user->isSuperAdmin())
                                                    <span class="badge bg-danger">Super Admin</span>
                                                @elseif($user->isAdmin())
                                                    <span class="badge bg-primary">Admin</span>
                                                @else
                                                    <span class="badge bg-secondary">Staff</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($user->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Add/Edit Staff Form -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Add New Staff Member</h5>
                        </div>
                        <div class="card-body">
                            <form id="staffForm" method="POST" action="{{ route('admin.users.store') }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Username <span class="text-danger">*</span></label>
                                        <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" name="phone" class="form-control" placeholder="Enter phone number">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                                        <small class="text-muted">Minimum 8 characters with 1 uppercase, 1 lowercase, and 1 number</small>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Role <span class="text-danger">*</span></label>
                                        <select name="role" class="form-select" required>
                                            <option value="">Select Role</option>
                                            <option value="1">Super Admin</option>
                                            <option value="2">Admin</option>
                                            <option value="3">Staff</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="is_active" class="form-select">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="reset" class="btn btn-secondary">Cancel</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i> Save Staff Member
                                    </button>
                                </div>
                            </form>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Menu Toggle Script -->
    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.body.classList.toggle('menu-open');
        });
    </script>
</body>
</html>