<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawson Association - Law Firm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="logo">Lawson Association</h1>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="contact-info">
                        <strong>Phone:</strong> (+918) 123-4567<br>
                        <strong>Hours:</strong> Mon-Fri 9AM-6PM
                    </p>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-center">
                <ul class="nav-list">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
                    <li><a href="{{ url('/services') }}">Services</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                    @auth
                        <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ url('/login') }}">Login</a></li>
                        <li><a href="{{ url('/register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Carousel Section -->
    <section class="hero-carousel">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/img/carousel-1.jpg') }}" class="d-block w-100" alt="Law Firm Office">
                    <!-- <div class="carousel-caption">
                        <h2>We Fight for Your Justice</h2>
                        <p>Professional legal representation with over 25 years of experience. We handle personal injury, family law, and criminal defense cases.</p>
                        <a href="contact.html" class="btn-primary">Free Consultation</a>
                    </div> -->
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/carousel-2.jpg') }}" class="d-block w-100" alt="Legal Consultation">
                    <!-- <div class="carousel-caption">
                        <h2>Expert Legal Representation</h2>
                        <p>Trusted attorneys with proven track records. Available 24/7 for urgent legal matters and emergency situations.</p>
                        <a href="services.html" class="btn-primary">Our Services</a>
                    </div> -->
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/img/carousel-3.jpg') }}" class="d-block w-100" alt="Courtroom">
                    <!-- <div class="carousel-caption">
                        <h2>Proven Results</h2>
                        <p>500+ cases won, 1000+ happy clients. We deliver justice with integrity and dedication to every case.</p>
                        <a href="about.html" class="btn-primary">Learn More</a>
                    </div> -->
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <h3>Our Services</h3>
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">Personal Injury</h5>
                            <p class="card-text">Car accidents, workplace injuries, medical malpractice. No fee unless we win.</p>
                            <a href="{{ url('/services') }}" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">Family Law</h5>
                            <p class="card-text">Divorce, child custody, adoption. Compassionate guidance through difficult times.</p>
                            <a href="{{ url('/services') }}" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">Criminal Defense</h5>
                            <p class="card-text">Misdemeanors and felonies. Available 24/7 for urgent legal matters.</p>
                            <a href="{{ url('/services') }}" class="btn btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <h4>500+</h4>
                    <p>Cases Won</p>
                </div>
                <div class="col-md-3">
                    <h4>1000+</h4>
                    <p>Happy Clients</p>
                </div>
                <div class="col-md-3">
                    <h4>25+</h4>
                    <p>Years Experience</p>
                </div>
                <div class="col-md-3">
                    <h4>24/7</h4>
                    <p>Legal Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
        <div class="container text-center">
            <h3>Get Your Free Consultation</h3>
            <p>Contact us today for a free consultation. We respond within 24 hours.</p>
            <a href="{{ url('/contact') }}" class="btn-primary">Contact Us</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Lawson Association. All rights reserved.</p>
            <p>Phone: (555) 123-4567 | Email: info@lawsonassociates.com</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>