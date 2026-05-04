<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - Client Testimonials | What Our Customers Say</title>
    <meta name="description" content="Read authentic success stories from TechSate's satisfied clients. See how our IT solutions have transformed businesses across Africa.">
    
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
            --grad-primary: linear-gradient(135deg, #0A66FF 0%, #0052CC 100%);
        }
        
        .navbar-glass {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(16px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.02);
            padding: 0.9rem 0;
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
        }
        
        .hero-testimonials {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 80% 30%, #f5faff, #eef2fc);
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
        
        .stats-panel-testimonials {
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
        
        /* Testimonial Card Premium */
        .testimonial-card-premium {
            background: white;
            border-radius: 32px;
            padding: 2rem;
            transition: all 0.4s;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.03);
        }
        .testimonial-card-premium:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -18px rgba(10,102,255,0.15);
            border-color: rgba(10,102,255,0.2);
        }
        .quote-icon {
            font-size: 3rem;
            color: rgba(10,102,255,0.15);
            margin-bottom: 1rem;
        }
        .testimonial-text {
            font-size: 1rem;
            line-height: 1.6;
            color: #334155;
            margin-bottom: 1.5rem;
            font-style: normal;
        }
        .rating-stars {
            color: #fbbf24;
            margin-bottom: 1rem;
        }
        .author-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #f0f2f5;
        }
        .author-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
        }
        .author-name {
            font-weight: 700;
            margin-bottom: 0.2rem;
        }
        .author-title {
            font-size: 0.8rem;
            color: var(--tech-blue);
        }
        
        /* Featured Testimonial */
        .featured-testimonial {
            background: linear-gradient(115deg, #0A2540 0%, #0A66FF 100%);
            border-radius: 40px;
            padding: 3rem;
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.5rem; }
            .stat-number-lg { font-size: 32px; }
            .stat-modern { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem; }
            .stat-modern:last-child { border-bottom: none; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#"><img src="img/techsate_logo.png" alt="TechSate" height="48"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Testimonials</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <a href="#" class="btn-outline-glow"><i class="fas fa-headset me-2"></i>24/7 Support</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-testimonials pt-5 mt-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="hero-badge"><i class="fas fa-star me-1"></i> 300+ Success Stories</span>
                <h1 class="display-hero mb-4">What our <span style="color:var(--tech-blue);">clients</span> say about us</h1>
                <p class="fs-4 text-secondary mb-4">Real stories, real results — from startups to enterprises across Africa.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#testimonialsGrid" class="btn-primary-round" style="background: var(--tech-blue); border-radius: 50px; padding: 14px 36px; font-weight: 600; color: white; text-decoration: none;"><i class="fas fa-arrow-down me-2"></i> Read Stories</a>
                    <a href="#" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2"><i class="fas fa-pen me-2"></i> Share Your Story</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0" data-aos="fade-left">
                <div class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-4">
                        <div class="carousel-item active">
                            <img src="https://images.pexels.com/photos/3184423/pexels-photo-3184423.jpeg?auto=compress&cs=tinysrgb&w=800" class="img-fluid rounded-4 shadow-lg" alt="Happy Clients">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Panel -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-panel-testimonials" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-smile fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="300">0</span>+</div>
                <p class="fw-semibold mt-1">Happy Clients</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-star fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">4.9</div>
                <p class="fw-semibold mt-1">Average Rating</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-undo fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="95">0</span>%</div>
                <p class="fw-semibold mt-1">Repeat Business</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-globe fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="12">0</span></div>
                <p class="fw-semibold mt-1">Countries Served</p>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Grid -->
<div class="container py-5 my-4" id="testimonialsGrid">
    <div class="text-center mb-5" data-aos="fade-up">
        <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill"><i class="fas fa-quote-right me-1"></i> Client Love</span>
        <h2 class="display-5 fw-bold mt-3">Trusted by <span class="text-primary">businesses</span> across Africa</h2>
        <p class="fs-5 text-secondary mx-auto" style="max-width: 680px;">Don't just take our word for it — hear from our amazing clients.</p>
    </div>
    
    <div class="row g-4">
        <!-- Testimonial 1 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="testimonial-card-premium d-flex flex-column">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"TechSate transformed our online presence completely. Their team delivered a stunning e-commerce website that increased our sales by 150% within just 3 months. Highly recommended!"</p>
                <div class="author-section">
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="John Mukasa" class="author-avatar">
                    <div>
                        <div class="author-name">John Mukasa</div>
                        <div class="author-title">CEO, Mukasa Enterprises</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 2 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
            <div class="testimonial-card-premium d-flex flex-column">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"The cybersecurity solutions TechSate implemented saved our company from a potential data breach. Their team is professional, responsive, and truly experts in their field."</p>
                <div class="author-section">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Sarah Namutebi" class="author-avatar">
                    <div>
                        <div class="author-name">Sarah Namutebi</div>
                        <div class="author-title">Marketing Director</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 3 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="testimonial-card-premium d-flex flex-column">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"Working with TechSate has been a game-changer for my business. Their digital marketing strategies helped me reach customers I never thought possible."</p>
                <div class="author-section">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="James Okello" class="author-avatar">
                    <div>
                        <div class="author-name">James Okello</div>
                        <div class="author-title">Small Business Owner</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 4 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="250">
            <div class="testimonial-card-premium d-flex flex-column">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"The custom healthcare portal TechSate built streamlined our patient management system completely. Now we can serve more patients efficiently. Excellent work!"</p>
                <div class="author-section">
                    <img src="https://randomuser.me/api/portraits/women/33.jpg" alt="Dr. Grace Nalwoga" class="author-avatar">
                    <div>
                        <div class="author-name">Dr. Grace Nalwoga</div>
                        <div class="author-title">Healthcare Provider</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 5 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="testimonial-card-premium d-flex flex-column">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"TechSate developed a custom CRM for our business that has revolutionized how we manage customer relationships. The team understood our needs perfectly."</p>
                <div class="author-section">
                    <img src="https://randomuser.me/api/portraits/men/52.jpg" alt="Peter Wasswa" class="author-avatar">
                    <div>
                        <div class="author-name">Peter Wasswa</div>
                        <div class="author-title">Founder, Wasswa Tech</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Testimonial 6 -->
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="350">
            <div class="testimonial-card-premium d-flex flex-column">
                <div class="quote-icon"><i class="fas fa-quote-left"></i></div>
                <div class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <p class="testimonial-text">"The mobile app TechSate built for my online store has transformed my business. My customers love the seamless shopping experience. Thank you!"</p>
                <div class="author-section">
                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Mariam Nankya" class="author-avatar">
                    <div>
                        <div class="author-name">Mariam Nankya</div>
                        <div class="author-title">E-commerce Entrepreneur</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Testimonial Section -->
<div class="container my-5" data-aos="zoom-in">
    <div class="featured-testimonial text-white">
        <div class="row align-items-center">
            <div class="col-lg-9">
                <i class="fas fa-quote-left fa-3x opacity-25 mb-3 d-block"></i>
                <h3 class="fw-bold mb-3">"TechSate didn't just build our platform — they became a true partner in our growth journey. Their team went above and beyond to ensure our success."</h3>
                <div class="d-flex align-items-center gap-3 mt-4">
                    <img src="https://randomuser.me/api/portraits/women/79.jpg" alt="Client" class="rounded-circle" width="60" height="60" style="object-fit: cover;">
                    <div>
                        <div class="fw-bold fs-5">Rebecca Ainomugisha</div>
                        <div class="opacity-75">CEO, Pearl Logistics</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 text-center mt-4 mt-lg-0">
                <div class="display-1 fw-bold">4.9</div>
                <div class="rating-stars mb-2"><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star text-warning"></i><i class="fas fa-star-half-alt text-warning"></i></div>
                <div class="small">Based on 247+ reviews</div>
            </div>
        </div>
    </div>
</div>

<!-- Trust Badges Section -->
<div class="container text-center py-4" data-aos="fade-up">
    <p class="text-secondary mb-3">TRUSTED BY LEADING COMPANIES</p>
    <div class="d-flex flex-wrap justify-content-center gap-4 gap-md-5 align-items-center">
        <span class="opacity-50 fw-bold fs-5">Mukasa Ent.</span>
        <span class="opacity-50 fw-bold fs-5">Pearl Logistics</span>
        <span class="opacity-50 fw-bold fs-5">Wasswa Tech</span>
        <span class="opacity-50 fw-bold fs-5">Nalwoga Health</span>
        <span class="opacity-50 fw-bold fs-5">Namutebi Group</span>
    </div>
</div>

<!-- CTA Section -->
<div class="container my-5" data-aos="zoom-in">
    <div class="bg-primary text-white p-5 rounded-5 text-center" style="background: linear-gradient(135deg, #0A66FF, #004ecc);">
        <h2 class="display-6 fw-bold">Ready to become our next success story?</h2>
        <p class="fs-4 mt-2 opacity-90">Join hundreds of satisfied clients who trust TechSate for their IT needs.</p>
        <a href="#" class="btn btn-light text-primary rounded-pill px-5 py-3 mt-3 fw-bold"><i class="fas fa-calendar-alt me-2"></i> Start Your Project</a>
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
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> hello@techsate.com</p>
            </div>
            <div class="col-md-3">
                <h5>Follow Us</h5>
                <p class="text-white-50">Join our community for tech insights and success stories.</p>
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
    const statsPanel = document.querySelector('.stats-panel-testimonials');
    if(statsPanel) statsObs.observe(statsPanel);
    
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
    
    const style = document.createElement('style');
    style.textContent = `.btn-primary-round:hover { background: #0052CC; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,102,255,0.3); }`;
    document.head.appendChild(style);
</script>
</body>
</html>