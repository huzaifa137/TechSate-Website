<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - Our Portfolio | Success Stories & Projects</title>
    <meta name="description" content="Explore TechSate's portfolio of successful IT projects: e-commerce platforms, cybersecurity systems, mobile apps, AI solutions & digital transformations across Africa.">
    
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
        
        /* Hero Portfolio Section */
        .hero-portfolio {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 80% 20%, #f0f6ff, #e8f0fe);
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
        
        /* Stats Panel */
        .stats-panel-projects {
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
        
        /* Project Card Premium - Image hover overlay */
        .project-card-premium {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 10px 25px -8px rgba(0,0,0,0.05);
            height: 100%;
        }
        .project-card-premium:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 40px -18px rgba(10,102,255,0.25);
        }
        .project-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 260px;
        }
        .project-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        .project-card-premium:hover .project-img {
            transform: scale(1.07);
        }
        .project-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(10,102,255,0.9) 0%, rgba(0,0,0,0.3) 100%);
            opacity: 0;
            transition: opacity 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .project-card-premium:hover .project-overlay {
            opacity: 1;
        }
        .project-category {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            padding: 5px 16px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            color: white;
        }
        .project-stats {
            border-top: 1px solid #eff3f8;
            padding-top: 1rem;
            margin-top: 0.5rem;
        }
        
        /* Showcase Carousel (slidable picture animations) */
        .showcase-carousel {
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 35px 45px -25px rgba(0,0,0,0.2);
        }
        .carousel-project-item {
            height: 480px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .carousel-caption-glass {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.75), transparent);
            padding: 2rem;
            text-align: left;
            color: white;
        }
        
        /* Filter Buttons */
        .filter-btn {
            background: transparent;
            border: 1px solid #e2e8f0;
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.2s;
            margin: 0 5px;
        }
        .filter-btn.active, .filter-btn:hover {
            background: var(--tech-blue);
            border-color: var(--tech-blue);
            color: white;
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.5rem; }
            .stat-number-lg { font-size: 36px; }
            .stat-modern { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem; }
            .stat-modern:last-child { border-bottom: none; }
            .carousel-project-item { height: 320px; }
        }
        
        .btn-primary-round {
            background: var(--tech-blue);
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 600;
            border: none;
            color: white;
        }
        .btn-primary-round:hover {
            background: #0A58CA;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -8px rgba(10,102,255,0.5);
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
                <li class="nav-item"><a class="nav-link active" href="#">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Team</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <a href="#" class="btn-outline-glow"><i class="fas fa-headset me-2"></i>24/7 Support</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section with Slidable Background Animation -->
<section class="hero-portfolio pt-5 mt-4">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="hero-badge"><i class="fas fa-star-of-life me-1"></i> Success Stories</span>
                <h1 class="display-hero mb-4">Transforming <span style="color:var(--tech-blue);">visions</span> into measurable <span style="color:var(--tech-blue);">impact</span></h1>
                <p class="fs-4 text-secondary mb-4">Explore our portfolio of 247+ successful projects — from AI-powered platforms to enterprise cybersecurity.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#" class="btn-primary-round"><i class="fas fa-chart-line me-2"></i> View All Work</a>
                    <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2">Start a project →</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0" data-aos="fade-left">
                <div class="showcase-carousel">
                    <div id="projectsHeroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4">
                            <div class="carousel-item active">
                                <div class="carousel-project-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/3184416/pexels-photo-3184416.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                    <div class="carousel-caption-glass"><i class="fas fa-shopping-cart me-2"></i> E-commerce platform for 500k+ users</div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-project-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/1181533/pexels-photo-1181533.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                    <div class="carousel-caption-glass"><i class="fas fa-shield-alt me-2"></i> Banking security system (ISO certified)</div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-project-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                    <div class="carousel-caption-glass"><i class="fas fa-mobile-alt me-2"></i> Mobile banking app with AI insights</div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#projectsHeroSlider" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#projectsHeroSlider" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section Floating -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-panel-projects" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-smile fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="138">0</span>+</div>
                <p class="fw-semibold mt-1">Happy Clients</p>
                <small class="text-muted">global reach</small>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-code-branch fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="247">0</span>+</div>
                <p class="fw-semibold mt-1">Projects Delivered</p>
                <small class="text-muted">on time & within budget</small>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-trophy fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="98">0</span>%</div>
                <p class="fw-semibold mt-1">Success Rate</p>
                <small class="text-muted">client satisfaction</small>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-calendar-week fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">8<span style="font-size: 1.8rem;">+</span></div>
                <p class="fw-semibold mt-1">Years Excellence</p>
                <small class="text-muted">industry leaders</small>
            </div>
        </div>
    </div>
</div>

<!-- Filterable Portfolio Grid (Real projects with authentic visuals) -->
<div class="container py-5 my-4">
    <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill"><i class="fas fa-folder-open me-1"></i> Featured Work</span>
        <h2 class="display-5 fw-bold mt-3">Innovation in <span class="text-primary">Action</span></h2>
        <p class="fs-5 text-secondary mx-auto" style="max-width: 680px;">Real solutions, real results — see how we've helped businesses scale with technology.</p>
    </div>
    
    <!-- Filter Tabs (interactive) -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up">
        <button class="filter-btn active" data-filter="all">All Projects</button>
        <button class="filter-btn" data-filter="web">Web Dev</button>
        <button class="filter-btn" data-filter="cyber">Cybersecurity</button>
        <button class="filter-btn" data-filter="mobile">Mobile Apps</button>
        <button class="filter-btn" data-filter="ai">AI & Analytics</button>
    </div>
    
    <div class="row g-4" id="projectsGrid">
        <!-- Project 1 - Web Dev -->
        <div class="col-lg-4 col-md-6 project-item-card" data-category="web" data-aos="fade-up" data-aos-delay="100">
            <div class="project-card-premium">
                <div class="project-img-wrapper">
                    <img src="https://images.pexels.com/photos/1181263/pexels-photo-1181263.jpeg?auto=compress&cs=tinysrgb&w=600" alt="E-Commerce Platform" class="project-img">
                    <div class="project-overlay">
                        <span class="project-category"><i class="fas fa-external-link-alt me-1"></i> View Case Study</span>
                    </div>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div><span class="badge bg-primary bg-opacity-15 text-primary">Web Development</span></div>
                        <i class="fas fa-arrow-right text-primary opacity-50"></i>
                    </div>
                    <h4 class="fw-bold mt-3">AfriMart E‑commerce Hub</h4>
                    <p class="text-secondary">Multi-vendor marketplace with 150k+ products, real-time inventory & payment gateway integration.</p>
                    <div class="project-stats d-flex justify-content-between">
                        <small><i class="fas fa-chart-line text-primary me-1"></i> 240% revenue growth</small>
                        <small><i class="fas fa-users text-primary me-1"></i> 50k+ active users</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Project 2 - Cybersecurity -->
        <div class="col-lg-4 col-md-6 project-item-card" data-category="cyber" data-aos="fade-up" data-aos-delay="150">
            <div class="project-card-premium">
                <div class="project-img-wrapper">
                    <img src="https://images.pexels.com/photos/5380642/pexels-photo-5380642.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Banking Security" class="project-img">
                    <div class="project-overlay">
                        <span class="project-category"><i class="fas fa-shield-alt me-1"></i> Security Audit</span>
                    </div>
                </div>
                <div class="p-4">
                    <div><span class="badge bg-danger bg-opacity-15 text-danger">Cybersecurity</span></div>
                    <h4 class="fw-bold mt-3">Zenith Bank Security Operations Center</h4>
                    <p class="text-secondary">24/7 threat monitoring, penetration testing & ISO 27001 compliance implementation.</p>
                    <div class="project-stats d-flex justify-content-between">
                        <small><i class="fas fa-shield-alt text-primary me-1"></i> 99.99% threat blocked</small>
                        <small><i class="fas fa-check-circle text-primary me-1"></i> Zero breaches in 18 months</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Project 3 - Mobile App -->
        <div class="col-lg-4 col-md-6 project-item-card" data-category="mobile" data-aos="fade-up" data-aos-delay="200">
            <div class="project-card-premium">
                <div class="project-img-wrapper">
                    <img src="https://images.pexels.com/photos/1092644/pexels-photo-1092644.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Mobile Banking" class="project-img">
                    <div class="project-overlay">
                        <span class="project-category"><i class="fas fa-mobile-alt me-1"></i> Mobile App</span>
                    </div>
                </div>
                <div class="p-4">
                    <div><span class="badge bg-success bg-opacity-15 text-success">Mobile Development</span></div>
                    <h4 class="fw-bold mt-3">Fintech Lite App</h4>
                    <p class="text-secondary">Cross-platform banking app with biometric auth, real-time transactions & AI spending insights.</p>
                    <div class="project-stats d-flex justify-content-between">
                        <small><i class="fas fa-download text-primary me-1"></i> 500k+ downloads</small>
                        <small><i class="fas fa-star text-primary me-1"></i> 4.9 App Store rating</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Project 4 - AI & Data -->
        <div class="col-lg-4 col-md-6 project-item-card" data-category="ai" data-aos="fade-up" data-aos-delay="250">
            <div class="project-card-premium">
                <div class="project-img-wrapper">
                    <img src="https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?auto=compress&cs=tinysrgb&w=600" alt="AI Analytics" class="project-img">
                    <div class="project-overlay">
                        <span class="project-category"><i class="fas fa-brain me-1"></i> AI Solution</span>
                    </div>
                </div>
                <div class="p-4">
                    <div><span class="badge bg-info bg-opacity-15 text-info">AI & Analytics</span></div>
                    <h4 class="fw-bold mt-3">RetailAI Predictive Analytics</h4>
                    <p class="text-secondary">Machine learning inventory optimization & demand forecasting for retail chain (25+ stores).</p>
                    <div class="project-stats d-flex justify-content-between">
                        <small><i class="fas fa-chart-simple text-primary me-1"></i> 32% cost reduction</small>
                        <small><i class="fas fa-microchip text-primary me-1"></i> 94% forecast accuracy</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Project 5 - Web Dev (CRM) -->
        <div class="col-lg-4 col-md-6 project-item-card" data-category="web" data-aos="fade-up" data-aos-delay="300">
            <div class="project-card-premium">
                <div class="project-img-wrapper">
                    <img src="https://images.pexels.com/photos/3184298/pexels-photo-3184298.jpeg?auto=compress&cs=tinysrgb&w=600" alt="CRM Software" class="project-img">
                    <div class="project-overlay">
                        <span class="project-category"><i class="fas fa-chalkboard-user me-1"></i> Custom Software</span>
                    </div>
                </div>
                <div class="p-4">
                    <div><span class="badge bg-primary bg-opacity-15 text-primary">Web Platform</span></div>
                    <h4 class="fw-bold mt-3">SalesFlow CRM</h4>
                    <p class="text-secondary">Custom CRM for logistics company with automated pipeline, reporting & integration.</p>
                    <div class="project-stats d-flex justify-content-between">
                        <small><i class="fas fa-chart-line text-primary me-1"></i> 70% faster sales cycle</small>
                        <small><i class="fas fa-users text-primary me-1"></i> 230+ active agents</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Project 6 - Cybersecurity -->
        <div class="col-lg-4 col-md-6 project-item-card" data-category="cyber" data-aos="fade-up" data-aos-delay="350">
            <div class="project-card-premium">
                <div class="project-img-wrapper">
                    <img src="https://images.pexels.com/photos/5380640/pexels-photo-5380640.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Healthcare Security" class="project-img">
                    <div class="project-overlay">
                        <span class="project-category"><i class="fas fa-hospital-user me-1"></i> Healthcare Security</span>
                    </div>
                </div>
                <div class="p-4">
                    <div><span class="badge bg-danger bg-opacity-15 text-danger">Cybersecurity</span></div>
                    <h4 class="fw-bold mt-3">MediShield Data Protection</h4>
                    <p class="text-secondary">HIPAA-compliant security framework for Ugandan healthcare provider (electronic records).</p>
                    <div class="project-stats d-flex justify-content-between">
                        <small><i class="fas fa-lock text-primary me-1"></i> End-to-end encryption</small>
                        <small><i class="fas fa-certificate text-primary me-1"></i> Fully compliant</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-5">
        <a href="#" class="btn-primary-round px-5"><i class="fas fa-briefcase me-2"></i> View All Case Studies</a>
    </div>
</div>

<!-- Client Testimonial with Project Context -->
<div class="container my-5" data-aos="fade-up">
    <div class="bg-light rounded-5 p-5 text-center" style="background: linear-gradient(115deg, #f8fcff, #ffffff);">
        <i class="fas fa-quote-right fa-3x text-primary opacity-25 mb-3"></i>
        <h3 class="fw-bold fs-2">"TechSate delivered our banking security portal ahead of schedule. Their expertise prevented potential breaches and gave our customers confidence."</h3>
        <p class="mt-4 fw-semibold">— Dr. Sarah Namukasa, Head of Digital, Zenith Bank Uganda</p>
        <div class="mt-3"><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i></div>
    </div>
</div>

<!-- CTA Section -->
<div class="container my-5">
    <div class="bg-primary text-white p-5 rounded-5 text-center" style="background: linear-gradient(135deg, #0A66FF, #004ecc);" data-aos="zoom-in">
        <h2 class="display-6 fw-bold">Have a project in mind?</h2>
        <p class="fs-4 mt-2 opacity-90">Let's turn your idea into a success story. Get a free consultation.</p>
        <a href="#" class="btn btn-light text-primary rounded-pill px-5 py-3 mt-3 fw-bold"><i class="fas fa-paper-plane me-2"></i> Start your project →</a>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <img src="img/techsate_logo.png" alt="TechSate" height="45" class="mb-3 bg-white rounded p-1">
                <p>Innovation-driven IT solutions for modern African enterprises. 247+ projects delivered with excellence.</p>
                <div class="social-icons">
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h5>Explore</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Portfolio</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Case Studies</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Testimonials</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact</h5>
                <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i> Sky City Building, Kampala</p>
                <p class="text-white-50"><i class="fas fa-phone-alt me-2"></i> +256 702 082209</p>
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> projects@techsate.com</p>
            </div>
            <div class="col-md-3">
                <h5>Support</h5>
                <p class="text-white-50">24/7 client support: <span class="text-primary">+256 702 082209</span></p>
            </div>
        </div>
        <hr class="mt-4">
        <div class="text-center text-white-50 small">© 2025 TechSate — Digital Innovation Architects. All rights reserved. Proudly African.</div>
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
    const statsPanel = document.querySelector('.stats-panel-projects');
    if(statsPanel) statsObs.observe(statsPanel);
    
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item-card');
    
    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filterValue = btn.getAttribute('data-filter');
            
            projectItems.forEach(item => {
                if(filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                    item.style.display = 'block';
                    setTimeout(() => { item.style.opacity = '1'; item.style.transform = 'scale(1)'; }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.95)';
                    setTimeout(() => { item.style.display = 'none'; }, 200);
                }
            });
        });
    });
    
    // Remove spinner
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
</script>
</body>
</html>