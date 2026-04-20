<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSate - View Message</title>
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
        .message-box { background: #f8f9fa; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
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
            <li class="active"><a href="{{ route('admin.messages.index') }}"><i class="fas fa-envelope"></i><span>Messages</span></a></li>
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
            <div class="card-header"><h5><i class="fas fa-envelope me-2 text-primary"></i> Message Details</h5></div>
            <div class="card-body">
                <div class="message-box">
                    <div class="row mb-3"><div class="col-md-3 fw-bold">From:</div><div class="col-md-9">{{ $message->name }} ({{ $message->email }})</div></div>
                    <div class="row mb-3"><div class="col-md-3 fw-bold">Subject:</div><div class="col-md-9">{{ $message->subject }}</div></div>
                    <div class="row mb-3"><div class="col-md-3 fw-bold">Date:</div><div class="col-md-9">{{ $message->created_at->format('F d, Y h:i A') }}</div></div>
                    <div class="row mb-3"><div class="col-md-3 fw-bold">Message:</div><div class="col-md-9">{{ nl2br(e($message->message)) }}</div></div>
                    @if($message->phone)<div class="row mb-3"><div class="col-md-3 fw-bold">Phone:</div><div class="col-md-9">{{ $message->phone }}</div></div>@endif
                </div>

                @if($message->admin_reply)
                <div class="message-box" style="background: #e6f4ea;">
                    <div class="row mb-3"><div class="col-md-3 fw-bold">Your Reply:</div><div class="col-md-9">{{ nl2br(e($message->admin_reply)) }}</div></div>
                    <div class="row"><div class="col-md-3 fw-bold">Replied on:</div><div class="col-md-9">{{ $message->replied_at ? $message->replied_at->format('F d, Y h:i A') : 'N/A' }}</div></div>
                </div>
                @else
                <div class="card mt-3">
                    <div class="card-header"><strong>Reply to this message</strong></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.messages.reply', $message->id) }}">
                            @csrf
                            <textarea name="reply" class="form-control" rows="5" placeholder="Type your reply here..." required></textarea>
                            <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i> Send Reply</button></div>
                        </form>
                    </div>
                </div>
                @endif

                <div class="mt-3"><a href="{{ route('admin.messages.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i> Back to Messages</a></div>
            </div>
        </div>
        <footer class="footer">Copyright © {{ date('Y') }} TechSate. All rights reserved.</footer>
    </div>
    <script>document.getElementById('menuToggle')?.addEventListener('click',function(){document.getElementById('sidebar').classList.toggle('show');});</script>
</body>
</html>