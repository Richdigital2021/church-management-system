@extends('layouts.public')

@section('title', 'Events - Grace Church')

@section('content')
<style>
    .hero-events {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
        margin-top: -80px;
        padding-top: 10rem;
    }

    .hero-events::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://picsum.photos/seed/events-bg/1920/600.jpg') center/cover;
        opacity: 0.1;
    }

    .event-card-modern {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
        position: relative;
        margin-bottom: 2rem;
    }

    .event-card-modern:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .event-date-badge {
        position: absolute;
        top: 20px;
        left: 20px;
        background: var(--secondary-color);
        color: white;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        box-shadow: 0 10px 25px rgba(231, 76, 60, 0.3);
        z-index: 10;
        transition: transform 0.3s ease;
    }

    .event-card-modern:hover .event-date-badge {
        transform: scale(1.1);
    }

    .event-header-image {
        height: 200px;
        background-size: cover;
        background-position: center;
        position: relative;
        overflow: hidden;
    }

    .event-header-image::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.7) 100%);
    }

    .event-content {
        padding: 2rem;
    }

    .event-category {
        display: inline-block;
        background: var(--accent-color);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .event-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--primary-color);
    }

    .event-meta {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1rem;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .event-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .event-action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .calendar-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        padding: 3rem;
        position: relative;
        overflow: hidden;
    }

    .calendar-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        opacity: 0.1;
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-30px) rotate(180deg); }
    }

    .filter-btn {
        background: white;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        padding: 8px 20px;
        font-weight: 500;
        transition: all 0.3s ease;
        margin: 0 5px;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: var(--accent-color);
        color: white;
        border-color: var(--accent-color);
        transform: translateY(-2px);
    }

    .floating-calendar {
        position: absolute;
        font-size: 3rem;
        color: rgba(255,255,255,0.1);
        animation: float-random 25s ease-in-out infinite;
    }

    @keyframes float-random {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25% { transform: translateY(-25px) rotate(90deg); }
        50% { transform: translateY(15px) rotate(180deg); }
        75% { transform: translateY(-20px) rotate(270deg); }
    }

    .newsletter-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        border-radius: 20px;
        padding: 3rem;
        position: relative;
        overflow: hidden;
    }

    .newsletter-section::before {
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

    .event-status {
        position: absolute;
        top: 20px;
        right: 20px;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        z-index: 10;
    }

    .status-regular {
        background: rgba(52, 152, 219, 0.9);
        color: white;
    }

    .status-special {
        background: rgba(231, 76, 60, 0.9);
        color: white;
    }

    .recurring-dots {
        display: flex;
        gap: 3px;
        align-items: center;
        margin-left: 5px;
    }

    .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s ease-in-out infinite;
    }

    .dot:nth-child(2) { animation-delay: 0.3s; }
    .dot:nth-child(3) { animation-delay: 0.6s; }

    @keyframes pulse {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 1; }
    }
</style>

