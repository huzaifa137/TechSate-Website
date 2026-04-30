<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Projects Management | Complete Admin Panel</title>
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
    
    /* ========== PERSISTENT SIDEBAR (FULL MENU - NEVER DISAPPEARS) ========== */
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
        padding: 20px 28px; 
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
    
    /* Cards & Buttons */
    .card { 
        border: none; 
        border-radius: 24px; 
        box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 28px;
    }
    .card-header {
        background: white;
        border-bottom: 1px solid #eef2f6;
        padding: 1.25rem 1.5rem;
        border-radius: 24px 24px 0 0;
        font-weight: 600;
    }
    .btn-primary { 
        background: #0066FF; 
        border: none;
        border-radius: 40px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-primary:hover { 
        background: #0052CC;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0,102,255,0.3);
    }
    .btn-outline-primary {
        border-radius: 40px;
        border-color: #0066FF;
        color: #0066FF;
    }
    .btn-outline-primary:hover {
        background: #0066FF;
        border-color: #0066FF;
    }
    .btn-outline-danger {
        border-radius: 40px;
    }
    
    /* Badges & Progress */
    .badge-completed { 
        background: #d4edda; 
        color: #155724; 
        padding: 6px 14px; 
        border-radius: 30px; 
        font-size: 12px; 
        font-weight: 600;
        display: inline-block;
    }
    .badge-progress { 
        background: #fff3cd; 
        color: #856404; 
        padding: 6px 14px; 
        border-radius: 30px; 
        font-size: 12px; 
        font-weight: 600;
    }
    .badge-planning { 
        background: #cce5ff; 
        color: #004085; 
        padding: 6px 14px; 
        border-radius: 30px; 
        font-size: 12px; 
        font-weight: 600;
    }
    .badge-hold {
        background: #f8d7da;
        color: #721c24;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }
    .progress { 
        height: 8px; 
        border-radius: 10px; 
        background: #e9ecef; 
        width: 100px;
    }
    .progress-bar { 
        background: #0066FF; 
        border-radius: 10px; 
    }
    .table {
        margin-bottom: 0;
    }
    .table th { 
        font-weight: 600; 
        background: #f8f9fa;
        border-top: none;
        padding: 1rem 0.75rem;
    }
    .table td {
        vertical-align: middle;
        padding: 1rem 0.75rem;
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
    
    /* Responsive */
    @media (max-width: 992px) { 
        .sidebar { 
            transform: translateX(-100%); 
        } 
        .main-content { 
            margin-left: 0; 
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
    
    /* Action buttons group */
    .action-btns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .action-btns .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    /* Search box */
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
            <li><a href="{{ route('admin.receipts.index') }}"><i class="fas fa-receipt"></i><span>Receipts</span></a></li>
            <li class="active"><a href="{{ route('admin.projects.index') }}"><i class="fas fa-project-diagram"></i><span>Projects</span></a></li>
            <li><a href="{{ route('admin.blogs.index') }}"><i class="fas fa-blog"></i><span>Blog</span></a></li>
            <li><a href="{{ route('admin.messages.index') }}"><i class="fas fa-envelope"></i><span>Messages</span></a></li>
            <li><a href="{{ route('admin.settings.index') }}"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            
            <!-- Extra menu items for consistency (Backup & System) - always visible -->
            <div class="menu-divider"></div>
            <li><a href="{{ route('admin.backup.index') }}"><i class="fas fa-database"></i><span>Backup</span></a></li>
            <li><a href="{{ route('admin.system.index') }}"><i class="fas fa-server"></i><span>System</span></a></li>
            
            <div class="menu-divider"></div>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
    </div>

    <!-- Main Content Area -->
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
                    <input type="text" id="tableSearch" class="form-control" placeholder="Search projects...">
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <a href="#" class="text-dark position-relative" data-bs-toggle="dropdown">
                            <i class="fas fa-bell fs-5"></i>
                            <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 10px;">3</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2">
                            <h6 class="dropdown-header fw-semibold">Notifications</h6>
                            <a class="dropdown-item" href="#"><small>📋 New project assigned</small><br><small class="text-muted">5 min ago</small></a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#"><small>✅ Project completed: SMASA</small><br><small class="text-muted">1 hour ago</small></a>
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

        <!-- Projects Management Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h5 class="mb-0"><i class="fas fa-project-diagram me-2 text-primary"></i> Projects Management</h5>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add New Project
                </a>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                    <div class="alert alert-success m-3">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger m-3">{{ session('error') }}</div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="projectsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Project Name</th>
                                <th>Client</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Due Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projects as $project)
                            <tr>
                                <td data-label="ID">{{ $project->id }}</td>
                                <td data-label="Project Name"><strong>{{ $project->name }}</strong></td>
                                <td data-label="Client">{{ $project->client_name }}</td>
                                <td data-label="Status">
                                    @if($project->status == 'Completed')
                                        <span class="badge-completed"><i class="fas fa-check-circle me-1"></i> Completed</span>
                                    @elseif($project->status == 'In Progress')
                                        <span class="badge-progress"><i class="fas fa-spinner me-1"></i> In Progress</span>
                                    @elseif($project->status == 'Planning')
                                        <span class="badge-planning"><i class="fas fa-clock me-1"></i> Planning</span>
                                    @else
                                        <span class="badge-hold"><i class="fas fa-pause me-1"></i> On Hold</span>
                                    @endif
                                </td>
                                <td data-label="Progress">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress"><div class="progress-bar" style="width: {{ $project->progress }}%"></div></div>
                                        <small class="fw-semibold">{{ $project->progress }}%</small>
                                    </div>
                                </td>
                                <td data-label="Due Date">{{ $project->due_date->format('M d, Y') }}</td>
                                <td data-label="Actions">
                                    <div class="action-btns">
                                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                        <button onclick="confirmDelete({{ $project->id }}, '{{ addslashes($project->name) }}')" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash me-1"></i> Delete
                                        </button>
                                        <form id="delete-form-{{ $project->id }}" action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-none">
                                            @csrf @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                                    <h6>No projects found</h6>
                                    <a href="{{ route('admin.projects.create') }}" class="btn btn-sm btn-primary mt-2">Create your first project</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end p-3">
                    {{ $projects->links() ?? '' }}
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    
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
        
        // SweetAlert Delete Confirmation (consistent & beautiful)
        function confirmDelete(projectId, projectName) {
            Swal.fire({
                title: 'Delete Project?',
                html: `Are you sure you want to delete <strong>${projectName}</strong>?<br>This action cannot be undone.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash me-2"></i>Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${projectId}`).submit();
                }
            });
        }
        
        // Live search functionality for the table (without DataTables dependency if pagination exists)
        // This enhances UX, works with server-side rendered table
        document.getElementById('tableSearch')?.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#projectsTable tbody tr');
            let hasVisible = false;
            
            tableRows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    hasVisible = true;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Optional: show "no results" message if needed
            const noResultMsg = document.getElementById('noSearchResult');
            if (!hasVisible && tableRows.length > 0) {
                if (!document.querySelector('.no-search-message')) {
                    const msg = document.createElement('tr');
                    msg.className = 'no-search-message';
                    msg.innerHTML = `<td colspan="7" class="text-center py-4 text-muted"><i class="fas fa-search me-2"></i>No projects match "${this.value}"</td>`;
                    document.querySelector('#projectsTable tbody').appendChild(msg);
                }
            } else {
                const existingMsg = document.querySelector('.no-search-message');
                if (existingMsg) existingMsg.remove();
            }
        });
        
        // Auto-hide success/error alerts after 4 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                if (alert) alert.style.transition = 'opacity 0.5s';
                setTimeout(() => { if(alert) alert.style.opacity = '0'; }, 3500);
                setTimeout(() => { if(alert) alert.remove(); }, 4200);
            });
        }, 500);
        
        // Tooltip initialization (optional)
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
    
    <style>
        /* Additional responsive table styling for mobile */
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
                font-size: 0.85rem;
            }
            .action-btns {
                justify-content: flex-end;
                width: 100%;
            }
            .progress {
                width: 100px;
            }
            .main-content {
                padding: 15px;
            }
            .navbar-custom {
                padding: 12px 16px;
            }
        }
        
        /* Loading state for delete */
        .btn-outline-danger:disabled {
            opacity: 0.6;
        }
        
        /* Hover effect on cards */
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.08);
        }
        
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
    </style>
</body>
</html>
