@extends('layout')

@section('title', 'About Us')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(107, 70, 193, 0.95) 0%, rgba(72, 187, 120, 0.95) 100%), url('/images/home/firstBanner.jpeg') center center/cover; min-height: 500px; display: flex; align-items: center;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative text-center text-white">
        <div class="mb-3">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                <i class="bi bi-info-circle me-2"></i>Our Story
            </span>
        </div>
        <h1 class="display-3 fw-bold mb-3">About Us</h1>
        <p class="lead mb-2" style="font-size: 1.5rem; opacity: 0.95;">Faith in Action. Mercy in Motion.</p>
        <p class="fs-5 mx-auto" style="max-width: 700px; opacity: 0.9;">Born from tears, love, and an unbreakable commitment to the Ummah</p>
    </div>
</section>

<!-- WHO WE ARE -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="{{ asset('images/about/banner1.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="RMFF Community" style="width: 100%; height: 450px; object-fit: cover;">
            </div>
            <div class="col-lg-6">
                <div class="mb-3">
                    <span class="badge px-3 py-2" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                        <i class="bi bi-heart me-2"></i>Our Foundation
                    </span>
                </div>
                <h2 class="display-5 fw-bold mb-4" style="color: #2D3748;">Renewed Muslim Faith Foundation</h2>
                <p class="lead text-muted mb-4">A deeply heartfelt, faith-based non-profit organization born from tears, love, and an unbreakable commitment to the Ummah.</p>
                <p class="mb-4" style="color: #4A5568;">We are dedicated to renewing spiritual consciousness, strengthening moral values, and tenderly uplifting the well-being of individuals, families, and entire communities who have felt forgotten, weary, or lost.</p>
                <div class="alert border-0 mb-0" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <p class="mb-0" style="color: #2D3748;"><i class="bi bi-quote me-2" style="color: #6B46C1;"></i><strong>You are seen. You are valued. You are never truly alone.</strong> Allah has not abandoned you, and neither will we.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR STORY -->
<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%); color: white;">
                        <i class="bi bi-book-heart me-2"></i>Our Beginning
                    </span>
                    <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Born from a Profound Ache in the Heart</h2>
                </div>

                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <div class="card-body p-4 p-md-5">
                        <p class="mb-4" style="color: #2D3748;">Rooted in the pure, timeless light of Islam, we bridge the sacred space between sincere iman and compassionate, life-changing action. We see the silent struggles that weigh on souls:</p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-chevron-right me-2 mt-1" style="color: #6B46C1;"></i>
                                    <span class="text-muted">The quiet fading of salah in busy lives</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-chevron-right me-2 mt-1" style="color: #48BB78;"></i>
                                    <span class="text-muted">The vulnerability of youth drifting toward confusion</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-chevron-right me-2 mt-1" style="color: #6B46C1;"></i>
                                    <span class="text-muted">Fragile family bonds straining under hardship</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-chevron-right me-2 mt-1" style="color: #48BB78;"></i>
                                    <span class="text-muted">The aching loneliness of widows carrying burdens alone</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-chevron-right me-2 mt-1" style="color: #6B46C1;"></i>
                                    <span class="text-muted">Innocent eyes of orphans searching for belonging</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-chevron-right me-2 mt-1" style="color: #48BB78;"></i>
                                    <span class="text-muted">Underserved communities crying out for hope</span>
                                </div>
                            </div>
                        </div>

                        <p class="fst-italic text-center mb-0" style="color: #4A5568;">Our foundation was established not from grand plans, but from a profound ache in the heart — a deep sense of responsibility and love for Allah's creation.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR PROGRAMS OVERVIEW -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6 order-lg-2">
                <img src="{{ asset('images/about/youth-emp.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Youth Empowerment" style="width: 100%; height: 400px; object-fit: cover;">
            </div>
            <div class="col-lg-6 order-lg-1">
                <h2 class="display-6 fw-bold mb-4" style="color: #2D3748;">Our Holistic Programs</h2>
                <p class="lead text-muted mb-4">With tears of gratitude and determination, we offer Shariah-compliant programs filled with rahmah and purpose:</p>

                <div class="accordion" id="programsAccordion">
                    <div class="accordion-item border-0 shadow-sm mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#program1">
                                <i class="bi bi-book me-3" style="color: #6B46C1;"></i>
                                <strong>Islamic Education & Da'wah</strong>
                            </button>
                        </h2>
                        <div id="program1" class="accordion-collapse collapse show" data-bs-parent="#programsAccordion">
                            <div class="accordion-body">
                                Igniting hearts anew with the Qur'an's soothing recitation, the Prophet's (PBUH) beautiful sunnah, and reminders of Allah's endless mercy that bring tears of joy and renewed closeness to Him.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#program2">
                                <i class="bi bi-chat-heart me-3" style="color: #48BB78;"></i>
                                <strong>Mentorship & Counseling</strong>
                            </button>
                        </h2>
                        <div id="program2" class="accordion-collapse collapse" data-bs-parent="#programsAccordion">
                            <div class="accordion-body">
                                Sitting with broken hearts in safe spaces, listening with empathy, offering faith-rooted healing for emotional wounds, marital storms, personal doubts, and inner turmoil.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#program3">
                                <i class="bi bi-people me-3" style="color: #6B46C1;"></i>
                                <strong>Youth Empowerment</strong>
                            </button>
                        </h2>
                        <div id="program3" class="accordion-collapse collapse" data-bs-parent="#programsAccordion">
                            <div class="accordion-body">
                                Wrapping our young ones in love, purpose, and protection through mentorship, skills training, faith-building adventures, and safe communities.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#program4">
                                <i class="bi bi-heart me-3" style="color: #48BB78;"></i>
                                <strong>Humanitarian Assistance</strong>
                            </button>
                        </h2>
                        <div id="program4" class="accordion-collapse collapse" data-bs-parent="#programsAccordion">
                            <div class="accordion-body">
                                Urgent relief and sustainable aid for those in crisis, especially widows, orphans, and vulnerable communities.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm mb-2">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#program5">
                                <i class="bi bi-hearts me-3" style="color: #6B46C1;"></i>
                                <strong>Ethical Matchmaking</strong>
                            </button>
                        </h2>
                        <div id="program5" class="accordion-collapse collapse" data-bs-parent="#programsAccordion">
                            <div class="accordion-body">
                                Faith-centered unions built on respect, helping sincere Muslims find righteous spouses through halal processes.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 shadow-sm">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#program6">
                                <i class="bi bi-building me-3" style="color: #48BB78;"></i>
                                <strong>Mosques & Madrasahs</strong>
                            </button>
                        </h2>
                        <div id="program6" class="accordion-collapse collapse" data-bs-parent="#programsAccordion">
                            <div class="accordion-body">
                                Building sacred spaces of worship and learning where communities gather and young hearts learn Allah's words.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION -->
