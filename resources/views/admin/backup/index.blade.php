<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Backup Management</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f5f7fb; }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
            overflow-y: auto;
        }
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
        .badge-completed { background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .badge-pending { background: #ffc107; color: #856404; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .badge-failed { background: #dc3545; color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; }
        .table th { font-weight: 600; background: #f8f9fa; }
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
            <li><a href="{{ route('admin.backup.index') }}" class="active"><i class="fas fa-database"></i><span>Backup</span></a></li>
            <li><a href="{{ route('admin.system.index') }}"><i class="fas fa-server"></i><span>System</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
    </div>

    <div class="main-content">
        <nav class="navbar-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div><button class="btn btn-link text-dark menu-toggle" id="menuToggle"><i class="fas fa-bars fs-4"></i></button></div>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown"><a href="#" class="text-dark" data-bs-toggle="dropdown"><i class="fas fa-bell fs-5"></i></a></div>
                    <div class="dropdown"><a href="#" class="d-flex align-items-center gap-2 text-dark text-decoration-none" data-bs-toggle="dropdown"><div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width:40px;height:40px"><span>{{ substr(Auth::user()->name,0,1) }}</span></div><span>{{ Auth::user()->name }}</span></a></div>
                </div>
            </div>
        </nav>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-database me-2 text-primary"></i> Backup Management</h5>
                <a href="{{ route('admin.backup.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Create Backup</a>
            </div>
            <div class="card-body">
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                
                <div class="row mb-4">
                    <div class="col-md-4"><div class="alert alert-info">Total Backups: {{ $stats['total'] }}</div></div>
                    <div class="col-md-4"><div class="alert alert-success">Database Backups: {{ $stats['database'] }}</div></div>
                    <div class="col-md-4"><div class="alert alert-primary">Full Backups: {{ $stats['full'] }}</div></div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Type</th><th>Size</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            @forelse($backups as $backup)
                            <tr>
                                <td>{{ $backup->id }}</td>
                                <td><strong>{{ $backup->name }}</strong><br><small class="text-muted">{{ $backup->description }}</small></td>
                                <td><span class="badge bg-info">{{ ucfirst($backup->type) }}</span></td>
                                <td>{{ $backup->file_size ?? 'N/A' }}</td>
                                <td>@if($backup->status=='completed')<span class="badge-completed">Completed</span>@elseif($backup->status=='pending')<span class="badge-pending">Pending</span>@else<span class="badge-failed">Failed</span>@endif</td>
                                <td>{{ $backup->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.backup.download', $backup->id) }}" class="btn btn-sm btn-outline-success"><i class="fas fa-download"></i></a>
                                    <button onclick="if(confirm('Delete this backup?')) document.getElementById('delete-form-{{ $backup->id }}').submit()" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    <form id="delete-form-{{ $backup->id }}" action="{{ route('admin.backup.destroy', $backup->id) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center">No backups found. <a href="{{ route('admin.backup.create') }}">Create your first backup</a></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $backups->links() }}
            </div>
        </div>
        <footer class="footer">Copyright © {{ date('Y') }} TechSate. All rights reserved.</footer>
    </div>
    <script>document.getElementById('menuToggle')?.addEventListener('click',function(){document.getElementById('sidebar').classList.toggle('show');});</script>
</body>
</html>