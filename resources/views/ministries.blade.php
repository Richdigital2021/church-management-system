@extends('layouts.public')

@section('title', 'Our Ministries - Grace Church')

@section('content')
<style>
    .hero-ministries {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
        margin-top: -80px;
        padding-top: 10rem;
    }

    .hero-ministries::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://picsum.photos/seed/ministries-bg/1920/600.jpg') center/cover;
        opacity: 0.1;
    }

    .ministry-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
        height: 100%;
        position: relative;
        cursor: pointer;
    }

    .ministry-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .ministry-card-image {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .ministry-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .ministry-card:hover .ministry-card-image img {
        transform: scale(1.1);
    }

    .ministry-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.7) 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .ministry-card:hover .ministry-card-overlay {
        opacity: 1;
    }

    .ministry-card-content {
        padding: 2rem;
        position: relative;
    }

    .ministry-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        color: white;
        transition: transform 0.3s ease;
    }

    .ministry-card:hover .ministry-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .ministry-badge {
        position: absolute;
        top: -10px;
        right: 20px;
        background: var(--secondary-color);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
    }

    .get-involved-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        position: relative;
        overflow: hidden;
    }

    .get-involved-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        opacity: 0.1;
        animation: float 15s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-30px) rotate(180deg); }
    }

    .floating-icon-ministry {
        position: absolute;
        font-size: 3rem;
        color: rgba(255,255,255,0.2);
        animation: float-random 20s ease-in-out infinite;
    }

    @keyframes float-random {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25% { transform: translateY(-20px) rotate(90deg); }
        50% { transform: translateY(10px) rotate(180deg); }
        75% { transform: translateY(-15px) rotate(270deg); }
    }

    .stats-ministry {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .stats-ministry:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .stats-number {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .cta-ministry {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        border-radius: 20px;
        padding: 3rem;
        position: relative;
        overflow: hidden;
    }

    .cta-ministry::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 30s linear infinite;
    }

    @keyframes rotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<section class="hero-ministries">
    <i class="bi bi-heart floating-icon-ministry" style="top: 20%; left: 10%; animation-delay: 0s;"></i>
    <i class="bi bi-people floating-icon-ministry" style="top: 60%; right: 15%; animation-delay: 5s;"></i>
    <i class="bi bi-gift floating-icon-ministry" style="bottom: 20%; left: 20%; animation-delay: 10s;"></i>
    
    <div class="container position-relative">
        <div class="text-center text-white">
            <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">Our Ministries</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                Find your place to serve and grow in our diverse ministry opportunities
            </p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-ministry">
                    <div class="stats-number">15+</div>
                    <div class="text-muted">Ministry Areas</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-ministry">
                    <div class="stats-number">200+</div>
                    <div class="text-muted">Volunteers</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-ministry">
                    <div class="stats-number">50+</div>
                    <div class="text-muted">Weekly Programs</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="stats-ministry">
                    <div class="stats-number">1000+</div>
                    <div class="text-muted">Lives Impacted</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="ministry-card">
                    <div class="ministry-card-image">
                        <img src="https://picsum.photos/seed/worship-modern/400/250.jpg" alt="Worship Ministry">
                        <div class="ministry-card-overlay"></div>
                    </div>
                    <div class="ministry-card-content">
                        <span class="ministry-badge">Every Week</span>
                        <div class="ministry-icon">
                            <i class="bi bi-music-note-beamed"></i>
                        </div>
                        <h4>Worship Ministry</h4>
                        <p class="text-muted">Join our team of musicians and vocalists who lead our congregation in meaningful worship experiences each week through contemporary and traditional styles.</p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="bi bi-clock me-1"></i>Practice: Thursdays 7 PM</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="ministry-card">
                    <div class="ministry-card-image">
                        <img src="https://picsum.photos/seed/children-modern/400/250.jpg" alt="Children's Ministry">
                        <div class="ministry-card-overlay"></div>
                    </div>
                    <div class="ministry-card-content">
                        <span class="ministry-badge">Ages 0-11</span>
                        <div class="ministry-icon">
                            <i class="bi bi-balloon-heart"></i>
                        </div>
                        <h4>Children's Ministry</h4>
                        <p class="text-muted">Invest in the next generation through our engaging programs for infants through 5th grade with safe, fun, and faith-building activities during all services.</p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="bi bi-clock me-1"></i>Sundays 9 & 11 AM</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="ministry-card">
                    <div class="ministry-card-image">
                        <img src="https://picsum.photos/seed/youth-modern/400/250.jpg" alt="Youth Ministry">
                        <div class="ministry-card-overlay"></div>
                    </div>
                    <div class="ministry-card-content">
                        <span class="ministry-badge">Grades 6-12</span>
                        <div class="ministry-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h4>Youth Ministry</h4>
                        <p class="text-muted">Middle and high school students find community, faith, and purpose in our dynamic youth programs with worship, games, and relevant teaching.</p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="bi bi-clock me-1"></i>Wednesdays 7 PM</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="ministry-card">
                    <div class="ministry-card-image">
                        <img src="https://picsum.photos/seed/small-groups-modern/400/250.jpg" alt="Small Groups">
                        <div class="ministry-card-overlay"></div>
                    </div>
                    <div class="ministry-card-content">
                        <span class="ministry-badge">Weekly</span>
                        <div class="ministry-icon">
                            <i class="bi bi-house-heart"></i>
                        </div>
                        <h4>Small Groups</h4>
                        <p class="text-muted">Connect with others in meaningful relationships through our home-based small group meetings throughout the week for study, prayer, and fellowship.</p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Various Locations</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="ministry-card">
                    <div class="ministry-card-image">
                        <img src="https://picsum.photos/seed/outreach-modern/400/250.jpg" alt="Outreach Ministry">
                        <div class="ministry-card-overlay"></div>
                    </div>
                    <div class="ministry-card-content">
                        <span class="ministry-badge">Monthly</span>
                        <div class="ministry-icon">
                            <i class="bi bi-hands-helping"></i>
                        </div>
                        <h4>Outreach Ministry</h4>
                        <p class="text-muted">Serve our local community through various outreach programs including food banks, homeless shelters, and neighborhood events to share God's love.</p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="bi bi-calendar me-1"></i>1st Saturday Monthly</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="ministry-card">
                    <div class="ministry-card-image">
                        <img src="https://picsum.photos/seed/prayer-modern/400/250.jpg" alt="Prayer Ministry">
                        <div class="ministry-card-overlay"></div>
                    </div>
                    <div class="ministry-card-content">
                        <span class="ministry-badge">Daily</span>
                        <div class="ministry-icon">
                            <i class="bi bi-chat-heart"></i>
                        </div>
                        <h4>Prayer Ministry</h4>
                        <p class="text-muted">Join our dedicated prayer team as we intercede for our church, community, and world through regular prayer gatherings and prayer chains.</p>
                        <div class="mt-3">
                            <small class="text-muted"><i class="bi bi-telephone me-1"></i>Prayer Line Available</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 get-involved-section">
    <div class="container position-relative">
        <div class="cta-ministry text-white text-center" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-4">Ready to Get Involved?</h2>
            <p class="lead mb-4">
                Everyone has unique gifts and talents that can make a difference. Whether you're interested in serving behind the scenes, working with people, or using your creative skills, there's a place for you at Grace Church.
            </p>
            <div class="row g-3 justify-content-center mb-4">
                <div class="col-auto">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle me-2"></i>
                        <span>No experience required</span>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle me-2"></i>
                        <span>Flexible time commitment</span>
                    </div>
                </div>
                <div class="col-auto">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle me-2"></i>
                        <span>Training provided</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-light btn-lg rounded-pill px-5">
                <i class="bi bi-person-plus me-2"></i>Join a Ministry Team
            </a>
        </div>
    </div>
</section>