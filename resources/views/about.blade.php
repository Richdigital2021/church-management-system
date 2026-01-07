@extends('layouts.public')

@section('title', 'About Us - Grace Church')

@section('content')
<style>
    .hero-about {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
        margin-top: -80px;
        padding-top: 10rem;
    }

    .hero-about::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://picsum.photos/seed/about-bg/1920/600.jpg') center/cover;
        opacity: 0.1;
    }

    .page-title {
        font-size: 3.5rem;
        font-weight: 800;
        background: linear-gradient(45deg, #ffffff, #f8f9fa);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .mission-vision-card {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .mission-vision-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
    }

    .mission-vision-card:hover {
        transform: translateY(-5px);
    }

    .belief-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        border: none;
    }

    .belief-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }

    .belief-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        color: white;
        transition: transform 0.3s ease;
    }

    .belief-card:hover .belief-icon {
        transform: scale(1.1);
    }

    .timeline-item {
        position: relative;
        padding-left: 50px;
        margin-bottom: 2rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: -2rem;
        width: 2px;
        background: linear-gradient(180deg, var(--accent-color), var(--secondary-color));
    }

    .timeline-dot {
        position: absolute;
        left: 8px;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: var(--accent-color);
        border: 3px solid white;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    }

    .service-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .service-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .service-card:hover::after {
        transform: scaleX(1);
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .team-member {
        text-align: center;
        margin-bottom: 2rem;
    }

    .team-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 1rem;
        overflow: hidden;
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        transition: transform 0.3s ease;
    }

    .team-avatar:hover {
        transform: scale(1.05);
    }

    .floating-shape {
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        opacity: 0.1;
        animation: float-shape 20s ease-in-out infinite;
    }

    @keyframes float-shape {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25% { transform: translateY(-20px) rotate(90deg); }
        50% { transform: translateY(0px) rotate(180deg); }
        75% { transform: translateY(20px) rotate(270deg); }
    }
</style>

<section class="hero-about">
    <div class="floating-shape" style="width: 200px; height: 200px; top: 10%; left: 5%; animation-delay: 0s;"></div>
    <div class="floating-shape" style="width: 150px; height: 150px; top: 60%; right: 10%; animation-delay: 5s;"></div>
    <div class="floating-shape" style="width: 100px; height: 100px; bottom: 20%; left: 15%; animation-delay: 10s;"></div>
    
    <div class="container position-relative">
        <div class="text-center">
            <h1 class="page-title mb-4" data-aos="fade-up">About Grace Church</h1>
            <p class="lead text-white mb-0" data-aos="fade-up" data-aos-delay="100">
                A community where faith comes alive and lives are transformed through love, hope, and purpose
            </p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="mission-vision-card">
                    <div class="d-flex align-items-center mb-4">
                        <div class="belief-icon me-4" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h2 class="mb-0">Our Mission</h2>
                    </div>
                    <p class="lead">To love God, love people, and serve our community with excellence and compassion.</p>
                    <p>At Grace Church, we believe that every person matters to God and therefore matters to us. Our mission drives everything we do, from our weekend services to our community outreach programs. We strive to create an environment where everyone can encounter God's love and find their purpose.</p>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="mission-vision-card">
                    <div class="d-flex align-items-center mb-4">
                        <div class="belief-icon me-4" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h2 class="mb-0">Our Vision</h2>
                    </div>
                    <p class="lead">To be a vibrant, growing community of faith that transforms lives and impacts our city for good.</p>
                    <p>We envision a church where people from all backgrounds can encounter God's love, grow in their faith, and discover their purpose to make a positive difference in the world. Our vision is to see lives changed, families strengthened, and communities transformed through the power of God's love.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">What We Believe</h2>
            <p class="lead text-muted">The foundation of our faith and the core values that guide us</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="belief-card">
                    <div class="belief-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>The Bible</h4>
                    <p class="text-muted">We believe the Bible is God's inspired word and the ultimate authority for our faith and life. It's our guide for truth and wisdom.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="belief-card">
                    <div class="belief-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h4>God's Love</h4>
                    <p class="text-muted">We believe in a loving God who created us for relationship and sent Jesus to reconcile us to Himself. His grace is available to all.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="belief-card">
                    <div class="belief-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Community</h4>
                    <p class="text-muted">We believe the Church is God's family, called to love, support, and serve one another as we grow together in faith.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="belief-card">
                    <div class="belief-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <h4>Service</h4>
                    <p class="text-muted">We believe every person has unique gifts to use for God's purposes. We're called to serve others and make a positive impact.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="belief-card">
                    <div class="belief-icon">
                        <i class="bi bi-stars"></i>
                    </div>
                    <h4>Transformation</h4>
                    <p class="text-muted">We believe God can transform any life. Through faith in Jesus, anyone can become a new creation and live with purpose.</p>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="belief-card">
                    <div class="belief-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h4>Outreach</h4>
                    <p class="text-muted">We believe we're called to share God's love locally and globally, making disciples and meeting practical needs in our community.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">Our Journey</h2>
            <p class="lead text-muted">The story of God's faithfulness through the years</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="timeline-dot"></div>
                    <h5>1998 - The Beginning</h5>
                    <p class="text-muted">Grace Church began with a small group of families meeting in a living room, united by a vision to create a welcoming place for people to encounter God.</p>
                </div>
                
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="timeline-dot"></div>
                    <h5>2005 - First Building</h5>
                    <p class="text-muted">We purchased our first property, providing a permanent home for our growing congregation and community programs.</p>
                </div>
                
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="timeline-dot"></div>
                    <h5>2015 - Expansion</h5>
                    <p class="text-muted">We expanded our facilities to better serve our community, adding spaces for children, youth, and community outreach programs.</p>
                </div>
                
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="timeline-dot"></div>
                    <h5>Today - Growing Together</h5>
                    <p class="text-muted">Today, we continue to grow as a diverse family of faith, committed to loving God, loving people, and serving our community.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">Join Us This Weekend</h2>
            <p class="lead mb-0">We'd love to have you worship with us!</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card bg-white text-dark">
                    <div class="belief-icon mb-3" style="background: linear-gradient(135deg, #f39c12, #e67e22);">
                        <i class="bi bi-sun"></i>
                    </div>
                    <h4>Sunday Services</h4>
                    <p class="text-muted mb-0">
                        <strong>9:00 AM</strong> - Traditional Service<br>
                        <strong>11:00 AM</strong> - Contemporary Service
                    </p>
                </div>
            </div>
            
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card bg-white text-dark">
                    <div class="belief-icon mb-3" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                        <i class="bi bi-moon"></i>
                    </div>
                    <h4>Midweek Service</h4>
                    <p class="text-muted mb-0">
                        <strong>Wednesday 7:00 PM</strong><br>
                        Family Bible Study & Prayer
                    </p>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg rounded-pill px-4">
                <i class="bi bi-geo-alt me-2"></i>Get Directions
            </a>
        </div>
    </div>
</section>