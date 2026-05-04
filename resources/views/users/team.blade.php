<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - Our Team | Meet the Experts Behind the Innovation</title>
    <meta name="description" content="Meet TechSate's expert team of IT professionals, developers, cybersecurity specialists, and creative designers dedicated to delivering innovative solutions.">
    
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
        
        /* Modern Navbar */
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
        
        /* Hero Section */
        .hero-team {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 20% 30%, #f5faff, #eef2fc);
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
        .stats-panel-team {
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
        
        /* Team Cards Premium */
        .team-card-premium {
            background: white;
            border-radius: 32px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.04);
        }
        .team-card-premium:hover {
            transform: translateY(-12px);
            box-shadow: 0 30px 40px -18px rgba(10,102,255,0.2);
            border-color: rgba(10,102,255,0.2);
        }
        .team-img-wrapper {
            position: relative;
            overflow: hidden;
            height: 320px;
        }
        .team-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .team-card-premium:hover .team-img {
            transform: scale(1.08);
        }
        .team-social {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.7), transparent);
            padding: 1rem;
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            transition: bottom 0.3s;
        }
        .team-card-premium:hover .team-social {
            bottom: 0;
        }
        .team-social a {
            width: 36px;
            height: 36px;
            background: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--tech-blue);
            transition: all 0.2s;
        }
        .team-social a:hover {
            background: var(--tech-blue);
            color: white;
            transform: translateY(-3px);
        }
        .team-info {
            padding: 1.5rem;
            text-align: center;
        }
        .team-name {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        .team-position {
            color: var(--tech-blue);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }
        .team-bio {
            color: #5a6a7e;
            font-size: 0.85rem;
            line-height: 1.5;
        }
        
        /* Values Section */
        .value-icon {
            width: 80px;
            height: 80px;
            background: rgba(10,102,255,0.1);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .value-icon i {
            font-size: 40px;
            color: var(--tech-blue);
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.5rem; }
            .stat-number-lg { font-size: 32px; }
            .stat-modern { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem; }
            .stat-modern:last-child { border-bottom: none; }
        }
        
        .btn-primary-round {
            background: var(--tech-blue);
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary-round:hover {
            background: #0052CC;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,102,255,0.3);
            color: white;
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
                <li class="nav-item"><a class="nav-link active" href="#">Team</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <a href="#" class="btn-outline-glow"><i class="fas fa-headset me-2"></i>24/7 Support</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-team pt-5 mt-4">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="hero-badge"><i class="fas fa-users me-1"></i> The Minds Behind TechSate</span>
                <h1 class="display-hero mb-4">Meet the <span style="color:var(--tech-blue);">experts</span> driving digital transformation</h1>
                <p class="fs-4 text-secondary mb-4">A diverse team of 45+ passionate technologists, creatives, and problem-solvers committed to your success.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#teamGrid" class="btn-primary-round"><i class="fas fa-arrow-down me-2"></i> Meet Our Team</a>
                    <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2"><i class="fas fa-briefcase me-2"></i> Join Us</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0" data-aos="fade-left">
                <div class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-4">
                        <div class="carousel-item active">
                            <img src="https://images.pexels.com/photos/3184423/pexels-photo-3184423.jpeg?auto=compress&cs=tinysrgb&w=800" class="img-fluid rounded-4 shadow-lg" alt="TechSate Team">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Panel -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-panel-team" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-user-tie fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="45">0</span>+</div>
                <p class="fw-semibold mt-1">Team Members</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-code fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="28">0</span></div>
                <p class="fw-semibold mt-1">Years Combined Exp</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-trophy fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="12">0</span></div>
                <p class="fw-semibold mt-1">Industry Awards</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-certificate fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="86">0</span>+</div>
                <p class="fw-semibold mt-1">Certifications</p>
            </div>
        </div>
    </div>
</div>

<!-- Team Grid Section -->
<div class="container py-5 my-4" id="teamGrid">
    <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill"><i class="fas fa-star-of-life me-1"></i> Meet the Experts</span>
        <h2 class="display-5 fw-bold mt-3">The <span class="text-primary">people</span> behind your success</h2>
        <p class="fs-5 text-secondary mx-auto" style="max-width: 680px;">Passionate, innovative, and dedicated to delivering excellence in every project.</p>
    </div>
    
    <div class="row g-4">
        <!-- Team Member 1 - CEO -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/2380794/pexels-photo-2380794.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Dennis Kato" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Dennis M. Kato</h3>
                    <p class="team-position">CEO & Founder</p>
                    <p class="team-bio">15+ years in tech strategy, passionate about African digital transformation.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 2 - CTO -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Ruth Achieng" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Ruth Achieng</h3>
                    <p class="team-position">Chief Technology Officer</p>
                    <p class="team-bio">AI/ML specialist, ex-Google, leading our technical innovation.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 3 - Head of Security -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=600" alt="James Otim" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">James O. Otim</h3>
                    <p class="team-position">Cybersecurity Director</p>
                    <p class="team-bio">OSCP, CEH certified, protecting enterprises from evolving threats.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 4 - Product Head -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="250">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Nakato Grace" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-dribbble"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Nakato Grace</h3>
                    <p class="team-position">Head of Product</p>
                    <p class="team-bio">Design visionary, crafting intuitive user experiences.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 5 - Lead Engineer -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/3785428/pexels-photo-3785428.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Samuel Mugisha" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Samuel Mugisha</h3>
                    <p class="team-position">Lead Full-Stack Architect</p>
                    <p class="team-bio">10+ years, scalable systems expert, mentor to junior devs.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 6 - Digital Marketing Lead -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="350">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/1239288/pexels-photo-1239288.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Beatrice Nanyonga" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Beatrice Nanyonga</h3>
                    <p class="team-position">Digital Transformation Lead</p>
                    <p class="team-bio">Helping businesses navigate digital change with strategic insight.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 7 - Cloud Architect -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Michael Okello" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Michael Okello</h3>
                    <p class="team-position">Cloud Solutions Architect</p>
                    <p class="team-bio">AWS certified, expert in scalable cloud infrastructure.</p>
                </div>
            </div>
        </div>
        
        <!-- Team Member 8 - UI/UX Lead -->
        <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="450">
            <div class="team-card-premium">
                <div class="team-img-wrapper">
                    <img src="https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Phiona Nambi" class="team-img">
                    <div class="team-social">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-dribbble"></i></a>
                    </div>
                </div>
                <div class="team-info">
                    <h3 class="team-name">Phiona Nambi</h3>
                    <p class="team-position">UI/UX Design Lead</p>
                    <p class="team-bio">Creating beautiful, intuitive interfaces that users love.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Core Values Section -->
<div class="container-fluid bg-light py-5 my-4">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h5 class="text-primary fw-bold">Our Core Values</h5>
            <h2 class="display-6 fw-bold">What drives <span class="text-primary">our team</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 text-center" data-aos="zoom-in">
                <div class="value-icon mx-auto"><i class="fas fa-lightbulb"></i></div>
                <h4>Innovation</h4>
                <p class="text-secondary">Constantly pushing boundaries to find better solutions.</p>
            </div>
            <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="value-icon mx-auto"><i class="fas fa-handshake"></i></div>
                <h4>Integrity</h4>
                <p class="text-secondary">Honest, transparent, and ethical in all we do.</p>
            </div>
            <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="value-icon mx-auto"><i class="fas fa-users"></i></div>
                <h4>Collaboration</h4>
                <p class="text-secondary">Working together to achieve amazing results.</p>
            </div>
            <div class="col-md-3 text-center" data-aos="zoom-in" data-aos-delay="300">
                <div class="value-icon mx-auto"><i class="fas fa-chart-line"></i></div>
                <h4>Excellence</h4>
                <p class="text-secondary">Delivering quality that exceeds expectations.</p>
            </div>
        </div>
    </div>
</div>

<!-- Join CTA -->
<div class="container my-5" data-aos="zoom-in">
    <div class="bg-primary text-white p-5 rounded-5 text-center" style="background: linear-gradient(135deg, #0A66FF, #004ecc);">
        <h2 class="display-6 fw-bold">Want to join our team?</h2>
        <p class="fs-4 mt-2 opacity-90">We're always looking for talented individuals who share our passion for technology.</p>
        <a href="#" class="btn btn-light text-primary rounded-pill px-5 py-3 mt-3 fw-bold"><i class="fas fa-briefcase me-2"></i> View Open Positions</a>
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
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> careers@techsate.com</p>
            </div>
            <div class="col-md-3">
                <h5>Follow Us</h5>
                <p class="text-white-50">Stay updated on social media for daily tech tips and career opportunities.</p>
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
    const statsPanel = document.querySelector('.stats-panel-team');
    if(statsPanel) statsObs.observe(statsPanel);
    
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
</script>
</body>
</html>