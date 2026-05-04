<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - Premium IT Services | Digital Solutions Agency</title>
    <meta name="description" content="TechSate offers cutting-edge IT services: web development, cybersecurity, AI solutions, digital marketing & software engineering. Tailored for African businesses.">
    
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
            --cyan-glow: #00C2FF;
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
        
        /* Hero Cinematic Section */
        .hero-services {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 20% 30%, #f5faff, #eef2fc);
            overflow: hidden;
        }
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }
        .blob-1, .blob-2 {
            position: absolute;
            background: radial-gradient(circle, rgba(10,102,255,0.08), transparent);
            border-radius: 50%;
            filter: blur(60px);
        }
        .blob-1 { width: 500px; height: 500px; top: -150px; right: -100px; }
        .blob-2 { width: 400px; height: 400px; bottom: -80px; left: -80px; background: radial-gradient(circle, rgba(0,194,255,0.08), transparent);}
        
        .hero-badge {
            background: rgba(10,102,255,0.12);
            backdrop-filter: blur(4px);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--tech-blue);
            display: inline-block;
            margin-bottom: 1.5rem;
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
        
        /* Stats panel modern */
        .stats-panel {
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
        
        /* Service Cards with Hover Video effect */
        .service-card-premium {
            background: white;
            border-radius: 32px;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            height: 100%;
        }
        .service-card-premium:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 40px -20px rgba(10,102,255,0.25);
            border-color: rgba(10,102,255,0.2);
        }
        .service-icon-wrapper {
            background: linear-gradient(135deg, #f0f7ff, #ffffff);
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 30px;
            margin-bottom: 1.5rem;
        }
        .service-icon {
            font-size: 48px;
            color: var(--tech-blue);
        }
        .btn-service {
            background: transparent;
            border: 1.5px solid var(--tech-blue);
            border-radius: 40px;
            padding: 8px 24px;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-service:hover {
            background: var(--tech-blue);
            color: white;
        }
        
        /* Carousel Slider for service showcase (visual slider) */
        .showcase-slider {
            border-radius: 36px;
            overflow: hidden;
            box-shadow: 0 30px 35px -20px rgba(0,0,0,0.2);
        }
        .slider-item {
            height: 420px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .slider-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.7), transparent);
            padding: 2rem 1.8rem;
            color: white;
        }
        
        /* Process Steps */
        .process-step {
            background: white;
            border-radius: 28px;
            padding: 2rem;
            transition: 0.3s;
            height: 100%;
            border: 1px solid #f0f0f0;
        }
        .process-step:hover {
            border-color: var(--tech-blue);
            box-shadow: 0 15px 25px -12px rgba(0,0,0,0.08);
        }
        .step-number {
            width: 55px;
            height: 55px;
            background: rgba(10,102,255,0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 28px;
            color: var(--tech-blue);
            margin-bottom: 1.2rem;
        }
        
        /* CTA Advanced */
        .cta-advanced {
            background: linear-gradient(115deg, #0A2540 0%, #0A66FF 100%);
            border-radius: 60px;
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.5rem; }
            .stat-number-lg { font-size: 36px; }
            .stat-modern { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem; }
            .stat-modern:last-child { border-bottom: none; }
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
                <li class="nav-item"><a class="nav-link active" href="#">Services</a></li>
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

<!-- Hero with Visual Background -->
<section class="hero-services pt-5 mt-4">
    <div class="floating-elements">
        <div class="blob-1"></div>
        <div class="blob-2"></div>
    </div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="hero-badge"><i class="fas fa-cogs me-1"></i> Our Expertise</span>
                <h1 class="display-hero mb-4">Scalable <span style="color:var(--tech-blue);">IT solutions</span> designed for growth</h1>
                <p class="fs-4 text-secondary mb-4">From AI-driven platforms to military-grade cybersecurity — we deliver technology that transforms businesses across Africa.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#" class="btn-primary-round"><i class="fas fa-chalkboard-user me-2"></i> Explore Services</a>
                    <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2">View case studies →</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0" data-aos="fade-left">
                <div class="showcase-slider">
                    <div id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4">
                            <div class="carousel-item active">
                                <div class="slider-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                    <div class="slider-caption"><i class="fas fa-brain me-2"></i> AI & automation specialists</div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="slider-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/1181269/pexels-photo-1181269.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                    <div class="slider-caption"><i class="fas fa-shield-alt me-2"></i> 24/7 cybersecurity operations</div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="slider-item" style="background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=800');">
                                    <div class="slider-caption"><i class="fas fa-chart-line me-2"></i> Data-driven digital growth</div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Enhanced Stats Section (Dynamic Numbers) -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-panel" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-globe-africa fa-2x text-primary mb-2 opacity-75"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="138">0</span>+</div>
                <p class="fw-semibold mt-1">Active Clients</p>
                <small class="text-muted">across 12 countries</small>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-laptop-code fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="247">0</span>+</div>
                <p class="fw-semibold mt-1">Projects Completed</p>
                <small class="text-muted">web, mobile & AI</small>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-trophy fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="98">0</span>%</div>
                <p class="fw-semibold mt-1">Client Retention</p>
                <small class="text-muted">satisfaction rate</small>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-star fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">5.0</div>
                <p class="fw-semibold mt-1">Global Rating</p>
                <small class="text-muted">excellence certified</small>
            </div>
        </div>
    </div>
</div>

<!-- Main Services Grid with Modern Cards -->
<div class="container py-5 my-4">
    <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill"><i class="fas fa-microchip me-1"></i> What we deliver</span>
        <h2 class="display-5 fw-bold mt-3">Comprehensive <span class="text-primary">IT Ecosystem</span> for modern business</h2>
        <p class="fs-5 text-secondary mx-auto" style="max-width: 700px;">End-to-end technology services tailored to accelerate your digital transformation journey.</p>
    </div>
    
    <div class="row g-4">
        <!-- Service 1 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-card-premium p-4">
                <div class="service-icon-wrapper"><i class="fas fa-code service-icon"></i></div>
                <h3 class="fw-bold">Web Development</h3>
                <p class="text-secondary">Modern web apps with React, Vue, Laravel — scalable, secure, lightning-fast performance.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Custom CMS & E‑commerce</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i> PWA & Headless solutions</li>
                </ul>
                <a href="#" class="btn-service d-inline-block mt-3 text-decoration-none">Explore →</a>
            </div>
        </div>
        <!-- Service 2 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card-premium p-4">
                <div class="service-icon-wrapper"><i class="fas fa-shield-alt service-icon"></i></div>
                <h3 class="fw-bold">Cybersecurity</h3>
                <p class="text-secondary">Threat monitoring, penetration testing, compliance (ISO 27001) to keep your data fortress safe.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle text-primary me-2"></i> 24/7 SOC monitoring</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Incident response</li>
                </ul>
                <a href="#" class="btn-service d-inline-block mt-3 text-decoration-none">Explore →</a>
            </div>
        </div>
        <!-- Service 3 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card-premium p-4">
                <div class="service-icon-wrapper"><i class="fas fa-chart-line service-icon"></i></div>
                <h3 class="fw-bold">Digital Marketing</h3>
                <p class="text-secondary">SEO, performance marketing, social media strategies that drive measurable ROI.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Data-driven campaigns</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Conversion optimization</li>
                </ul>
                <a href="#" class="btn-service d-inline-block mt-3 text-decoration-none">Explore →</a>
            </div>
        </div>
        <!-- Service 4 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-card-premium p-4">
                <div class="service-icon-wrapper"><i class="fas fa-mobile-alt service-icon"></i></div>
                <h3 class="fw-bold">Mobile App Dev</h3>
                <p class="text-secondary">Native & cross-platform apps (Flutter, React Native) that engage users and scale.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle text-primary me-2"></i> iOS & Android</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Backend integration</li>
                </ul>
                <a href="#" class="btn-service d-inline-block mt-3 text-decoration-none">Explore →</a>
            </div>
        </div>
        <!-- Service 5 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-card-premium p-4">
                <div class="service-icon-wrapper"><i class="fas fa-cloud-upload-alt service-icon"></i></div>
                <h3 class="fw-bold">Cloud Solutions</h3>
                <p class="text-secondary">AWS, Azure, Google Cloud migration, DevOps infrastructure, and serverless architecture.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle text-primary me-2"></i> 99.9% uptime SLA</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Cost optimization</li>
                </ul>
                <a href="#" class="btn-service d-inline-block mt-3 text-decoration-none">Explore →</a>
            </div>
        </div>
        <!-- Service 6 -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-card-premium p-4">
                <div class="service-icon-wrapper"><i class="fas fa-robot service-icon"></i></div>
                <h3 class="fw-bold">AI & Automation</h3>
                <p class="text-secondary">Custom AI models, chatbots, process automation, and predictive analytics.</p>
                <ul class="list-unstyled mt-3">
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Machine Learning integration</li>
                    <li><i class="fas fa-check-circle text-primary me-2"></i> Intelligent workflows</li>
                </ul>
                <a href="#" class="btn-service d-inline-block mt-3 text-decoration-none">Explore →</a>
            </div>
        </div>
    </div>
</div>

<!-- Process & How We Work (Visual workflow) -->
<div class="container-fluid bg-light py-5 my-5">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h5 class="text-primary fw-bold">Our Process</h5>
            <h2 class="display-6 fw-bold">Turning ideas into <span class="text-primary">impact</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3" data-aos="zoom-in">
                <div class="process-step text-center">
                    <div class="step-number mx-auto">1</div>
                    <h4>Discovery</h4>
                    <p class="text-secondary">Deep dive into your goals, pain points & technical requirements.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="process-step text-center">
                    <div class="step-number mx-auto">2</div>
                    <h4>Strategy & Design</h4>
                    <p class="text-secondary">Blueprint & UI/UX prototypes aligned with your brand.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="process-step text-center">
                    <div class="step-number mx-auto">3</div>
                    <h4>Agile Development</h4>
                    <p class="text-secondary">Sprint-based delivery with regular checkpoints.</p>
                </div>
            </div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="process-step text-center">
                    <div class="step-number mx-auto">4</div>
                    <h4>Launch & Scale</h4>
                    <p class="text-secondary">Deployment, training, continuous improvement & support.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Technology Stack Marquee (Visual badges) -->
<div class="container my-5 text-center">
    <p class="text-primary fw-semibold">TRUSTED TECH STACK</p>
    <div class="d-flex flex-wrap justify-content-center gap-3 mt-2">
        <span class="badge bg-white text-dark p-3 shadow-sm rounded-pill"><i class="fab fa-react text-primary me-1"></i> React</span>
        <span class="badge bg-white text-dark p-3 shadow-sm rounded-pill"><i class="fab fa-laravel text-danger me-1"></i> Laravel</span>
        <span class="badge bg-white text-dark p-3 shadow-sm rounded-pill"><i class="fab fa-python text-primary me-1"></i> Python</span>
        <span class="badge bg-white text-dark p-3 shadow-sm rounded-pill"><i class="fab fa-aws text-warning me-1"></i> AWS</span>
        <span class="badge bg-white text-dark p-3 shadow-sm rounded-pill"><i class="fas fa-database me-1"></i> MongoDB</span>
        <span class="badge bg-white text-dark p-3 shadow-sm rounded-pill"><i class="fas fa-shield-alt text-success me-1"></i> Zero Trust</span>
    </div>
</div>

<!-- Testimonial / Client success slider (Real stats in context) -->
<div class="container my-5">
    <div class="bg-white rounded-5 shadow-sm p-5" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-md-8">
                <i class="fas fa-quote-left fa-3x text-primary opacity-25 mb-3 d-block"></i>
                <h3 class="fw-bold">"TechSate transformed our entire digital infrastructure – from legacy systems to a cloud-native platform. Revenue grew by 154% in 6 months."</h3>
                <p class="mt-4"><strong>— Grace Mutesi, CEO of Pearl Logistics</strong> <span class="text-primary">★★★★★ (5.0)</span></p>
            </div>
            <div class="col-md-4 text-center">
                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="client" class="rounded-circle border border-3 border-primary" width="90">
                <p class="mt-2 fw-semibold">Trusted by 130+ companies</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section Premium -->
<div class="container my-5">
    <div class="cta-advanced text-white p-5 rounded-5 text-center" data-aos="zoom-in">
        <h2 class="display-6 fw-bold">Ready to accelerate your business?</h2>
        <p class="fs-4 mt-2 opacity-90">Get a custom IT roadmap from our experts – no obligation.</p>
        <a href="#" class="btn btn-light text-primary rounded-pill px-5 py-3 mt-3 fw-bold"><i class="fas fa-chalkboard me-2"></i> Book free strategy call →</a>
    </div>
</div>

<!-- Footer (Improved) -->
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
                <h5>Services</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Web Dev</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Cybersecurity</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Cloud</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact</h5>
                <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i> Sky City Building, Kampala</p>
                <p class="text-white-50"><i class="fas fa-phone-alt me-2"></i> +256 702 082209</p>
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> techsatetechnologies@gmail.com</p>
            </div>
            <div class="col-md-3">
                <h5>Support</h5>
                <p class="text-white-50">24/7 Technical assistance <br> <span class="text-primary">Emergency: +256 702 082209</span></p>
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
    const statsPanel = document.querySelector('.stats-panel');
    if(statsPanel) statsObs.observe(statsPanel);
    
    // Remove spinner simulation
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
</script>
</body>
</html>