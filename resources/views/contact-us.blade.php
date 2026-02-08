@extends('layout')

@section('title', 'Contact Us')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(107, 70, 193, 0.95) 0%, rgba(72, 187, 120, 0.95) 100%), url('/images/home/firstBanner.jpeg') center center/cover; min-height: 500px; display: flex; align-items: center;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative text-center text-white">
        <div class="mb-3">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                <i class="bi bi-envelope-heart me-2"></i>We're Here for You
            </span>
        </div>
        <h1 class="display-3 fw-bold mb-3">Contact Us</h1>
        <p class="lead mb-2" style="font-size: 1.5rem; opacity: 0.95;">Your Voice Matters to Us</p>
        <p class="fs-5 mx-auto" style="max-width: 700px; opacity: 0.9;">We are here to listen, to serve, to connect</p>
    </div>
</section>

<!-- OPENING MESSAGE -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 90px; height: 90px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-heart-pulse text-white" style="font-size: 2.5rem;"></i>
                        </div>
                        <p class="lead mb-4" style="color: #2D3748;">Your questions, concerns, ideas for strengthening our Ummah, or even the quiet burdens weighing on your heart — they are all a <strong>sacred trust</strong> to us.</p>
                        <p class="mb-4 text-muted">We approach every message, every call, every story with hearts wide open, deep empathy, and unwavering commitment to serve for Allah's sake alone.</p>
                        <p class="mb-0" style="color: #2D3748;"><em>No need is too small, no pain too private, no hope too fragile.</em></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHO CAN REACH OUT -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                <i class="bi bi-people me-2"></i>Everyone Is Welcome
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">We're Here for You</h2>
            <p class="lead text-muted">No matter who you are or what you're facing</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                        <i class="bi bi-person-heart text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">A Mother</h5>
                    <p class="text-muted small mb-0">Carrying unspoken worries for her children</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                        <i class="bi bi-mortarboard text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">A Student</h5>
                    <p class="text-muted small mb-0">Searching for direction in faith and life</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                        <i class="bi bi-gift text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">A Donor</h5>
                    <p class="text-muted small mb-0">Seeking reassurance that your generosity is honored</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 hover-lift text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                        <i class="bi bi-chat-heart text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">A Soul</h5>
                    <p class="text-muted small mb-0">Yearning to be truly heard and understood</p>
                </div>
            </div>
        </div>

        <div class="text-center">
            <div class="card border-0 shadow-sm d-inline-block">
                <div class="card-body px-5 py-4">
                    <p class="fs-5 mb-0" style="color: #2D3748;"><i class="bi bi-heart-fill me-2" style="color: #6B46C1;"></i>We are here with <strong>open arms</strong> and <strong>sincere intentions</strong></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTACT SECTION -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);">
    <div class="container py-4">
        <div class="row g-5">
            <!-- CONTACT INFORMATION -->
            <div class="col-lg-5">
                <div class="mb-5">
                    <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                        <i class="bi bi-geo-alt me-2"></i>Our Doors Are Always Open
                    </span>
                    <h2 class="display-6 fw-bold mb-3" style="color: #2D3748;">Visit Our Sacred Space</h2>
                    <p class="lead text-muted mb-4">This is more than an address — it's a sanctuary of mercy, a headquarters where compassion is organized with care and dispatched with love.</p>
                </div>

                <!-- Address Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                <i class="bi bi-geo-alt-fill text-white fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #2D3748;">Our Location</h5>
                                <p class="text-muted small mb-0">Where faith meets action</p>
                            </div>
                        </div>
                        <p class="mb-0" style="color: #2D3748;">
                            <strong>29 Ifon Gebrel Ogbomosho Street,</strong><br>
                            Off Ojokoro Road,<br>
                            Ikorodu, Lagos State,<br>
                            Nigeria
                        </p>
                    </div>
                </div>

                <!-- Contact Info Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3 text-center">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-envelope-fill text-white fs-5"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: #2D3748;">Email Us</h6>
                                <a href="mailto:renewedmuslimfaith@gmail.com" class="text-decoration-none small" style="color: #48BB78;">renewedmuslimfaith@gmail.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-3 text-center">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-telephone-fill text-white fs-5"></i>
                                </div>
                                <h6 class="fw-bold mb-2" style="color: #2D3748;">Emergency Contact Line</h6>
                                <p class="small mb-0" style="color: #2D3748;">
                                    <a href="tel:+2348132498737" class="text-decoration-none" style="color: #6B46C1;">+234 813 249 8737</a><br>
                                    <a href="tel:+2348067806277" class="text-decoration-none" style="color: #6B46C1;">+234 806 780 6277</a> (24/7 for crises, urgent aid, or immediate support)<br>
                                    General Inquiries & WhatsApp: <a href="tel:+2348067806277" class="text-decoration-none" style="color: #6B46C1;">+234 806 780 6277</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mission Statement -->
                <div class="alert border-0 mb-0" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <p class="small mb-2" style="color: #2D3748;"><strong>A place where:</strong></p>
                    <ul class="small mb-0" style="color: #4A5568;">
                        <li>Faith meets action</li>
                        <li>Mercy finds its feet</li>
                        <li>Broken hearts begin to mend</li>
                        <li>Hope is renewed one soul at a time</li>
                    </ul>
                </div>
            </div>

            <!-- CONTACT FORM -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="mb-4">
                            <h3 class="fw-bold mb-2" style="color: #2D3748;">Send Us a Message</h3>
                            <p class="text-muted">Share your thoughts, questions, or requests with us. We'll respond as soon as possible.</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.submit') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-bold" style="color: #2D3748;">
                                    <i class="bi bi-person me-2" style="color: #6B46C1;"></i>Your Name
                                </label>
                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter your full name" required style="border: 2px solid #E2E8F0; border-radius: 8px;">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold" style="color: #2D3748;">
                                    <i class="bi bi-envelope me-2" style="color: #48BB78;"></i>Email Address
                                </label>
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="your.email@example.com" required style="border: 2px solid #E2E8F0; border-radius: 8px;">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold" style="color: #2D3748;">
                                    <i class="bi bi-chat-left-text me-2" style="color: #6B46C1;"></i>Your Message
                                </label>
                                <textarea name="message" class="form-control form-control-lg" rows="6" placeholder="Share what's on your heart..." required style="border: 2px solid #E2E8F0; border-radius: 8px;"></textarea>
                                <small class="text-muted">No message is too small or too personal. We're here to listen.</small>
                            </div>

                            <button type="submit" class="btn btn-lg w-100 shadow-sm" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white; border: none; border-radius: 8px; padding: 14px;">
                                <i class="bi bi-send me-2"></i>Send Message
                            </button>

                            <p class="text-center small text-muted mt-3 mb-0">
                                <i class="bi bi-shield-check me-1"></i>Your information is kept completely confidential
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ADDITIONAL WAYS TO CONNECT -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold mb-3" style="color: #2D3748;">Other Ways to Connect</h3>
            <p class="text-muted">Choose the method that's most comfortable for you</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 h-100 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                        <i class="bi bi-question-circle text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">General Inquiries</h5>
                    <p class="text-muted small mb-3">Questions about our programs, partnerships, or ways to get involved</p>
                    <a href="mailto:renewedmuslimfaith@gmail.com" class="btn btn-sm btn-outline-primary">Email Us</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 h-100 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                        <i class="bi bi-heart-pulse text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Counselling Support</h5>
                    <p class="text-muted small mb-3">Confidential guidance for personal, spiritual, or family challenges</p>
                    <a href="{{ route('contact.us') }}" class="btn btn-sm btn-outline-success">Request Counselling</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center p-4 h-100 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                        <i class="bi bi-gift text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Donation Inquiries</h5>
                    <p class="text-muted small mb-3">Learn about donation options, Zakat distribution, or Sadaqah Jariyah projects</p>
                    <a href="/donation" class="btn btn-sm" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white; border: none;">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CLOSING MESSAGE -->
<section class="py-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <i class="bi bi-chat-heart-fill fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <h3 class="fw-bold mb-3">A Home Where Every Believer Can Find Healing</h3>
                <p class="lead mb-4" style="opacity: 0.95;">Guidance and belonging. A place of prayer and purpose, of listening and lifting, of renewing hope one soul at a time.</p>
                <p class="fs-5 mb-0" style="opacity: 0.9;">We look forward to hearing from you. May Allah bless your journey. 🌿</p>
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
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
}

.form-control:focus {
    border-color: #6B46C1;
    box-shadow: 0 0 0 0.2rem rgba(107, 70, 193, 0.25);
}
</style>

@endsection
