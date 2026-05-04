<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - Tech Insights & Innovation Blog</title>
    <meta name="description" content="Stay updated with the latest technology trends, web development tips, cybersecurity best practices, and digital transformation insights from TechSate's expert team.">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            background: #ffffff;
        }
        :root {
            --tech-blue: #0A66FF;
            --dark-navy: #0A2540;
            --cyan-accent: #00C2FF;
            --grad-primary: linear-gradient(135deg, #0A66FF 0%, #0052CC 100%);
            --grad-dark: linear-gradient(135deg, #0A2540 0%, #0A66FF 100%);
        }
        
        /* Modern Navbar Glass */
        .navbar-glass {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(16px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.02);
            padding: 0.9rem 0;
            transition: all 0.3s ease;
        }
        .nav-link {
            font-weight: 600;
            color: #1e293b !important;
            margin: 0 0.5rem;
            position: relative;
        }
        .nav-link.active {
            color: var(--tech-blue) !important;
        }
        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--tech-blue);
            border-radius: 4px;
        }
        .btn-outline-glow {
            border: 1.5px solid var(--tech-blue);
            background: transparent;
            border-radius: 40px;
            padding: 8px 26px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-outline-glow:hover {
            background: var(--tech-blue);
            color: white;
            box-shadow: 0 6px 14px rgba(10,102,255,0.3);
        }
        
        /* Hero Section with Slidable Carousel */
        .hero-blog {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 80% 30%, #f0f6ff, #e8f0fe);
            overflow: hidden;
        }
        .hero-badge {
            background: rgba(10,102,255,0.12);
            backdrop-filter: blur(4px);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--tech-blue);
            display: inline-block;
            margin-bottom: 1.2rem;
        }
        .display-hero {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.2;
            background: linear-gradient(135deg, #0A2540, #0A66FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .carousel-highlight {
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 30px 40px -20px rgba(0,0,0,0.2);
        }
        .carousel-blog-item {
            height: 400px;
            background-size: cover;
            background-position: center;
            position: relative;
            border-radius: 32px;
        }
        .carousel-caption-glass {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.8), transparent);
            padding: 2rem;
            color: white;
            border-radius: 0 0 32px 32px;
        }
        
        /* Stats Panel */
        .stats-panel-blog {
            background: white;
            border-radius: 50px;
            box-shadow: 0 35px 55px -20px rgba(0,0,0,0.12);
            margin-top: -60px;
            position: relative;
            z-index: 20;
            padding: 1.5rem 1rem;
        }
        .stat-modern {
            text-align: center;
            border-right: 1px solid rgba(0,0,0,0.05);
        }
        .stat-modern:last-child { border-right: none; }
        .stat-number-lg {
            font-size: 52px;
            font-weight: 800;
            background: linear-gradient(145deg, #0A66FF, #00A3FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Modern Blog Cards */
        .blog-card-modern {
            background: white;
            border-radius: 28px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.04);
        }
        .blog-card-modern:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 40px -18px rgba(10,102,255,0.2);
            border-color: rgba(10,102,255,0.15);
        }
        .blog-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 240px;
        }
        .blog-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .blog-card-modern:hover .blog-img {
            transform: scale(1.06);
        }
        .blog-category-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            background: var(--tech-blue);
            color: white;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
        }
        .blog-content-modern {
            padding: 1.5rem;
        }
        .blog-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.75rem;
            font-size: 0.8rem;
            color: #6c757d;
        }
        .blog-meta i {
            color: var(--tech-blue);
            margin-right: 5px;
        }
        .blog-title-modern {
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 0.75rem;
        }
        .blog-title-modern a {
            color: #1a1a2e;
            text-decoration: none;
            transition: color 0.2s;
        }
        .blog-title-modern a:hover {
            color: var(--tech-blue);
        }
        .blog-excerpt {
            color: #5a6a7e;
            line-height: 1.5;
            margin-bottom: 1.2rem;
        }
        .read-more-link {
            color: var(--tech-blue);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.2s;
        }
        .read-more-link:hover {
            gap: 12px;
            color: #0052CC;
        }
        
        /* Sidebar Widgets */
        .sidebar-widget {
            background: #f8fafc;
            border-radius: 24px;
            padding: 1.5rem;
            margin-bottom: 1.8rem;
            border: 1px solid #eef2f8;
        }
        .widget-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            position: relative;
            padding-bottom: 0.6rem;
        }
        .widget-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 45px;
            height: 3px;
            background: var(--tech-blue);
            border-radius: 3px;
        }
        .search-input-group {
            border-radius: 60px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .search-input-group input {
            border: none;
            padding: 12px 20px;
        }
        .search-input-group button {
            background: var(--tech-blue);
            border: none;
            padding: 0 20px;
            color: white;
        }
        .category-list {
            list-style: none;
            padding: 0;
        }
        .category-list li {
            margin-bottom: 0.8rem;
            border-bottom: 1px solid #eef2f8;
            padding-bottom: 0.8rem;
        }
        .category-list a {
            color: #334155;
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            transition: color 0.2s;
        }
        .category-list a:hover {
            color: var(--tech-blue);
        }
        .trending-post {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.2rem;
            align-items: center;
        }
        .trending-img {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            object-fit: cover;
        }
        .trending-title {
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.3;
        }
        
        /* Newsletter */
        .newsletter-box {
            background: var(--grad-dark);
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            color: white;
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.5rem; }
            .stat-number-lg { font-size: 32px; }
            .stat-modern { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem; }
            .stat-modern:last-child { border-bottom: none; }
            .carousel-blog-item { height: 280px; }
        }
        
        .pagination-custom .page-link {
            border-radius: 50px;
            margin: 0 4px;
            color: var(--tech-blue);
            border: 1px solid #e2e8f0;
        }
        .pagination-custom .page-item.active .page-link {
            background: var(--tech-blue);
            border-color: var(--tech-blue);
            color: white;
        }
        .btn-subscribe {
            background: white;
            color: var(--tech-blue);
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
        }
    </style>
