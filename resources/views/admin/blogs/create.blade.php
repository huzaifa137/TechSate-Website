<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TechSate - Create Blog Post | Persistent Admin Panel</title>
    <meta name="description" content="TechSate Admin - Create Engaging Blog Posts with CKEditor - Consistent Sidebar" />

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CKEditor 5 Classic CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f5f7fb;
        }

        /* ========== PERSISTENT SIDEBAR (FULL MENU - NEVER DISAPPEARS) ========== */
        .layout-menu {
            position: fixed;
            width: 280px;
            height: 100vh;
            background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%);
            color: white;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .layout-menu::-webkit-scrollbar {
            width: 5px;
        }

        .layout-menu::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        .layout-menu::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 10px;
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
            height: 42px;
            filter: brightness(0) invert(1);
        }

        .app-brand-text {
            font-size: 22px;
            font-weight: 700;
            color: white;
            letter-spacing: -0.3px;
        }

        .menu-inner {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }

        .menu-item {
            margin: 5px 16px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 18px;
            border-radius: 14px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.25s ease;
            font-weight: 500;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.18);
            color: white;
            transform: translateX(4px);
        }

        .menu-item.active .menu-link {
            background: rgba(255, 255, 255, 0.28);
            color: white;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .menu-icon {
            font-size: 1.25rem;
            width: 28px;
            text-align: center;
        }

        .menu-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 12px 20px;
        }

        /* Layout Page */
        .layout-page {
            margin-left: 280px;
            min-height: 100vh;
        }

        /* Navbar */
        .layout-navbar {
            background: white;
            padding: 12px 28px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar-nav-right {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Cards & Form */
        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 28px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            color: #1e293b;
        }

        .form-control, .form-select {
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            transition: 0.2s;
            font-size: 0.95rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0066FF;
            box-shadow: 0 0 0 4px rgba(0,102,255,0.12);
        }

        /* CKEditor */
        .ck-editor__editable_inline {
            min-height: 400px;
            max-height: 550px;
            border-radius: 18px !important;
            border: 1px solid #e2e8f0 !important;
            background: #fff;
        }

        .btn-primary-custom {
            background: #0066FF;
            border: none;
            padding: 0.7rem 2rem;
            font-weight: 600;
            border-radius: 40px;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background: #0052cc;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,102,255,0.3);
        }

        .btn-outline-secondary-custom {
            border-radius: 40px;
            padding: 0.7rem 1.6rem;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-weight: 500;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #0066FF;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        .footer {
            background: white;
            padding: 18px 24px;
            border-top: 1px solid #eef2f6;
            border-radius: 20px;
            margin: 20px 0 20px 0;
        }

        /* Mobile responsive */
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

        .image-hint {
            background: #f8fafc;
            padding: 0.4rem 1rem;
            border-radius: 30px;
            font-size: 0.75rem;
            display: inline-block;
        }

        .badge-side-preview {
            background: rgba(255,255,255,0.2);
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper">
        <!-- ========== PERSISTENT SIDEBAR - FULL MENU (NEVER DISAPPEARS, SAME ON EVERY PAGE) ========== -->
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
                <!-- Dashboard -->
                <li class="menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="menu-link">
                        <i class="menu-icon fas fa-tachometer-alt"></i>
                        <div>Dashboard</div>
                    </a>
                </li>
                <!-- Staff Management -->
                <li class="menu-item">
                    <a href="{{ route('admin.users.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-users"></i>
                        <div>Staff Management</div>
                    </a>
                </li>
                <!-- Receipts -->
                <li class="menu-item">
                    <a href="{{ route('admin.receipts.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-receipt"></i>
                        <div>Receipts</div>
                    </a>
                </li>
                <!-- Projects -->
                <li class="menu-item">
                    <a href="{{ route('admin.projects.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-project-diagram"></i>
                        <div>Projects</div>
                    </a>
                </li>
                <!-- Blog (ACTIVE on this page) -->
                <li class="menu-item active">
                    <a href="{{ route('admin.blogs.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-blog"></i>
                        <div>Blog</div>
                    </a>
                </li>
                <!-- Messages -->
                <li class="menu-item">
                    <a href="{{ route('admin.messages.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-envelope"></i>
                        <div>Messages</div>
                    </a>
                </li>
                <!-- Settings -->
                <li class="menu-item">
                    <a href="{{ route('admin.settings.index') }}" class="menu-link">
                        <i class="menu-icon fas fa-cog"></i>
                        <div>Settings</div>
                    </a>
                </li>
                
                <!-- ========== SUPER ADMIN / EXTRA MENU (Backup & System) ========== -->
                <!-- These are always visible to maintain consistency, same as original dashboard design -->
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

                <div class="menu-divider"></div>
                <!-- Logout -->
                <li class="menu-item">
                    <a href="#" class="menu-link"
                        onclick="event.preventDefault(); document.getElementById('admin-logout-form')?.submit();">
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
            <!-- Navbar (consistent) -->
            <nav class="layout-navbar">
                <div class="container-fluid">
                    <div class="navbar-nav-right">
                        <div>
                            <button class="btn btn-link text-dark menu-toggle-btn" id="menuToggle">
                                <i class="fas fa-bars fs-4"></i>
                            </button>
                        </div>

                        <div class="search-box d-none d-md-block">
                            <i class="fas fa-search position-absolute" style="left: 18px; top: 12px; color: #94a3b8;"></i>
                            <input type="text" class="form-control ps-5" placeholder="Search..." style="width: 260px; border-radius: 40px;">
                        </div>

                        <div class="d-flex align-items-center gap-4">
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle position-relative" href="#" data-bs-toggle="dropdown">
                                    <i class="fas fa-bell fs-5 text-dark"></i>
                                    <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle p-1" style="font-size: 10px;">3</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4 mt-2">
                                    <h6 class="dropdown-header fw-semibold">Notifications</h6>
                                    <a class="dropdown-item" href="#"><small>✨ New project assigned</small><br><small class="text-muted">2 min ago</small></a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#"><small>📝 Blog comment</small><br><small class="text-muted">1 hour ago</small></a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-center text-primary" href="#">View all</a>
                                </div>
                            </div>

                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                                    <div class="avatar">
                                        <span>KM</span>
                                    </div>
                                    <span class="d-none d-md-block fw-semibold">Kanaabi Sserwadda</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 mt-2">
                                    <a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a>
                                    <a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Account Settings</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form')?.submit();"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content: CREATE BLOG POST with CKEditor (fully consistent) -->
            <div class="content-wrapper">
                <div class="container-xxl flex-grow-1 container-p-y p-4">
                    <!-- Header -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                        <div>
                            <h3 class="fw-bold mb-1"><i class="fas fa-feather-alt text-primary me-2"></i>Create New Blog Post</h3>
                            <p class="text-muted mb-0">Craft stunning articles with CKEditor — images, headings, lists & rich media</p>
                        </div>
                        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary mt-2 mt-sm-0 rounded-pill px-4">
                            <i class="fas fa-arrow-left me-1"></i> Back to Posts
                        </a>
                    </div>

                    <!-- Blog Form Card -->
                    <div class="card">
                        <div class="card-body p-4 p-xl-5">
                            <form id="blogPostForm" method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
                                @csrf
                                
                                <!-- Title -->
                                <div class="mb-4">
                                    <label class="form-label"><i class="fas fa-heading text-primary me-1"></i> Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="postTitle" class="form-control" placeholder="e.g., The Future of Islamic Digital Banking" required>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-tag text-primary me-1"></i> Category <span class="text-danger">*</span></label>
                                        <select name="category" id="postCategory" class="form-select" required>
                                            <option value="Web Design">Web Design</option>
                                            <option value="Development">Development</option>
                                            <option value="Security">Security</option>
                                            <option value="Digital Marketing">Digital Marketing</option>
                                            <option value="IT News">IT News</option>
                                            <option value="Islamic Tech">Islamic Tech</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><i class="fas fa-flag-checkered text-primary me-1"></i> Status <span class="text-danger">*</span></label>
                                        <select name="status" id="postStatus" class="form-select" required>
                                            <option value="Draft">Draft</option>
                                            <option value="Published">Published</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Excerpt -->
                                <div class="mb-4">
                                    <label class="form-label"><i class="fas fa-quote-left text-primary me-1"></i> Excerpt (Short description)</label>
                                    <textarea name="excerpt" id="postExcerpt" class="form-control" rows="2" placeholder="Brief summary of your post... This appears in blog listing cards."></textarea>
                                </div>

                                <!-- CKEditor Content -->
                                <div class="mb-4">
                                    <label class="form-label"><i class="fas fa-edit text-primary me-1"></i> Content <span class="text-danger">*</span></label>
                                    <textarea name="content" id="editorContent" rows="10" required>
                                        <h2 style="color:#0066FF;">Welcome to the future of blogging</h2>
                                        <p>With <strong>CKEditor</strong> you can add <em>rich formatting</em>, images, and even embed media.</p>
                                        <ul>
                                            <li>✅ Drag & drop images (auto base64 embedded)</li>
                                            <li>✅ Create tables and code blocks</li>
                                            <li>✅ Align text, add links, and more</li>
                                        </ul>
                                        <p>Start writing your amazing content now.</p>
                                    </textarea>
                                    <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle"></i> Use the toolbar to insert images, style headings, and create professional blog posts.</small>
                                </div>

                                <!-- Featured Image -->
                                <div class="mb-4">
                                    <label class="form-label"><i class="fas fa-image text-primary me-1"></i> Featured Image</label>
                                    <input type="file" name="featured_image" id="featuredImage" class="form-control" accept="image/png, image/jpeg, image/jpg, image/webp">
                                    <div class="mt-2">
                                        <span class="image-hint text-muted"><i class="far fa-images me-1"></i> Recommended: 1200x800px (Max 5MB)</span>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <div class="d-flex justify-content-end gap-3">
                                    <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary-custom"><i class="fas fa-times me-1"></i> Cancel</a>
                                    <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-2"></i> Publish Post</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="footer mx-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div>
                            <span>Copyright © {{ date('Y') }} </span>
                            <a href="{{ url('/') }}" class="text-primary fw-semibold text-decoration-none">TechSate</a>
                            <span>All rights reserved.</span>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="#" class="text-muted text-decoration-none me-3">Privacy Policy</a>
                            <a href="#" class="text-muted text-decoration-none">Support</a>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let editorInstance = null;

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize CKEditor 5 with Base64 Image Adapter (so images become embedded)
            ClassicEditor
                .create(document.querySelector('#editorContent'), {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'link', 'bulletedList', 'numberedList', '|',
                            'blockQuote', 'insertTable', '|',
                            'undo', 'redo', '|',
                            'imageUpload', 'mediaEmbed', 'codeBlock', 'alignment'
                        ]
                    },
                    image: {
                        toolbar: ['imageTextAlternative', 'imageStyle:alignLeft', 'imageStyle:alignCenter', 'imageStyle:alignRight']
                    }
                })
                .then(editor => {
                    editorInstance = editor;
                    
                    // Custom upload adapter to support drag & drop / paste images as base64 (no backend required)
                    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                        return {
                            upload: () => {
                                return loader.file.then(file => {
                                    return new Promise((resolve, reject) => {
                                        const reader = new FileReader();
                                        reader.onload = () => resolve({ default: reader.result });
                                        reader.onerror = error => reject(error);
                                        reader.readAsDataURL(file);
                                    });
                                });
                            },
                            abort: () => {}
                        };
                    };
                })
                .catch(error => {
                    console.error('CKEditor init error:', error);
                    Swal.fire('Info', 'Rich editor could not load, but you can still write plain text.', 'info');
                });

            // Mobile menu toggle
            const toggleBtn = document.getElementById('menuToggle');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    document.body.classList.toggle('menu-open');
                });
            }

            // Form submission: sync CKEditor and preview then submit
            const form = document.getElementById('blogPostForm');
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Sync rich content to textarea
                if (editorInstance) {
                    const richHtml = editorInstance.getData();
                    document.querySelector('#editorContent').value = richHtml;
                }

                const title = document.getElementById('postTitle').value.trim();
                const category = document.getElementById('postCategory').value;
                const status = document.getElementById('postStatus').value;
                const excerpt = document.getElementById('postExcerpt').value.trim();
                const content = document.getElementById('editorContent').value;
                const imageFile = document.getElementById('featuredImage').files[0];

                if (!title) {
                    Swal.fire('Missing Field', 'Title is required', 'error');
                    return;
                }
                if (!content || content.replace(/<[^>]*>/g, '').trim() === '') {
                    Swal.fire('Empty Content', 'Please write some content using the rich editor.', 'error');
                    return;
                }

                // Preview modal to show how the blog will look
                const previewHtml = `
                    <div class="modal fade" id="richPreviewModal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <div class="modal-content" style="border-radius: 28px;">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold"><i class="fas fa-eye text-primary me-2"></i>Blog Preview: ${escapeHtml(title)}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="d-flex gap-2 mb-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">${escapeHtml(category)}</span>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">${escapeHtml(status)}</span>
                                    </div>
                                    ${excerpt ? `<div class="alert alert-light border rounded-3 p-3 fst-italic bg-light"><i class="fas fa-quote-left me-1"></i> ${escapeHtml(excerpt)}</div>` : ''}
                                    <div class="blog-rich-preview p-3 border rounded-4 bg-white" style="max-height: 450px; overflow-y: auto;">
                                        ${content}
                                    </div>
                                    ${imageFile ? `<hr><div class="text-muted small"><i class="fas fa-image me-1"></i> Featured image: ${escapeHtml(imageFile.name)}</div>` : ''}
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Edit Content</button>
                                    <button type="button" id="confirmPostBtn" class="btn btn-primary-custom rounded-pill"><i class="fas fa-check-circle me-2"></i>Confirm & Publish</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                const existingModal = document.getElementById('richPreviewModal');
                if (existingModal) existingModal.remove();
                document.body.insertAdjacentHTML('beforeend', previewHtml);
                const modalElem = document.getElementById('richPreviewModal');
                const bsModal = new bootstrap.Modal(modalElem);
                bsModal.show();

                document.getElementById('confirmPostBtn').onclick = function() {
                    bsModal.hide();
                    Swal.fire({
                        title: 'Ready to publish?',
                        text: 'Your blog post with rich CKEditor content will be saved.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#0066FF',
                        confirmButtonText: 'Yes, publish now!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // In production this submits the form to Laravel backend
                            form.submit();
                        }
                    });
                };
            });
        });

        // Helper to escape HTML for preview
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 1199) {
                const sidebar = document.querySelector('.layout-menu');
                const toggleBtn = document.getElementById('menuToggle');
                if (sidebar && !sidebar.contains(event.target) && !toggleBtn?.contains(event.target)) {
                    document.body.classList.remove('menu-open');
                }
            }
        });
    </script>
</body>
</html>
