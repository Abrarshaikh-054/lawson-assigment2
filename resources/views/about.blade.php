<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Lawson Association</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                    <li><a href="{{ url('/about') }}" style="text-decoration: underline;">About</a></li>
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

    <!-- About Hero Section -->
    <section class="about-hero">
        <div class="container text-center">
            <h1>About Lawson Association</h1>
            <p class="lead">Trusted legal representation with over 25 years of combined experience</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h2>Our Story</h2>
                    <p>With over 25 years of combined legal experience, our firm has been serving clients with dedication, integrity, and proven results. We understand that legal matters can be stressful and complex, which is why we provide personalized attention to every case.</p>
                    <p>Our commitment to excellence and client satisfaction has made us one of the most trusted law firms in the region. We believe in building lasting relationships with our clients through transparent communication and exceptional results.</p>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-balance-scale" style="font-size: 3rem; color: var(--accent-color);"></i>
                            </div>
                            <h4 class="card-title">Justice Delivered</h4>
                            <p class="card-text">Every case matters. Every client deserves the best representation.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Why Choose Lawson Association?</h3>
                            <p class="card-text">With over 25 years of combined legal experience, we provide exceptional legal representation while maintaining the highest standards of ethics and professionalism. We fight for justice and work tirelessly to achieve the best possible outcomes for our clients.</p>
                            <p class="card-text">Our team of experienced attorneys specializes in personal injury, family law, and criminal defense. We believe in building lasting relationships with our clients through transparent communication and exceptional results.</p>
                            <a href="{{ url('/contact') }}" class="btn btn-primary">Contact Us Today</a>
                        </div>
                    </div>
                </div>
            </div> -->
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