<section class="py-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 mb-3">
                <i class="bi bi-compass me-2"></i>Our Purpose
            </span>
            <h2 class="display-5 fw-bold text-white mb-3">Mission & Vision</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                            <i class="bi bi-bullseye text-white fs-3"></i>
                        </div>
                        <h3 class="fw-bold mb-3" style="color: #2D3748;">Our Mission</h3>
                        <p class="mb-0" style="color: #4A5568;">To serve humanity selflessly for the pleasure of Allah (SWT) by rushing heartfelt relief to those gripped by despair, awakening inner strength and dignity through sustainable empowerment, and providing nurturing faith-rooted care that mends broken families, revives weary and wounded spirits, rebuilds shattered hopes, and fosters resilient thriving communities — including constructing mosques, establishing madrasahs, and offering ongoing compassionate support to widows and orphans.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body p-4 p-md-5">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                            <i class="bi bi-eye text-white fs-3"></i>
                        </div>
                        <h3 class="fw-bold mb-3" style="color: #2D3748;">Our Vision</h3>
                        <p class="mb-0" style="color: #4A5568;">A radiant hopeful world illuminated by unwavering faith, where suffering finds gentle solace in shared compassion, where isolated hearts discover the warmth of true brotherhood and sisterhood, where forgotten souls are remembered and cherished, and where generous hands transform crushing hardship into blooming vibrant hope — with communities enriched by mosques, madrasahs, empowered futures, and lasting peace for every soul under Allah's mercy.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GUIDING VALUES -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                <i class="bi bi-star me-2"></i>Our Foundation
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Guiding Values</h2>
            <p class="lead text-muted">The Islamic principles that govern every action we take</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <img src="{{ asset('images/about/compassion.jpeg') }}" class="card-img-top" alt="Compassion" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                            <i class="bi bi-heart-pulse-fill text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Rahmah (Compassion)</h5>
                        <p class="text-muted small mb-0">Extending gentle life-giving mercy to every wounded soul, responding to silent cries with open hearts, especially embracing widows, orphans, and those in spiritual need.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <img src="{{ asset('images/about/trust.jpeg') }}" class="card-img-top" alt="Trust" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                            <i class="bi bi-shield-check text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Amanah (Trust)</h5>
                        <p class="text-muted small mb-0">Cherishing every resource, story, and life as a divine sacred amanah, protecting it with unshakeable honesty and profound accountability before Allah.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <img src="{{ asset('images/about/excellence.jpeg') }}" class="card-img-top" alt="Excellence" style="height: 200px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-star-fill text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Ihsan (Excellence)</h5>
                        <p class="text-muted small mb-0">Pursuing the highest beauty and perfection in every deed — from building mosques and madrasahs to delivering aid — so our work reflects the best of our faith.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                            <i class="bi bi-people-fill text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Ukhuwwah (Brotherhood & Sisterhood)</h5>
                        <p class="text-muted small mb-0">Forging unbreakable ties of genuine love, mutual upliftment, and collective strength, turning strangers into cherished family united in purpose and iman.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                            <i class="bi bi-balance-scale text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Adl (Justice & Fairness)</h5>
                        <p class="text-muted small mb-0">Delivering aid with fierce equity and integrity, ensuring every gift reaches those in greatest need without bias, favoritism, or compromise.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-lift">
                    <div class="card-body p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                            <i class="bi bi-bullseye text-white"></i>
                        </div>
                        <h5 class="fw-bold mb-3" style="color: #2D3748;">Ikhlās (Sincerity)</h5>
                        <p class="text-muted small mb-0">Serving from the purest depths of undivided hearts, seeking nothing but Allah's approval, so every action becomes a beacon of genuine devotion.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHAT WE DO -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Areas of Impact</h2>
            <p class="lead text-muted">Comprehensive support for the most vulnerable</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="{{ asset('images/about/widow-support.jpeg') }}" class="img-fluid h-100" alt="Widows Support" style="object-fit: cover;">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-person-heart text-white"></i>
                                </div>
                                <h5 class="fw-bold mb-3" style="color: #2D3748;">Widows Empowerment</h5>
                                <p class="text-muted small mb-0">Empowering widows with dignity through skills training, sustainable income support, emotional care, and community belonging.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="{{ asset('images/about/orphan-support.jpeg') }}" class="img-fluid h-100" alt="Orphans Support" style="object-fit: cover;">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-people-fill text-white"></i>
                                </div>
                                <h5 class="fw-bold mb-3" style="color: #2D3748;">Orphans Care</h5>
                                <p class="text-muted small mb-0">Sheltering and uplifting orphans with loving protection, nutritious care, joyful companionship, and heartfelt guidance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="{{ asset('images/about/quran-classes.jpeg') }}" class="img-fluid h-100" alt="Quran Classes" style="object-fit: cover;">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                    <i class="bi bi-book-half text-white"></i>
                                </div>
                                <h5 class="fw-bold mb-3" style="color: #2D3748;">Qur'an Classes</h5>
                                <p class="text-muted small mb-0">Offering inspiring Qur'an classes where young hearts memorize Allah's words and build moral character.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="{{ asset('images/about/mosques.jpeg') }}" class="img-fluid h-100" alt="Mosques" style="object-fit: cover;">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                                    <i class="bi bi-building text-white"></i>
                                </div>
                                <h5 class="fw-bold mb-3" style="color: #2D3748;">Mosques & Madrasahs</h5>
                                <p class="text-muted small mb-0">Building sacred beacons of worship, learning, and unity where communities gather and faith echoes for generations.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HOW WE WORK -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">How We Work</h2>
                    <p class="lead text-muted">A compassionate, balanced approach to transformative service</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-heart-pulse-fill text-white fs-4"></i>
                                </div>
                                <h5 class="fw-bold mb-3" style="color: #2D3748;">Our Holistic Approach</h5>
                                <p class="text-muted mb-3">We embrace a compassionate, balanced path that touches every layer of human need:</p>
                                <ul class="small text-muted">
                                    <li>Immediate relief to ease urgent suffering</li>
                                    <li>Sustainable empowerment to restore dignity</li>
                                    <li>Spiritual strengthening to deepen faith</li>
                                    <li>Community trust through local partnerships</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-shield-check text-white fs-4"></i>
                                </div>
                                <h5 class="fw-bold mb-3" style="color: #2D3748;">Transparency & Accountability</h5>
                                <ul class="small text-muted mb-0">
                                    <li><strong>100% Zakat Policy</strong> - Every penny reaches its rightful recipient</li>
                                    <li><strong>Clear Financial Reporting</strong> - Full disclosure of all funds</li>
                                    <li><strong>Shariah-Compliant</strong> - All operations follow Islamic principles</li>
                                    <li><strong>Regular Updates</strong> - Donors receive ongoing impact reports</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- THE CALL OF MERCY -->