</head>
<body>

<!-- Modern Navbar -->
<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="img/techsate_logo.png" alt="TechSate" height="48">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <a href="#" class="btn-outline-glow"><i class="fas fa-headset me-2"></i>24/7 Support</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section with Slidable Featured Content -->
<section class="hero-blog pt-5 mt-4">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="hero-badge"><i class="fas fa-newspaper me-1"></i> Insights & Updates</span>
                <h1 class="display-hero mb-4">Tech <span style="color:var(--tech-blue);">insights</span> that drive <span style="color:var(--tech-blue);">innovation</span></h1>
                <p class="fs-4 text-secondary mb-4">Expert articles, industry trends, and actionable tips from TechSate's engineering and security leaders.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#blogGrid" class="btn-primary-round" style="background: var(--tech-blue); border-radius: 50px; padding: 14px 36px; font-weight: 600; color: white; text-decoration: none; display: inline-block;"><i class="fas fa-arrow-down me-2"></i> Explore Articles</a>
                    <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2"><i class="fas fa-bell me-2"></i> Subscribe</a>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0" data-aos="fade-left">
                <div id="featuredSlider" class="carousel slide carousel-fade carousel-highlight" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-4">
                        <div class="carousel-item active">
                            <div class="carousel-blog-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.5), rgba(0,0,0,0.2)), url('https://images.pexels.com/photos/1181263/pexels-photo-1181263.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                <div class="carousel-caption-glass">
                                    <span class="badge bg-primary mb-2">Featured</span>
                                    <h3>10 Web Development Trends 2025</h3>
                                    <p>Discover the technologies reshaping the digital landscape.</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="carousel-blog-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.5), rgba(0,0,0,0.2)), url('https://images.pexels.com/photos/5380642/pexels-photo-5380642.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                <div class="carousel-caption-glass">
                                    <span class="badge bg-danger mb-2">Security</span>
                                    <h3>Zero-Trust Security Framework</h3>
                                    <p>Protecting modern enterprises from evolving threats.</p>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="carousel-blog-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.5), rgba(0,0,0,0.2)), url('https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                <div class="carousel-caption-glass">
                                    <span class="badge bg-success mb-2">AI</span>
                                    <h3>AI-Powered Business Intelligence</h3>
                                    <p>Leverage data for competitive advantage.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#featuredSlider" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#featuredSlider" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Panel -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-panel-blog" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-newspaper fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="156">0</span>+</div>
                <p class="fw-semibold mt-1">Articles Published</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-users fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="28500">0</span>+</div>
                <p class="fw-semibold mt-1">Monthly Readers</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-star fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">4.9</div>
                <p class="fw-semibold mt-1">Reader Rating</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-trophy fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">12</div>
                <p class="fw-semibold mt-1">Industry Awards</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Blog Grid + Sidebar -->
