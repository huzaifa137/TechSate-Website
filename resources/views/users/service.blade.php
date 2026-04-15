<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>TechSate - Our Services | IT Solutions Limited</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="TechSate IT services web design web development cybersecurity digital marketing software development UI/UX Kampala Uganda" name="keywords">
        <meta content="TechSate offers comprehensive IT services including web design, web development, cybersecurity, digital marketing, and software development tailored to your business needs." name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Saira:wght@500;600;700&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
        <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        
        <!-- Favicon -->
        <link rel="icon" type="image/png" href="{{ asset('img/techsate_logo.png') }}">
        <link rel="shortcut icon" href="{{ asset('img/techsate_logo.png') }}">

        <!-- Custom Color Override - Blue Theme -->
        <style>
            .bg-secondary {
                background-color: #0066FF !important;
            }
            .text-secondary {
                color: #0066FF !important;
            }
            .btn-secondary {
                background-color: #0066FF !important;
                border-color: #0066FF !important;
            }
            .btn-secondary:hover {
                background-color: #0052CC !important;
                border-color: #0052CC !important;
            }
            .border-secondary {
                border-color: #0066FF !important;
            }
            .carousel-indicators [data-bs-target] {
                background-color: #0066FF;
            }
            .dropdown-item.active, .dropdown-item:active {
                background-color: #0066FF;
            }
        </style>
    </head>

    <body>
        <!-- Spinner Start -->
        <div id="spinner" class="show position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-grow text-primary" role="status"></div>
        </div>
        <!-- Spinner End -->

        <!-- Topbar Start -->
        <div class="container-fluid bg-dark py-2 d-none d-md-flex">
            <div class="container">
                <div class="d-flex justify-content-between topbar">
                    <div class="top-info">
                        <small class="me-3 text-white-50"><a href="#"><i class="fas fa-map-marker-alt me-2 text-secondary"></i></a>Sky City Building @Rooftop, Bwaise, Kampala</small>
                        <small class="me-3 text-white-50"><a href="#"><i class="fas fa-envelope me-2 text-secondary"></i></a>techsatetechnologies@gmail.com</small>
                    </div>
                    <div id="note" class="text-secondary d-none d-xl-flex"><small>Note : 24/7 Technical Support Available</small></div>
                    <div class="top-link">
                        <a href="#" class="bg-light nav-fill btn btn-sm-square rounded-circle"><i class="fab fa-facebook-f text-primary"></i></a>
                        <a href="#" class="bg-light nav-fill btn btn-sm-square rounded-circle"><i class="fab fa-twitter text-primary"></i></a>
                        <a href="#" class="bg-light nav-fill btn btn-sm-square rounded-circle"><i class="fab fa-instagram text-primary"></i></a>
                        <a href="#" class="bg-light nav-fill btn btn-sm-square rounded-circle me-0"><i class="fab fa-linkedin-in text-primary"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar Start -->
        <div class="container-fluid bg-primary">
            <div class="container">
                <nav class="navbar navbar-dark navbar-expand-lg py-0">
                    <a href="{{ url('/') }}" class="navbar-brand">
                        <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" height="50">
                    </a>
                    <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse bg-transparent" id="navbarCollapse">
                        <div class="navbar-nav ms-auto mx-xl-auto p-0">
                            <a href="{{ url('/') }}" class="nav-item nav-link">Home</a>
                            <a href="{{ url('/about') }}" class="nav-item nav-link">About</a>
                            <a href="{{ url('/services') }}" class="nav-item nav-link active">Services</a>
                            <a href="{{ url('/projects') }}" class="nav-item nav-link">Projects</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu rounded">
                                    <a href="{{ url('/blog') }}" class="dropdown-item">Our Blog</a>
                                    <a href="{{ url('/team') }}" class="dropdown-item">Our Team</a>
                                    <a href="{{ url('/testimonial') }}" class="dropdown-item">Testimonial</a>
                                    <a href="{{ url('/404') }}" class="dropdown-item">404 Page</a>
                                </div>
                            </div>
                            <a href="{{ url('/contact') }}" class="nav-item nav-link">Contact</a>
                        </div>
                    </div>
                    <div class="d-none d-xl-flex flex-shirink-0">
                        <div id="phone-tada" class="d-flex align-items-center justify-content-center me-4">
                            <a href="tel:+256702082209" class="position-relative animated tada infinite">
                                <i class="fa fa-phone-alt text-white fa-2x"></i>
                                <div class="position-absolute" style="top: -7px; left: 20px;">
                                    <span><i class="fa fa-comment-dots text-secondary"></i></span>
                                </div>
                            </a>
                        </div>
                        <div class="d-flex flex-column pe-4 border-end">
                            <span class="text-white-50">Have any questions?</span>
                            <span class="text-secondary">Call: +256 702 082209</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-center ms-4 ">
                            <a href="#"><i class="bi bi-search text-white fa-2x"></i> </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->

        <!-- Page Header Start -->
        <div class="container-fluid page-header py-5">
            <div class="container text-center py-5">
                <h1 class="display-2 text-white mb-4 animated slideInDown">Our Services</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Services</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Fact Start -->
        <div class="container-fluid bg-secondary py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 wow fadeIn" data-wow-delay=".1s">
                        <div class="d-flex counter">
                            <h1 class="me-3 text-primary counter-value">99</h1>
                            <h5 class="text-white mt-1">Happy Clients Worldwide</h5>
                        </div>
                    </div>
                    <div class="col-lg-3 wow fadeIn" data-wow-delay=".3s">
                        <div class="d-flex counter">
                            <h1 class="me-3 text-primary counter-value">25</h1>
                            <h5 class="text-white mt-1">Projects Completed</h5>
                        </div>
                    </div>
                    <div class="col-lg-3 wow fadeIn" data-wow-delay=".5s">
                        <div class="d-flex counter">
                            <h1 class="me-3 text-primary counter-value">120</h1>
                            <h5 class="text-white mt-1">Satisfied Customers</h5>
                        </div>
                    </div>
                    <div class="col-lg-3 wow fadeIn" data-wow-delay=".7s">
                        <div class="d-flex counter">
                            <h1 class="me-3 text-primary counter-value">5</h1>
                            <h5 class="text-white mt-1">5-Star Ratings</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fact End -->

        <!-- Services Start -->
        <div class="container-fluid services py-5 my-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Our Services</h5>
                    <h1>Comprehensive IT Solutions For Your Business</h1>
                    <p class="mt-3">We offer a wide range of IT services tailored to meet your specific business needs and goals.</p>
                </div>
                <div class="row g-5 services-inner">
                    <!-- Service 1 - Web Design -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-code fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Web Design</h4>
                                    <p class="mb-4">Beautiful, responsive, and user-friendly website designs that capture your brand identity and engage your target audience effectively.</p>
                                    <a href="{{ url('/contact') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Service 2 - Web Development -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-file-code fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Web Development</h4>
                                    <p class="mb-4">Custom web applications built with modern technologies like Laravel, React, and Vue.js to streamline your operations.</p>
                                    <a href="{{ url('/contact') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Service 3 - UI/UX Design -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-external-link-alt fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">UI/UX Design</h4>
                                    <p class="mb-4">Intuitive and engaging user experiences that keep visitors coming back and convert leads into loyal customers.</p>
                                    <a href="{{ url('/contact') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Service 4 - Cybersecurity -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fas fa-user-secret fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Cybersecurity</h4>
                                    <p class="mb-4">Protect your business from online threats with our comprehensive security solutions and vulnerability assessments.</p>
                                    <a href="{{ url('/contact') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Service 5 - Digital Marketing -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-envelope-open fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Digital Marketing</h4>
                                    <p class="mb-4">Data-driven marketing strategies that increase your online visibility, drive traffic, and boost conversion rates.</p>
                                    <a href="{{ url('/contact') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Service 6 - Software Development -->
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fas fa-laptop fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Software Development</h4>
                                    <p class="mb-4">Custom software solutions tailored to your business processes, helping you work smarter and more efficiently.</p>
                                    <a href="{{ url('/contact') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Get Quote</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Services End -->

        <!-- Why Choose Us Start -->
        <div class="container-fluid py-5 mb-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Why Choose Us</h5>
                    <h1>Why Clients Trust TechSate</h1>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay=".3s">
                        <div class="text-center p-4 bg-light rounded">
                            <i class="fa fa-users fa-3x text-primary mb-3"></i>
                            <h4>Expert Team</h4>
                            <p class="mb-0">Professional developers with 8+ years of experience</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay=".5s">
                        <div class="text-center p-4 bg-light rounded">
                            <i class="fa fa-clock fa-3x text-primary mb-3"></i>
                            <h4>24/7 Support</h4>
                            <p class="mb-0">Round-the-clock technical assistance</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay=".7s">
                        <div class="text-center p-4 bg-light rounded">
                            <i class="fa fa-shield-alt fa-3x text-primary mb-3"></i>
                            <h4>Secure Solutions</h4>
                            <p class="mb-0">Enterprise-grade security protocols</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 wow fadeIn" data-wow-delay=".9s">
                        <div class="text-center p-4 bg-light rounded">
                            <i class="fa fa-dollar-sign fa-3x text-primary mb-3"></i>
                            <h4>Affordable Pricing</h4>
                            <p class="mb-0">Competitive rates for quality services</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Why Choose Us End -->

        <!-- CTA Section Start -->
        <div class="container-fluid bg-primary py-5 mb-5">
            <div class="container py-5">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8 wow fadeIn" data-wow-delay=".3s">
                        <h3 class="text-white mb-3">Need a Custom IT Solution?</h3>
                        <p class="text-white-50 mb-4">Contact us today and let's discuss how we can help grow your business.</p>
                        <a href="{{ url('/contact') }}" class="btn btn-secondary rounded-pill py-3 px-5">
                            <i class="fas fa-envelope me-2"></i> Get a Free Consultation
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- CTA Section End -->

        <!-- Footer Start -->
        <div class="container-fluid footer bg-dark wow fadeIn" data-wow-delay=".3s">
            <div class="container pt-5 pb-4">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('img/techsate_logo.png') }}" alt="TechSate Logo" height="40">
                        </a>
                        <p class="mt-4 text-light">Providing innovative IT solutions that help businesses grow, secure their data, and succeed in the digital landscape.</p>
                        <div class="d-flex hightech-link">
                            <a href="#" class="btn-light nav-fill btn btn-square rounded-circle me-2"><i class="fab fa-facebook-f text-primary"></i></a>
                            <a href="#" class="btn-light nav-fill btn btn-square rounded-circle me-2"><i class="fab fa-twitter text-primary"></i></a>
                            <a href="#" class="btn-light nav-fill btn btn-square rounded-circle me-2"><i class="fab fa-instagram text-primary"></i></a>
                            <a href="#" class="btn-light nav-fill btn btn-square rounded-circle me-0"><i class="fab fa-linkedin-in text-primary"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="#" class="h3 text-secondary">Quick Links</a>
                        <div class="mt-4 d-flex flex-column short-link">
                            <a href="{{ url('/about') }}" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>About Us</a>
                            <a href="{{ url('/contact') }}" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Contact Us</a>
                            <a href="{{ url('/services') }}" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Our Services</a>
                            <a href="{{ url('/projects') }}" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Our Projects</a>
                            <a href="{{ url('/blog') }}" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Latest Blog</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="#" class="h3 text-secondary">Support</a>
                        <div class="mt-4 d-flex flex-column help-link">
                            <a href="#" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Terms Of Use</a>
                            <a href="#" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Privacy Policy</a>
                            <a href="#" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>FAQs</a>
                            <a href="#" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Support Center</a>
                            <a href="#" class="mb-2 text-white"><i class="fas fa-angle-right text-secondary me-2"></i>Contact</a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="#" class="h3 text-secondary">Contact Info</a>
                        <div class="text-white mt-4 d-flex flex-column contact-link">
                            <a href="https://maps.app.goo.gl/x2J9h9pijKSzZYG27" target="_blank" class="pb-3 text-light border-bottom border-primary"><i class="fas fa-map-marker-alt text-secondary me-2"></i> Sky City Building @Rooftop, Bwaise, Kampala</a>
                            <a href="tel:+256702082209" class="py-3 text-light border-bottom border-primary"><i class="fas fa-phone-alt text-secondary me-2"></i> +256 702 082209</a>
                            <a href="mailto:techsatetechnologies@gmail.com" class="py-3 text-light border-bottom border-primary"><i class="fas fa-envelope text-secondary me-2"></i> techsatetechnologies@gmail.com</a>
                        </div>
                    </div>
                </div>
                <hr class="text-light mt-5 mb-4">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start">
                        <span class="text-light"><a href="{{ url('/') }}" class="text-secondary"><i class="fas fa-copyright text-secondary me-2"></i>TechSate</a>, All rights reserved.</span>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <span class="text-light">Designed By <a href="https://htmlcodex.com" class="text-secondary">HTML Codex</a> | Powered By <a href="{{ url('/') }}" class="text-secondary">TechSate</a></span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-secondary btn-square rounded-circle back-to-top"><i class="fa fa-arrow-up text-white"></i></a>

        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
        <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
        <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
        <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

        <!-- Template Javascript -->
        <script src="{{ asset('js/main.js') }}"></script>
    </body>

</html>