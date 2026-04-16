<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <title>TechSate - IT Solutions Limited</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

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
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
        <style>
    /* Change Secondary Color from Green to Blue */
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
    
    /* Carousel indicators */
    .carousel-indicators [data-bs-target] {
        background-color: #0066FF;
    }
    
    /* Dropdown menu active/hover */
    .dropdown-item.active, .dropdown-item:active {
        background-color: #0066FF;
    }
    
    /* Pagination */
    .page-item.active .page-link {
        background-color: #0066FF;
        border-color: #0066FF;
    }
    
    /* Progress bar */
    .progress-bar {
        background-color: #0066FF;
    }
    
    /* List group */
    .list-group-item.active {
        background-color: #0066FF;
        border-color: #0066FF;
    }
    
    /* Badge */
    .badge.bg-secondary {
        background-color: #0066FF !important;
    }

    /* Authentication button styling */
   .nav-item.nav-link i {
    font-size: 14px;
    }

   /* Optional: Add a subtle separator */
    .navbar-nav .nav-item:last-child .nav-link {
    padding-right: 0;
   }

   /* User dropdown avatar */
  .dropdown-item i {
    width: 20px;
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
                    <a href="{{ url('/') }}" class="nav-item nav-link active text-secondary">Home</a>
                    <a href="{{ url('/about') }}" class="nav-item nav-link">About</a>
                    <a href="{{ url('/services') }}" class="nav-item nav-link">Services</a>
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
                    
                    <!-- ============================================= -->
                    <!-- ADMIN MENU - ONLY SHOWS WHEN ADMIN IS LOGGED IN -->
                    <!-- ============================================= -->
                    @auth
                        {{-- Only show admin menu if user is logged in and is an admin --}}
                        @if(Auth::user()->isAdmin())
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-user-cog me-1"></i> {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu rounded">
                                    <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a>
                                    @if(Auth::user()->isSuperAdmin())
                                        <a href="{{ route('admin.users.index') }}" class="dropdown-item">
                                            <i class="fas fa-users me-2"></i> Manage Users
                                        </a>
                                    @endif
                                    <div class="dropdown-divider"></div>
                                    <a href="{{ route('admin.logout') }}" class="dropdown-item"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endauth
                    <!-- ============================================= -->
                    <!-- NO ADMIN LOGIN LINK FOR GUESTS -->
                    <!-- ============================================= -->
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
       
    

       <!-- Carousel Start -->
        <div class="container-fluid px-0">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true" aria-label="First slide"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/carousel-1.png') }}" class="img-fluid" alt="First slide">
                        <div class="carousel-caption">
                            <div class="container carousel-content">
                                <h6 class="text-secondary h4 animated fadeInUp">Best IT Solutions</h6>
                                <h1 class="text-white display-1 mb-4 animated fadeInRight">Transform Your Business With Cutting-Edge Technology</h1>
                                <p class="mb-4 text-white fs-5 animated fadeInDown">We deliver innovative IT solutions that drive growth, enhance security, and optimize your business operations for the digital age.</p>
                                <a href="{{ url('/services') }}" class="me-2"><button type="button" class="px-4 py-sm-3 px-sm-5 btn btn-primary rounded-pill carousel-content-btn1 animated fadeInLeft">Read More</button></a>
                                <a href="{{ url('/contact') }}" class="ms-2"><button type="button" class="px-4 py-sm-3 px-sm-5 btn btn-primary rounded-pill carousel-content-btn2 animated fadeInRight">Contact Us</button></a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/carousel-2.png') }}" class="img-fluid" alt="Second slide">
                        <div class="carousel-caption">
                            <div class="container carousel-content">
                                <h6 class="text-secondary h4 animated fadeInUp">Digital Transformation</h6>
                                <h1 class="text-white display-1 mb-4 animated fadeInLeft">Quality Digital Services You Really Need!</h1>
                                <p class="mb-4 text-white fs-5 animated fadeInDown">From web development to cybersecurity, we provide comprehensive IT services tailored to your specific business needs and goals.</p>
                                <a href="{{ url('/services') }}" class="me-2"><button type="button" class="px-4 py-sm-3 px-sm-5 btn btn-primary rounded-pill carousel-content-btn1 animated fadeInLeft">Read More</button></a>
                                <a href="{{ url('/contact') }}" class="ms-2"><button type="button" class="px-4 py-sm-3 px-sm-5 btn btn-primary rounded-pill carousel-content-btn2 animated fadeInRight">Contact Us</button></a>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- Carousel End -->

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
                            <h5 class="text-white mt-1">Projects Completed Successfully</h5>
                        </div>
                    </div>
                    <div class="col-lg-3 wow fadeIn" data-wow-delay=".5s">
                        <div class="d-flex counter">
                            <h1 class="me-3 text-primary counter-value">24</h1>
                            <h5 class="text-white mt-1">Hours Support Available</h5>
                        </div>
                    </div>
                    <div class="col-lg-3 wow fadeIn" data-wow-delay=".7s">
                        <div class="d-flex counter">
                            <h1 class="me-3 text-primary counter-value">5</h1>
                            <h5 class="text-white mt-1">Average Client Rating (5 Stars)</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fact End -->

        <!-- About Start -->
        <div class="container-fluid py-5 my-5">
            <div class="container pt-5">
                <div class="row g-5">
                    <div class="col-lg-5 col-md-6 col-sm-12 wow fadeIn" data-wow-delay=".3s">
                        <div class="h-100 position-relative">
                            <img src="{{ asset('img/about-1.png') }}" class="img-fluid w-75 rounded" alt="" style="margin-bottom: 25%;">
                            <div class="position-absolute w-75" style="top: 25%; left: 25%;">
                                <img src="{{ asset('img/about-2.png') }}" class="img-fluid w-100 rounded" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-6 col-sm-12 wow fadeIn" data-wow-delay=".5s">
                        <h5 class="text-primary">About Us</h5>
                        <h1 class="mb-4">About TechSate Agency And It's Innovative IT Solutions</h1>
                        <p>TechSate is a premier IT solutions agency dedicated to helping businesses thrive in the digital era. With over 8 years of experience, we've helped hundreds of companies transform their operations through innovative technology solutions. Our team of expert developers, designers, and security specialists work together to deliver exceptional results that drive real business growth.</p>
                        <p class="mb-4">We believe in building lasting partnerships with our clients, understanding their unique challenges, and providing customized solutions that address their specific needs. From startups to enterprise-level organizations, we have the expertise and resources to take your business to the next level.</p>
                        <a href="{{ url('/about') }}" class="btn btn-secondary rounded-pill px-5 py-3 text-white">More Details</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->

        <!-- Services Start -->
        <div class="container-fluid services py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Our Services</h5>
                    <h1>Comprehensive IT Solutions For Your Business</h1>
                </div>
                <div class="row g-5 services-inner">
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-code fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Web Design</h4>
                                    <p class="mb-4">Beautiful, responsive, and user-friendly website designs that capture your brand identity and engage your target audience effectively.</p>
                                    <a href="{{ url('/services') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-file-code fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Web Development</h4>
                                    <p class="mb-4">Custom web applications built with modern technologies to streamline your operations and enhance your online presence.</p>
                                    <a href="{{ url('/services') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-external-link-alt fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">UI/UX Design</h4>
                                    <p class="mb-4">Intuitive and engaging user experiences that keep visitors coming back and convert leads into loyal customers.</p>
                                    <a href="{{ url('/services') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fas fa-user-secret fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Cybersecurity</h4>
                                    <p class="mb-4">Protect your business from online threats with our comprehensive security solutions and vulnerability assessments.</p>
                                    <a href="{{ url('/services') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fa fa-envelope-open fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Digital Marketing</h4>
                                    <p class="mb-4">Data-driven marketing strategies that increase your online visibility, drive traffic, and boost conversion rates.</p>
                                    <a href="{{ url('/services') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="services-item bg-light">
                            <div class="p-4 text-center services-content">
                                <div class="services-content-icon">
                                    <i class="fas fa-laptop fa-7x mb-4 text-primary"></i>
                                    <h4 class="mb-3">Software Development</h4>
                                    <p class="mb-4">Custom software solutions tailored to your business processes, helping you work smarter and more efficiently.</p>
                                    <a href="{{ url('/services') }}" class="btn btn-secondary text-white px-5 py-3 rounded-pill">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Services End -->

        <!-- Project Start -->
        <div class="container-fluid project py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Our Projects</h5>
                    <h1>Our Recently Completed Projects</h1>
                </div>
                <div class="row g-5">
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="project-item">
                            <div class="project-img">
                                <img src="{{ asset('img/project-1.jpg') }}" class="img-fluid w-100 rounded" alt="">
                                <div class="project-content">
                                    <a href="{{ url('/projects') }}" class="text-center">
                                        <h4 class="text-secondary">E-Commerce Platform</h4>
                                        <p class="m-0 text-white">Web Development</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="project-item">
                            <div class="project-img">
                                <img src="{{ asset('img/project-2.jpg') }}" class="img-fluid w-100 rounded" alt="">
                                <div class="project-content">
                                    <a href="{{ url('/projects') }}" class="text-center">
                                        <h4 class="text-secondary">Banking Security System</h4>
                                        <p class="m-0 text-white">Cybersecurity</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="project-item">
                            <div class="project-img">
                                <img src="{{ asset('img/project-3.jpg') }}" class="img-fluid w-100 rounded" alt="">
                                <div class="project-content">
                                    <a href="{{ url('/projects') }}" class="text-center">
                                        <h4 class="text-secondary">Mobile Banking App</h4>
                                        <p class="m-0 text-white">Mobile Development</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="project-item">
                            <div class="project-img">
                                <img src="{{ asset('img/project-4.jpg') }}" class="img-fluid w-100 rounded" alt="">
                                <div class="project-content">
                                    <a href="{{ url('/projects') }}" class="text-center">
                                        <h4 class="text-secondary">MediCare Portal</h4>
                                        <p class="m-0 text-white">Web Application</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="project-item">
                            <div class="project-img">
                                <img src="{{ asset('img/project-5.jpg') }}" class="img-fluid w-100 rounded" alt="">
                                <div class="project-content">
                                    <a href="{{ url('/projects') }}" class="text-center">
                                        <h4 class="text-secondary">SEO Campaign</h4>
                                        <p class="m-0 text-white">Digital Marketing</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="project-item">
                            <div class="project-img">
                                <img src="{{ asset('img/project-6.jpg') }}" class="img-fluid w-100 rounded" alt="">
                                <div class="project-content">
                                    <a href="{{ url('/projects') }}" class="text-center">
                                        <h4 class="text-secondary">CRM Software</h4>
                                        <p class="m-0 text-white">Custom Development</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Project End -->

        <!-- Blog Start -->
        <div class="container-fluid blog py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Our Blog</h5>
                    <h1>Latest Blog & News</h1>
                </div>
                <div class="row g-5 justify-content-center">
                    <div class="col-lg-6 col-xl-4 wow fadeIn" data-wow-delay=".3s">
                        <div class="blog-item position-relative bg-light rounded">
                            <img src="{{ asset('img/blog-1.jpg') }}" class="img-fluid w-100 rounded-top" alt="">
                            <span class="position-absolute px-4 py-3 bg-primary text-white rounded" style="top: -28px; right: 20px;">Web Design</span>
                            <div class="blog-btn d-flex justify-content-between position-relative px-3" style="margin-top: -75px;">
                                <div class="blog-icon btn btn-secondary px-3 rounded-pill my-auto">
                                    <a href="{{ url('/blog') }}" class="btn text-white">Read More</a>
                                </div>
                                <div class="blog-btn-icon btn btn-secondary px-4 py-3 rounded-pill ">
                                    <div class="blog-icon-1">
                                        <p class="text-white px-2">Share<i class="fa fa-arrow-right ms-3"></i></p>
                                    </div>
                                    <div class="blog-icon-2">
                                        <a href="#" class="btn me-1"><i class="fab fa-facebook-f text-white"></i></a>
                                        <a href="#" class="btn me-1"><i class="fab fa-twitter text-white"></i></a>
                                        <a href="#" class="btn me-1"><i class="fab fa-instagram text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-content text-center position-relative px-3" style="margin-top: -25px;">
                                <img src="{{ asset('img/admin.jpg') }}" class="img-fluid rounded-circle border border-4 border-white mb-3" alt="">
                                <h5 class="">By Developer Bukenya Hudhaifah</h5>
                                <span class="text-secondary">March 24, 2024</span>
                                <p class="py-2">10 Web Design Trends That Will Dominate in 2024 - Stay ahead of the curve with these innovative design approaches.</p>
                            </div>
                            <div class="blog-coment d-flex justify-content-between px-4 py-2 border bg-primary rounded-bottom">
                                <a href="#" class="text-white"><small><i class="fas fa-share me-2 text-secondary"></i>5324 Share</small></a>
                                <a href="#" class="text-white"><small><i class="fa fa-comments me-2 text-secondary"></i>5 Comments</small></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-4 wow fadeIn" data-wow-delay=".5s">
                        <div class="blog-item position-relative bg-light rounded">
                            <img src="{{ asset('img/blog-2.png') }}" class="img-fluid w-100 rounded-top" alt="">
                            <span class="position-absolute px-4 py-3 bg-primary text-white rounded" style="top: -28px; right: 20px;">Development</span>
                            <div class="blog-btn d-flex justify-content-between position-relative px-3" style="margin-top: -75px;">
                                <div class="blog-icon btn btn-secondary px-3 rounded-pill my-auto">
                                    <a href="{{ url('/blog') }}" class="btn text-white">Read More</a>
                                </div>
                                <div class="blog-btn-icon btn btn-secondary px-4 py-3 rounded-pill ">
                                    <div class="blog-icon-1">
                                        <p class="text-white px-2">Share<i class="fa fa-arrow-right ms-3"></i></p>
                                    </div>
                                    <div class="blog-icon-2">
                                        <a href="#" class="btn me-1"><i class="fab fa-facebook-f text-white"></i></a>
                                        <a href="#" class="btn me-1"><i class="fab fa-twitter text-white"></i></a>
                                        <a href="#" class="btn me-1"><i class="fab fa-instagram text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-content text-center position-relative px-3" style="margin-top: -25px;">
                                <img src="{{ asset('img/admin.jpg') }}" class="img-fluid rounded-circle border border-4 border-white mb-3" alt="">
                                <h5 class="">By Developer Khalid</h5>
                                <span class="text-secondary">April 15, 2024</span>
                                <p class="py-2">Why Laravel Remains the Top PHP Framework in 2024 - Performance, security, and developer experience compared.</p>
                            </div>
                            <div class="blog-coment d-flex justify-content-between px-4 py-2 border bg-primary rounded-bottom">
                                <a href="#" class="text-white"><small><i class="fas fa-share me-2 text-secondary"></i>5324 Share</small></a>
                                <a href="#" class="text-white"><small><i class="fa fa-comments me-2 text-secondary"></i>5 Comments</small></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-xl-4 wow fadeIn" data-wow-delay=".7s">
                        <div class="blog-item position-relative bg-light rounded">
                            <img src="{{ asset('img/blog-3.png') }}" class="img-fluid w-100 rounded-top" alt="">
                            <span class="position-absolute px-4 py-3 bg-primary text-white rounded" style="top: -28px; right: 20px;">Security</span>
                            <div class="blog-btn d-flex justify-content-between position-relative px-3" style="margin-top: -75px;">
                                <div class="blog-icon btn btn-secondary px-3 rounded-pill my-auto">
                                    <a href="{{ url('/blog') }}" class="btn text-white">Read More</a>
                                </div>
                                <div class="blog-btn-icon btn btn-secondary px-4 py-3 rounded-pill ">
                                    <div class="blog-icon-1">
                                        <p class="text-white px-2">Share<i class="fa fa-arrow-right ms-3"></i></p>
                                    </div>
                                    <div class="blog-icon-2">
                                        <a href="#" class="btn me-1"><i class="fab fa-facebook-f text-white"></i></a>
                                        <a href="#" class="btn me-1"><i class="fab fa-twitter text-white"></i></a>
                                        <a href="#" class="btn me-1"><i class="fab fa-instagram text-white"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="blog-content text-center position-relative px-3" style="margin-top: -25px;">
                                <img src="{{ asset('img/admin.jpg') }}" class="img-fluid rounded-circle border border-4 border-white mb-3" alt="">
                                <h5 class="">By CEO Shakir</h5>
                                <span class="text-secondary">May 3, 2024</span>
                                <p class="py-2">Cybersecurity Best Practices for Small Businesses - Protect your company from evolving digital threats.</p>
                            </div>
                            <div class="blog-coments d-flex justify-content-between px-4 py-2 border bg-primary rounded-bottom">
                                <a href="#" class="text-white"><small><i class="fas fa-share me-2 text-secondary"></i>5324 Share</small></a>
                                <a href="#" class="text-white"><small><i class="fa fa-comments me-2 text-secondary"></i>5 Comments</small></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Blog End -->

        <!-- Testimonial Start -->
        <div class="container-fluid testimonial py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Testimonials</h5>
                    <h1>What Our Clients Say</h1>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeIn" data-wow-delay=".5s">
                    <div class="testimonial-item border p-4">
                        <div class="d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-4.jpg') }}" alt="">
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
                            <p class="mb-0">"TechSate transformed our online presence completely. Their team delivered a stunning website that increased our sales by 150%. Highly recommended!"</p>
                        </div>
                    </div>
                    <div class="testimonial-item border p-4">
                        <div class=" d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-3.png') }}" alt="">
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
                            <p class="mb-0">"The cybersecurity solutions they implemented saved us from a potential data breach. Their team is professional, responsive, and truly experts."</p>
                        </div>
                    </div>
                    <div class="testimonial-item border p-4">
                        <div class=" d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-2.png') }}" alt="">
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
                            <p class="mb-0">"Working with TechSate has been a game-changer for my business. Their digital marketing strategies helped me reach customers I never thought possible."</p>
                        </div>
                    </div>
                    <div class="testimonial-item border p-4">
                        <div class=" d-flex align-items-center">
                            <div class="">
                                <img src="{{ asset('img/testimonial-1.jpg') }}" alt="">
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
                            <p class="mb-0">"The custom healthcare portal they built streamlined our patient management system. Excellent work, delivered on time and within budget!"</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Testimonial End -->

        <!-- Contact Start -->
        <div class="container-fluid py-5 mb-5">
            <div class="container">
                <div class="text-center mx-auto pb-5 wow fadeIn" data-wow-delay=".3s" style="max-width: 600px;">
                    <h5 class="text-primary">Get In Touch</h5>
                    <h1 class="mb-3">Ready to Start Your Project?</h1>
                    <p class="mb-2">Have a question or want to discuss your project? Our team is here to help. Contact us today for a free consultation.</p>
                </div>
                <div class="contact-detail position-relative p-5">
                    <div class="row g-5 mb-5 justify-content-center">
                        <!-- Address Card -->
                        <div class="col-xl-4 col-lg-6 wow fadeIn" data-wow-delay=".3s">
                            <div class="d-flex bg-light p-3 rounded">
                                <div class="flex-shrink-0 btn-square bg-secondary rounded-circle" style="width: 64px; height: 64px;">
                                    <i class="fas fa-map-marker-alt text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h4 class="text-primary">Address</h4>
                                    <a href="https://maps.app.goo.gl/x2J9h9pijKSzZYG27" target="_blank" class="h5">Sky City Building @Rooftop</a>
                                    <p class="text-muted mb-0">Bwaise, Kampala, Uganda</p>
                                    <div class="mt-1">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                        <span class="text-muted small ms-1">4.0 (2 reviews)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Phone Card -->
                        <div class="col-xl-4 col-lg-6 wow fadeIn" data-wow-delay=".5s">
                            <div class="d-flex bg-light p-3 rounded">
                                <div class="flex-shrink-0 btn-square bg-secondary rounded-circle" style="width: 64px; height: 64px;">
                                    <i class="fa fa-phone text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h4 class="text-primary">Call Us</h4>
                                    <a class="h5" href="tel:+256702082209" target="_blank">+256 702 082209</a>
                                    <p class="text-muted mb-0 small">Mon-Sat: 9AM - 6PM</p>
                                </div>
                            </div>
                        </div>
                        <!-- Email Card -->
                        <div class="col-xl-4 col-lg-6 wow fadeIn" data-wow-delay=".7s">
                            <div class="d-flex bg-light p-3 rounded">
                                <div class="flex-shrink-0 btn-square bg-secondary rounded-circle" style="width: 64px; height: 64px;">
                                    <i class="fa fa-envelope text-white"></i>
                                </div>
                                <div class="ms-3">
                                    <h4 class="text-primary">Email Us</h4>
                                    <a class="h5" href="mailto:techsatetechnologies@gmail.com" target="_blank">techsatetechnologies@gmail.com</a>
                                    <p class="text-muted mb-0 small">We reply within 24hrs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-5">
                        <!-- Map Column -->
                        <div class="col-lg-6 wow fadeIn" data-wow-delay=".3s">
                            <div class="p-5 h-100 rounded contact-map">
                                <iframe class="rounded w-100 h-100" 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15959.05618982119!2d32.572874!3d0.349147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbc4f4f4f4f4f%3A0x4f4f4f4f4f4f4f4f!2sSky%20City%20Building%20%40Rooftop!5e0!3m2!1sen!2sug!4v1699999999999!5m2!1sen!2sug" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                        <!-- Contact Form Column -->
                        <div class="col-lg-6 wow fadeIn" data-wow-delay=".5s">
                            <div class="p-5 rounded contact-form">
                                <form id="contactForm" method="POST" action="{{ url('/contact/submit') }}">
                                    @csrf
                                    <div class="mb-4">
                                        <input type="text" name="name" class="form-control border-0 py-3" placeholder="Your Name" required>
                                    </div>
                                    <div class="mb-4">
                                        <input type="email" name="email" class="form-control border-0 py-3" placeholder="Your Email" required>
                                    </div>
                                    <div class="mb-4">
                                        <input type="text" name="subject" class="form-control border-0 py-3" placeholder="Subject">
                                    </div>
                                    <div class="mb-4">
                                        <textarea name="message" class="w-100 form-control border-0 py-3" rows="6" cols="10" placeholder="Your Message" required></textarea>
                                    </div>
                                    <div class="text-start">
                                        <button type="submit" class="btn bg-primary text-white py-3 px-5">Send Message</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
        <!-- Contact End -->

        <!-- Footer Start -->
        <div class="container-fluid footer bg-dark wow fadeIn" data-wow-delay=".3s">
            <div class="container pt-5 pb-4">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ url('/') }}">
                            <h1 class="text-white fw-bold d-block">Tech<span class="text-secondary">Sate</span> </h1>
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
        <script src="{{ asset('js/main.js') }}"></script>
        
        <!-- Contact Form AJAX Submission -->
        <script>
            $(document).ready(function() {
                $('#contactForm').on('submit', function(e) {
                    e.preventDefault();
                    
                    $.ajax({
                        url: $(this).attr('action'),
                        type: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            $('#successMessage').fadeIn();
                            $('#contactForm')[0].reset();
                            setTimeout(function() {
                                $('#successMessage').fadeOut();
                            }, 5000);
                        },
                        error: function(xhr) {
                            alert('An error occurred. Please try again or call us directly.');
                        }
                    });
                });
            });
        </script>
    </body>

</html>