<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - The Innovation Architects | About Us</title>
    <meta name="description" content="TechSate is not just an IT company — we are digital partners. Award-winning agency for web, cybersecurity, and creative tech solutions in Africa.">
    
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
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
            --deep-indigo: #0A2540;
            --electric-cyan: #00C2FF;
            --soft-glow: rgba(10,102,255,0.12);
            --warm-sand: #FDF8F0;
        }
        /* Modern Navbar */
        .navbar-glass {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(16px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.03);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        .navbar-brand img {
            transition: transform 0.2s;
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
            transition: all 0.2s;
        }
        .btn-outline-glow:hover {
            background: var(--tech-blue);
            color: white;
            box-shadow: 0 6px 14px rgba(10,102,255,0.3);
        }
        
        /* Hero section - Cinematic Visuals */
        .hero-cinematic {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 70% 30%, #f8fcff, #eef3fc);
            overflow: hidden;
        }
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }
        .shape-1, .shape-2, .shape-3 {
            position: absolute;
            background: linear-gradient(135deg, rgba(10,102,255,0.1), rgba(0,194,255,0.05));
            border-radius: 60% 40% 50% 50%;
            filter: blur(55px);
        }
        .shape-1 { width: 450px; height: 450px; top: -100px; right: -100px; }
        .shape-2 { width: 350px; height: 350px; bottom: 10%; left: -80px; background: rgba(0,194,255,0.08);}
        .shape-3 { width: 280px; height: 280px; bottom: 20%; right: 15%; background: rgba(10,102,255,0.07);}
        
        .hero-badge {
            display: inline-block;
            background: rgba(10,102,255,0.12);
            backdrop-filter: blur(2px);
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--tech-blue);
            margin-bottom: 1.5rem;
        }
        .display-hero {
            font-size: 4.2rem;
            font-weight: 800;
            line-height: 1.2;
            background: linear-gradient(135deg, #0A2540, #0A66FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .floating-stats {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        /* Dynamic Counter Cards */
        .stats-grid-modern {
            background: white;
            border-radius: 60px;
            box-shadow: 0 45px 60px -25px rgba(0,0,0,0.12);
            margin-top: -65px;
            position: relative;
            z-index: 10;
            padding: 2rem 1.5rem;
        }
        .stat-block {
            text-align: center;
            border-right: 1px solid rgba(0,0,0,0.05);
        }
        .stat-block:last-child { border-right: none; }
        .stat-digit {
            font-size: 58px;
            font-weight: 800;
            background: linear-gradient(145deg, #0A66FF, #00A3FF);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -2px;
        }
        
        /* Visual Slider Replace static images (real company vibe) */
        .visual-story-slider {
            border-radius: 38px;
            overflow: hidden;
            box-shadow: 0 30px 45px -20px rgba(0,0,0,0.25);
        }
        .carousel-modern-item {
            height: 440px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .carousel-caption-glass {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.7), transparent);
            padding: 2rem 1.5rem 1.5rem;
            text-align: left;
            color: white;
        }
        
        /* Mission Vision futuristic */
        .glass-card-mv {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(10,102,255,0.2);
            border-radius: 48px;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        .glass-card-mv:hover {
            transform: translateY(-12px);
            border-color: var(--tech-blue);
            box-shadow: 0 25px 40px -16px rgba(10,102,255,0.4);
        }
        
        /* team cards with authentic African imagery */
        .team-card-3d {
            border-radius: 32px;
            overflow: hidden;
            background: white;
            transition: all 0.3s;
        }
        .team-card-3d:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 30px 35px -20px rgba(0,0,0,0.2);
        }
        .team-img-real {
            height: 300px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.5s;
        }
        .team-card-3d:hover .team-img-real {
            transform: scale(1.05);
        }
        
        /* Value pillars animated */
        .pillar-card {
            background: #ffffff;
            border-radius: 32px;
            transition: all 0.2s;
            border: 1px solid #edf2f7;
        }
        .pillar-card:hover {
            border-color: var(--tech-blue);
            box-shadow: 0 20px 30px -15px rgba(0,0,0,0.05);
        }
        
        .bg-brand-soft {
            background: linear-gradient(110deg, #f6faff 0%, #ffffff 100%);
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.6rem; }
            .stat-digit { font-size: 38px; }
            .stats-grid-modern { border-radius: 32px; margin-top: -40px; }
            .stat-block { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem 0;}
            .stat-block:last-child { border-bottom: none; }
        }
        
        .btn-primary-round {
            background: var(--tech-blue);
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 600;
            transition: 0.2s;
            border: none;
            color: white;
        }
        .btn-primary-round:hover {
            background: #0A58CA;
            transform: translateY(-2px);
            box-shadow: 0 12px 22px -8px rgba(10,102,255,0.5);
        }
        footer a {
            text-decoration: none;
            transition: color 0.2s;
        }
    </style>
</head>
<body>

<!-- Modern Light Navbar -->
<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="img/techsate_logo.png" alt="TechSate" height="48" class="d-inline-block align-text-top">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Team</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <a href="#" class="btn-outline-glow"><i class="fas fa-headset me-2"></i>24/7 Support</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Cinematic with visual impact -->
<section class="hero-cinematic pt-5 mt-4">
    <div class="floating-shapes">
        <div class="shape-1"></div>
        <div class="shape-2"></div>
        <div class="shape-3"></div>
    </div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right" data-aos-duration="1000">
                <span class="hero-badge"><i class="fas fa-bolt me-1"></i> Proudly African · Global Impact</span>
                <h1 class="display-hero mb-3">Crafting <span style="color:var(--tech-blue); background: none; -webkit-text-fill-color: var(--tech-blue);">digital excellence</span> from Africa to the world</h1>
                <p class="fs-4 text-secondary mb-4">We blend bold creativity, ironclad security, and future-ready AI to supercharge your business. Over 138+ successful transformations across 12 countries.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#" class="btn-primary-round"><i class="fas fa-play-circle me-2"></i> Watch Our Story</a>
                    <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2">Explore culture →</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0" data-aos="fade-left" data-aos-delay="200">
                <div class="floating-stats text-center">
                    <img src="https://images.pexels.com/photos/3184423/pexels-photo-3184423.jpeg?auto=compress&cs=tinysrgb&w=800" alt="TechSate African team collaboration" class="img-fluid rounded-5 shadow-lg" style="border-radius: 2.5rem; object-fit: cover; height: 380px; width: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Stats Section - Real Numbers with Icons -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-grid-modern" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-block py-3">
                <div><i class="fas fa-globe-africa fa-2x text-primary mb-2 opacity-75"></i></div>
                <div class="stat-digit"><span class="countup" data-count="138">0</span>+</div>
                <p class="fw-semibold mt-1">Happy Clients</p>
                <small class="text-muted">across Africa & beyond</small>
            </div>
            <div class="col-md-3 col-6 stat-block py-3">
                <div><i class="fas fa-rocket fa-2x text-primary mb-2"></i></div>
                <div class="stat-digit"><span class="countup" data-count="247">0</span>+</div>
                <p class="fw-semibold mt-1">Projects Done</p>
                <small class="text-muted">web, mobile & AI</small>
            </div>
            <div class="col-md-3 col-6 stat-block py-3">
                <div><i class="fas fa-user-shield fa-2x text-primary mb-2"></i></div>
                <div class="stat-digit"><span class="countup" data-count="98">0</span>%</div>
                <p class="fw-semibold mt-1">Client Retention</p>
                <small class="text-muted">trust & reliability</small>
            </div>
            <div class="col-md-3 col-6 stat-block py-3">
                <div><i class="fas fa-star fa-2x text-primary mb-2"></i></div>
                <div class="stat-digit">5.0</div>
                <p class="fw-semibold mt-1">Avg Rating</p>
                <small class="text-muted">excellence verified</small>
            </div>
        </div>
    </div>
</div>

<!-- About Visual Slider (Authentic African workspaces) -->
<div class="container my-5 pt-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="fade-right">
            <div class="visual-story-slider">
                <div id="storyCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="carousel-modern-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2)), url('https://images.pexels.com/photos/3184419/pexels-photo-3184419.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                <div class="carousel-caption-glass"><i class="fas fa-code me-2"></i> Kampala innovation hub — full-stack dev team</div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="carousel-modern-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2)), url('https://images.pexels.com/photos/3184292/pexels-photo-3184292.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                <div class="carousel-caption-glass"><i class="fas fa-shield-haltered me-2"></i> Cybersecurity command center — protecting your assets</div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="carousel-modern-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.4), rgba(0,0,0,0.2)), url('https://images.pexels.com/photos/3861969/pexels-photo-3861969.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1');">
                                <div class="carousel-caption-glass"><i class="fas fa-chalkboard-user me-2"></i> Client collaboration & agile workshops</div>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#storyCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#storyCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill mb-3"><i class="fas fa-info-circle me-1"></i> Who we are</span>
            <h2 class="display-5 fw-bold">We don’t just <span class="text-primary">write code</span>, we architect African tech excellence.</h2>
            <p class="lead mt-3 text-secondary">TechSate is a full-cycle IT powerhouse based in Kampala, serving enterprises & startups across Africa & globally. With a combined 45+ years of engineering expertise, we fuse modern design, AI-driven analytics, and enterprise cybersecurity into solutions that perform.</p>
            <p class="mb-4">Our approach blends radical transparency with agile delivery: from local SMEs to international brands, we treat every project as a mission. Our partnerships have accelerated digital revenue by an average of 187% for clients, and we're proud to be 100% African-led.</p>
            <div class="d-flex flex-wrap gap-4 mt-3">
                <div><i class="fas fa-check-circle text-primary me-2"></i> <strong>ISO 27001</strong> certified processes</div>
                <div><i class="fas fa-check-circle text-primary me-2"></i> <strong>24/7</strong> dedicated support</div>
                <div><i class="fas fa-check-circle text-primary me-2"></i> <strong>100+</strong> tech specialists (African talent)</div>
            </div>
            <a href="#" class="btn-primary-round mt-4 d-inline-block">Discover our mission <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</div>

<!-- Mission & Vision with futuristic glassmorphism -->
<div class="container py-5 my-3">
    <div class="row g-4">
        <div class="col-md-6" data-aos="zoom-in-up">
            <div class="glass-card-mv p-5 h-100">
                <div class="mb-4"><i class="fas fa-bullseye fa-3x text-primary"></i></div>
                <h3 class="fw-bold">Our Mission</h3>
                <p class="fs-5 mt-3">Democratize advanced technology across African markets — delivering scalable, secure, and intuitive IT ecosystems that empower local enterprises to compete globally while creating opportunities.</p>
                <hr class="my-3 w-25">
                <small class="text-primary fw-semibold">#TechWithoutBoundaries</small>
            </div>
        </div>
        <div class="col-md-6" data-aos="zoom-in-up" data-aos-delay="150">
            <div class="glass-card-mv p-5 h-100">
                <div class="mb-4"><i class="fas fa-eye fa-3x text-primary"></i></div>
                <h3 class="fw-bold">Our Vision</h3>
                <p class="fs-5 mt-3">Be the most trusted digital transformation partner in Africa, recognized globally for innovative tech solutions that redefine what's possible — and to catalyze a new era of African tech leadership driving continental prosperity.</p>
                <hr class="my-3 w-25">
                <small class="text-primary fw-semibold">2030: Impact 10,000+ businesses</small>
            </div>
        </div>
    </div>
</div>

<!-- Value pillars (Why choose) fresh approach -->
<div class="bg-brand-soft py-5 my-4">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h6 class="text-primary fw-bold text-uppercase tracking-wide"><i class="fas fa-gem me-1"></i> Our Pillars</h6>
            <h2 class="display-6 fw-semibold">Built on trust, innovation & unwavering quality</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6" data-aos="flip-left">
                <div class="pillar-card p-4 text-center h-100">
                    <div class="bg-light rounded-4 d-inline-flex p-3 mb-3"><i class="fas fa-brain fa-3x text-primary"></i></div>
                    <h5>AI-First mindset</h5>
                    <p class="small">Leverage predictive analytics and automation for business growth.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="100">
                <div class="pillar-card p-4 text-center h-100">
                    <div class="bg-light rounded-4 d-inline-flex p-3 mb-3"><i class="fas fa-handshake fa-3x text-primary"></i></div>
                    <h5>Partnership synergy</h5>
                    <p class="small">We embed within your team for true collaboration and shared wins.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="200">
                <div class="pillar-card p-4 text-center h-100">
                    <div class="bg-light rounded-4 d-inline-flex p-3 mb-3"><i class="fas fa-shield-haltered fa-3x text-primary"></i></div>
                    <h5>Zero-trust security</h5>
                    <p class="small">Enterprise-grade protection for every layer of your infrastructure.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="flip-left" data-aos-delay="300">
                <div class="pillar-card p-4 text-center h-100">
                    <div class="bg-light rounded-4 d-inline-flex p-3 mb-3"><i class="fas fa-infinity fa-3x text-primary"></i></div>
                    <h5>Scalable future</h5>
                    <p class="small">Architectures that grow with your ambition, from MVP to enterprise.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Real Team section - Authentic African leadership (replaced with African images) -->
<div class="container py-5">
    <div class="text-center" data-aos="fade-up">
        <span class="badge bg-secondary bg-opacity-10 text-secondary px-4 py-2 rounded-pill mb-2"><i class="fas fa-users"></i> The humans behind the code</span>
        <h2 class="display-6 fw-bold">Meet the minds shaping tomorrow</h2>
        <p class="lead text-secondary w-75 mx-auto">Diverse African experts working relentlessly to craft elegant solutions for a digital future.</p>
    </div>
    <div class="row mt-5 g-4">
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="0">
            <div class="team-card-3d shadow-sm">
                <img src="https://images.pexels.com/photos/2380794/pexels-photo-2380794.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&dpr=1" class="team-img-real" alt="African CEO">
                <div class="p-3">
                    <h5 class="fw-bold mb-0">Dennis M. Kato</h5>
                    <p class="text-primary">CEO & Founder</p>
                    <small class="text-muted">15+ years cloud strategy, Pan-African tech advocate</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="team-card-3d shadow-sm">
                <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&dpr=1" class="team-img-real" alt="African female CTO">
                <div class="p-3">
                    <h5 class="fw-bold mb-0">Ruth Achieng</h5>
                    <p class="text-primary">Chief Technology Officer</p>
                    <small class="text-muted">AI/ML specialist, former Google, Ugandan innovator</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="team-card-3d shadow-sm">
                <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&dpr=1" class="team-img-real" alt="African Security Director">
                <div class="p-3">
                    <h5 class="fw-bold mb-0">James O. Otim</h5>
                    <p class="text-primary">Cybersecurity Director</p>
                    <small class="text-muted">OSCP, CEH certified, ethical hacking expert</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="team-card-3d shadow-sm">
                <img src="https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&dpr=1" class="team-img-real" alt="African Product Head">
                <div class="p-3">
                    <h5 class="fw-bold mb-0">Nakato Grace</h5>
                    <p class="text-primary">Head of Product</p>
                    <small class="text-muted">Design & UX visionary, award-winning strategist</small>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4 justify-content-center g-4">
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="team-card-3d shadow-sm">
                <img src="https://images.pexels.com/photos/3785428/pexels-photo-3785428.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&dpr=1" class="team-img-real" alt="African Lead Engineer">
                <div class="p-3">
                    <h5 class="fw-bold mb-0">Samuel Mugisha</h5>
                    <p class="text-primary">Lead Full-Stack Architect</p>
                    <small class="text-muted">10+ years, scalable systems specialist</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="team-card-3d shadow-sm">
                <img src="https://images.pexels.com/photos/1239288/pexels-photo-1239288.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&dpr=1" class="team-img-real" alt="African Women in Tech">
                <div class="p-3">
                    <h5 class="fw-bold mb-0">Beatrice Nanyonga</h5>
                    <p class="text-primary">Digital Transformation Lead</p>
                    <small class="text-muted">Change management & enterprise strategy</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Call to action immersive -->
<div class="container my-5" data-aos="zoom-in">
    <div class="bg-primary text-white p-5 rounded-5 text-center" style="background: linear-gradient(135deg, #0A66FF, #004ecc);">
        <h2 class="display-6 fw-bold">Join the digital revolution</h2>
        <p class="fs-4 mt-2 opacity-90">Partner with TechSate to scale new heights. Let's transform your vision into reality — the African way.</p>
        <a href="#" class="btn btn-light text-primary rounded-pill px-5 py-3 mt-3 fw-bold"><i class="fas fa-calendar-alt me-2"></i> Book free consultation →</a>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <img src="img/techsate_logo.png" alt="logo" height="45" class="mb-3 bg-white rounded p-1">
                <p>Innovation · Security · Growth. TechSate delivers next-gen IT solutions that make a difference from Africa to the world.</p>
                <div class="social-icons mt-3">
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="text-white me-3 fs-5"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h5>Explore</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">About</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Services</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Careers</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact</h5>
                <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i> Sky City Building @Rooftop, Bwaise, Kampala</p>
                <p class="text-white-50"><i class="fas fa-phone-alt me-2"></i> +256 702 082209</p>
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> techsatetechnologies@gmail.com</p>
            </div>
            <div class="col-md-3">
                <h5>Newsletter</h5>
                <div class="input-group">
                    <input type="email" class="form-control bg-dark text-white" placeholder="Your email">
                    <button class="btn btn-primary">→</button>
                </div>
                <small class="text-white-50 mt-2 d-block">Get tech insights & offers</small>
            </div>
        </div>
        <hr class="mt-4">
        <div class="text-center text-white-50 small">© 2025 TechSate — Innovation Architects. All rights reserved. Proudly African.</div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 80 });
    
    // Counter animation
    const counters = document.querySelectorAll('.countup');
    const animateCounters = () => {
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            let current = 0;
            const increment = target / 65;
            const updateCounter = () => {
                current += increment;
                if(current < target) {
                    counter.innerText = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.innerText = target;
                }
            };
            updateCounter();
        });
    };
    const statsSection = document.querySelector('.stats-grid-modern');
    const observer = new IntersectionObserver((entries) => {
        if(entries[0].isIntersecting) {
            animateCounters();
            observer.disconnect();
        }
    }, { threshold: 0.4 });
    if(statsSection) observer.observe(statsSection);
    
    // remove spinner if present
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
</script>
</body>
</html>