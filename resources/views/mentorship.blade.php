@extends('layout')

@section('title', 'Mentorship & Counselling')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); padding: 100px 0 80px;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 text-white">
                <div class="mb-3">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                        <i class="bi bi-heart-pulse me-2"></i>Healing & Guidance
                    </span>
                </div>
                <h1 class="display-3 fw-bold mb-3">Mentorship & Counselling</h1>
                <p class="lead mb-4" style="font-size: 1.3rem; opacity: 0.95;">Safe spaces for healing, guidance, and spiritual renewal</p>
                <p class="fs-5 mb-4" style="opacity: 0.9;">Compassionate support rooted in faith, helping you emerge stronger and more connected to your Lord</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('contact.us') }}" class="btn btn-light btn-lg px-4 shadow-sm">
                        <i class="bi bi-chat-heart me-2"></i>Reach Out for Support
                    </a>
                    <a href="#how-we-help" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-arrow-down-circle me-2"></i>Learn More
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="p-4">
                    <img src="{{ asset('images/home/mentorship.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Mentorship & Counselling" style="max-height: 450px; object-fit: cover; width: 100%;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST INDICATORS -->
<section class="py-4" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
    <div class="container">
        <div class="row text-center text-white g-4">
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-shield-lock-fill fs-1 mb-2"></i>
                    <div class="fs-4 fw-bold">100%</div>
                    <small class="opacity-75">Confidential</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-book-fill fs-1 mb-2"></i>
                    <div class="fs-4 fw-bold">Faith-Based</div>
                    <small class="opacity-75">Islamic Principles</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-people-fill fs-1 mb-2"></i>
                    <div class="fs-4 fw-bold">3,000+</div>
                    <small class="opacity-75">Lives Supported</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-heart-fill fs-1 mb-2"></i>
                    <div class="fs-4 fw-bold">Empathetic</div>
                    <small class="opacity-75">Compassionate Care</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="container py-5">

    <!-- OUR APPROACH -->
    <div class="row justify-content-center mb-5" id="how-we-help">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                    <i class="bi bi-compass me-2"></i>Our Approach
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">A Safe Space for Your Journey</h2>
                <p class="lead text-muted mx-auto" style="max-width: 700px;">We offer confidential, faith-rooted mentorship and counselling to support individuals through life's challenges</p>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-lg-2 text-center mb-3 mb-lg-0">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 90px; height: 90px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                <i class="bi bi-heart-pulse text-white" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                        <div class="col-lg-10">
                            <p class="fs-5 mb-0" style="color: #2D3748;">Our compassionate team listens with empathy and provides guidance grounded in Islamic principles — supporting you through emotional wounds, marital challenges, personal doubts, and inner turmoil. We walk alongside you so you emerge <strong>stronger, more peaceful, and deeply connected to your Lord</strong>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AREAS WE SUPPORT -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%); color: white;">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Support Areas
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">How We Can Help You</h2>
                <p class="lead text-muted">Comprehensive support for various life challenges</p>
            </div>

            <div class="row g-4">
                <!-- Emotional Healing -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                <i class="bi bi-bandaid text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Emotional Healing</h5>
                            <p class="text-muted small mb-0">Support for anxiety, depression, grief, trauma, and emotional wounds that need gentle care</p>
                        </div>
                    </div>
                </div>

                <!-- Marital Challenges -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                <i class="bi bi-hearts text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Marital Challenges</h5>
                            <p class="text-muted small mb-0">Guidance for couples facing communication issues, conflict, or seeking to strengthen their bond</p>
                        </div>
                    </div>
                </div>

                <!-- Spiritual Struggles -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                <i class="bi bi-star text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Spiritual Struggles</h5>
                            <p class="text-muted small mb-0">Help with faith doubts, finding purpose, reconnecting with Allah, and deepening your iman</p>
                        </div>
                    </div>
                </div>

                <!-- Life Transitions -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                                <i class="bi bi-signpost-2 text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Life Transitions</h5>
                            <p class="text-muted small mb-0">Navigating major changes, career shifts, family dynamics, or personal crossroads with clarity</p>
                        </div>
                    </div>
                </div>

                <!-- Family Conflicts -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                <i class="bi bi-house-heart text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Family Conflicts</h5>
                            <p class="text-muted small mb-0">Mediation and guidance for parent-child issues, sibling disputes, or extended family tension</p>
                        </div>
                    </div>
                </div>

                <!-- Youth Guidance -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                <i class="bi bi-person-badge text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Youth Guidance</h5>
                            <p class="text-muted small mb-0">Mentorship for young Muslims navigating identity, peer pressure, career decisions, and faith</p>
                        </div>
                    </div>
                </div>

                <!-- Addiction Recovery -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                <i class="bi bi-arrow-repeat text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Addiction Recovery</h5>
                            <p class="text-muted small mb-0">Compassionate support for those struggling with substance abuse or behavioral addictions</p>
                        </div>
                    </div>
                </div>

                <!-- General Support -->
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body text-center p-4">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                                <i class="bi bi-chat-dots text-white fs-2"></i>
                            </div>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">General Support</h5>
                            <p class="text-muted small mb-0">A listening ear and caring guidance for any struggle weighing on your heart</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- WHAT TO EXPECT -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg" style="overflow: hidden;">
                <div class="row g-0">
                    <div class="col-lg-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); padding: 3rem;">
                        <div class="text-white h-100 d-flex flex-column justify-content-center">
                            <i class="bi bi-lightbulb fs-1 mb-4"></i>
                            <h3 class="fw-bold mb-3">What to Expect</h3>
                            <p class="mb-0" style="opacity: 0.9;">When you reach out to us, you'll experience a supportive, faith-centered approach designed to help you heal and grow</p>
                        </div>
                    </div>
                    <div class="col-lg-7 p-4 p-md-5">
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex mb-4">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-lock-fill text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Confidential One-on-One Support</h5>
                                    <p class="text-muted mb-0">Your privacy is sacred. All sessions are completely confidential and handled with utmost discretion</p>
                                </div>
                            </li>
                            <li class="d-flex mb-4">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-book-half text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Faith-Based Guidance</h5>
                                    <p class="text-muted mb-0">Emotional and spiritual support rooted in Qur'anic wisdom, Prophetic guidance, and Islamic principles</p>
                                </div>
                            </li>
                            <li class="d-flex mb-4">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                    <i class="bi bi-graph-up-arrow text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Practical Steps for Recovery</h5>
                                    <p class="text-muted mb-0">Actionable strategies for building resilience, managing emotions, and creating positive change</p>
                                </div>
                            </li>
                            <li class="d-flex">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                                    <i class="bi bi-arrow-right-circle text-white"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Referral When Needed</h5>
                                    <p class="text-muted mb-0">Connection to additional professional services, specialists, or resources when appropriate</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- OUR COMMITMENT -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                    <i class="bi bi-shield-check me-2"></i>Our Promise
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Our Commitment to You</h2>
                <p class="lead text-muted">The values that guide every conversation</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                            <i class="bi bi-heart-fill text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #2D3748;">Compassion</h5>
                        <p class="text-muted small mb-0">We listen without judgment and meet you with genuine empathy</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                            <i class="bi bi-shield-lock-fill text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #2D3748;">Confidentiality</h5>
                        <p class="text-muted small mb-0">Your trust is an amanah — we protect your privacy completely</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-book-fill text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #2D3748;">Faith-Centered</h5>
                        <p class="text-muted small mb-0">All guidance is rooted in authentic Islamic teachings and values</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                            <i class="bi bi-stars text-white fs-2"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #2D3748;">Excellence</h5>
                        <p class="text-muted small mb-0">Professional, trained mentors dedicated to your wellbeing</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TESTIMONIALS -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%); color: white;">
                    <i class="bi bi-chat-quote me-2"></i>Stories of Healing
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Words from Those We've Helped</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex mb-3">
                                <i class="bi bi-quote text-primary" style="font-size: 3rem; opacity: 0.15; color: #6B46C1 !important;"></i>
                            </div>
                            <p class="fst-italic mb-3">"I felt lost and alone in my struggles. The mentorship program gave me a safe space to open up and rediscover my connection with Allah. I'm now stronger and more at peace than I've been in years."</p>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-person text-white fs-4"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: #2D3748;">Sister Fatima</div>
                                    <small class="text-muted">Emotional Healing Program</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex mb-3">
                                <i class="bi bi-quote text-success" style="font-size: 3rem; opacity: 0.15; color: #48BB78 !important;"></i>
                            </div>
                            <p class="fst-italic mb-3">"The counselling saved my marriage. We learned to communicate with respect and compassion. My wife and I are grateful for the patient, faith-based guidance we received."</p>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-person text-white fs-4"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: #2D3748;">Brother Ahmed</div>
                                    <small class="text-muted">Marital Counselling</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FINAL CTA -->
<section class="py-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <i class="bi bi-chat-heart-fill fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mb-4">You Don't Have to Face This Alone</h2>
                <p class="lead mb-4" style="opacity: 0.95;">Reaching out is a sign of strength, not weakness. We're here to listen, support, and walk alongside you on your journey to healing and peace.</p>
                <p class="fs-5 mb-4" style="opacity: 0.9;">Your story matters. Your pain is valid. And your healing is possible, by Allah's mercy.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="{{ route('contact.us') }}" class="btn btn-light btn-lg px-5 shadow">
                        <i class="bi bi-envelope-heart me-2"></i>Contact Us for Support
                    </a>
                    <a href="tel:+234" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-telephone me-2"></i>Call Us Now
                    </a>
                </div>
                <p class="small mt-4 mb-0" style="opacity: 0.75;">All conversations are completely confidential</p>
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
</style>

@endsection
