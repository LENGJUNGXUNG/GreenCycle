<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GreenCycle - Turn Waste Into Rewards</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Nunito', sans-serif; }
        .hero-section {
            background: linear-gradient(135deg, #e0f2e9 0%, #a3e4d7 100%);
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: "";
            position: absolute;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 10%, transparent 10.01%);
            background-size: 20px 20px;
            opacity: 0.5;
            z-index: 0;
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .feature-icon {
            font-size: 3rem;
            color: #198754;
            transition: transform 0.3s ease;
        }
        .card:hover .feature-icon {
            transform: scale(1.1);
        }
        .btn-green {
            background-color: #198754;
            color: white;
            transition: all 0.3s;
        }
        .btn-green:hover {
            background-color: #146c43;
            color: white;
            transform: translateY(-2px);
        }
        .card {
            transition: all 0.3s;
            border-radius: 15px;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .points-badge {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
        }
        .hero-carousel-image {
            height: 450px;
            object-fit: cover;
        }

        @media (max-width: 991.98px) {
            .hero-section {
                padding: 72px 0;
            }

            .hero-carousel-image {
                height: 360px;
            }
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 52px 0;
            }

            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-section .lead {
                font-size: 1rem !important;
                margin-bottom: 1.75rem !important;
            }

            .hero-carousel-image {
                height: 260px;
            }

            .points-badge {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-success fs-3" href="{{ route('home') }}">
                <i class="bi bi-recycle"></i> GreenCycle
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link text-dark fw-bold">About</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item ms-lg-2">
                                <a href="{{ url('/dashboard') }}" class="btn btn-outline-success rounded-pill px-4 fw-bold">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item ms-lg-3">
                                <a href="{{ route('login') }}" class="nav-link fw-bold text-dark">Login</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="btn btn-green rounded-pill px-4 ms-lg-3 mt-2 mt-lg-0 fw-bold shadow-sm">Register Now</a>
                                </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center text-md-start">
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
                    <div class="points-badge shadow-sm">
                        <i class="bi bi-star-fill text-warning"></i> Earn Points for Vouchers & Items!
                    </div>
                    <h1 class="display-4 fw-bolder text-dark mb-4 lh-sm">Turn Your Waste Into <br><span class="text-success">Valuable Rewards</span></h1>
                    <p class="lead text-secondary mb-5 fs-5">Join GreenCycle today. Recycle responsibly, earn points for every contribution, and withdraw exciting items or exclusive vouchers. Make a difference for the planet and get rewarded for it!</p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-md-start">
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg rounded-pill px-5 shadow">Start Recycling</a>
                        <a href="#how-it-works" class="btn btn-outline-success btn-lg rounded-pill px-4 bg-white">How it Works</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center position-relative">
                   
                   <!-- Hero Carousel -->
                   <div id="heroCarousel" class="carousel slide carousel-fade shadow-lg rounded-4 border border-3 border-white overflow-hidden transform-hover" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active bg-white" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" class="bg-white" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" class="bg-white" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active" data-bs-interval="3000">
                                <img src="https://goloadup.com/wp-content/uploads/2020/01/what-can-go-curbside-recycling-bin.jpg" class="d-block w-100 hero-carousel-image" alt="Sustainable Future">
                            </div>
                            <div class="carousel-item" data-bs-interval="3000">
                                <img src="https://www.ipp.ae/wp-content/uploads/2023/04/recycle.jpg" class="d-block w-100 hero-carousel-image" alt="Community Cleanup">
                            </div>
                            <div class="carousel-item" data-bs-interval="3000">
                                <img src="https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=2070&auto=format&fit=crop" class="d-block w-100 hero-carousel-image" alt="Recycling Station">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(0px 0px 3px rgba(0,0,0,0.5));"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(0px 0px 3px rgba(0,0,0,0.5));"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Counter Section -->
    <section class="py-5 bg-white border-bottom">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <h2 class="display-5 fw-bold text-success mb-0">{{ number_format($totalUsers) }}<span class="text-muted fs-4">+</span></h2>
                    <p class="text-muted fw-semibold mt-2 fs-5">Active Recyclers</p>
                </div>
                <div class="col-md-4">
                    <h2 class="display-5 fw-bold text-success mb-0">{{ number_format($totalRecycledWeight, 2) }}<span class="text-muted fs-4">kg</span></h2>
                    <p class="text-muted fw-semibold mt-2 fs-5">Waste Recycled</p>
                </div>
                <div class="col-md-4">
                    <h2 class="display-5 fw-bold text-success mb-0">{{ number_format($co2Saved, 2) }}<span class="text-muted fs-4">kg</span></h2>
                    <p class="text-muted fw-semibold mt-2 fs-5">CO Emissions Saved</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Points / Withdraw Preview Section -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h6 class="text-success fw-bold text-uppercase tracking-wider">Rewards Program</h6>
                <h2 class="fw-bold display-6">Withdraw Points for Great Items</h2>
                <p class="text-muted fs-5 mt-2 max-w-2xl mx-auto">The more you recycle, the more you earn. Exchange your GreenCycle points for exclusive shopping vouchers, cash discounts, and eco-friendly merchandise.</p>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="display-4 text-warning mb-3"><i class="bi bi-ticket-perforated"></i></div>
                        <h5 class="fw-bold">Discount Vouchers</h5>
                        <p class="text-muted small">Get $10, $20, or $50 off at partner grocery stores and eco-friendly brands.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="display-4 text-info mb-3"><i class="bi bi-cup-straw"></i></div>
                        <h5 class="fw-bold">Free Items</h5>
                        <p class="text-muted small">Redeem reusable coffee cups, tote bags, metal straws, and more.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm text-center p-4">
                        <div class="display-4 text-success mb-3"><i class="bi bi-cash-coin"></i></div>
                        <h5 class="fw-bold">Cash Rebates</h5>
                        <p class="text-muted small">Convert points directly to cash rebates straight into your e-wallet.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5 bg-white">
        <div class="container text-center py-5">
            <h6 class="text-success fw-bold text-uppercase tracking-wider">Simple Process</h6>
            <h2 class="fw-bold mb-5 display-6">How GreenCycle Works</h2>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 bg-light">
                        <div class="mb-4">
                            <i class="bi bi-truck feature-icon"></i>
                        </div>
                        <h4 class="fw-bold">1. Schedule a Pickup</h4>
                        <p class="text-muted fs-6">Create an account and request a pickup from your home. Select your zone and the type of items you wish to recycle.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 bg-light">
                        <div class="mb-4">
                            <i class="bi bi-star feature-icon"></i>
                        </div>
                        <h4 class="fw-bold">2. Earn Points</h4>
                        <p class="text-muted fs-6">Our staff will collect your items, weigh them, and instantly credit your GreenCycle account with points.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 bg-light">
                        <div class="mb-4">
                            <i class="bi bi-gift feature-icon"></i>
                        </div>
                        <h4 class="fw-bold">3. Redeem Rewards</h4>
                        <p class="text-muted fs-6">Use your accumulated points in our platform to withdraw vouchers or items of your choice!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to action -->
    <section class="py-5 bg-success text-white text-center position-relative shadow-inner">
        <div class="container py-5 position-relative z-1">
            <h2 class="fw-bold mb-4 display-6">Ready to Earn Points?</h2>
            <p class="mb-5 lead opacity-75 mx-auto" style="max-width: 600px;">Don't throw away value. Join our community of recyclers who are saving the environment while claiming free items and vouchers.</p>
            <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-5 text-success fw-bold shadow-lg">Create Your Free Account</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white text-white py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h4 class="fw-bold text-success"><i class="bi bi-recycle"></i> GreenCycle</h4>
                    <p class="text-muted mt-3 pe-md-5">Empowering communities to recycle smarter, protect the environment, and earn rewards along the way.</p>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('about') }}" class="text-muted text-decoration-none">About Us</a></li>
                        <li><a href="#how-it-works" class="text-muted text-decoration-none">How It Works</a></li>
                        <li><a href="{{ route('login') }}" class="text-muted text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="fw-bold mb-3">Contact</h5>
                    <ul class="list-unstyled text-muted">
                        <li><i class="bi bi-envelope me-2"></i> support@greencycle.org</li>
                        <li><i class="bi bi-geo-alt me-2"></i> Penang, Malaysia</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-muted pt-3">
                <p class="mb-0">&copy; {{ date('Y') }} GreenCycle. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