<section class="py-5" style="background: linear-gradient(135deg, rgba(107, 70, 193, 0.95) 0%, rgba(72, 187, 120, 0.95) 100%), url('{{ asset('images/about/call-mercy.jpeg') }}') center center/cover;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center text-white">
                <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 mb-3">
                    <i class="bi bi-megaphone me-2"></i>Our Call
                </span>
                <h2 class="display-4 fw-bold mb-4">Answering the Cry of the Ummah</h2>
                <p class="lead mb-4" style="opacity: 0.95;">Some cries are loud, piercing the air with desperation. Others are silent whispers carried only on the wind of a heavy heart, yet they echo straight to the Throne of Allah.</p>

                <div class="row g-3 text-start mb-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background: rgba(255,255,255,0.1);">
                            <i class="bi bi-heart-fill fs-4 mb-2 d-block"></i>
                            <p class="small mb-0" style="opacity: 0.9;">A hungry child curling up with an empty stomach and tear-streaked cheeks</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background: rgba(255,255,255,0.1);">
                            <i class="bi bi-person-heart fs-4 mb-2 d-block"></i>
                            <p class="small mb-0" style="opacity: 0.9;">A weary mother wondering how she will provide tomorrow's meal</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background: rgba(255,255,255,0.1);">
                            <i class="bi bi-people-fill fs-4 mb-2 d-block"></i>
                            <p class="small mb-0" style="opacity: 0.9;">A father in sujood, pleading "Ya Allah, how will we survive?"</p>
                        </div>
                    </div>
                </div>

                <p class="fs-5 mb-4" style="opacity: 0.95;">These cries may never make headlines, but they never go unheard by the Most Merciful. And sometimes, in His infinite wisdom, Allah answers them through ordinary people moved by extraordinary iman — people like you, like us.</p>

                <div class="alert border-0 d-inline-block mb-4" style="background: rgba(255,255,255,0.15);">
                    <p class="mb-0 fw-bold">We carry your Zakat, your Sadaqah, your heartfelt dua directly to those teetering on the edge of despair. We remind them: <strong>You are not forgotten. Allah sees you. And so do we.</strong></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PARTNERSHIPS & SUPPORT -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="display-6 fw-bold mb-4" style="color: #2D3748;">Partnerships & Support</h2>
                <p class="lead text-muted mb-4">We believe true change blooms through unity and shared hearts.</p>
                <p class="mb-4" style="color: #4A5568;">We warmly partner with dedicated community organizations, respected Islamic scholars, passionate volunteers, and ethical allies to amplify our reach and build stronger communities.</p>

                <h5 class="fw-bold mb-3" style="color: #2D3748;">Ways to Support RMFF:</h5>
                <ul class="list-unstyled">
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>One-time donations</span>
                    </li>
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Monthly giving (recurring support)</span>
                    </li>
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Sponsor an orphan, widow, or student</span>
                    </li>
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Sadaqah Jariyah projects (mosques, wells, madrasahs)</span>
                    </li>
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Corporate partnerships</span>
                    </li>
                    <li class="d-flex">
                        <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                        <span>Volunteering your time and skills</span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/about/support-rffm.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Support RMFF" style="width: 100%; height: 450px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- FINAL CTA -->
<section class="py-5 text-center" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-white">
                <i class="bi bi-heart-fill fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mb-4">Be a Life Saver</h2>
                <p class="lead mb-3" style="opacity: 0.95;">The Call of Mercy – Why Your Gift Echoes Through Eternity</p>
                <blockquote class="blockquote mb-4">
                    <p class="mb-0" style="opacity: 0.9;">"The example of those who spend their wealth in the way of Allah is like a seed which grows seven spikes..."</p>
                    <footer class="blockquote-footer text-white mt-2" style="opacity: 0.75;">Surah Al-Baqarah 2:261</footer>
                </blockquote>
                <p class="fs-5 mb-4" style="opacity: 0.95;">Your donation is not a transaction — it's a transformation.</p>
                <a href="/donation" class="btn btn-light btn-lg px-5 shadow">
                    <i class="bi bi-gift me-2"></i>Donate Now
                </a>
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

.accordion-button:not(.collapsed) {
    background-color: rgba(107, 70, 193, 0.1);
    color: #2D3748;
}

.accordion-button:focus {
    box-shadow: none;
    border-color: rgba(107, 70, 193, 0.25);
}
</style>

@endsection
