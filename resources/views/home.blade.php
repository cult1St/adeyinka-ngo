@extends('layout')

@section('title', 'Home')

@section('content')

<!-- HERO SECTION - Modern Gradient -->
<section class="hero-section position-relative overflow-hidden"  data-aos="fade-up"  style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); min-height: 600px; display: flex; align-items: center;">
    <!-- Decorative Pattern Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 text-white">
                @if(auth()->check())
                    <div class="mb-3">
                        <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                            <i class="bi bi-person-circle me-2"></i>Welcome Back
                        </span>
                    </div>
                    <h1 class="display-3 fw-bold mb-3">As-salamu alaykum,<br>{{ auth()->user()?->name }}! 👋</h1>
                    <p class="lead mb-4" style="font-size: 1.3rem; opacity: 0.95;">Continue your journey of faith, growth, and service with our community.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/profile" class="btn btn-light btn-lg px-4 shadow-sm">
                            <i class="bi bi-person-badge me-2"></i>Your Profile
                        </a>
                        <a href="/donation" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-heart me-2"></i>Make a Donation
                        </a>
                    </div>
                @else
                    <div class="mb-3">
                        <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                            <i class="bi bi-stars me-2"></i>Faith • Hope • Transformation
                        </span>
                    </div>
                    <h1 class="display-3 fw-bold mb-3">Renewed Muslim Faith Foundation</h1>
                    <p class="lead mb-4" style="font-size: 1.3rem; opacity: 0.95;">Renewing Faith. Restoring Hope. Transforming Lives.</p>
                    <p class="mb-4 fs-5" style="opacity: 0.9;">Bringing light where shadows linger and hope where despair once dwelled</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="/donation" class="btn btn-light btn-lg px-4 shadow-sm">
                            <i class="bi bi-gift me-2"></i>Donate Now
                        </a>
                        <a href="{{ route('contact.us') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-chat-heart me-2"></i>Seek Guidance
                        </a>
                        <a href="/about-us" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-compass me-2"></i>Our Mission
                        </a>
                    </div>
                @endif
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="p-4">
                    <img src="{{ asset('images/home/whoweare.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="RMFF Community" style="max-height: 450px; object-fit: cover; width: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- IMPACT STATS BAR -->
<section class="py-4" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
    <div class="container">
        <div class="row text-center text-white g-4">
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-people-fill fs-1 mb-2"></i>
                    <div class="fs-3 fw-bold" data-count="15000">15,000+</div>
                    <small class="opacity-75">Lives Touched</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-heart-fill fs-1 mb-2"></i>
                    <div class="fs-3 fw-bold" data-count="1200">1,200+</div>
                    <small class="opacity-75">Orphans Supported</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-award-fill fs-1 mb-2"></i>
                    <div class="fs-3 fw-bold" data-count="500">500+</div>
                    <small class="opacity-75">Scholarships Given</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-droplet-fill fs-1 mb-2"></i>
                    <div class="fs-3 fw-bold" data-count="25">25+</div>
                    <small class="opacity-75">Wells Built</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHO WE ARE SECTION - Redesigned -->
<section class="py-5 bg-light"  data-aos="fade-up" >
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="{{ asset('images/home/whoweare.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Who We Are" style="width: 100%; height: 450px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-4 p-4 bg-white rounded-3 shadow-sm" style="max-width: 280px;">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-purple bg-opacity-10 p-3 me-3" style="background: #6B46C1;">
                                <i class="bi bi-heart-pulse text-white fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold fs-5" style="color: #6B46C1;">Our Amanah</div>
                                <small class="text-muted">Serving with sincerity</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <span class="badge px-3 py-2" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                        <i class="bi bi-info-circle me-2"></i>About Us
                    </span>
                </div>
                <h2 class="display-5 fw-bold mb-4" style="color: #2D3748;">Who We Are – A Heartfelt Commitment</h2>
                <p class="lead text-muted mb-4">We are a community-rooted organization driven by profound love for the Ummah and an unshakeable trust in Allah's mercy.</p>
                <p class="text-muted mb-4">With deep sincerity and professional integrity, we connect authentic Islamic faith with purposeful, life-affirming action — addressing spiritual disconnection, emotional wounds, family challenges, and the silent struggles of widows, orphans, youth, and vulnerable communities.</p>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Transparent & Accountable</h6>
                                <small class="text-muted">Every action for Allah's pleasure</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Community-Rooted</h6>
                                <small class="text-muted">Serving the Ummah with love</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Faith-Centered</h6>
                                <small class="text-muted">Rooted in Islamic values</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-success fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Eternally Oriented</h6>
                                <small class="text-muted">Light where shadows linger</small>
                            </div>
                        </div>
                    </div>
                </div>

                <a href="/about-us" class="btn btn-lg px-4" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white; border: none;">
                    <i class="bi bi-arrow-right-circle me-2"></i>Discover Our Story
                </a>
            </div>
        </div>
    </div>
