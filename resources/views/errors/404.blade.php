<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>TechSate - Page Not Found</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Oops! The page you're looking for cannot be found.">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .error-wrapper {
            background: white;
            border-radius: 30px;
            padding: 50px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }
        .error-number {
            font-size: 120px;
            font-weight: 800;
            background: linear-gradient(135deg, #0066FF, #00ccff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }
        .error-icon {
            font-size: 80px;
            color: #0066FF;
            margin-bottom: 20px;
        }
        .btn-gradient {
            background: linear-gradient(135deg, #0066FF, #0052CC);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0,102,255,0.4);
            color: white;
        }
        .btn-outline {
            border: 2px solid #0066FF;
            color: #0066FF;
            background: transparent;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-outline:hover {
            background: #0066FF;
            color: white;
            transform: translateY(-3px);
        }
        @media (max-width: 768px) {
            .error-wrapper {
                padding: 30px 20px;
                margin: 20px;
            }
            .error-number {
                font-size: 80px;
            }
        }
        /* Enhanced Footer Styles */
.footer {
    background: #0a0a2e;
    color: white;
    padding: 60px 0 20px;
}
.footer h5 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 10px;
}
.footer h5:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 3px;
    background: #0066FF;
}
.footer-links {
    list-style: none;
    padding: 0;
}
.footer-links li {
    margin-bottom: 12px;
}
.footer-links a {
    color: #cbd5e0;
    text-decoration: none;
    transition: all 0.3s;
}
.footer-links a:hover {
    color: #0066FF;
    padding-left: 5px;
}
.social-icons a {
    display: inline-block;
    width: 40px;
    height: 40px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    text-align: center;
    line-height: 40px;
    margin-right: 10px;
    color: white;
    transition: all 0.3s;
}
.social-icons a:hover {
    background: #0066FF;
    transform: translateY(-3px);
}
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 20px;
    margin-top: 40px;
    text-align: center;
    color: #cbd5e0;
}
    </style>
</head>
<body>
    <div class="container">
        <div class="error-wrapper">
            <div class="error-icon">
                <i class="fas fa-compass"></i>
            </div>
            <div class="error-number">404</div>
            <h2 class="mt-3 mb-2 fw-bold">Oops! Page Not Found</h2>
            <p class="text-muted mb-4">The page you're looking for doesn't exist, has been moved, or is temporarily unavailable.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="{{ url('/') }}" class="btn-gradient text-decoration-none">
                    <i class="fas fa-home me-2"></i> Back to Home
                </a>
                <a href="{{ url('/contact') }}" class="btn-outline text-decoration-none">
                    <i class="fas fa-envelope me-2"></i> Contact Support
                </a>
            </div>
            <div class="mt-4 pt-3">
                <div class="input-group" style="max-width: 350px; margin: 0 auto;">
                    <input type="text" class="form-control" placeholder="Search our website..." id="searchInput" style="border-radius: 50px 0 0 50px;">
                    <button class="btn btn-primary" onclick="searchWebsite()" style="border-radius: 0 50px 50px 0; background: #0066FF;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function searchWebsite() {
            var searchTerm = document.getElementById('searchInput').value;
            if (searchTerm.trim() !== '') {
                window.location.href = "{{ url('/') }}?search=" + encodeURIComponent(searchTerm);
            }
        }
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchWebsite();
        });

         // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
    
    // Animate counters
    const counters = document.querySelectorAll('.counter-value');
    counters.forEach(counter => {
        const updateCount = () => {
            const target = parseInt(counter.getAttribute('data-target'));
            const count = parseInt(counter.innerText);
            const increment = target / 50;
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    });
    </script>
</body>
</html>