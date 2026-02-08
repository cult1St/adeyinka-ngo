@extends('layout')

@section('title', 'Our Team')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(107, 70, 193, 0.95) 0%, rgba(72, 187, 120, 0.95) 100%), url('/images/home/firstBanner.jpeg') center center/cover; min-height: 500px; display: flex; align-items: center;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative text-center text-white">
        <div class="mb-3">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                <i class="bi bi-people me-2"></i>Meet Our Team
            </span>
        </div>
        <h1 class="display-3 fw-bold mb-3">Our Team</h1>
        <p class="lead mb-2" style="font-size: 1.5rem; opacity: 0.95;">Guided by Faith. United by Service. Committed to Impact.</p>
        <p class="fs-5 mx-auto" style="max-width: 700px; opacity: 0.9;">Brothers and sisters bound by a shared love for the Ummah</p>
    </div>
</section>

<!-- TEAM VALUES -->
<section class="py-4" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
    <div class="container">
        <div class="row text-center text-white g-4">
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-heart-pulse-fill fs-1 mb-2"></i>
                    <div class="fw-bold">Rahmah</div>
                    <small class="opacity-75">Mercy in Action</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-shield-check fs-1 mb-2"></i>
                    <div class="fw-bold">Amanah</div>
                    <small class="opacity-75">Trustworthy</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-star-fill fs-1 mb-2"></i>
                    <div class="fw-bold">Ihsān</div>
                    <small class="opacity-75">Excellence</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-bullseye fs-1 mb-2"></i>
                    <div class="fw-bold">Ikhlās</div>
                    <small class="opacity-75">Sincerity</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TEAM OVERVIEW -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-4">
                    <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                        <i class="bi bi-heart me-2"></i>Our Mission, Our Heart
                    </span>
                    <h2 class="display-5 fw-bold mb-4" style="color: #2D3748;">Servants United in Purpose</h2>
                </div>

                <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <div class="card-body p-4 p-md-5">
                        <p class="lead mb-4" style="color: #2D3748;">At Renewed Muslim Faith Foundation (RMFF), every heartbeat of our work comes from a dedicated team of individuals who serve with deep <strong>ikhlās (sincerity)</strong>, unwavering professionalism, and a profound sense of accountability before Allah.</p>

                        <p class="mb-4 text-muted">We are not just colleagues — we are <strong>brothers and sisters</strong> bound by a shared love for the Ummah, a burning desire to ease suffering, and an unshakeable trust that our efforts, however small, are seen and multiplied by the Most Merciful.</p>

                        <div class="alert border-0 mb-4" style="background: rgba(107, 70, 193, 0.1);">
                            <p class="mb-0" style="color: #2D3748;"><i class="bi bi-quote me-2" style="color: #6B46C1;"></i>Rooted in Islamic values of rahmah, amanah, and ihsan, our team pours heart, time, and skill into every act of service — whether delivering aid in remote villages of Borno, listening to a tearful mother seeking guidance, mentoring a youth on the edge of despair, or ensuring every naira of Zakat reaches its rightful recipient with complete transparency.</p>
                        </div>

                        <p class="text-center mb-0 fst-italic" style="color: #4A5568;">We serve humbly, knowing that true success lies not in recognition, but in the quiet moment when a child smiles again, a widow stands taller with dignity, or a heart reconnects with its Lord.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TEAM MEMBERS -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%); color: white;">
                <i class="bi bi-people-fill me-2"></i>Leadership Team
            </span>
            <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Meet the Hearts Behind the Mission</h2>
            <p class="lead text-muted">Dedicated individuals serving with excellence and compassion</p>
        </div>

        @php
            $team = [
                ['img'=>asset('images/contributors/founder.jpg'), 'name'=>'Muhammad Awwal', 'role'=>'CEO & Founder', 'color'=>'#6B46C1'],
                ['img'=>asset('images/contributors/ummu.jpg'), 'name'=>'Ummu Salamah', 'role'=>'Operational Manager', 'color'=>'#48BB78'],
                ['img'=>asset('images/contributors/nimatallah.jpg'), 'name'=>'Nimatallah Lawal', 'role'=>'Program Coordinator & Manager', 'color'=>'#6B46C1'],
                ['img'=>asset('images/contributors/lawal.jpg'), 'name'=>'Lateefah Ishaq Omowunmi', 'role'=>'Treasurer', 'color'=>'#48BB78'],
                ['img'=>asset('images/contributors/ibrahim.jpg'), 'name'=>'Ibrahim Mustapha Olasunkanmi', 'role'=>'Secretary', 'color'=>'#6B46C1'],
                ['img'=>asset('images/contributors/monitoring.jpg'), 'name'=>'Habiba Lawal', 'role'=>'Monitoring & Evaluation Officer', 'color'=>'#48BB78'],
                ['img'=>asset('images/contributors/ahmad.jpg'), 'name'=>'Ahmad Ishola Azeez', 'role'=>'Member & Adviser (Barrister)', 'color'=>'#6B46C1'],
            ];
        @endphp

        <div class="row g-4 mb-5">
            @foreach($team as $index => $member)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card border-0 shadow-sm h-100 hover-lift" style="overflow: hidden;">
                        <div class="position-relative" style="background: linear-gradient(135deg, {{ $member['color'] }} 0%, {{ $member['color'] }}dd 100%); padding: 2rem 1rem 4rem;">
                            <img src="{{ $member['img'] }}"
                                 class="rounded-circle mx-auto d-block shadow-lg"
                                 alt="{{ $member['name'] }}"
                                 style="width: 140px; height: 140px; object-fit: cover; border: 5px solid rgba(255,255,255,0.3);">
                        </div>
                        <div class="card-body text-center px-3 pb-4" style="margin-top: -2rem;">
                            <div class="bg-white rounded-3 shadow-sm p-3">
                                <h5 class="fw-bold mb-2" style="color: #2D3748; font-size: 1.1rem;">{{ $member['name'] }}</h5>
                                <p class="mb-0 small" style="color: {{ $member['color'] }}; font-weight: 600;">{{ $member['role'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Additional Team Note -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-people-fill text-white fs-3"></i>
                        </div>
                        <h4 class="fw-bold mb-3" style="color: #2D3748;">Together, We Are Custodians of Trust (Amanah)</h4>
                        <p class="mb-3" style="color: #4A5568;">United in purpose and bound by love for Allah and His creation, our team works tirelessly to renew faith in weary hearts, restore hope to the afflicted, and build stronger, more resilient communities — for the sake of Allah alone and the ultimate benefit of humanity.</p>
                        <p class="fst-italic mb-0 text-muted">"O Allah, accept from us, make our efforts a means of Your mercy, and let them be a shade for us on the Day when no shade exists but Yours."</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHAT DRIVES US -->
<section class="py-5" style="background: linear-gradient(180deg, #ffffff 0%, #f7fafc 100%);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h3 class="fw-bold mb-3" style="color: #2D3748;">What Drives Our Team</h3>
            <p class="text-muted">The principles that guide our every action</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                        <i class="bi bi-heart-fill text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Deep Love</h5>
                    <p class="text-muted small mb-0">For the Ummah and a burning desire to ease suffering</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                        <i class="bi bi-bullseye text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Pure Sincerity</h5>
                    <p class="text-muted small mb-0">Serving with ikhlās for Allah's pleasure alone</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                        <i class="bi bi-shield-check text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Accountability</h5>
                    <p class="text-muted small mb-0">Profound sense of responsibility before Allah</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 text-center p-4 hover-lift">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                        <i class="bi bi-star-fill text-white fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Excellence</h5>
                    <p class="text-muted small mb-0">Pouring heart, time, and skill into every service</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TEAM COMMITMENT -->
<section class="py-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <i class="bi bi-people-fill fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mb-4">Our Commitment to You</h2>
                <p class="lead mb-4" style="opacity: 0.95;">Every member of our team is dedicated to serving with transparency, compassion, and unwavering commitment to Islamic values.</p>
                <div class="row g-3 text-start">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill me-3 mt-1 fs-4"></i>
                            <div>
                                <strong>Professional Excellence</strong>
                                <p class="small mb-0" style="opacity: 0.9;">Trained, skilled, and dedicated team members</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill me-3 mt-1 fs-4"></i>
                            <div>
                                <strong>Faith-Rooted Service</strong>
                                <p class="small mb-0" style="opacity: 0.9;">Every action guided by Islamic principles</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill me-3 mt-1 fs-4"></i>
                            <div>
                                <strong>Complete Transparency</strong>
                                <p class="small mb-0" style="opacity: 0.9;">Accountability in every program and fund</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-check-circle-fill me-3 mt-1 fs-4"></i>
                            <div>
                                <strong>Compassionate Care</strong>
                                <p class="small mb-0" style="opacity: 0.9;">Meeting every need with empathy and dignity</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-5">
                    <a href="{{ route('contact.us') }}" class="btn btn-light btn-lg px-5 shadow">
                        <i class="bi bi-envelope-heart me-2"></i>Connect With Our Team
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- JOIN US SECTION -->
<section class="py-5" style="background: linear-gradient(180deg, #f7fafc 0%, #ffffff 100%);">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-6 fw-bold mb-3" style="color: #2D3748;">Want to Join Our Mission?</h2>
                <p class="lead text-muted mb-4">We're always looking for dedicated individuals who share our passion for serving the Ummah with sincerity and excellence.</p>
                <ul class="list-unstyled mb-4">
                    <li class="d-flex mb-3">
                        <i class="bi bi-heart-fill me-3 mt-1" style="color: #6B46C1;"></i>
                        <span>Serve with purpose and faith</span>
                    </li>
                    <li class="d-flex mb-3">
                        <i class="bi bi-people-fill me-3 mt-1" style="color: #48BB78;"></i>
                        <span>Join a compassionate team</span>
                    </li>
                    <li class="d-flex">
                        <i class="bi bi-star-fill me-3 mt-1" style="color: #6B46C1;"></i>
                        <span>Make a lasting impact</span>
                    </li>
                </ul>
                <a href="{{ route('contact.us') }}" class="btn btn-lg px-4" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white; border: none;">
                    <i class="bi bi-person-plus me-2"></i>Get Involved
                </a>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                    <div class="card-body p-5">
                        <h4 class="fw-bold mb-4" style="color: #2D3748;">Volunteer Opportunities</h4>
                        <div class="mb-3 p-3 rounded" style="background: white;">
                            <h6 class="fw-bold mb-1" style="color: #6B46C1;">Program Support</h6>
                            <small class="text-muted">Help with events, outreach, and community programs</small>
                        </div>
                        <div class="mb-3 p-3 rounded" style="background: white;">
                            <h6 class="fw-bold mb-1" style="color: #48BB78;">Skills-Based Volunteering</h6>
                            <small class="text-muted">Share your professional expertise with our projects</small>
                        </div>
                        <div class="p-3 rounded" style="background: white;">
                            <h6 class="fw-bold mb-1" style="color: #6B46C1;">Mentorship Roles</h6>
                            <small class="text-muted">Guide youth and support families in need</small>
                        </div>
                    </div>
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
    transform: translateY(-8px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
}
</style>

@endsection