</section>

<!-- WHAT WE DO SECTION - Completely Redesigned -->
<section class="py-5"  data-aos="fade-up"  style="background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                <i class="bi bi-grid-3x3-gap me-2"></i>Our Services
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Pillars of Compassionate Service</h2>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">Comprehensive programs designed to uplift souls, strengthen families, and transform communities</p>
        </div>

        <div class="row g-4 mb-4">
            <!-- Service Card 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="overflow: hidden;">
                    <div class="position-relative" style="height: 250px;">
                        <img src="{{ asset('images/home/education.jpeg') }}" class="w-100 h-100" alt="Education" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.6) 100%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4">
                            <div class="rounded-circle bg-white bg-opacity-90 p-3 d-inline-flex mb-2">
                                <i class="bi bi-book fs-4" style="color: #6B46C1;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Islamic Education & Da'wah</h5>
                        <p class="text-muted mb-3">Igniting hearts with the Qur'an's healing words and the Prophet's (PBUH) beautiful example, fostering deeper iman and joyful remembrance.</p>
                        <a href="/about-us" class="text-decoration-none fw-bold" style="color: #6B46C1;">
                            Learn More <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service Card 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="overflow: hidden;">
                    <div class="position-relative" style="height: 250px;">
                        <img src="{{ asset('images/home/mentorship.jpeg') }}" class="w-100 h-100" alt="Mentorship" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.6) 100%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4">
                            <div class="rounded-circle bg-white bg-opacity-90 p-3 d-inline-flex mb-2">
                                <i class="bi bi-chat-heart fs-4" style="color: #48BB78;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Mentorship & Counseling</h5>
                        <p class="text-muted mb-3">Offering safe, confidential spaces for emotional healing, spiritual renewal, and guidance that mends broken hearts and strengthens resilient spirits.</p>
                        <a href="{{ route('contact.us') }}" class="text-decoration-none fw-bold" style="color: #48BB78;">
                            Get Support <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service Card 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="overflow: hidden;">
                    <div class="position-relative" style="height: 250px;">
                        <img src="{{ asset('images/home/empowerment.jpeg') }}" class="w-100 h-100" alt="Youth Empowerment" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.6) 100%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4">
                            <div class="rounded-circle bg-white bg-opacity-90 p-3 d-inline-flex mb-2">
                                <i class="bi bi-lightning fs-4" style="color: #6B46C1;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Youth & Community Empowerment</h5>
                        <p class="text-muted mb-3">Nurturing our young with faith, purpose, skills, and loving support to rise as confident leaders grounded in deen.</p>
                        <a href="/about-us" class="text-decoration-none fw-bold" style="color: #6B46C1;">
                            Explore Programs <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service Card 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="overflow: hidden;">
                    <div class="position-relative" style="height: 250px;">
                        <img src="{{ asset('images/home/humanitarian1.jpeg') }}" class="w-100 h-100" alt="Humanitarian" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.6) 100%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4">
                            <div class="rounded-circle bg-white bg-opacity-90 p-3 d-inline-flex mb-2">
                                <i class="bi bi-heart-fill fs-4" style="color: #48BB78;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Humanitarian Support</h5>
                        <p class="text-muted mb-3">Delivering urgent relief, sustainable aid, and dignified care to those in hardship — feeding the hungry, sheltering the vulnerable.</p>
                        <a href="/donation" class="text-decoration-none fw-bold" style="color: #48BB78;">
                            Donate Now <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service Card 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift" style="overflow: hidden;">
                    <div class="position-relative" style="height: 250px;">
                        <img src="{{ asset('images/home/matchmaking.jpeg') }}" class="w-100 h-100" alt="Matchmaking" style="object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.6) 100%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4">
                            <div class="rounded-circle bg-white bg-opacity-90 p-3 d-inline-flex mb-2">
                                <i class="bi bi-hearts fs-4" style="color: #6B46C1;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Ethical Matchmaking Services</h5>
                        <p class="text-muted mb-3">Facilitating halal, respectful unions rooted in shared faith, values, and mutual respect — building homes of sakeenah, love, and barakah.</p>
                        <a href="/matchmaking" class="text-decoration-none fw-bold" style="color: #6B46C1;">
                            Find Your Match <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- CTA Card -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                    <div class="card-body p-4 text-white d-flex flex-column justify-content-center align-items-center text-center h-100">
                        <i class="bi bi-grid-3x3-gap-fill fs-1 mb-3 opacity-75"></i>
                        <h5 class="fw-bold mb-3">Explore All Programs</h5>
                        <p class="mb-4 opacity-90">Discover how our comprehensive services can support you and your community</p>
                        <a href="{{ route('about.us') }}" class="btn btn-light btn-lg px-4">
                            View All Services <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VISION SECTION - Redesigned Impact Section -->
