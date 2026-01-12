<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Lawson Association</title>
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
                        <strong>Phone:</strong> (555) 123-4567<br>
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
                    <li><a href="{{ url('/contact') }}" style="text-decoration: underline;">Contact</a></li>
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

    <!-- Contact Hero -->
    <section class="contact-hero">
        <div class="container text-center">
            <h1>Contact Lawson Association</h1>
            <p class="lead">Get in touch with us for a free consultation. We respond to all inquiries within 24 hours.</p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="contact-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-map-marker-alt" style="font-size: 2.5rem; color: var(--accent-color);"></i>
                            </div>
                            <h5 class="card-title">Office Address</h5>
                            <p class="card-text">
                                1250 Justice Plaza, Suite 300<br>
                                City, State 12345
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-phone" style="font-size: 2.5rem; color: var(--accent-color);"></i>
                            </div>
                            <h5 class="card-title">Contact Info</h5>
                            <p class="card-text">
                                <strong>Phone:</strong> (555) 123-4567<br>
                                <strong>Emergency:</strong> (555) 911-LEGAL<br>
                                <strong>Email:</strong> info@lawsonassociates.com
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--accent-color);"></i>
                            </div>
                            <h5 class="card-title">Office Hours</h5>
                            <p class="card-text">
                                <strong>Mon-Fri:</strong> 9:00 AM - 6:00 PM<br>
                                <strong>Saturday:</strong> 10:00 AM - 2:00 PM<br>
                                <strong>Sunday:</strong> Closed
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title text-center mb-4">Request Free Consultation</h3>
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <form method="POST" action="{{ route('contact') }}">
                                @csrf
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label"><strong>Full Name</strong></label>
                                            <input type="text" name="name" class="form-control" placeholder="Your full name" value="{{ old('name') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label class="form-label"><strong>Phone Number</strong></label>
                                            <input type="tel" name="phone" class="form-control" placeholder="(555) 123-4567" value="{{ old('phone') }}">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label class="form-label"><strong>Email Address</strong></label>
                                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required>
                                </div>
                                
                                <div class="form-group mb-3">
                                    <label class="form-label"><strong>Subject</strong></label>
                                    <select name="subject" class="form-control" required>
                                        <option value="">Select legal matter</option>
                                        <option value="Personal Injury" {{ old('subject') == 'Personal Injury' ? 'selected' : '' }}>Personal Injury</option>
                                        <option value="Family Law" {{ old('subject') == 'Family Law' ? 'selected' : '' }}>Family Law</option>
                                        <option value="Criminal Defense" {{ old('subject') == 'Criminal Defense' ? 'selected' : '' }}>Criminal Defense</option>
                                        <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                
                                <div class="form-group mb-4">
                                    <label class="form-label"><strong>Message</strong></label>
                                    <textarea name="message" class="form-control" rows="4" placeholder="Briefly describe your legal situation..." required>{{ old('message') }}</textarea>
                                </div>
                                
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Contact -->
    <section class="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h3>Emergency Legal Help</h3>
                    <p>If you need immediate legal assistance, call our 24/7 emergency line at (555) 911-LEGAL</p>
                </div>
            </div>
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