<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Modern Business Website with Bootstrap">
    <meta name="keywords" content="business, services, products, testimonials">
    <meta name="author" content="Your Company">
    <title>Modern Business - Home</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
        }
        
        .navbar-brand img {
            height: 40px;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), #0056b3);
            color: white;
            min-height: 60vh;
        }
        
        .carousel-item {
            height: 60vh;
        }
        
        .carousel-item img {
            object-fit: cover;
            height: 100%;
        }
        
        .section-padding {
            padding: 80px 0;
        }
        
        .item-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .testimonial-card {
            background: #f8f9fa;
            border-left: 4px solid var(--primary-color);
        }
        
        .star-rating {
            color: #ffc107;
        }
        
        footer {
            background-color: #343a40;
            color: white;
        }
        
        .current-date {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <img src="https://via.placeholder.com/150x40/0d6efd/white?text=LOGO" alt="Company Logo" class="me-2">
                <span class="fw-bold">Modern Business</span>
            </a>
            
            <!-- Current Date -->
            <div class="current-date d-none d-md-block me-3">
                <?php echo date('F j, Y'); ?>
            </div>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-3">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimonials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                
                <!-- Login/Register Buttons -->
                <div class="d-flex gap-2">
                    <a href="login.php" class="btn btn-outline-primary btn-sm">Login</a>
                    <a href="register.html" class="btn btn-primary btn-sm">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section / Carousel -->
    <section id="home" class="hero-section">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>
            
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="carousel-caption-custom d-flex align-items-center justify-content-center h-100">
                        <div class="container text-center">
                            <h1 class="display-4 fw-bold mb-4">Welcome to Modern Business</h1>
                            <p class="lead mb-4">We provide innovative solutions for your business needs</p>
                            <a href="#about" class="btn btn-light btn-lg me-3">Learn More</a>
                            <a href="#services" class="btn btn-outline-light btn-lg">Our Services</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="carousel-caption-custom d-flex align-items-center justify-content-center h-100">
                        <div class="container text-center">
                            <h1 class="display-4 fw-bold mb-4">Quality & Excellence</h1>
                            <p class="lead mb-4">Delivering top-notch services with guaranteed satisfaction</p>
                            <a href="#testimonials" class="btn btn-light btn-lg me-3">Read Reviews</a>
                            <a href="#contact" class="btn btn-outline-light btn-lg">Get Started</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="carousel-caption-custom d-flex align-items-center justify-content-center h-100">
                        <div class="container text-center">
                            <h1 class="display-4 fw-bold mb-4">24/7 Support</h1>
                            <p class="lead mb-4">Always here to help you succeed and grow your business</p>
                            <a href="#contact" class="btn btn-light btn-lg me-3">Contact Us</a>
                            <a href="#about" class="btn btn-outline-light btn-lg">About Us</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">About Our Company</h2>
                    <p class="lead mb-4">We are a leading provider of innovative business solutions, dedicated to helping companies achieve their goals through cutting-edge technology and exceptional service.</p>
                    <p class="mb-4">With over 10 years of experience in the industry, we have built a reputation for excellence, reliability, and customer satisfaction. Our team of experts is committed to delivering results that exceed expectations.</p>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
                                <div>
                                    <h6 class="mb-1">Quality Assurance</h6>
                                    <small class="text-muted">100% satisfaction guaranteed</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-people-fill text-primary me-3 fs-4"></i>
                                <div>
                                    <h6 class="mb-1">Expert Team</h6>
                                    <small class="text-muted">Highly skilled professionals</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-fill text-warning me-3 fs-4"></i>
                                <div>
                                    <h6 class="mb-1">24/7 Support</h6>
                                    <small class="text-muted">Always available to help</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-award-fill text-info me-3 fs-4"></i>
                                <div>
                                    <h6 class="mb-1">Award Winning</h6>
                                    <small class="text-muted">Industry recognized excellence</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="#contact" class="btn btn-primary btn-lg">Get Started Today</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/600x400/f8f9fa/495057?text=About+Us+Image" alt="About Us" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Services/Items Grid Section -->
    <section id="services" class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-4">Our Services</h2>
                <p class="lead">We offer a comprehensive range of services to meet all your business needs</p>
            </div>
            
            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card item-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-laptop text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Web Development</h5>
                            <p class="card-text">Custom websites and web applications built with modern technologies and best practices.</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card item-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-phone text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Mobile Apps</h5>
                            <p class="card-text">Native and cross-platform mobile applications for iOS and Android devices.</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card item-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-cloud text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Cloud Solutions</h5>
                            <p class="card-text">Scalable cloud infrastructure and migration services for modern businesses.</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card item-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-shield-check text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Cybersecurity</h5>
                            <p class="card-text">Comprehensive security solutions to protect your business and data.</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card item-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-graph-up text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Digital Marketing</h5>
                            <p class="card-text">Strategic marketing campaigns to boost your online presence and growth.</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                
                <!-- Service 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card item-card h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-headset text-primary mb-3" style="font-size: 3rem;"></i>
                            <h5 class="card-title">Support & Maintenance</h5>
                            <p class="card-text">Ongoing support and maintenance services to keep your systems running smoothly.</p>
                            <a href="#" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-4">What Our Clients Say</h2>
                <p class="lead">Don't just take our word for it - hear from our satisfied customers</p>
            </div>
            
            <div class="row g-4">
                <!-- Testimonial 1 -->
                <div class="col-lg-4">
                    <div class="testimonial-card p-4 rounded h-100">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="mb-4">"Excellent service and outstanding results! The team delivered exactly what we needed, on time and within budget. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://via.placeholder.com/60x60/007bff/white?text=JS" alt="Client" class="rounded-circle me-3">
                            <div>
                                <h6 class="mb-0">John Smith</h6>
                                <small class="text-muted">CEO, Tech Solutions Inc.</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="col-lg-4">
                    <div class="testimonial-card p-4 rounded h-100">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="mb-4">"Professional, reliable, and innovative. They transformed our digital presence and helped us reach new heights. Couldn't be happier!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://via.placeholder.com/60x60/28a745/white?text=SD" alt="Client" class="rounded-circle me-3">
                            <div>
                                <h6 class="mb-0">Sarah Davis</h6>
                                <small class="text-muted">Marketing Director, Growth Co.</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="col-lg-4">
                    <div class="testimonial-card p-4 rounded h-100">
                        <div class="star-rating mb-3">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <p class="mb-4">"The best investment we've made for our business. Their expertise and dedication have driven significant growth and efficiency improvements."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://via.placeholder.com/60x60/dc3545/white?text=MJ" alt="Client" class="rounded-circle me-3">
                            <div>
                                <h6 class="mb-0">Michael Johnson</h6>
                                <small class="text-muted">Founder, StartupX</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="section-padding">
        <div class="container">
            <div class="row g-4">
                <!-- Company Info -->
                <div class="col-lg-4">
                    <h5 class="mb-4">Modern Business</h5>
                    <p class="mb-4">We are dedicated to providing innovative solutions that help businesses thrive in the digital age.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#about" class="text-white-50 text-decoration-none">About</a></li>
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">Services</a></li>
                        <li class="mb-2"><a href="#testimonials" class="text-white-50 text-decoration-none">Testimonials</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">Services</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Web Development</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Mobile Apps</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Cloud Solutions</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Digital Marketing</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <h5 class="mb-4">Contact Info</h5>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-geo-alt me-3"></i>
                        <span>123 Business Street, City, State 12345</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-telephone me-3"></i>
                        <span>+1 (555) 123-4567</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-envelope me-3"></i>
                        <span>info@modernbusiness.com</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock me-3"></i>
                        <span>Mon - Fri: 9:00 AM - 6:00 PM</span>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Modern Business. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Smooth Scrolling for Navigation Links -->
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 70; // Account for fixed navbar
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Update active navigation link on scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                if (window.scrollY >= sectionTop) {
                    current = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>