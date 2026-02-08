@extends('layout')

@section('title', 'What We Do')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(107, 70, 193, 0.95) 0%, rgba(72, 187, 120, 0.95) 100%), url('/images/home/firstBanner.jpeg') center center/cover; min-height: 500px; display: flex; align-items: center;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative text-center text-white">
        <div class="mb-3">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                <i class="bi bi-hand-thumbs-up me-2"></i>Our Programs & Services
            </span>
        </div>
        <h1 class="display-3 fw-bold mb-3">What We Do</h1>
        <p class="lead mb-2" style="font-size: 1.5rem; opacity: 0.95;">Mercy in Motion: Serving the Ummah for Allah's Sake</p>
        <p class="fs-5 mx-auto" style="max-width: 800px; opacity: 0.9;">Every action is an act of worship. Guided by the Qur'an and Sunnah, we serve with rahmah, ikhlās, and amanah</p>
    </div>
</section>

<!-- MISSION STATEMENT -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 90px; height: 90px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-heart-pulse text-white" style="font-size: 2.5rem;"></i>
                        </div>
                        <h3 class="fw-bold mb-4" style="color: #2D3748;">Serving Humanity Through Faith & Action</h3>
                        <p class="lead mb-0" style="color: #4A5568;">We respond to the silent cries of the Ummah with compassion, dignity, and sincerity. Everything we do is delivered with transparency, justice, and excellence, seeking only Allah's pleasure and acceptance.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN PROGRAMS -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                <i class="bi bi-grid-3x3-gap me-2"></i>Our Core Programs
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Comprehensive Services for the Ummah</h2>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">Faith-rooted programs addressing spiritual, emotional, and physical needs</p>
        </div>

        <!-- Islamic Education & Da'wah -->
        <div class="row align-items-center mb-5 g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                    <div class="card-body p-5 text-white">
                        <div class="rounded-circle bg-white bg-opacity-20 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-book fs-2 text-dark"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Islamic Education & Da'wah</h3>
                        <p class="mb-4" style="opacity: 0.95;">We nurture faith by teaching Qur'an, reviving dhikr, strengthening tawheed, and reminding hearts that Allah is Ar-Rahman and Al-Wadūd, ever near to His servants.</p>
                        <ul class="mb-0" style="opacity: 0.9;">
                            <li>Qur'an teaching and memorization</li>
                            <li>Islamic studies and Sunnah revival</li>
                            <li>Spiritual growth programs</li>
                            <li>Faith strengthening initiatives</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/home/education.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Islamic Education" style="height: 350px; width: 100%; object-fit: cover;">
            </div>
        </div>

        <!-- Mentorship & Counseling -->
        <div class="row align-items-center mb-5 g-4 flex-lg-row-reverse">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                    <div class="card-body p-5 text-white">
                        <div class="rounded-circle bg-white bg-opacity-20 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-chat-heart fs-2 text-dark"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Mentorship & Counseling</h3>
                        <p class="mb-4" style="opacity: 0.95;">We provide safe, confidential spaces for emotional and spiritual healing — supporting couples, guiding youth, and comforting those in grief with counsel rooted in the Qur'an and Sunnah.</p>
                        <div class="alert bg-white bg-opacity-20 border-0 mb-0">
                            <p class="small text-dark mb-0" style="opacity: 0.95;"><i class="bi bi-quote me-2"></i>"Verily, with hardship comes ease." (Ash-Sharh 94:5–6)</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/home/mentorship.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Mentorship" style="height: 350px; width: 100%; object-fit: cover;">
            </div>
        </div>

        <!-- Youth & Community Empowerment -->
        <div class="row align-items-center mb-5 g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                    <div class="card-body p-5 text-white">
                        <div class="rounded-circle bg-white bg-opacity-20 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-people fs-2 text-dark"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Youth & Community Empowerment</h3>
                        <p class="mb-4" style="opacity: 0.95;">We raise confident, faith-grounded youth through mentorship, moral guidance, and protective brotherhood and sisterhood — shielding them from fitnah and preparing them as leaders of tomorrow's Ummah.</p>
                        <ul class="mb-0" style="opacity: 0.9;">
                            <li>Leadership development programs</li>
                            <li>Moral and spiritual mentorship</li>
                            <li>Community building initiatives</li>
                            <li>Youth engagement activities</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/home/empowerment.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Youth Empowerment" style="height: 350px; width: 100%; object-fit: cover;">
            </div>
        </div>

        <!-- Humanitarian Support -->
        <div class="row align-items-center mb-5 g-4 flex-lg-row-reverse">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                    <div class="card-body p-5 text-white">
                        <div class="rounded-circle bg-white bg-opacity-20 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-heart-fill fs-2 text-dark"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Humanitarian Support</h3>
                        <p class="mb-4" style="opacity: 0.95;">We respond to hunger, illness, and displacement — particularly in vulnerable regions such as Borno and Maiduguri — by providing food, medical aid, shelter, and hope to families in crisis.</p>
                        <ul class="mb-0" style="opacity: 0.9;">
                            <li>Emergency food relief</li>
                            <li>Medical assistance programs</li>
                            <li>Shelter and housing support</li>
                            <li>Crisis response initiatives</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/home/humanitarian1.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Humanitarian Aid" style="height: 350px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- SPECIAL FOCUS AREAS -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%); color: white;">
                <i class="bi bi-star me-2"></i>Special Focus Areas
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Supporting the Most Vulnerable</h2>
            <p class="lead text-muted">Upholding the trust of caring for those most in need</p>
        </div>

        <div class="row g-4 mb-5">
            <!-- Widows -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                            <i class="bi bi-person-heart text-white fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #2D3748;">Supporting Widows</h4>
                        <p class="text-muted mb-3">Empowering widows through dignity and opportunity</p>
                        <ul class="list-unstyled small">
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Skills training programs</span>
                            </li>
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Livelihood support</span>
                            </li>
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Healthcare assistance</span>
                            </li>
                            <li class="d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Dignity and respect</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Orphans -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                            <i class="bi bi-people-fill text-dark fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #2D3748;">Caring for Orphans</h4>
                        <p class="text-muted mb-3">Providing comprehensive care and love</p>
                        <ul class="list-unstyled small">
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Full sponsorship programs</span>
                            </li>
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Quality education</span>
                            </li>
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Qur'an studies</span>
                            </li>
                            <li class="d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Loving mentorship</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Out-of-School Children -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-mortarboard text-white fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #2D3748;">Out-of-School Children</h4>
                        <p class="text-muted mb-3">Returning children to the path of learning</p>
                        <ul class="list-unstyled small">
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>School enrollment support</span>
                            </li>
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Nutritional programs</span>
                            </li>
                            <li class="d-flex mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Islamic education</span>
                            </li>
                            <li class="d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span>Holistic development</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <div class="alert border-0 d-inline-block" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                <p class="mb-0 fw-bold" style="color: #2D3748;"><i class="bi bi-heart-fill me-2" style="color: #6B46C1;"></i>A direct path to Jannah through service to the vulnerable</p>
            </div>
        </div>
    </div>
