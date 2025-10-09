<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Simple Room Rental Platform">
    <title>Simple Room Rentals</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?php session_start(); ?>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <i class="bi bi-house-door me-2"></i>Room Rentals
            </a>
            
            <div class="ms-auto text-white">
                Today: <?php echo date('F j, Y'); ?>
            </div>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#rooms">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex gap-2 ms-3">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="navbar-text text-white me-2">
                            Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                        </span>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="register.php" class="btn btn-light btn-sm">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-4">Find Your Perfect Room</h1>
                    <p class="lead">Simple and easy room rental platform for students and professionals.</p>
                    <a href="#rooms" class="btn btn-primary btn-lg">Browse Rooms</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://via.placeholder.com/500x300/0d6efd/white?text=Room+Image" alt="Room" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="py-4 bg-white border">
        <div class="container">
            <h4 class="mb-3">Search for Rooms</h4>
            <form class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Room Type</label>
                    <select class="form-select">
                        <option>Any Type</option>
                        <option>Single Room</option>
                        <option>Shared Room</option>
                        <option>Studio</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Location</label>
                    <input type="text" class="form-control" placeholder="Enter city">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Max Price (per week)</label>
                    <select class="form-select">
                        <option>Any Price</option>
                        <option>£0 - £100</option>
                        <option>£100 - £150</option>
                        <option>£150 - £200</option>
                        <option>£200+</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="mb-4">About Our Platform</h2>
                    <p class="lead">We help students and young professionals find affordable rooms and flats across the UK.</p>
                    <p>Our platform connects verified landlords with quality tenants, making the rental process simple and secure.</p>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4 text-center">
                    <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">Verified Landlords</h5>
                    <p>All our landlords are ID verified and referenced for your safety.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="bi bi-search text-primary" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">Easy Search</h5>
                    <p>Find rooms quickly with our simple search filters.</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="bi bi-headset text-primary" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">24/7 Support</h5>
                    <p>Get help whenever you need it with our support team.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms Section -->
    <section id="rooms" class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Available Rooms</h2>
            
            <div class="row">
                <!-- Room 1 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200/28a745/white?text=Student+Room" class="card-img-top" alt="Student Room">
                        <div class="card-body">
                            <h5 class="card-title">Student Room</h5>
                            <p class="card-text">
                                <i class="bi bi-geo-alt"></i> Manchester City Centre<br>
                                <strong>£120/week</strong>
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-wifi"></i> WiFi Included</li>
                                <li><i class="bi bi-lightning"></i> Bills Included</li>
                                <li><i class="bi bi-people"></i> Shared House</li>
                            </ul>
                            <a href="#" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Room 2 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200/dc3545/white?text=Studio+Flat" class="card-img-top" alt="Studio Flat">
                        <div class="card-body">
                            <h5 class="card-title">Studio Flat</h5>
                            <p class="card-text">
                                <i class="bi bi-geo-alt"></i> Birmingham University<br>
                                <strong>£180/week</strong>
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-house"></i> Private Flat</li>
                                <li><i class="bi bi-car-front"></i> Parking Space</li>
                                <li><i class="bi bi-train-front"></i> Near Station</li>
                            </ul>
                            <a href="#" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Room 3 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200/ffc107/white?text=Shared+Room" class="card-img-top" alt="Shared Room">
                        <div class="card-body">
                            <h5 class="card-title">Shared Room</h5>
                            <p class="card-text">
                                <i class="bi bi-geo-alt"></i> Leeds Student Area<br>
                                <strong>£95/week</strong>
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-people"></i> 4 Flatmates</li>
                                <li><i class="bi bi-house-heart"></i> Garden Access</li>
                                <li><i class="bi bi-bicycle"></i> Bike Storage</li>
                            </ul>
                            <a href="#" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Room 4 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200/6f42c1/white?text=Luxury+Flat" class="card-img-top" alt="Luxury Flat">
                        <div class="card-body">
                            <h5 class="card-title">Luxury Flat</h5>
                            <p class="card-text">
                                <i class="bi bi-geo-alt"></i> London Zone 2<br>
                                <strong>£280/week</strong>
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-building"></i> Modern Building</li>
                                <li><i class="bi bi-cup-hot"></i> Concierge</li>
                                <li><i class="bi bi-water"></i> River View</li>
                            </ul>
                            <a href="#" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Room 5 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200/20c997/white?text=Family+Flat" class="card-img-top" alt="Family Flat">
                        <div class="card-body">
                            <h5 class="card-title">Family Flat</h5>
                            <p class="card-text">
                                <i class="bi bi-geo-alt"></i> Bristol Near Schools<br>
                                <strong>£220/week</strong>
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-people-fill"></i> Family Friendly</li>
                                <li><i class="bi bi-basket"></i> Shopping Nearby</li>
                                <li><i class="bi bi-hospital"></i> Near Hospital</li>
                            </ul>
                            <a href="#" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Room 6 -->
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/300x200/fd7e14/white?text=Professional" class="card-img-top" alt="Professional Share">
                        <div class="card-body">
                            <h5 class="card-title">Professional Share</h5>
                            <p class="card-text">
                                <i class="bi bi-geo-alt"></i> Edinburgh City<br>
                                <strong>£160/week</strong>
                            </p>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-briefcase"></i> Professionals Only</li>
                                <li><i class="bi bi-shield-check"></i> References Required</li>
                                <li><i class="bi bi-building"></i> City Centre</li>
                            </ul>
                            <a href="#" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#" class="btn btn-outline-primary btn-lg">View All Rooms</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">What Our Users Say</h2>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <p class="card-text">"Found the perfect student room near my university. Easy to use website!"</p>
                            <div class="d-flex align-items-center">
                                <img src="https://via.placeholder.com/50x50/0d6efd/white?text=E" class="rounded-circle me-3" alt="Emma">
                                <div>
                                    <h6 class="mb-0">Emma Thompson</h6>
                                    <small class="text-muted">Student, Manchester</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <p class="card-text">"Great platform for landlords. Easy to list rooms and find good tenants."</p>
                            <div class="d-flex align-items-center">
                                <img src="https://via.placeholder.com/50x50/28a745/white?text=D" class="rounded-circle me-3" alt="David">
                                <div>
                                    <h6 class="mb-0">David Rodriguez</h6>
                                    <small class="text-muted">Landlord, Birmingham</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <p class="card-text">"Moving to London was easy with this platform. Found great flatmates!"</p>
                            <div class="d-flex align-items-center">
                                <img src="https://via.placeholder.com/50x50/dc3545/white?text=S" class="rounded-circle me-3" alt="Sarah">
                                <div>
                                    <h6 class="mb-0">Sarah Chen</h6>
                                    <small class="text-muted">Professional, London</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Room Rentals</h5>
                    <p>Simple room rental platform for students and professionals across the UK.</p>
                </div>
                
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-white-50">Home</a></li>
                        <li><a href="#about" class="text-white-50">About</a></li>
                        <li><a href="#rooms" class="text-white-50">Rooms</a></li>
                        <li><a href="#contact" class="text-white-50">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <p>
                        <i class="bi bi-envelope"></i> hello@roomrentals.co.uk<br>
                        <i class="bi bi-phone"></i> 0800 123 4567<br>
                        <i class="bi bi-geo-alt"></i> London, UK
                    </p>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> Room Rentals. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>