<div class="container py-5 my-3" id="blogGrid">
    <div class="row g-5">
        <!-- Blog Posts Grid -->
        <div class="col-lg-8">
            <div class="row g-4">
                <!-- Post 1 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="blog-card-modern">
                        <div class="blog-img-wrapper">
                            <img src="https://images.pexels.com/photos/1181263/pexels-photo-1181263.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Web Development" class="blog-img">
                            <span class="blog-category-badge">Web Dev</span>
                        </div>
                        <div class="blog-content-modern">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> March 15, 2025</span>
                                <span><i class="far fa-user"></i> James Otim</span>
                            </div>
                            <h3 class="blog-title-modern"><a href="#">The Future of Web Development: AI-Assisted Coding</a></h3>
                            <p class="blog-excerpt">Explore how artificial intelligence is transforming the way developers build web applications, from code generation to bug detection.</p>
                            <a href="#" class="read-more-link">Read Article <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Post 2 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="blog-card-modern">
                        <div class="blog-img-wrapper">
                            <img src="https://images.pexels.com/photos/5380642/pexels-photo-5380642.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Cybersecurity" class="blog-img">
                            <span class="blog-category-badge">Security</span>
                        </div>
                        <div class="blog-content-modern">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> March 10, 2025</span>
                                <span><i class="far fa-user"></i> Ruth Achieng</span>
                            </div>
                            <h3 class="blog-title-modern"><a href="#">Ransomware Protection: Essential Strategies for 2025</a></h3>
                            <p class="blog-excerpt">Learn proactive measures to safeguard your organization against sophisticated ransomware attacks and data breaches.</p>
                            <a href="#" class="read-more-link">Read Article <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Post 3 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="blog-card-modern">
                        <div class="blog-img-wrapper">
                            <img src="https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=600" alt="AI Analytics" class="blog-img">
                            <span class="blog-category-badge">AI & Data</span>
                        </div>
                        <div class="blog-content-modern">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> March 5, 2025</span>
                                <span><i class="far fa-user"></i> Samuel Mugisha</span>
                            </div>
                            <h3 class="blog-title-modern"><a href="#">How African Startups Are Leveraging AI for Growth</a></h3>
                            <p class="blog-excerpt">Case studies and insights on how innovative companies across Africa use machine learning to scale operations.</p>
                            <a href="#" class="read-more-link">Read Article <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Post 4 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="250">
                    <div class="blog-card-modern">
                        <div class="blog-img-wrapper">
                            <img src="https://images.pexels.com/photos/1092644/pexels-photo-1092644.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Mobile App" class="blog-img">
                            <span class="blog-category-badge">Mobile Dev</span>
                        </div>
                        <div class="blog-content-modern">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> February 28, 2025</span>
                                <span><i class="far fa-user"></i> Nakato Grace</span>
                            </div>
                            <h3 class="blog-title-modern"><a href="#">Flutter vs React Native: Which One to Choose in 2025?</a></h3>
                            <p class="blog-excerpt">A comprehensive comparison of the two leading cross-platform frameworks for mobile app development.</p>
                            <a href="#" class="read-more-link">Read Article <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Post 5 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="blog-card-modern">
                        <div class="blog-img-wrapper">
                            <img src="https://images.pexels.com/photos/3184298/pexels-photo-3184298.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Cloud Computing" class="blog-img">
                            <span class="blog-category-badge">Cloud</span>
                        </div>
                        <div class="blog-content-modern">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> February 20, 2025</span>
                                <span><i class="far fa-user"></i> Dennis Kato</span>
                            </div>
                            <h3 class="blog-title-modern"><a href="#">Cloud Cost Optimization: Save 40% on Your AWS Bill</a></h3>
                            <p class="blog-excerpt">Practical strategies for reducing cloud infrastructure costs without sacrificing performance or reliability.</p>
                            <a href="#" class="read-more-link">Read Article <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- Post 6 -->
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="350">
                    <div class="blog-card-modern">
                        <div class="blog-img-wrapper">
                            <img src="https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Digital Marketing" class="blog-img">
                            <span class="blog-category-badge">Marketing</span>
                        </div>
                        <div class="blog-content-modern">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> February 14, 2025</span>
                                <span><i class="far fa-user"></i> Beatrice Nanyonga</span>
                            </div>
                            <h3 class="blog-title-modern"><a href="#">SEO in the Age of AI: What Still Works?</a></h3>
                            <p class="blog-excerpt">Adapting your search engine optimization strategy for AI-powered search engines and evolving algorithms.</p>
                            <a href="#" class="read-more-link">Read Article <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                <nav>
                    <ul class="pagination pagination-custom">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4" data-aos="fade-left">
            <!-- Search Widget -->
            <div class="sidebar-widget">
                <h4 class="widget-title">Search</h4>
                <div class="search-input-group d-flex">
                    <input type="text" class="form-control" placeholder="Search articles...">
                    <button><i class="fas fa-search"></i></button>
                </div>
            </div>
            
            <!-- Categories -->
            <div class="sidebar-widget">
                <h4 class="widget-title">Categories</h4>
                <ul class="category-list">
                    <li><a href="#">Web Development <span>24</span></a></li>
                    <li><a href="#">Cybersecurity <span>18</span></a></li>
                    <li><a href="#">AI & Machine Learning <span>12</span></a></li>
                    <li><a href="#">Mobile Apps <span>15</span></a></li>
                    <li><a href="#">Cloud Computing <span>10</span></a></li>
                    <li><a href="#">Digital Marketing <span>8</span></a></li>
                </ul>
            </div>
            
            <!-- Trending Posts -->
            <div class="sidebar-widget">
                <h4 class="widget-title">Trending Now</h4>
                <div class="trending-post">
                    <img src="https://images.pexels.com/photos/1181263/pexels-photo-1181263.jpeg?auto=compress&cs=tinysrgb&w=200" alt="trending" class="trending-img">
                    <div class="trending-title"><a href="#" class="text-dark text-decoration-none">Why Laravel Remains Top PHP Framework</a></div>
                </div>
                <div class="trending-post">
                    <img src="https://images.pexels.com/photos/5380642/pexels-photo-5380642.jpeg?auto=compress&cs=tinysrgb&w=200" alt="trending" class="trending-img">
                    <div class="trending-title"><a href="#" class="text-dark text-decoration-none">Zero-Trust Security Explained Simply</a></div>
                </div>
                <div class="trending-post">
                    <img src="https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=200" alt="trending" class="trending-img">
                    <div class="trending-title"><a href="#" class="text-dark text-decoration-none">AI for Small Business: Getting Started</a></div>
                </div>
            </div>
            
            <!-- Newsletter Signup -->
            <div class="newsletter-box">
                <i class="fas fa-envelope-open-text fa-3x mb-3 opacity-75"></i>
                <h4>Weekly Tech Insights</h4>
                <p class="small opacity-75">Get the latest articles straight to your inbox.</p>
                <div class="d-flex flex-column gap-2">
                    <input type="email" class="form-control rounded-pill" placeholder="Your email address">
                    <button class="btn-subscribe">Subscribe →</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container my-5" data-aos="zoom-in">
    <div class="bg-primary text-white p-5 rounded-5 text-center" style="background: linear-gradient(135deg, #0A66FF, #004ecc);">
        <h2 class="display-6 fw-bold">Want to contribute or ask a question?</h2>
        <p class="fs-4 mt-2 opacity-90">Have an idea for a tech article or need expert advice? Reach out to our editorial team.</p>
        <a href="#" class="btn btn-light text-primary rounded-pill px-5 py-3 mt-3 fw-bold"><i class="fas fa-pen-fancy me-2"></i> Become a Contributor</a>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <img src="img/techsate_logo.png" alt="TechSate" height="45" class="mb-3 bg-white rounded p-1">
                <p>Delivering future-proof IT solutions that empower African enterprises to lead globally.</p>
                <div class="social-icons">
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h5>Explore</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">About</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Services</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Projects</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact</h5>
                <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i> Sky City Building, Kampala</p>
                <p class="text-white-50"><i class="fas fa-phone-alt me-2"></i> +256 702 082209</p>
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> blog@techsate.com</p>
            </div>
            <div class="col-md-3">
                <h5>Follow Us</h5>
                <p class="text-white-50">Stay updated on social media for daily tech tips.</p>
            </div>
        </div>
        <hr class="mt-4">
        <div class="text-center text-white-50 small">© 2025 TechSate — Innovation Architects. All rights reserved. Proudly African.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 60 });
    
    // Counter animation
    const counters = document.querySelectorAll('.counter-up');
    const startCounters = () => {
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            let current = 0;
            const increment = target / 55;
            const update = () => {
                current += increment;
                if(current < target) {
                    counter.innerText = Math.floor(current);
                    requestAnimationFrame(update);
                } else {
                    counter.innerText = target;
                }
            };
            update();
        });
    };
    const statsObs = new IntersectionObserver((entries) => {
        if(entries[0].isIntersecting) {
            startCounters();
            statsObs.disconnect();
        }
    }, { threshold: 0.3 });
    const statsPanel = document.querySelector('.stats-panel-blog');
    if(statsPanel) statsObs.observe(statsPanel);
    
    // Remove spinner
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
    
    // Style for missing button primary round
    const style = document.createElement('style');
    style.textContent = `
        .btn-primary-round:hover {
            background: #0052CC;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,102,255,0.3);
        }
    `;
    document.head.appendChild(style);
</script>
</body>
</html>