<section class="position-relative py-5" data-aos="fade-up" style="background: linear-gradient(135deg, rgba(107, 70, 193, 0.95) 0%, rgba(72, 187, 120, 0.95) 100%), url('{{ asset('images/home/whoweare.jpeg') }}') center/cover; min-height: 500px; display: flex; align-items: center;">
    <div class="container position-relative text-white">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <div class="mb-4">
                    <i class="bi bi-globe2 fs-1 mb-3 d-block"></i>
                </div>
                <h2 class="display-4 fw-bold">Building a World Where Every Soul Feels Safe, Strong, and Valued</h2>
                <p class="lead mb-4 slide-in-text" style="font-size: 1.2rem; opacity: 0.95;">
                    Renewed Muslim Faith Foundation exists to revive faith, restore hope, and uplift souls with compassion and dignity. We support the hungry, strengthen families, empower youth, care for widows and orphans, and renew hearts through Qur'anic guidance.
                </p>
                <p class="fs-5 mb-4" style="opacity: 0.9;">
                    Rooted in <strong>ikhlās, rahmah, amanah, and ihsān</strong>, we deliver humanitarian aid, spiritual renewal, education, and sustainable support — seeking only Allah's pleasure and the wellbeing of His creation.
                </p>
                <p class="fs-4 fw-bold mb-4">Every act of service brings mercy to life.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="/donation" class="btn btn-light btn-lg px-5 shadow">
                        <i class="bi bi-heart-fill me-2"></i>Join Our Mission
                    </a>
                    <a href="{{ route('contact.us') }}" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-chat-dots me-2"></i>Get Involved
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- IMPACT STATS SECTION - Redesigned -->
<section class="py-5"  data-aos="fade-up"  style="background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                <i class="bi bi-graph-up me-2"></i>Our Impact
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Transforming Faith into Action</h2>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">Mercy into Reality — Your support doesn't just provide aid, it changes lives</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle p-3 me-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                <i class="bi bi-people-fill text-white fs-3"></i>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #2D3748;">Lives Touched</h4>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color: #6B46C1;">Orphans Supported</span>
                                <span class="badge rounded-pill px-3" style="background: #6B46C1;">1,200+</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar" style="width: 95%; background: linear-gradient(90deg, #6B46C1 0%, #48BB78 100%);"></div>
                            </div>
                            <p class="small text-muted mb-0">Children receive education, emotional care, and safe living support annually</p>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color: #48BB78;">Widows & Families</span>
                                <span class="badge rounded-pill px-3" style="background: #48BB78;">850+</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar" style="width: 85%; background: linear-gradient(90deg, #48BB78 0%, #6B46C1 100%);"></div>
                            </div>
                            <p class="small text-muted mb-0">Families supported through financial assistance, skills training, and business grants</p>
                        </div>

                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color: #6B46C1;">Communities in Crisis</span>
                                <span class="badge rounded-pill px-3" style="background: #6B46C1;">15,000+</span>
                            </div>
                            <div class="progress mb-3" style="height: 8px;">
                                <div class="progress-bar" style="width: 100%; background: linear-gradient(90deg, #6B46C1 0%, #48BB78 100%);"></div>
                            </div>
                            <p class="small text-muted mb-0">Individuals reached with emergency food, water, shelter, and medical support</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle p-3 me-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                                <i class="bi bi-trophy-fill text-white fs-3"></i>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #2D3748;">Programs That Transform</h4>
                        </div>

                        <ul class="list-unstyled">
                            <li class="d-flex mb-3">
                                <i class="bi bi-mortarboard-fill me-3 mt-1 fs-5" style="color: #6B46C1;"></i>
                                <div>
                                    <strong>Education & Youth Development:</strong>
                                    <p class="text-muted small mb-0">500+ scholarships awarded yearly; 1,000+ youth enrolled in vocational and leadership programs</p>
                                </div>
                            </li>
                            <li class="d-flex mb-3">
                                <i class="bi bi-heart-pulse-fill me-3 mt-1 fs-5" style="color: #48BB78;"></i>
                                <div>
                                    <strong>Faith & Wellbeing:</strong>
                                    <p class="text-muted small mb-0">3,000+ beneficiaries receive counseling, trauma support, and spiritual guidance each year</p>
                                </div>
                            </li>
                            <li class="d-flex">
                                <i class="bi bi-droplet-fill me-3 mt-1 fs-5" style="color: #6B46C1;"></i>
                                <div>
                                    <strong>Sadaqah Jariyah Projects:</strong>
                                    <p class="text-muted small mb-0">25+ wells, 10 mosques, and 12 community centers built for ongoing support and reward</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-shield-check fs-3 me-3" style="color: #48BB78;"></i>
                            <h4 class="fw-bold mb-0" style="color: #2D3748;">Transparency & Accountability</h4>
                        </div>
                        <ul class="list-unstyled">
                            <li class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>100% Zakat distribution guarantee</span>
                            </li>
                            <li class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>95%+ of donations reach direct beneficiaries</span>
                            </li>
                            <li class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Annual third-party audits publicly available</span>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Shariah-compliant guidance on all programs</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-chat-quote fs-3 me-3" style="color: #6B46C1;"></i>
                            <h4 class="fw-bold mb-0" style="color: #2D3748;">Voices of Impact</h4>
                        </div>
                        <div class="mb-3 p-3 rounded" style="background: #f7fafc; border-left: 4px solid #6B46C1;">
                            <p class="fst-italic mb-2">"Your support gave me back my childhood."</p>
                            <small class="text-muted">— Little Yusuf</small>
                        </div>
                        <div class="p-3 rounded" style="background: #f7fafc; border-left: 4px solid #48BB78;">
                            <p class="fst-italic mb-2">"I can now stand on my own and help others."</p>
                            <small class="text-muted">— Aisha, Widow</small>
                        </div>
                        <p class="mt-3 mb-0 small text-muted">Every life supported is a chain of mercy. Every contribution echoes in eternity.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="/donation" class="btn btn-lg px-5 shadow" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white; border: none;">
                <i class="bi bi-heart-fill me-2"></i>Support Our Impact Today
            </a>
        </div>
    </div>
</section>

<!-- GET INVOLVED SECTION -->
<section class="py-5"  data-aos="fade-up"  style="background: linear-gradient(135deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                    <i class="bi bi-hand-thumbs-up me-2"></i>Take Action
                </span>
                <h2 class="display-5 fw-bold mb-4" style="color: #2D3748;">Get Involved – Your Place in This Noble Mission</h2>
                <p class="lead text-muted mb-4">Lend your time as a volunteer, partner with us in service, or sustain our programs through your generous support.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('contact.us') }}" class="btn btn-lg px-4" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white; border: none;">
                        <i class="bi bi-person-plus me-2"></i>Join Us Today
                    </a>
                    <a href="/donation" class="btn btn-outline-success btn-lg px-4">
                        <i class="bi bi-gift me-2"></i>Make a Donation
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card border-0 shadow-sm text-center p-4 hover-lift">
                            <i class="bi bi-people-fill fs-1 mb-3" style="color: #6B46C1;"></i>
                            <h5 class="fw-bold mb-2">Volunteer</h5>
                            <p class="small text-muted mb-0">Give your time</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm text-center p-4 hover-lift">
                            <i class="bi bi-cash-stack fs-1 mb-3" style="color: #48BB78;"></i>
                            <h5 class="fw-bold mb-2">Donate</h5>
                            <p class="small text-muted mb-0">Support our work</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm text-center p-4 hover-lift">
                            <i class="bi bi-handshake-fill fs-1 mb-3" style="color: #6B46C1;"></i>
                            <h5 class="fw-bold mb-2">Partner</h5>
                            <p class="small text-muted mb-0">Collaborate with us</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm text-center p-4 hover-lift">
                            <i class="bi bi-megaphone-fill fs-1 mb-3" style="color: #48BB78;"></i>
                            <h5 class="fw-bold mb-2">Advocate</h5>
                            <p class="small text-muted mb-0">Spread the word</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CLOSING MESSAGE -->
<section class="py-5 text-center"  data-aos="fade-up"  style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-white">
                <i class="bi bi-heart-fill fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <p class="lead mb-4" style="font-size: 1.2rem; opacity: 0.95;">
                    At Renewed Muslim Faith Foundation, we hold firmly to the belief that when sincere faith is nurtured, when hearts are met with genuine mercy, and when generosity flows freely for Allah's sake, profound and lasting transformation becomes not just possible but inevitable.
                </p>
                <p class="fs-5 mb-4" style="opacity: 0.9;">
                    Join us in this sacred journey. Be the mercy someone is praying for. Let your contribution become a light in the darkness, a comfort to the afflicted, and a path to Allah's boundless pleasure.
                </p>
                <p class="fst-italic fs-4 mb-0">
                    May Allah accept our efforts, multiply our rewards, and unite our hearts in His service. Ameen. 🌿
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Add custom styles -->
<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-in-title {
    animation: slideIn 0.8s ease-out;
}

.slide-in-text {
    animation: slideIn 1s ease-out 0.2s both;
}
</style>

@endsection
