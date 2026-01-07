@extends('layouts.public')

@section('title', 'Contact Us - Grace Church')

@section('content')
<style>
    .hero-contact {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
        margin-top: -80px;
        padding-top: 10rem;
    }

    .hero-contact::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('https://picsum.photos/seed/contact-bg/1920/600.jpg') center/cover;
        opacity: 0.1;
    }

    .contact-form-card {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }

    .contact-form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
    }

    .form-control, .form-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--accent-color);
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        transform: translateY(-2px);
    }

    .info-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .info-card::before {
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

    .info-card:hover::before {
        transform: scaleX(1);
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    .info-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        color: white;
        transition: transform 0.3s ease;
    }

    .info-card:hover .info-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .faq-accordion .accordion-item {
        border: none;
        border-radius: 10px;
        margin-bottom: 1rem;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .faq-accordion .accordion-item:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .faq-accordion .accordion-button {
        background: white;
        color: var(--primary-color);
        font-weight: 600;
        padding: 1.25rem;
        border: none;
        transition: all 0.3s ease;
    }

    .faq-accordion .accordion-button:not(.collapsed) {
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        color: white;
        box-shadow: none;
    }

    .faq-accordion .accordion-button:focus {
        box-shadow: none;
        border: none;
    }

    .faq-accordion .accordion-button::after {
        filter: grayscale(1) brightness(0);
        transition: all 0.3s ease;
    }

    .faq-accordion .accordion-button:not(.collapsed)::after {
        filter: brightness(0) invert(1);
    }

    .social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        margin: 0 5px;
    }

    .social-link:hover {
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        color: white;
    }

    .map-container {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        height: 400px;
        position: relative;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .floating-contact {
        position: absolute;
        font-size: 3rem;
        color: rgba(255,255,255,0.2);
        animation: float-random 20s ease-in-out infinite;
    }

    @keyframes float-random {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        25% { transform: translateY(-25px) rotate(90deg); }
        50% { transform: translateY(15px) rotate(180deg); }
        75% { transform: translateY(-20px) rotate(270deg); }
    }

    .submit-btn {
        background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
        border: none;
        border-radius: 50px;
        padding: 15px 40px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s ease;
    }

    .submit-btn:hover::before {
        left: 100%;
    }
</style>

<section class="hero-contact">
    <i class="bi bi-envelope floating-contact" style="top: 20%; left: 10%; animation-delay: 0s;"></i>
    <i class="bi bi-telephone floating-contact" style="top: 60%; right: 15%; animation-delay: 6s;"></i>
    <i class="bi bi-geo-alt floating-contact" style="bottom: 20%; left: 20%; animation-delay: 12s;"></i>
    
    <div class="container position-relative">
        <div class="text-center text-white">
            <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">Contact Us</h1>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="100">
                We'd love to hear from you! Get in touch with us using any of the methods below
            </p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8" data-aos="fade-right">
                <div class="contact-form-card">
                    <h3 class="mb-4">Send us a Message</h3>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Your Name *</label>
                                <input type="text" class="form-control" id="name" placeholder="John Doe" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email Address *</label>
                                <input type="email" class="form-control" id="email" placeholder="john@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" placeholder="(555) 123-4567">
                            </div>
                            <div class="col-md-6">
                                <label for="subject" class="form-label fw-semibold">Subject *</label>
                                <select class="form-select" id="subject" required>
                                    <option value="">Select a subject...</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="prayer">Prayer Request</option>
                                    <option value="volunteer">Volunteer Information</option>
                                    <option value="ministry">Ministry Question</option>
                                    <option value="feedback">Feedback</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label fw-semibold">Message *</label>
                                <textarea class="form-control" id="message" rows="6" placeholder="Tell us how we can help you..." required></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="newsletter">
                                    <label class="form-check-label" for="newsletter">
                                        I'd like to receive updates and newsletters from Grace Church
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="submit-btn text-white">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-left">
                <div class="info-card mb-4">
                    <div class="info-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h4 class="mb-3">Church Office</h4>
                    <p class="mb-2"><strong>Address:</strong></p>
                    <p class="text-muted">123 Church Street<br>City, State 12345</p>
                    
                    <p class="mb-2 mt-3"><strong>Phone:</strong></p>
                    <p class="text-muted">(555) 123-4567</p>
                    
                    <p class="mb-2 mt-3"><strong>Email:</strong></p>
                    <p class="text-muted">info@gracechurch.com</p>
                </div>

                <div class="info-card mb-4">
                    <div class="info-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <h4 class="mb-3">Office Hours</h4>
                    <p class="mb-2"><strong>Monday - Thursday:</strong></p>
                    <p class="text-muted">9:00 AM - 5:00 PM</p>
                    
                    <p class="mb-2 mt-3"><strong>Friday:</strong></p>
                    <p class="text-muted">9:00 AM - 12:00 PM</p>
                    
                    <p class="mb-2 mt-3"><strong>Saturday & Sunday:</strong></p>
                    <p class="text-muted">Closed (Services available)</p>
                </div>

                <div class="info-card mb-4">
                    <div class="info-icon">
                        <i class="bi bi-music-note"></i>
                    </div>
                    <h4 class="mb-3">Service Times</h4>
                    <p class="mb-2"><strong>Sunday:</strong></p>
                    <p class="text-muted">9:00 AM - Traditional Service<br>11:00 AM - Contemporary Service</p>
                    
                    <p class="mb-2 mt-3"><strong>Wednesday:</strong></p>
                    <p class="text-muted">7:00 PM - Family Service</p>
                </div>

                <div class="info-card">
                    <h4 class="mb-3">Follow Us</h4>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="#" class="social-link">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">Find Us</h2>
            <p class="lead text-muted">Visit us at our convenient location</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="map-container">
                    <img src="https://picsum.photos/seed/church-map/600/400.jpg" alt="Church Location Map" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="info-card h-100">
                    <h3 class="mb-4">Getting Here</h3>
                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-car-front me-2 text-primary"></i>By Car</h5>
                        <p class="text-muted">Free parking available on-site and on surrounding streets. Accessible parking spaces located near main entrance.</p>
                    </div>
                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-bus-front me-2 text-primary"></i>Public Transit</h5>
                        <p class="text-muted">Bus routes #15 and #22 stop within 2 blocks. Main train station is 10 minutes walk away.</p>
                    </div>
                    <div class="mb-4">
                        <h5 class="fw-semibold"><i class="bi bi-bicycle me-2 text-primary"></i>Bike Friendly</h5>
                        <p class="text-muted">Bike racks available at front entrance. Safe bike lanes connect from major neighborhoods.</p>
                    </div>
                    <div class="mt-4">
                        <a href="#" class="btn btn-primary rounded-pill">
                            <i class="bi bi-map me-2"></i>Get Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
            <p class="lead text-muted">Find quick answers to common questions</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion faq-accordion" data-aos="fade-up" data-aos-delay="100">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                <i class="bi bi-question-circle me-3"></i>
                                What should I wear to church?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Come as you are! We're more interested in your heart than your attire. You'll find everything from jeans to suits in our services. We want you to feel comfortable and focused on worship, not on what you're wearing.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                <i class="bi bi-question-circle me-3"></i>
                                Is there a program for my children?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We offer nursery and children's programs during all services for infants through 5th grade with trained and background-checked volunteers. Our kids' programs include age-appropriate Bible lessons, games, and activities that make learning about faith fun and engaging.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                <i class="bi bi-question-circle me-3"></i>
                                How can I get connected with a small group?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Visit our Welcome Center any Sunday, fill out a connection card, or contact our office and we'll help you find the perfect small group for you. We have groups for all ages and interests, meeting throughout the week at various locations.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                <i class="bi bi-question-circle me-3"></i>
                                Do you have online services?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! We stream our services live on YouTube and Facebook every Sunday at 11:00 AM. You can also watch past services on our website or YouTube channel. Online services include worship, teaching, and even online community connection opportunities.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                <i class="bi bi-question-circle me-3"></i>
                                How can I get involved in serving?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We'd love to help you find a place to serve! Check out our ministries page to see the various opportunities, fill out a volunteer interest card at the Welcome Center, or contact our office. We'll help match your gifts and passions with a meaningful serving opportunity.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>