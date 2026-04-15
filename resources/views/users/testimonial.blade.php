<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>TechSate - Testimonials | IT Solutions Limited</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="TechSate client testimonials reviews IT solutions customer feedback success stories Kampala Uganda" name="keywords">
        <meta content="Read what our satisfied clients say about TechSate's IT solutions, web development, cybersecurity, and digital marketing services." name="description">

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
                            <a href="{{ url('/services') }}" class="nav-item nav-link">Services</a>
                            <a href="{{ url('/projects') }}" class="nav-item nav-link">Projects</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu rounded">
                                    <a href="{{ url('/blog') }}" class="dropdown-item">Our Blog</a>
                                    <a href="{{ url('/team') }}" class="dropdown-item">Our Team</a>
                                    <a href="{{ url('/testimonial') }}" class="dropdown-item active">Testimonial</a>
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
                <h1 class="display-2 text-white mb-4 animated slideInDown">Testimonials</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Testimonials</li>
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

        <!-- Testimonial Start -->
        <div class="container-fluid testimonial py-5 my-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Testimonials</h5>
                    <h1>What Our Clients Say</h1>
                    <p class="mt-3">Don't just take our word for it - hear from our satisfied clients</p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay=".5s">
                    <!-- Testimonial 1 -->
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-4.jpg') }}" alt="John Mukasa">
                            </div>
                            <div class="ms-4">
                                <h4 class="text-secondary">John Mukasa</h4>
                                <p class="m-0 pb-3">CEO, Mukasa Enterprises</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-3">
                            <p class="mb-0">"TechSate transformed our online presence completely. Their team delivered a stunning e-commerce website that increased our sales by 150% within just 3 months. Highly recommended for anyone looking for professional IT solutions!"</p>
                        </div>
                    </div>
                    <!-- Testimonial 2 -->
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-3.png') }}" alt="Sarah Namutebi">
                            </div>
                            <div class="ms-4">
                                <h4 class="text-secondary">Sarah Namutebi</h4>
                                <p class="m-0 pb-3">Marketing Director</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-3">
                            <p class="mb-0">"The cybersecurity solutions TechSate implemented saved our company from a potential data breach. Their team is professional, responsive, and truly experts in their field. We now have peace of mind knowing our data is secure."</p>
                        </div>
                    </div>
                    <!-- Testimonial 3 -->
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-2.png') }}" alt="James Okello">
                            </div>
                            <div class="ms-4">
                                <h4 class="text-secondary">James Okello</h4>
                                <p class="m-0 pb-3">Small Business Owner</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-3">
                            <p class="mb-0">"Working with TechSate has been a game-changer for my business. Their digital marketing strategies helped me reach customers I never thought possible. My online visibility has improved dramatically!"</p>
                        </div>
                    </div>
                    <!-- Testimonial 4 -->
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/team-3.jpg') }}" alt="Dr. Grace Nalwoga">
                            </div>
                            <div class="ms-4">
                                <h4 class="text-secondary">Dr. Grace Nalwoga</h4>
                                <p class="m-0 pb-3">Healthcare Provider</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-3">
                            <p class="mb-0">"The custom healthcare portal TechSate built streamlined our patient management system completely. Now we can serve more patients efficiently. Excellent work, delivered on time and within budget!"</p>
                        </div>
                    </div>
                    <!-- Testimonial 5 -->
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/team-2.jpg') }}" alt="Peter Wasswa">
                            </div>
                            <div class="ms-4">
                                <h4 class="text-secondary">Peter Wasswa</h4>
                                <p class="m-0 pb-3">Founder, Wasswa Tech</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-3">
                            <p class="mb-0">"TechSate developed a custom CRM for our business that has revolutionized how we manage customer relationships. The team understood our needs perfectly and delivered beyond expectations."</p>
                        </div>
                    </div>
                    <!-- Testimonial 6 -->
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-3.png') }}" alt="Mariam Nankya">
                            </div>
                            <div class="ms-4">
                                <h4 class="text-secondary">Mariam Nankya</h4>
                                <p class="m-0 pb-3">E-commerce Entrepreneur</p>
                                <div class="d-flex pe-5">
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                    <i class="fas fa-star me-1 text-primary"></i>
                                </div>
                            </div>
                        </div>
                        <div class="border-top mt-4 pt-3">
                            <p class="mb-0">"The mobile app TechSate built for my online store has transformed my business. My customers love the seamless shopping experience. Thank you TechSate for your incredible work!"</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

        <!-- Average Rating Section Start -->
        <div class="container-fluid bg-primary py-5 mb-5">
            <div class="container py-5">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8 wow fadeIn" data-wow-delay=".3s">
                        <h3 class="text-white mb-3">Rated 4.9/5 by Our Clients</h3>
                        <div class="mb-3">
                            <i class="fas fa-star text-warning fa-2x"></i>
                            <i class="fas fa-star text-warning fa-2x"></i>
                            <i class="fas fa-star text-warning fa-2x"></i>
                            <i class="fas fa-star text-warning fa-2x"></i>
                            <i class="fas fa-star-half-alt text-warning fa-2x"></i>
                        </div>
                        <p class="text-white-50 mb-4">Join hundreds of satisfied clients who trust TechSate for their IT needs</p>
                        <a href="{{ url('/contact') }}" class="btn btn-secondary rounded-pill py-3 px-5">
                            <i class="fas fa-envelope me-2"></i> Become Our Next Happy Client
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Average Rating Section End -->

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