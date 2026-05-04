<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>TechSate - Contact Us | Let's Build Something Great</title>
    <meta name="description" content="Get in touch with TechSate for IT solutions, web development, cybersecurity, and digital marketing. Free consultation. Kampala, Uganda.">
    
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
        
        /* Hero Section with Slidable Background */
        .hero-contact {
            position: relative;
            min-height: 85vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at 20% 40%, #f5faff, #eef2fc);
            overflow: hidden;
        }
        .floating-blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(10,102,255,0.08), transparent);
            border-radius: 50%;
            filter: blur(60px);
            top: -150px;
            right: -100px;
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
        .stats-panel-contact {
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
        
        /* Enhanced Contact Cards */
        .contact-card-premium {
            background: white;
            border-radius: 32px;
            padding: 2rem;
            transition: all 0.3s;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        }
        .contact-card-premium:hover {
            transform: translateY(-8px);
            border-color: rgba(10,102,255,0.2);
            box-shadow: 0 20px 35px -12px rgba(10,102,255,0.15);
        }
        .contact-icon-circle {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(10,102,255,0.1), rgba(0,194,255,0.05));
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
        }
        .contact-icon-circle i {
            font-size: 32px;
            color: var(--tech-blue);
        }
        
        /* Form Styling */
        .form-glass {
            background: white;
            border-radius: 36px;
            padding: 2rem;
            box-shadow: 0 15px 35px -15px rgba(0,0,0,0.08);
        }
        .form-control-modern {
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 14px 20px;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .form-control-modern:focus {
            border-color: var(--tech-blue);
            box-shadow: 0 0 0 4px rgba(10,102,255,0.1);
            outline: none;
        }
        .btn-submit-modern {
            background: var(--grad-primary);
            border: none;
            border-radius: 50px;
            padding: 14px 35px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-submit-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -10px rgba(10,102,255,0.4);
        }
        
        /* Map Container Enhanced */
        .map-enhanced {
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 35px -15px rgba(0,0,0,0.1);
            height: 380px;
        }
        .map-enhanced iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
        
        /* FAQ Accordion */
        .faq-item {
            border-bottom: 1px solid #edf2f7;
            padding: 1rem 0;
        }
        .faq-question {
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            color: #4a5568;
        }
        .faq-item.active .faq-answer {
            max-height: 150px;
            margin-top: 0.8rem;
        }
        
        @media (max-width: 768px) {
            .display-hero { font-size: 2.5rem; }
            .stat-number-lg { font-size: 32px; }
            .stat-modern { border-right: none; border-bottom: 1px solid #f0f0f0; padding: 1rem; }
            .stat-modern:last-child { border-bottom: none; }
        }
        
        .success-toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #10B981;
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            z-index: 1000;
            display: none;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            font-weight: 500;
        }
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: #25D366;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            box-shadow: 0 5px 15px rgba(37,211,102,0.3);
            transition: all 0.3s;
            z-index: 99;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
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
                <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Projects</a></li>
                <li class="nav-item"><a class="nav-link active" href="#">Contact</a></li>
            </ul>
            <div class="d-flex">
                <a href="#" class="btn-outline-glow"><i class="fas fa-headset me-2"></i>24/7 Support</a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section with Slidable Carousel Animation -->
<section class="hero-contact pt-5 mt-4">
    <div class="floating-blob"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="hero-badge"><i class="fas fa-comment-dots me-1"></i> Let's Talk</span>
                <h1 class="display-hero mb-4">Ready to <span style="color:var(--tech-blue);">transform</span> your digital presence?</h1>
                <p class="fs-4 text-secondary mb-4">Whether you have a question, a project idea, or just want to say hello — our team is ready to help you succeed.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="#contactFormSection" class="btn-primary-round" style="background: var(--tech-blue); border-radius: 50px; padding: 14px 36px; font-weight: 600; color: white; text-decoration: none; display: inline-block;"><i class="fas fa-paper-plane me-2"></i> Start a Conversation</a>
                    <a href="tel:+256702082209" class="btn btn-outline-secondary rounded-pill px-4 py-2 border-2"><i class="fas fa-phone-alt me-2"></i> +256 702 082209</a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0" data-aos="fade-left">
                <div class="showcase-carousel">
                    <div id="contactHeroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4">
                            <div class="carousel-item active">
                                <div class="carousel-project-item" style="height: 380px; background-size: cover; background-position: center; background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/3184423/pexels-photo-3184423.jpeg?auto=compress&cs=tinysrgb&w=800'); border-radius: 28px;">
                                    <div class="carousel-caption-glass" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(0deg, rgba(0,0,0,0.7), transparent); padding: 1.5rem; color: white; border-radius: 0 0 28px 28px;"><i class="fas fa-users me-2"></i> Our team is ready to assist you</div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-project-item" style="height: 380px; background-size: cover; background-position: center; background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/1181533/pexels-photo-1181533.jpeg?auto=compress&cs=tinysrgb&w=800'); border-radius: 28px;">
                                    <div class="carousel-caption-glass"><i class="fas fa-chalkboard-user me-2"></i> Free consultation for your project</div>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <div class="carousel-project-item" style="height: 380px; background-size: cover; background-position: center; background-image: linear-gradient(0deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1)), url('https://images.pexels.com/photos/3861964/pexels-photo-3861964.jpeg?auto=compress&cs=tinysrgb&w=800'); border-radius: 28px;">
                                    <div class="carousel-caption-glass"><i class="fas fa-headset me-2"></i> 24/7 technical support available</div>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#contactHeroSlider" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#contactHeroSlider" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Panel -->
<div class="container position-relative" style="z-index: 20;">
    <div class="stats-panel-contact" data-aos="fade-up">
        <div class="row g-0">
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-smile fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="138">0</span>+</div>
                <p class="fw-semibold mt-1">Happy Clients</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-laptop-code fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg"><span class="counter-up" data-target="247">0</span>+</div>
                <p class="fw-semibold mt-1">Projects Done</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-headset fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">24<span style="font-size: 1.5rem;">/7</span></div>
                <p class="fw-semibold mt-1">Support Available</p>
            </div>
            <div class="col-md-3 col-6 stat-modern py-3">
                <div><i class="fas fa-star fa-2x text-primary mb-2"></i></div>
                <div class="stat-number-lg">5.0</div>
                <p class="fw-semibold mt-1">Rating</p>
            </div>
        </div>
    </div>
</div>

<!-- Contact Cards Section -->
<div class="container py-5">
    <div class="row g-4" data-aos="fade-up">
        <div class="col-md-4">
            <div class="contact-card-premium text-center">
                <div class="contact-icon-circle mx-auto">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h4 class="fw-bold">Visit Us</h4>
                <p class="text-secondary">Sky City Building @Rooftop<br>Bwaise, Kampala, Uganda</p>
                <a href="https://maps.app.goo.gl/x2J9h9pijKSzZYG27" target="_blank" class="text-primary text-decoration-none">Get Directions <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="contact-card-premium text-center">
                <div class="contact-icon-circle mx-auto">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h4 class="fw-bold">Call Us</h4>
                <p class="text-secondary mb-1">+256 702 082209</p>
                <p class="text-secondary small">Mon-Sat: 9AM - 6PM (EAT)</p>
                <a href="tel:+256702082209" class="text-primary text-decoration-none">Call Now <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="contact-card-premium text-center">
                <div class="contact-icon-circle mx-auto">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4 class="fw-bold">Email Us</h4>
                <p class="text-secondary">techsatetechnologies@gmail.com</p>
                <p class="text-secondary small">We reply within 24 hours</p>
                <a href="mailto:techsatetechnologies@gmail.com" class="text-primary text-decoration-none">Send Email <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Main Contact Section: Form + Map -->
<div class="container py-4" id="contactFormSection">
    <div class="row g-5">
        <div class="col-lg-6" data-aos="fade-right">
            <div class="form-glass">
                <div class="mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"><i class="fas fa-envelope-open-text me-1"></i> Get in Touch</span>
                    <h2 class="display-6 fw-bold mt-3">Send us a <span class="text-primary">message</span></h2>
                    <p class="text-secondary">Fill out the form and our team will get back to you within 24 hours.</p>
                </div>
                
                <form id="contactForm" action="#" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control form-control-modern" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control form-control-modern" placeholder="Email Address" required>
                        </div>
                        <div class="col-12">
                            <input type="text" name="phone" class="form-control form-control-modern" placeholder="Phone Number (optional)">
                        </div>
                        <div class="col-12">
                            <input type="text" name="subject" class="form-control form-control-modern" placeholder="Subject" required>
                        </div>
                        <div class="col-12">
                            <textarea name="message" rows="5" class="form-control form-control-modern" placeholder="Tell us about your project or inquiry..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-submit-modern"><i class="fas fa-paper-plane me-2"></i> Send Message</button>
                        </div>
                    </div>
                </form>
                <div class="mt-4 text-center small text-muted">
                    <i class="fas fa-lock me-1"></i> Your information is safe with us
                </div>
            </div>
        </div>
        
        <div class="col-lg-6" data-aos="fade-left">
            <div class="mb-4">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"><i class="fas fa-map me-1"></i> Find Us</span>
                <h2 class="display-6 fw-bold mt-3">Visit Our <span class="text-primary">Office</span></h2>
                <p class="text-secondary">Located in the heart of Kampala's tech hub.</p>
            </div>
            <div class="map-enhanced">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.748217417594!2d32.572874!3d0.349147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbc4f4f4f4f4f%3A0x4f4f4f4f4f4f4f4f!2sSky%20City%20Building!5e0!3m2!1sen!2sug!4v1699999999999!5m2!1sen!2sug" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="mt-4 p-3 bg-light rounded-4 d-flex align-items-center gap-3">
                <i class="fas fa-clock fa-2x text-primary"></i>
                <div><strong>Business Hours</strong><br>Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 2:00 PM<br>Sunday: Closed (Emergency support available)</div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section (Quick Answers) -->
<div class="container py-5 my-3">
    <div class="text-center mb-5" data-aos="fade-up">
        <h5 class="text-primary fw-bold">FAQ</h5>
        <h2 class="display-6 fw-bold">Frequently Asked <span class="text-primary">Questions</span></h2>
        <p class="text-secondary mx-auto" style="max-width: 600px;">Quick answers to common questions about our services.</p>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="faq-item">
                <div class="faq-question">How quickly can you start my project? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">We typically can start within 3-5 business days after signing the agreement and receiving initial requirements. For urgent projects, we can accelerate the timeline.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Do you offer free consultations? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Yes! We offer a free 30-minute consultation to understand your needs and provide initial recommendations. No obligation.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">What industries do you specialize in? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">We work across fintech, healthcare, e-commerce, logistics, education, and enterprise sectors. Our solutions are tailored to each industry's unique requirements.</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Do you provide ongoing support? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">Absolutely. We offer flexible maintenance and support packages including 24/7 monitoring, updates, security patches, and technical assistance.</div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container my-5" data-aos="zoom-in">
    <div class="bg-primary text-white p-5 rounded-5 text-center" style="background: linear-gradient(135deg, #0A66FF, #004ecc);">
        <h2 class="display-6 fw-bold">Need urgent assistance?</h2>
        <p class="fs-4 mt-2 opacity-90">Our support team is available 24/7 for emergency technical issues.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap mt-3">
            <a href="tel:+256702082209" class="btn btn-light text-primary rounded-pill px-5 py-3 fw-bold"><i class="fas fa-phone-alt me-2"></i> Call Now</a>
            <a href="https://wa.me/256702082209" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold"><i class="fab fa-whatsapp me-2"></i> WhatsApp</a>
        </div>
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
                    <li><a href="#" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Services</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Projects</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Contact Info</h5>
                <p class="text-white-50"><i class="fas fa-map-marker-alt me-2"></i> Sky City Building, Kampala</p>
                <p class="text-white-50"><i class="fas fa-phone-alt me-2"></i> +256 702 082209</p>
                <p class="text-white-50"><i class="fas fa-envelope me-2"></i> techsatetechnologies@gmail.com</p>
            </div>
            <div class="col-md-3">
                <h5>Newsletter</h5>
                <div class="input-group">
                    <input type="email" class="form-control bg-dark text-white border-secondary" placeholder="Your email">
                    <button class="btn btn-primary">Subscribe</button>
                </div>
                <small class="text-white-50 mt-2 d-block">Get tech insights & offers</small>
            </div>
        </div>
        <hr class="mt-4">
        <div class="text-center text-white-50 small">© 2025 TechSate — Innovation Architects. All rights reserved. Proudly African.</div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/256702082209" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Success Toast -->
<div id="successToast" class="success-toast">
    <i class="fas fa-check-circle"></i> Message sent! We'll contact you soon.
</div>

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
    const statsPanel = document.querySelector('.stats-panel-contact');
    if(statsPanel) statsObs.observe(statsPanel);
    
    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            item.classList.toggle('active');
            const icon = question.querySelector('i');
            if(item.classList.contains('active')) {
                icon.style.transform = 'rotate(180deg)';
            } else {
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });
    
    // Form Submission (simulated success)
    const contactForm = document.getElementById('contactForm');
    const successToast = document.getElementById('successToast');
    
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        // Simulate form submission success
        successToast.style.display = 'flex';
        contactForm.reset();
        setTimeout(() => {
            successToast.style.display = 'none';
        }, 4000);
    });
    
    // Remove spinner on load
    window.addEventListener('load', () => {
        const spinner = document.getElementById('spinner');
        if(spinner) spinner.style.display = 'none';
    });
    
    // Style for primary round button missing
    const style = document.createElement('style');
    style.textContent = `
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
        .carousel-project-item {
            border-radius: 28px;
        }
        .carousel-caption-glass {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(0deg, rgba(0,0,0,0.7), transparent);
            padding: 1.5rem;
            color: white;
            border-radius: 0 0 28px 28px;
        }
    `;
    document.head.appendChild(style);
</script>
</body>
</html>
