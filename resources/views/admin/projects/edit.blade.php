<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Edit Project</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('img/techsate_logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        * { 
            font-family: 'Inter', sans-serif; 
        }
        body { 
            background: #f5f7fb; 
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
        }
        
        .sidebar-header { 
            padding: 25px 20px; 
            text-align: center; 
            border-bottom: 1px solid rgba(255,255,255,0.15); 
        }
        .sidebar-header img { 
            height: 45px; 
            margin-bottom: 10px; 
        }
        .sidebar-header h4 { 
            font-size: 18px; 
            font-weight: 700; 
            margin: 0; 
        }
        
        .sidebar-menu { 
            list-style: none; 
            padding: 20px 0; 
            margin: 0; 
        }
        .sidebar-menu li { 
            margin: 5px 15px; 
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar-menu a:hover, .sidebar-menu li.active a { 
            background: rgba(255,255,255,0.2); 
            color: white; 
        }
        .sidebar-menu i { 
            width: 22px; 
            font-size: 18px; 
        }
        
        .main-content { 
            margin-left: 260px; 
            padding: 20px; 
            transition: all 0.3s; 
        }
        
        .navbar-custom {
            background: white;
            border-radius: 16px;
            padding: 12px 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .card-custom {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .card-header-custom {
            background: white;
            border-bottom: 1px solid #e9ecef;
            padding: 18px 24px;
            font-weight: 600;
        }
        
        .btn-primary { 
            background: #0066FF; 
            border: none; 
            padding: 10px 24px; 
        }
        .btn-primary:hover { 
            background: #0052CC; 
        }
        .btn-secondary { 
            background: #6c757d; 
            border: none; 
            padding: 10px 24px; 
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0066FF;
            box-shadow: 0 0 0 0.2rem rgba(0,102,255,0.25);
        }
        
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
        
        .footer {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            text-align: center;
            color: #666;
            font-size: 14px;
            margin-top: 24px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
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
            <li><a href="#"><i class="fas fa-blog"></i><span>Blog</span></a></li>
            <li><a href="#"><i class="fas fa-envelope"></i><span>Messages</span></a></li>
            <li><a href="#"><i class="fas fa-cog"></i><span>Settings</span></a></li>
            <li><a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
        </ul>
        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <nav class="navbar-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div><button class="btn btn-link text-dark menu-toggle" id="menuToggle"><i class="fas fa-bars fs-4"></i></button></div>
                <div class="d-flex align-items-center gap-3">
                    <div class="dropdown">
                        <a href="#" class="text-dark" data-bs-toggle="dropdown"><i class="fas fa-bell fs-5"></i><span class="badge bg-danger rounded-pill" style="position: absolute; font-size: 10px;">3</span></a>
                        <div class="dropdown-menu dropdown-menu-end"><h6 class="dropdown-header">Notifications</h6><a class="dropdown-item" href="#">New project added</a></div>
                    </div>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 text-dark text-decoration-none" data-bs-toggle="dropdown">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px;"><span>{{ substr(Auth::user()->name, 0, 1) }}</span></div>
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></div>
                    </div>
                </div>
            </div>
        </nav>
        
        <div class="card-custom">
            <div class="card-header-custom">
                <span><i class="fas fa-edit me-2 text-primary"></i> Edit Project: {{ $project->name }}</span>
            </div>
            <div class="card-body p-4">
                <!-- CRITICAL: Added enctype for file upload -->
                <form method="POST" action="{{ route('admin.projects.update', $project->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Project Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $project->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Client Name <span class="text-danger">*</span></label>
                            <input type="text" name="client_name" class="form-control @error('client_name') is-invalid @enderror" value="{{ old('client_name', $project->client_name) }}" required>
                            @error('client_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Client Email</label>
                            <input type="email" name="client_email" class="form-control" value="{{ old('client_email', $project->client_email) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Due Date <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $project->due_date instanceof \Carbon\Carbon ? $project->due_date->format('Y-m-d') : $project->due_date) }}" required>
                            @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Planning" {{ old('status', $project->status) == 'Planning' ? 'selected' : '' }}>Planning</option>
                                <option value="In Progress" {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ old('status', $project->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="On Hold" {{ old('status', $project->status) == 'On Hold' ? 'selected' : '' }}>On Hold</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Progress (%) <span class="text-danger">*</span></label>
                            <input type="number" name="progress" class="form-control @error('progress') is-invalid @enderror" value="{{ old('progress', $project->progress) }}" min="0" max="100" required>
                            @error('progress')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $project->description) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Technologies Used</label>
                        <input type="text" name="technologies" class="form-control" value="{{ old('technologies', $project->technologies) }}" placeholder="e.g., Laravel, Vue.js, MySQL">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        @if($project->featured_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $project->featured_image) }}" alt="Current Image" style="max-width: 150px; border-radius: 8px;">
                                <br>
                                <small class="text-muted">Current image</small>
                            </div>
                        @endif
                        <input type="file" name="featured_image" class="form-control" accept="image/*" onchange="previewImage(this)">
                        <small class="text-muted">Leave empty to keep current image. Recommended size: 800x600px</small>
                        <div class="mt-2" id="imagePreview" style="display: none;">
                            <img id="preview" src="#" alt="Preview" style="max-width: 200px; border-radius: 8px;">
                        </div>
                    </div>
                    
                    <hr>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i> Update Project</button>
                    </div>
                </form>
            </div>
        </div>
        
        <footer class="footer">
            <div>Copyright © {{ date('Y') }} <a href="{{ url('/') }}" class="text-primary fw-semibold text-decoration-none">TechSate</a> All rights reserved.</div>
        </footer>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function() { 
            document.getElementById('sidebar').classList.toggle('show'); 
        });
        
        function previewImage(input) {
            const preview = document.getElementById('preview');
            const previewDiv = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewDiv.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>