<section class="hero-events">
    <i class="bi bi-calendar-event floating-calendar" style="top: 20%; left: 10%; animation-delay: 0s;"></i>
    <i class="bi bi-clock floating-calendar" style="top: 60%; right: 15%; animation-delay: 8s;"></i>
    <i class="bi bi-geo-alt floating-calendar" style="bottom: 20%; left: 20%; animation-delay: 16s;"></i>
    
    <div class="container position-relative">
        <div class="text-center text-white">
            <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">Church Events</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                Join us for upcoming events and activities designed to help you connect and grow in your faith journey
            </p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8" data-aos="fade-right">
                <h2 class="display-6 fw-bold mb-3">Upcoming Events</h2>
                <p class="text-muted">Discover opportunities to connect, grow, and serve together</p>
            </div>
            <div class="col-lg-4 text-end" data-aos="fade-left">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <button class="filter-btn active" data-filter="all">All Events</button>
                    <button class="filter-btn" data-filter="weekly">Weekly</button>
                    <button class="filter-btn" data-filter="special">Special</button>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="event-card-modern" data-aos="fade-up">
                    <div class="event-status status-special">Special Event</div>
                    <div class="event-date-badge">
                        <span>JUL</span>
                        <span style="font-size: 1.5rem;">15</span>
                    </div>
                    <div class="event-header-image" style="background-image: url('https://picsum.photos/seed/bbq-event/800/400.jpg')"></div>
                    <div class="event-content">
                        <span class="event-category">Community</span>
                        <h3 class="event-title">Community BBQ</h3>
                        <p class="text-muted">Join us for our annual community barbecue! Bring your family and friends for food, games, and fellowship. This is a perfect opportunity to invite your neighbors and enjoy a relaxed afternoon together.</p>
                        
                        <div class="event-meta">
                            <div class="event-meta-item">
                                <i class="bi bi-calendar-event"></i>
                                <span>Saturday, July 15, 2026</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-clock"></i>
                                <span>4:00 PM - 7:00 PM</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Church Grounds</span>
                            </div>
                        </div>
                        
                        <div class="event-action-buttons">
                            <button class="btn btn-primary rounded-pill">
                                <i class="bi bi-check-circle me-2"></i>Register Now
                            </button>
                            <button class="btn btn-outline-primary rounded-pill">
                                <i class="bi bi-share me-2"></i>Share Event
                            </button>
                        </div>
                    </div>
                </div>

                <div class="event-card-modern" data-aos="fade-up" data-aos-delay="100">
                    <div class="event-status status-special">Special Event</div>
                    <div class="event-date-badge">
                        <span>JUL</span>
                        <span style="font-size: 1.5rem;">22</span>
                    </div>
                    <div class="event-header-image" style="background-image: url('https://picsum.photos/seed/youth-camp/800/400.jpg')"></div>
                    <div class="event-content">
                        <span class="event-category">Youth</span>
                        <h3 class="event-title">Summer Youth Camp</h3>
                        <p class="text-muted">Middle and high school students won't want to miss our exciting summer camp experience with worship, games, and spiritual growth. An unforgettable week of friendship and faith-building.</p>
                        
                        <div class="event-meta">
                            <div class="event-meta-item">
                                <i class="bi bi-calendar-event"></i>
                                <span>July 22-26, 2026</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-clock"></i>
                                <span>Drop-off: 9:00 AM July 22</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Mountain View Camp</span>
                            </div>
                        </div>
                        
                        <div class="event-action-buttons">
                            <button class="btn btn-primary rounded-pill">
                                <i class="bi bi-info-circle me-2"></i>Learn More
                            </button>
                            <button class="btn btn-outline-primary rounded-pill">
                                <i class="bi bi-download me-2"></i>Download Info
                            </button>
                        </div>
                    </div>
                </div>

                <div class="event-card-modern" data-aos="fade-up" data-aos-delay="200">
                    <div class="event-date-badge">
                        <span>{{ now()->format('M') }}</span>
                        <span style="font-size: 1.5rem;">{{ now()->addDays(1)->format('j') }}</span>
                    </div>
                    <div class="event-header-image" style="background-image: url('https://picsum.photos/seed/women-bible/800/400.jpg')"></div>
                    <div class="event-content">
                        <span class="event-category">Women's Ministry</span>
                        <h3 class="event-title">Women's Bible Study</h3>
                        <p class="text-muted">Join our women's group for a transformative study through the book of James. All women welcome! Experience deep fellowship and spiritual growth in a supportive environment.</p>
                        
                        <div class="event-meta">
                            <div class="event-meta-item">
                                <i class="bi bi-calendar-event"></i>
                                <span>Every Wednesday</span>
                                <div class="recurring-dots">
                                    <div class="dot"></div>
                                    <div class="dot"></div>
                                    <div class="dot"></div>
                                </div>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-clock"></i>
                                <span>9:30 AM - 11:00 AM</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Church Fellowship Hall</span>
                            </div>
                        </div>
                        
                        <div class="event-action-buttons">
                            <button class="btn btn-primary rounded-pill">
                                <i class="bi bi-person-plus me-2"></i>Join Group
                            </button>
                            <button class="btn btn-outline-primary rounded-pill">
                                <i class="bi bi-calendar-plus me-2"></i>Add to Calendar
                            </button>
                        </div>
                    </div>
                </div>

                <div class="event-card-modern" data-aos="fade-up" data-aos-delay="300">
                    <div class="event-date-badge">
                        <span>{{ now()->format('M') }}</span>
                        <span style="font-size: 1.5rem;">{{ now()->addDays(3)->format('j') }}</span>
                    </div>
                    <div class="event-header-image" style="background-image: url('https://picsum.photos/seed/mens-breakfast/800/400.jpg')"></div>
                    <div class="event-content">
                        <span class="event-category">Men's Ministry</span>
                        <h3 class="event-title">Men's Breakfast</h3>
                        <p class="text-muted">Men of all ages gather for breakfast, fellowship, and practical discussion about faith and life. Great food, great conversation, and great community.</p>
                        
                        <div class="event-meta">
                            <div class="event-meta-item">
                                <i class="bi bi-calendar-event"></i>
                                <span>First Saturday of each month</span>
                                <div class="recurring-dots">
                                    <div class="dot"></div>
                                    <div class="dot"></div>
                                    <div class="dot"></div>
                                </div>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-clock"></i>
                                <span>8:00 AM - 9:30 AM</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Church Fellowship Hall</span>
                            </div>
                        </div>
                        
                        <div class="event-action-buttons">
                            <button class="btn btn-primary rounded-pill">
                                <i class="bi bi-check2 me-2"></i>RSVP
                            </button>
                            <button class="btn btn-outline-primary rounded-pill">
                                <i class="bi bi-envelope me-2"></i>Remind Me
                            </button>
                        </div>
                    </div>
                </div>

                <div class="event-card-modern" data-aos="fade-up" data-aos-delay="400">
                    <div class="event-status status-regular">Weekly Service</div>
                    <div class="event-date-badge">
                        <span>SUN</span>
                        <span style="font-size: 1.5rem;">{{ now()->addDays(1)->format('j') }}</span>
                    </div>
                    <div class="event-header-image" style="background-image: url('https://picsum.photos/seed/sunday-service/800/400.jpg')"></div>
                    <div class="event-content">
                        <span class="event-category">Worship</span>
                        <h3 class="event-title">Sunday Service</h3>
                        <p class="text-muted">Join us for inspiring worship, relevant teaching, and warm community every Sunday. Experience God's presence and connect with others on the faith journey.</p>
                        
                        <div class="event-meta">
                            <div class="event-meta-item">
                                <i class="bi bi-calendar-event"></i>
                                <span>Every Sunday</span>
                                <div class="recurring-dots">
                                    <div class="dot"></div>
                                    <div class="dot"></div>
                                    <div class="dot"></div>
                                </div>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-clock"></i>
                                <span>9:00 AM (Traditional)</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-clock"></i>
                                <span>11:00 AM (Contemporary)</span>
                            </div>
                            <div class="event-meta-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>Main Sanctuary</span>
                            </div>
                        </div>
                        
                        <div class="event-action-buttons">
                            <button class="btn btn-outline-primary rounded-pill" disabled>
                                <i class="bi bi-check-circle me-2"></i>Regular Event
                            </button>
                            <button class="btn btn-primary rounded-pill">
                                <i class="bi bi-play-circle me-2"></i>Watch Online
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="calendar-section" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="display-6 fw-bold mb-4">Event Calendar</h3>
                    <p class="text-muted mb-4">Never miss an important event! Add our church calendar to your device and stay connected with all that's happening at Grace Church.</p>
                    
                    <div class="d-grid gap-3">
                        <a href="#" class="btn btn-primary rounded-pill">
                            <i class="bi bi-calendar-plus me-2"></i>Add to Google Calendar
                        </a>
                        <a href="#" class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-apple me-2"></i>Add to Apple Calendar
                        </a>
                        <a href="#" class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-download me-2"></i>Download Calendar File
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://picsum.photos/seed/calendar-preview/500/400.jpg" alt="Calendar Preview" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="newsletter-section text-white position-relative" data-aos="fade-up">
            <div class="text-center position-relative">
                <h3 class="display-6 fw-bold mb-4">Stay Connected</h3>
                <p class="lead mb-4">Never miss an event! Subscribe to our newsletter for weekly updates and event reminders.</p>
                
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <form class="d-flex gap-3">
                            <input type="email" class="form-control form-control-lg rounded-pill px-4" placeholder="Enter your email address" required>
                            <button type="submit" class="btn btn-light btn-lg rounded-pill px-5">
                                <i class="bi bi-envelope me-2"></i>Subscribe
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="row justify-content-center mt-4">
                    <div class="col-auto">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-4"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>