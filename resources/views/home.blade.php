@extends('layouts.public')

@section('title', 'Home - Grace Church')

@section('content')
<style>
    .hero-section {
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        overflow: hidden;
        margin-top: -80px;
        padding-top: 80px;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://picsum.photos/seed/church-bg/1920/1080.jpg') center/cover;
        opacity: 0.2;
        animation: subtle-zoom 20s ease-in-out infinite alternate;
    }

    @keyframes subtle-zoom {
        0% { transform: scale(1); }
        100% { transform: scale(1.1); }
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        background: linear-gradient(45deg, #ffffff, #f8f9fa);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        margin-bottom: 2rem;
        color: rgba(255,255,255,0.9);
        font-weight: 300;
    }

    .btn-hero {
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .floating-icon {
        position: absolute;
        font-size: 2rem;
        color: rgba(255,255,255,0.3);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .feature-card:hover::before {
        transform: scaleX(1);
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        color: white;
    }

    .event-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 4px solid var(--accent-color);
        position: relative;
        overflow: hidden;
    }

    .event-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        opacity: 0.1;
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .stats-counter {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
</style>

<section class="hero-section">
    <i class="bi bi-cross floating-icon" style="top: 20%; left: 10%; animation-delay: 0s;"></i>
    <i class="bi bi-book floating-icon" style="top: 60%; right: 15%; animation-delay: 2s;"></i>
    <i class="bi bi-heart floating-icon" style="top: 30%; right: 25%; animation-delay: 4s;"></i>
    
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6 hero-content" data-aos="fade-right">
                <h1 class="hero-title">Welcome to Grace Church</h1>
                <p class="hero-subtitle">Join us for worship, fellowship, and spiritual growth. Together we can make a difference in our community through faith, love, and service.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-light btn-hero">
                        <i class="bi bi-info-circle me-2"></i>Learn More
                    </a>
                    <a href="{{ route('events') }}" class="btn btn-outline-light btn-hero">
                        <i class="bi bi-calendar-event me-2"></i>Upcoming Events
                    </a>
                </div>
            </div>
            <div class="col-lg-6 hero-content" data-aos="fade-left">
                <img src="https://picsum.photos/seed/church-modern/600/500.jpg" alt="Grace Church" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">Why Join Grace Church?</h2>
            <p class="lead text-muted">Experience community, growth, and purpose in your faith journey</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Community</h4>
                    <p class="text-muted">Find your belonging in a warm, welcoming family where everyone is valued and supported.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>Growth</h4>
                    <p class="text-muted">Grow deeper in your faith through meaningful teaching, small groups, and discipleship.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h4>Service</h4>
                    <p class="text-muted">Make a difference through outreach, ministries, and serving our local community.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if($upcomingEvents->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">Upcoming Events</h2>
            <p class="lead text-muted">Join us for these upcoming opportunities to connect and grow</p>
        </div>
        
        <div class="row g-4">
            @foreach($upcomingEvents as $index => $event)
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="event-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <div class="text-center">
                                    <div class="fw-bold text-primary" style="font-size: 1.5rem;">
                                        {{ $event->event_date->format('M') }}
                                    </div>
                                    <div class="display-6 fw-bold text-primary">
                                        {{ $event->event_date->format('j') }}
                                    </div>
                                </div>
                            </div>
                            <div>
                                <h5 class="mb-1">{{ $event->title }}</h5>
                                <p class="text-muted mb-0 small">
                                    <i class="bi bi-clock me-1"></i>{{ $event->event_time->format('g:i A') }}
                                    <br><i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                                </p>
                            </div>
                        </div>
                        <p class="mb-0">{{ Str::limit($event->description, 80) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('events') }}" class="btn btn-primary btn-lg rounded-pill px-4">
                <i class="bi bi-calendar3 me-2"></i>View All Events
            </a>
        </div>
    </div>
</section>
@endif

<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h2 class="display-5 fw-bold mb-4">Join Us This Weekend</h2>
                <p class="lead mb-4">We'd love to have you worship with us! Experience inspiring music, relevant teaching, and warm community.</p>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <h6 class="text-white-50 mb-1">Sunday</h6>
                            <div class="fw-bold">9:00 AM & 11:00 AM</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-3 p-3">
                            <h6 class="text-white-50 mb-1">Wednesday</h6>
                            <div class="fw-bold">7:00 PM</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="stats-counter pulse-animation">500+</div>
                        <div class="small">Weekly Attendance</div>
                    </div>
                    <div class="col-4">
                        <div class="stats-counter pulse-animation">15+</div>
                        <div class="small">Ministries</div>
                    </div>
                    <div class="col-4">
                        <div class="stats-counter pulse-animation">25+</div>
                        <div class="small">Years Serving</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h2 class="mb-4">About Our Church</h2>
                <p class="lead">Welcome to Grace Church, where we believe in the transformative power of faith and community. Our mission is to love God, love people, and serve our community with excellence and compassion.</p>
                <p>Since our founding, we've been committed to creating a welcoming environment where people from all walks of life can encounter God, grow in their faith, and find meaningful connections with others who share similar values.</p>
                <a href="{{ route('about') }}" class="btn btn-primary">Read More About Us</a>
            </div>
            <div class="col-lg-4">
                <h3 class="mb-4">Quick Links</h3>
                <div class="list-group">
                    <a href="{{ route('ministries') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-building me-2"></i> Our Ministries
                    </a>
                    <a href="{{ route('events') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-calendar me-2"></i> Event Calendar
                    </a>
                    <a href="{{ route('contact') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-envelope me-2"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($upcomingEvents->count() > 0)
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Upcoming Events</h2>
        <div class="row">
            @foreach($upcomingEvents as $event)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $event->title }}</h5>
                            <p class="card-text">{{ Str::limit($event->description, 100) }}</p>
                            <p class="card-text">
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>{{ $event->event_date->format('M j, Y') }}<br>
                                    <i class="bi bi-clock me-1"></i>{{ $event->event_time->format('g:i A') }}<br>
                                    <i class="bi bi-geo-alt me-1"></i>{{ $event->location }}
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('events') }}" class="btn btn-primary">View All Events</a>
        </div>
    </div>
</section>
@endif
@endsection