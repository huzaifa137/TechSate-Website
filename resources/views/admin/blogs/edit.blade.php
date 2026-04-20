<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSate - Edit Blog Post</title>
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
            <li class="active"><a href="{{ route('admin.blogs.index') }}"><i class="fas fa-blog"></i><span>Blog</span></a></li>
            <li><a href="{{ route('admin.messages.index') }}"><i class="fas fa-envelope"></i><span>Messages</span></a></li>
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

        <div class="card">
            <div class="card-header"><h5><i class="fas fa-edit me-2 text-primary"></i> Edit Blog Post: {{ $blog->title }}</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.blogs.update', $blog->id) }}">
                    @csrf @method('PUT')
                    <div class="mb-3"><label class="form-label">Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-control" value="{{ $blog->title }}" required></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label">Category</label><select name="category" class="form-select"><option value="Web Design" {{ $blog->category=='Web Design'?'selected':'' }}>Web Design</option><option value="Development" {{ $blog->category=='Development'?'selected':'' }}>Development</option><option value="Security" {{ $blog->category=='Security'?'selected':'' }}>Security</option><option value="Digital Marketing" {{ $blog->category=='Digital Marketing'?'selected':'' }}>Digital Marketing</option><option value="IT News" {{ $blog->category=='IT News'?'selected':'' }}>IT News</option></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="Draft" {{ $blog->status=='Draft'?'selected':'' }}>Draft</option><option value="Published" {{ $blog->status=='Published'?'selected':'' }}>Published</option></select></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Excerpt</label><textarea name="excerpt" class="form-control" rows="2">{{ $blog->excerpt }}</textarea></div>
                    <div class="mb-3"><label class="form-label">Content <span class="text-danger">*</span></label><textarea name="content" class="form-control" rows="10" required>{{ $blog->content }}</textarea></div>
                    <hr>
                    <div class="d-flex justify-content-end gap-2"><a href="{{ route('admin.blogs.index') }}" class="btn btn-secondary">Cancel</a><button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Update Post</button></div>
                </form>
            </div>
        </div>
        <footer class="footer">Copyright © {{ date('Y') }} TechSate. All rights reserved.</footer>
    </div>
    <script>document.getElementById('menuToggle')?.addEventListener('click',function(){document.getElementById('sidebar').classList.toggle('show');});</script>
</body>
</html>