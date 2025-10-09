<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Find your perfect rental home - Houses and Flats for rent">
    <meta name="keywords" content="rental, house, flat, apartment, property, rent, real estate">
    <meta name="author" content="RentEasy Platform">
    <title>RentEasy - Find Your Perfect Home</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #e74c3c;
            --secondary-color: #34495e;
            --accent-color: #f39c12;
            --success-color: #27ae60;
        }
        
        .navbar-brand img {
            height: 40px;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), #c0392b);
            color: white;
            min-height: 70vh;
            position: relative;
        }
        
        .carousel-item {
            height: 70vh;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .carousel-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
        }
        
        .search-box {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .section-padding {
            padding: 80px 0;
        }
        
        .property-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .property-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .property-image {
            height: 250px;
            object-fit: cover;
            width: 100%;
        }
        
        .price-tag {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .property-type {
            background: var(--accent-color);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            display: inline-block;
        }
        
        .testimonial-card {
            background: #f8f9fa;
            border-left: 4px solid var(--primary-color);
            border-radius: 10px;
        }
        
        .star-rating {
            color: var(--accent-color);
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin: 0 auto 1rem;
        }
        
        footer {
            background: linear-gradient(135deg, var(--secondary-color), #2c3e50);
            color: white;
        }
        
        .current-date {
            font-size: 0.9rem;
            color: var(--secondary-color);
        }
        
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background: #c0392b;
            border-color: #c0392b;
        }
        
        .stats-section {
            background: var(--secondary-color);
            color: white;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--accent-color);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="#home">
                <i class="bi bi-house-fill text-primary me-2 fs-3"></i>
                <span class="fw-bold">RentEasy</span>
            </a>
            
            <!-- Current Date -->
            <div class="current-date d-none d-md-block me-3">
                <i class="bi bi-calendar3 me-1"></i>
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
                        <a class="nav-link" href="#properties">Properties</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Reviews</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                
                <!-- Login/Register Buttons -->
                <div class="d-flex gap-2">
                    <a href="login.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-person-circle me-1"></i>Login
                    </a>
                    <a href="register.html" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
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
                <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1973&q=80');">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption-custom d-flex align-items-center justify-content-center h-100">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 text-center">
                                    <h1 class="display-4 fw-bold mb-4">Find Your Perfect Rental</h1>
                                    <p class="lead mb-5">Browse thousands of verified rooms, flats, and apartments available for rent today</p>
                                    
                                    <!-- Search Box -->
                                    <div class="search-box">
                                        <form class="row g-3 align-items-center">
                                            <div class="col-md-4">
                                                <select class="form-select">
                                                    <option selected>Property Type</option>
                                                    <option value="room">Single Room</option>
                                                    <option value="flat">Flat/Apartment</option>
                                                    <option value="studio">Studio</option>
                                                    <option value="shared">Shared Accommodation</option>
                                                    <option value="house">Full House</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" class="form-control" placeholder="City, Area or Postcode">
                                            </div>
                                            <div class="col-md-3">
                                                <select class="form-select">
                                                    <option selected>Weekly Rent</option>
                                                    <option value="0-100">£0 - £100</option>
                                                    <option value="100-200">£100 - £200</option>
                                                    <option value="200-300">£200 - £300</option>
                                                    <option value="300-500">£300 - £500</option>
                                                    <option value="500+">£500+</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bi bi-search me-1"></i>Search
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption-custom d-flex align-items-center justify-content-center h-100">
                        <div class="container text-center">
                            <h1 class="display-4 fw-bold mb-4">Student & Professional Housing</h1>
                            <p class="lead mb-4">Verified landlords, fair prices, and instant booking for students and young professionals</p>
                            <a href="#properties" class="btn btn-light btn-lg me-3">Browse Rooms</a>
                            <a href="#about" class="btn btn-outline-light btn-lg">How It Works</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-caption-custom d-flex align-items-center justify-content-center h-100">
                        <div class="container text-center">
                            <h1 class="display-4 fw-bold mb-4">List Your Room or Property</h1>
                            <p class="lead mb-4">Landlords and homeowners can list their spare rooms and properties to earn extra income</p>
                            <a href="register.html" class="btn btn-light btn-lg me-3">List Your Room</a>
                            <a href="#contact" class="btn btn-outline-light btn-lg">Get Support</a>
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

    <!-- Stats Section -->
    <section class="stats-section py-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="stat-number">15,000+</div>
                    <p class="mb-0">Rooms & Properties</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-number">8,500+</div>
                    <p class="mb-0">Happy Tenants</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-number">3,200+</div>
                    <p class="mb-0">Verified Landlords</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="stat-number">50+</div>
                    <p class="mb-0">UK Cities</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4">Why Choose RentEasy for Room Rentals?</h2>
                    <p class="lead mb-4">We specialize in connecting students, professionals, and homeowners for safe, affordable room rentals across the UK.</p>
                    <p class="mb-4">Whether you're looking for a single room, shared flat, or studio apartment, our platform ensures verified listings, fair pricing, and secure booking. Join thousands of satisfied tenants who found their perfect accommodation with us.</p>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-sm-6">
                            <div class="text-center">
                                <div class="feature-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <h6 class="mb-1">Verified Landlords</h6>
                                <small class="text-muted">All landlords are ID verified and referenced</small>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-center">
                                <div class="feature-icon">
                                    <i class="bi bi-search"></i>
                                </div>
                                <h6 class="mb-1">Room Matching</h6>
                                <small class="text-muted">Smart filters to find your ideal room</small>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-center">
                                <div class="feature-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                                <h6 class="mb-1">Deposit Protection</h6>
                                <small class="text-muted">Your deposit is protected by law</small>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-center">
                                <div class="feature-icon">
                                    <i class="bi bi-headset"></i>
                                </div>
                                <h6 class="mb-1">24/7 Support</h6>
                                <small class="text-muted">Round-the-clock customer assistance</small>
                            </div>
                        </div>
                    </div>
                    
                    <a href="register.html" class="btn btn-primary btn-lg">Find A Room Now</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1926&q=80" alt="Modern Apartment" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Properties Section -->
    <section id="properties" class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-4">Available Rooms & Flats</h2>
                <p class="lead">Hand-picked rooms and flats available for immediate move-in</p>
            </div>
            
            <div class="row g-4">
                <!-- Property 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" class="property-image" alt="Single Room">
                            <div class="price-tag">£120/week</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="property-type">Single Room</span>
                                <div class="star-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Cozy Student Room</h5>
                            <p class="text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Manchester City Centre</p>
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <i class="bi bi-wifi text-primary"></i>
                                    <div class="small">WiFi Inc.</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-lightning text-primary"></i>
                                    <div class="small">Bills Inc.</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-people text-primary"></i>
                                    <div class="small">Shared</div>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">View Room</a>
                        </div>
                    </div>
                </div>
                
                <!-- Property 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=1926&q=80" class="property-image" alt="Studio Flat">
                            <div class="price-tag">£180/week</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="property-type">Studio</span>
                                <div class="star-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-half"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Modern Studio Flat</h5>
                            <p class="text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Birmingham, University Area</p>
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <i class="bi bi-house text-primary"></i>
                                    <div class="small">Private</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-car-front text-primary"></i>
                                    <div class="small">Parking</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-train-front text-primary"></i>
                                    <div class="small">Near Tube</div>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">View Studio</a>
                        </div>
                    </div>
                </div>
                
                <!-- Property 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80" class="property-image" alt="Shared House">
                            <div class="price-tag">£95/week</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="property-type">Shared</span>
                                <div class="star-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Room in Shared House</h5>
                            <p class="text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Leeds, Student Quarter</p>
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <i class="bi bi-people text-primary"></i>
                                    <div class="small">4 Flatmates</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-house-heart text-primary"></i>
                                    <div class="small">Garden</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-bicycle text-primary"></i>
                                    <div class="small">Bike Store</div>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">View Room</a>
                        </div>
                    </div>
                </div>
                
                <!-- Property 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" class="property-image" alt="Luxury Flat">
                            <div class="price-tag">£280/week</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="property-type">Luxury Flat</span>
                                <div class="star-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Executive Flat</h5>
                            <p class="text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>London, Canary Wharf</p>
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <i class="bi bi-building text-primary"></i>
                                    <div class="small">High Rise</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-cup-hot text-primary"></i>
                                    <div class="small">Concierge</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-water text-primary"></i>
                                    <div class="small">River View</div>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">View Flat</a>
                        </div>
                    </div>
                </div>
                
                <!-- Property 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1502005229762-cf1b2da27a9f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80" class="property-image" alt="Family Flat">
                            <div class="price-tag">£220/week</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="property-type">2-Bed Flat</span>
                                <div class="star-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-half"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Family-Friendly Flat</h5>
                            <p class="text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Bristol, Near Schools</p>
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <i class="bi bi-people-fill text-primary"></i>
                                    <div class="small">Family OK</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-basket text-primary"></i>
                                    <div class="small">Shopping</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-hospital text-primary"></i>
                                    <div class="small">Near NHS</div>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">View Flat</a>
                        </div>
                    </div>
                </div>
                
                <!-- Property 6 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card property-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1493663284031-b7e3aaa4c4a9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80" class="property-image" alt="Professional Flat">
                            <div class="price-tag">£160/week</div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="property-type">Professional</span>
                                <div class="star-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                </div>
                            </div>
                            <h5 class="card-title">Professional House Share</h5>
                            <p class="text-muted mb-3"><i class="bi bi-geo-alt me-1"></i>Edinburgh, Business District</p>
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <i class="bi bi-briefcase text-primary"></i>
                                    <div class="small">Professionals</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-shield-check text-primary"></i>
                                    <div class="small">References</div>
                                </div>
                                <div class="col-4">
                                    <i class="bi bi-building text-primary"></i>
                                    <div class="small">City Centre</div>
                                </div>
                            </div>
                            <a href="#" class="btn btn-primary w-100">View Room</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-primary btn-lg">Browse All Rooms</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-4">What Our Tenants & Landlords Say</h2>
                <p class="lead">Real experiences from people who found rooms and listed properties with us</p>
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
                        <p class="mb-4">"I found the perfect student room near my university within days! The platform made it so easy to filter by price, location, and bills included. All landlords are verified which gave me confidence."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b378?ixlib=rb-4.0.3&auto=format&fit=crop&w=387&q=80" alt="Client" class="rounded-circle me-3" width="60" height="60" style="object-fit: cover;">
                            <div>
                                <h6 class="mb-0">Emma Thompson</h6>
                                <small class="text-muted">Student - Manchester University</small>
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
                        <p class="mb-4">"As a landlord with multiple properties, RentEasy has simplified my life. I can list rooms quickly, screen tenants properly, and the deposit protection gives everyone peace of mind."</p>
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" alt="Client" class="rounded-circle me-3" width="60" height="60" style="object-fit: cover;">
                            <div>
                                <h6 class="mb-0">David Rodriguez</h6>
                                <small class="text-muted">Landlord - 12 Rooms Listed</small>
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
                        <p class="mb-4">"Moving to London for work was stressful, but RentEasy made finding a professional house share so much easier. Great flatmates, fair rent, and everything was exactly as described!"</p>
                        <div class="d-flex align-items-center">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80" alt="Client" class="rounded-circle me-3" width="60" height="60" style="object-fit: cover;">
                            <div>
                                <h6 class="mb-0">Sarah Chen</h6>
                                <small class="text-muted">Young Professional - London</small>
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
                    <div class="d-flex align-items-center mb-4">
                        <i class="bi bi-house-fill text-warning me-2 fs-3"></i>
                        <h5 class="mb-0">RentEasy</h5>
                    </div>
                    <p class="mb-4">Your trusted partner in finding the perfect room or flat rental. We connect students, professionals, and families with verified landlords across the UK.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="text-white-50 fs-5"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">For Tenants</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Find Rooms</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Student Housing</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Professional Shares</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Tenant Rights</a></li>
                    </ul>
                </div>
                
                <!-- Landlord Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="mb-4">For Landlords</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">List A Room</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Tenant Screening</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Rent Collection</a></li>
                        <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Legal Support</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <h5 class="mb-4">Contact Us</h5>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-geo-alt me-3"></i>
                        <span>UK Room Rentals Head Office, London EC2A 4NE</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-telephone me-3"></i>
                        <span>0800 ROOMS UK (0800 766 6785)</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-envelope me-3"></i>
                        <span>hello@renteasy.co.uk</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock me-3"></i>
                        <span>Mon-Fri: 9AM-6PM | Sat: 10AM-4PM</span>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> RentEasy. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none me-3">Terms of Service</a>
                    <a href="#" class="text-white-50 text-decoration-none">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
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

        // Property search form submission
        document.querySelector('.search-box form').addEventListener('submit', function(e) {
            e.preventDefault();
            // Add your search logic here
            alert('Search functionality would be implemented here!');
        });

        // Animate stats on scroll
        const observerOptions = {
            threshold: 0.5,
            triggerOnce: true
        };

        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumbers = entry.target.querySelectorAll('.stat-number');
                    statNumbers.forEach(stat => {
                        const finalNumber = stat.textContent;
                        const number = parseInt(finalNumber.replace(/[^0-9]/g, ''));
                        let currentNumber = 0;
                        const increment = number / 50;
                        
                        const timer = setInterval(() => {
                            currentNumber += increment;
                            if (currentNumber >= number) {
                                stat.textContent = finalNumber;
                                clearInterval(timer);
                            } else {
                                stat.textContent = Math.floor(currentNumber).toLocaleString() + '+';
                            }
                        }, 30);
                    });
                }
            });
        }, observerOptions);

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }
    </script>
</body>
</html>