<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSate - Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; font-family: 'Inter', sans-serif; }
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
        .form-control:focus, .form-select:focus { border-color: #0066FF; box-shadow: 0 0 0 0.2rem rgba(0,102,255,0.25); }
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
            <li class="active"><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cog"></i><span>Settings</span></a></li>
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
            <div class="card-header"><h5><i class="fas fa-cog me-2 text-primary"></i> System Settings</h5></div>
            <div class="card-body">
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'TechSate' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Site Email</label>
                            <input type="email" name="site_email" class="form-control" value="{{ $settings['site_email'] ?? 'info@techsate.com' }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="site_phone" class="form-control" value="{{ $settings['site_phone'] ?? '+256 702 082209' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="site_address" class="form-control" value="{{ $settings['site_address'] ?? 'Sky City Building, Kampala' }}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Site Description</label>
                        <textarea name="site_description" class="form-control" rows="3">{{ $settings['site_description'] ?? 'Smart Solutions, Smarter Future' }}</textarea>
                    </div>
                    <hr>
                    <h6 class="mb-3">Social Media Links</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Facebook</label><input type="url" name="facebook_url" class="form-control" value="{{ $settings['facebook_url'] ?? '#' }}"></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Twitter</label><input type="url" name="twitter_url" class="form-control" value="{{ $settings['twitter_url'] ?? '#' }}"></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Instagram</label><input type="url" name="instagram_url" class="form-control" value="{{ $settings['instagram_url'] ?? '#' }}"></div>
                        <div class="col-md-6 mb-3"><label class="form-label">LinkedIn</label><input type="url" name="linkedin_url" class="form-control" value="{{ $settings['linkedin_url'] ?? '#' }}"></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end"><button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Save Settings</button></div>
                </form>
            </div>
        </div>
        <footer class="footer">Copyright © {{ date('Y') }} TechSate. All rights reserved.</footer>
    </div>
    <script>document.getElementById('menuToggle')?.addEventListener('click',function(){document.getElementById('sidebar').classList.toggle('show');});</script>
</body>
</html>