</section>

<!-- ADDITIONAL SERVICES -->
<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            <!-- Matchmaking -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-5">
                            <img src="{{ asset('images/home/matchmaking.jpeg') }}" class="img-fluid h-100" alt="Matchmaking" style="object-fit: cover; border-radius: 0.375rem 0 0 0.375rem;">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4 h-100 d-flex flex-column">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-hearts text-dark fs-4"></i>
                                </div>
                                <h4 class="fw-bold mb-3" style="color: #2D3748;">Ethical Matchmaking</h4>
                                <p class="text-muted mb-3">Assisting sincere Muslims in finding righteous spouses through halal, modest, and Shariah-compliant processes.</p>
                                <p class="small text-dark mb-3" style="color: #6B46C1;"><i class="bi bi-quote me-2"></i>"They are clothing for you and you are clothing for them." (Al-Baqarah 2:187)</p>
                                <a href="/matchmaking" class="btn btn-sm mt-auto" style="background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%); color: white; border: none; width: fit-content;">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sustainable Development -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                    <div class="card-body p-4 text-white">
                        <div class="rounded-circle bg-white bg-opacity-20 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-droplet-fill fs-4 text-dark"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Sustainable Development</h4>
                        <p class="mb-4" style="opacity: 0.95;">We invest in lasting impact by building mosques, madrasahs, and water wells as sadaqah jariyah — projects that continue to benefit communities and earn reward beyond our lifetimes.</p>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 rounded" style="background: rgba(255,255,255,0.15);">
                                    <div class="fs-3 fw-bold">25+</div>
                                    <small style="opacity: 0.9;">Water Wells</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded" style="background: rgba(255,255,255,0.15);">
                                    <div class="fs-3 fw-bold">10</div>
                                    <small style="opacity: 0.9;">Mosques</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded" style="background: rgba(255,255,255,0.15);">
                                    <div class="fs-3 fw-bold">12</div>
                                    <small style="opacity: 0.9;">Madrasahs</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded" style="background: rgba(255,255,255,0.15);">
                                    <div class="fs-3 fw-bold">∞</div>
                                    <small style="opacity: 0.9;">Rewards</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- QURANIC REMINDER -->
<section class="py-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <i class="bi bi-book fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mb-4">"And whoever saves one life, it is as if he had saved all of mankind."</h2>
                <p class="lead mb-4" style="opacity: 0.9;">— Al-Mā'idah 5:32</p>
                <p class="fs-5 mb-4" style="opacity: 0.9;">Your support may be the answered dua someone is making today.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="/donation" class="btn btn-light btn-lg px-5 shadow">
                        <i class="bi bi-heart-fill me-2"></i>Join Us in Spreading Mercy
                    </a>
                    <a href="{{ route('contact.us') }}" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-envelope-heart me-2"></i>Get Involved
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR VALUES -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                <i class="bi bi-shield-check me-2"></i>Our Foundation
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Guided by Islamic Values</h2>
            <p class="lead text-muted">The principles that govern every action we take</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                        <i class="bi bi-heart-pulse-fill text-white fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Rahmah</h5>
                    <p class="text-muted small mb-0">Mercy and compassion in all we do</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                        <i class="bi bi-bullseye text-white fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Ikhlās</h5>
                    <p class="text-muted small mb-0">Sincerity for Allah's sake alone</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                        <i class="bi bi-shield-lock-fill text-white fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Amanah</h5>
                    <p class="text-muted small mb-0">Trustworthiness and accountability</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                        <i class="bi bi-star-fill text-white fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Ihsān</h5>
                    <p class="text-muted small mb-0">Excellence in everything</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <div class="card border-0 shadow-sm d-inline-block">
                <div class="card-body px-5 py-4">
                    <p class="fs-5 mb-0" style="color: #2D3748;">
                        <strong>Everything we do is delivered with transparency, justice, and excellence</strong><br>
                        <span class="text-muted">Seeking only Allah's pleasure and acceptance</span>
                    </p>
                </div>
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
