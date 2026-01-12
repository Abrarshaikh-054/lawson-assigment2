<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Lawson Association</title>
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
                    <li><a href="{{ url('/about') }}">About</a></li>
                    <li><a href="{{ url('/services') }}" style="text-decoration: underline;">Services</a></li>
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

    <!-- Services Hero -->
    <section class="services-hero">
        <div class="container text-center">
            <h1>Our Legal Services</h1>
            <p class="lead">Comprehensive legal representation across multiple practice areas</p>
        </div>
    </section>

    <!-- Services Content -->
    <section class="services">
        <div class="container">
            
            <div class="row">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Personal Injury</h5>
                            <p class="card-text"><strong>Auto Accidents:</strong> Car, truck, and motorcycle accidents</p>
                            <p class="card-text"><strong>Workplace Injuries:</strong> Workers' compensation and workplace safety</p>
                            <p class="card-text"><strong>Medical Malpractice:</strong> Doctor and hospital negligence</p>
                            <p class="card-text"><strong>Slip & Fall:</strong> Premises liability cases</p>
                            <p class="card-text"><em>No fee unless we win your case</em></p>
                            <a href="{{ url('/contact') }}" class="btn btn-primary">Free Consultation</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Family Law</h5>
                            <p class="card-text"><strong>Divorce:</strong> Contested and uncontested divorces</p>
                            <p class="card-text"><strong>Child Custody:</strong> Custody and visitation rights</p>
                            <p class="card-text"><strong>Adoption:</strong> Domestic and international adoptions</p>
                            <p class="card-text"><strong>Domestic Violence:</strong> Protection orders and legal support</p>
                            <p class="card-text"><em>Compassionate guidance through difficult times</em></p>
                            <a href="{{ url('/contact') }}" class="btn btn-primary">Schedule Meeting</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Criminal Defense</h5>
                            <p class="card-text"><strong>Misdemeanors:</strong> Traffic violations and minor offenses</p>
                            <p class="card-text"><strong>Felonies:</strong> Serious criminal charges</p>
                            <p class="card-text"><strong>DUI/DWI:</strong> Drunk driving defense</p>
                            <p class="card-text"><strong>Drug Charges:</strong> Possession and distribution cases</p>
                            <p class="card-text"><em>Available 24/7 for urgent matters</em></p>
                            <a href="{{ url('/contact') }}" class="btn btn-primary">Get Defense</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h3>Need Legal Help?</h3>
                    <p>Contact us today for a free consultation. We're here to help you understand your rights and options.</p>
                    <a href="{{ url('/contact') }}" class="btn-primary">Contact Us Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Lawson Association. All rights reserved.</p>
            <p>Phone: (+918) 123-4567 | Email: info@lawsonassociates.com</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>