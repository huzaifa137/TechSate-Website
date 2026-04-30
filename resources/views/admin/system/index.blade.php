<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - System Information</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f5f7fb; }
        .sidebar { position: fixed; left: 0; top: 0; width: 260px; height: 100vh; background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%); color: white; transition: all 0.3s; z-index: 1000; overflow-y: auto; }
        .sidebar-header { padding: 25px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.15); }
        .sidebar-header img { height: 45px; margin-bottom: 10px; }
        .sidebar-header h4 { font-size: 18px; font-weight: 700; margin: 0; }
        .sidebar-menu { list-style: none; padding: 20px 0; margin: 0; }
        .sidebar-menu li { margin: 5px 15px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 12px; color: rgba(255,255,255,0.85); text-decoration: none; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu li.active a { background: rgba(255,255,255,0.2); color: white; }
        .sidebar-menu i { width: 22px; font-size: 18px; }
        .main-content { margin-left: 260px; padding: 20px; transition: all 0.3s; }
        .navbar-custom { background: white; border-radius: 16px; padding: 12px 24px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card { border: none; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .btn-primary { background: #0066FF; border: none; }
        .btn-primary:hover { background: #0052CC; }
        .info-row { display: flex; padding: 10px; border-bottom: 1px solid #e9ecef; }
        .info-label { width: 200px; font-weight: 600; color: #495057; }
        .info-value { flex: 1; color: #333; }
        .stat-card-small { background: white; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-number { font-size: 28px; font-weight: 700; color: #0066FF; }
        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } .sidebar.show { transform: translateX(0); } .menu-toggle { display: block; } }
        @media (min-width: 993px) { .menu-toggle { display: none; } }
        .footer { background: white; border-radius: 16px; padding: 20px; text-align: center; color: #666; margin-top: 24px; }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header"><img src="{{ asset('img/techsate_logo.png') }}" alt="Logo"><h4>TechSate</h4></div>
        <ul class="sidebar-menu">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
            <li><a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i><span>Staff Management</span></a></li>
            <li><a href="{{ route('admin.receipts.index') }}"><i class="fas fa-receipt"></i><span>Receipts</span></a></li>
            <li><a href="{{ route('admin.projects.index') }}"><i class="fas fa-project-diagram"></i><span>Projects</span></a></li>
            <li><a href="{{ route('admin.blogs.index') }}"><i class="fas fa-blog"></i><span>Blog</span></a></li>
            <li><a href="{{ route('admin.messages.index') }}"><i class="fas fa-envelope"></i><span>Messages</span></a></li>
            <li><a href="{{ route('admin.backup.index') }}"><i class="fas fa-database"></i><span>Backup</span></a></li>
            <li class="active"><a href="{{ route('admin.system.index') }}"><i class="fas fa-server"></i><span>System</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
    </div>

    <div class="main-content">
        <nav class="navbar-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div><button class="btn btn-link text-dark menu-toggle" id="menuToggle"><i class="fas fa-bars fs-4"></i></button></div>
                <div class="d-flex align-items-center gap-3"><div class="dropdown"><a href="#" class="text-dark" data-bs-toggle="dropdown"><i class="fas fa-bell fs-5"></i></a></div><div class="dropdown"><a href="#" class="d-flex align-items-center gap-2 text-dark text-decoration-none" data-bs-toggle="dropdown"><div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px"><span>{{ substr(Auth::user()->name,0,1) }}</span></div><span>{{ Auth::user()->name }}</span></a></div></div>
            </div>
        </nav>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header"><h5><i class="fas fa-server me-2 text-primary"></i> System Information</h5></div>
                    <div class="card-body">
                        <div class="info-row"><div class="info-label">Laravel Version:</div><div class="info-value">{{ $systemInfo['laravel_version'] }}</div></div>
                        <div class="info-row"><div class="info-label">PHP Version:</div><div class="info-value">{{ $systemInfo['php_version'] }}</div></div>
                        <div class="info-row"><div class="info-label">Server Software:</div><div class="info-value">{{ $systemInfo['server_software'] }}</div></div>
                        <div class="info-row"><div class="info-label">Database:</div><div class="info-value">{{ $systemInfo['database'] }}</div></div>
                        <div class="info-row"><div class="info-label">Environment:</div><div class="info-value">{{ $systemInfo['environment'] }}</div></div>
                        <div class="info-row"><div class="info-label">Debug Mode:</div><div class="info-value">{{ $systemInfo['debug_mode'] }}</div></div>
                        <div class="info-row"><div class="info-label">Timezone:</div><div class="info-value">{{ $systemInfo['timezone'] }}</div></div>
                        <div class="info-row"><div class="info-label">Server Time:</div><div class="info-value">{{ $systemInfo['server_time'] }}</div></div>
                        <div class="info-row"><div class="info-label">Cache Driver:</div><div class="info-value">{{ $cacheInfo['cache_driver'] }}</div></div>
                        <div class="info-row"><div class="info-label">Session Driver:</div><div class="info-value">{{ $cacheInfo['session_driver'] }}</div></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header"><h5><i class="fas fa-chart-bar me-2 text-primary"></i> Quick Stats</h5></div>
                    <div class="card-body">
                        <div class="stat-card-small mb-3"><div class="stat-number">{{ $stats['total_users'] }}</div><div>Total Users</div></div>
                        <div class="stat-card-small mb-3"><div class="stat-number">{{ $stats['total_projects'] }}</div><div>Total Projects</div></div>
                        <div class="stat-card-small mb-3"><div class="stat-number">{{ $stats['total_messages'] }}</div><div>Total Messages</div></div>
                        <div class="stat-card-small"><div class="stat-number">{{ $stats['active_users'] }}</div><div>Active Users</div></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-tools me-2 text-primary"></i> System Tools</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.system.clear-cache') }}" class="btn btn-outline-primary w-100" onclick="return confirm('Clear all cache? This will clear application cache.')">
                            <i class="fas fa-trash-alt me-2"></i> Clear Cache
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.system.optimize') }}" class="btn btn-outline-success w-100" onclick="return confirm('Optimize application? This may take a moment.')">
                            <i class="fas fa-rocket me-2"></i> Optimize
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ route('admin.system.logs') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-history me-2"></i> View System Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header"><h5><i class="fas fa-history me-2 text-primary"></i> Recent Activity</h5></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Action</th><th>Description</th><th>IP Address</th><th>Time</th></tr></thead>
                        <tbody>
                            @foreach($recentLogs as $log)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $log->action }}</span></td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->ip_address }}</td>
                                <td>{{ $log->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <footer class="footer">Copyright © {{ date('Y') }} TechSate. All rights reserved.</footer>
    </div>
    <script>document.getElementById('menuToggle')?.addEventListener('click',function(){document.getElementById('sidebar').classList.toggle('show');});</script>
</body>
</html>