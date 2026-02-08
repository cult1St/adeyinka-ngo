@extends('layout')

@section('title', 'Our Impact')

@section('content')

<!-- HERO SECTION -->
<section  class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); padding: 100px 0 80px;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.4;"></div>

    <div class="container position-relative text-center text-white">
        <div class="mb-3">
            <span class="badge bg-white bg-opacity-25 text-white px-3 py-2">
                <i class="bi bi-graph-up-arrow me-2"></i>Measurable Impact
            </span>
        </div>
        <h1 class="display-3 fw-bold mb-3">Our Impact</h1>
        <p class="lead mb-2" style="font-size: 1.5rem; opacity: 0.95;">Transforming Faith into Action, Mercy into Reality</p>
        <p class="fs-5 mx-auto" style="max-width: 800px; opacity: 0.9;">At the Renewed Muslim Faith Foundation, your support doesn't just provide aid — it changes lives. Every donation, every volunteer hour, every act of kindness contributes to measurable, lasting impact.</p>
    </div>
</section>

<!-- IMPACT STATS OVERVIEW -->
<section class="py-4" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
    <div class="container">
        <div class="row text-center text-white g-4">
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-heart-fill fs-1 mb-2"></i>
                    <div class="display-5 fw-bold"  data-count="15000">15,000+</div>
                    <small class="opacity-75">Lives Transformed</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-people-fill fs-1 mb-2"></i>
                    <div class="display-5 fw-bold"  data-count="2050">2,050+</div>
                    <small class="opacity-75">Families Supported</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-trophy-fill fs-1 mb-2"></i>
                    <div class="display-5 fw-bold" data-count="4500">4,500+</div>
                    <small class="opacity-75">Program Beneficiaries</small>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="d-flex flex-column align-items-center">
                    <i class="bi bi-building fs-1 mb-2"></i>
                    <div class="display-5 fw-bold" data-count="47">47+</div>
                    <small class="opacity-75">Projects Completed</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT -->
<div class="container py-5">

    <!-- LIVES TOUCHED SECTION -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                    <i class="bi bi-people me-2"></i>Real People, Real Change
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Lives Touched</h2>
                <p class="lead text-muted">Every number represents a real person, a real family, a real transformation</p>
            </div>

            <div class="row g-4">
                <!-- Orphans Card -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                <i class="bi bi-person-hearts text-white fs-1"></i>
                            </div>
                            <h3 class="fw-bold mb-2" style="color: #6B46C1;">1,200+</h3>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Orphans</h5>
                            <p class="text-muted mb-0">Children receive education, emotional care, and safe living support annually</p>
                        </div>
                    </div>
                </div>

                <!-- Widows & Families Card -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                <i class="bi bi-house-heart-fill text-white fs-1"></i>
                            </div>
                            <h3 class="fw-bold mb-2" style="color: #48BB78;">850+</h3>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Widows & Families</h5>
                            <p class="text-muted mb-0">Families supported through financial assistance, skills training, and small business grants</p>
                        </div>
                    </div>
                </div>

                <!-- Communities in Crisis Card -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 hover-lift">
                        <div class="card-body p-4 text-center">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                <i class="bi bi-globe-americas text-white fs-1"></i>
                            </div>
                            <h3 class="fw-bold mb-2" style="color: #6B46C1;">15,000+</h3>
                            <h5 class="fw-bold mb-3" style="color: #2D3748;">Communities in Crisis</h5>
                            <p class="text-muted mb-0">Individuals reached with emergency food, water, shelter, and medical support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PROGRAMS THAT MAKE A DIFFERENCE -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%); color: white;">
                    <i class="bi bi-award me-2"></i>Active Programs
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Programs That Make a Difference</h2>
                <p class="lead text-muted">Comprehensive initiatives creating lasting change across communities</p>
            </div>

            <div class="row g-4">
                <!-- Education & Youth Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-mortarboard-fill text-white fs-3"></i>
                                </div>
                                <h4 class="fw-bold mb-0" style="color: #2D3748;">Education & Youth</h4>
                            </div>

                            <div class="mb-3 p-3 rounded" style="background: #f7fafc;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Scholarships Awarded</span>
                                    <span class="badge rounded-pill px-3" style="background: #6B46C1;">500+</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" style="width: 100%; background: #6B46C1;"></div>
                                </div>
                                <small class="text-muted mt-1 d-block">Annually</small>
                            </div>

                            <div class="p-3 rounded" style="background: #f7fafc;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Youth Enrolled</span>
                                    <span class="badge rounded-pill px-3" style="background: #805AD5;">1,000+</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" style="width: 85%; background: #805AD5;"></div>
                                </div>
                                <small class="text-muted mt-1 d-block">Vocational & leadership programs</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Faith & Wellbeing Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-heart-pulse-fill text-white fs-3"></i>
                                </div>
                                <h4 class="fw-bold mb-0" style="color: #2D3748;">Faith & Wellbeing</h4>
                            </div>

                            <div class="mb-3 p-3 rounded" style="background: #f7fafc;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Beneficiaries Served</span>
                                    <span class="badge rounded-pill px-3" style="background: #48BB78;">3,000+</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" style="width: 95%; background: #48BB78;"></div>
                                </div>
                                <small class="text-muted mt-1 d-block">Each year</small>
                            </div>

                            <ul class="list-unstyled small text-muted mb-0">
                                <li class="d-flex mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Counseling services</span>
                                </li>
                                <li class="d-flex mb-2">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Trauma support</span>
                                </li>
                                <li class="d-flex">
                                    <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                    <span>Spiritual guidance</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Sadaqah Jariyah Card -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="rounded-3 p-3 me-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                    <i class="bi bi-droplet-fill text-white fs-3"></i>
                                </div>
                                <h4 class="fw-bold mb-0" style="color: #2D3748;">Sadaqah Jariyah</h4>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <div class="text-center p-2 rounded" style="background: #f7fafc;">
                                        <div class="fs-4 fw-bold" style="color: #6B46C1;">25+</div>
                                        <small class="text-muted">Wells</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center p-2 rounded" style="background: #f7fafc;">
                                        <div class="fs-4 fw-bold" style="color: #48BB78;">10</div>
                                        <small class="text-muted">Mosques</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="text-center p-2 rounded" style="background: #f7fafc;">
                                        <div class="fs-4 fw-bold" style="color: #6B46C1;">12</div>
                                        <small class="text-muted">Centers</small>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info bg-opacity-10 border-0 mb-0">
                                <small><i class="bi bi-infinity me-2"></i>Providing ongoing support and eternal reward</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TRANSPARENCY & ACCOUNTABILITY -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #f7fafc 0%, #ffffff 100%);">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 90px; height: 90px; background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                            <i class="bi bi-shield-check text-white" style="font-size: 2.5rem;"></i>
                        </div>
                        <h2 class="display-6 fw-bold mb-3" style="color: #2D3748;">Transparency & Accountability</h2>
                        <p class="lead text-muted">Your trust is our amanah. We operate with complete transparency and the highest standards of accountability.</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start p-3 rounded hover-lift" style="background: white; cursor: pointer;">
                                <div class="rounded-circle p-3 me-3" style="background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-cash-stack text-white fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">100% Zakat Distribution</h5>
                                    <p class="text-muted small mb-0">Every penny of Zakat reaches those who deserve it — guaranteed</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-start p-3 rounded hover-lift" style="background: white; cursor: pointer;">
                                <div class="rounded-circle p-3 me-3" style="background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-graph-up-arrow text-white fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">95%+ Direct Impact</h5>
                                    <p class="text-muted small mb-0">Of donations reach direct beneficiaries — minimal overhead</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-start p-3 rounded hover-lift" style="background: white; cursor: pointer;">
                                <div class="rounded-circle p-3 me-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
                                    <i class="bi bi-file-text text-white fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Third-Party Audits</h5>
                                    <p class="text-muted small mb-0">Annual independent audits publicly available for review</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-start p-3 rounded hover-lift" style="background: white; cursor: pointer;">
                                <div class="rounded-circle p-3 me-3" style="background: linear-gradient(135deg, #48BB78 0%, #6B46C1 100%);">
                                    <i class="bi bi-bookmark-check text-white fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-2" style="color: #2D3748;">Shariah-Compliant</h5>
                                    <p class="text-muted small mb-0">All programs guided by Islamic principles and scholars</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- VOICES OF IMPACT -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-5">
                <span class="badge px-3 py-2 mb-3" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%); color: white;">
                    <i class="bi bi-chat-quote me-2"></i>Real Stories
                </span>
                <h2 class="display-5 fw-bold mb-3" style="color: #2D3748;">Voices of Impact</h2>
                <p class="lead text-muted">Hear from those whose lives have been transformed</p>
            </div>

            <div class="row g-4">
                <!-- Testimonial 1 -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex mb-4">
                                <i class="bi bi-quote text-primary" style="font-size: 4rem; opacity: 0.15; color: #6B46C1 !important;"></i>
                            </div>
                            <p class="fs-5 fst-italic mb-4" style="color: #2D3748;">"Your support gave me back my childhood."</p>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #6B46C1 0%, #805AD5 100%);">
                                    <i class="bi bi-person text-white fs-3"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: #2D3748;">Little Yusuf</div>
                                    <small class="text-muted">Orphan Support Program</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex mb-4">
                                <i class="bi bi-quote text-success" style="font-size: 4rem; opacity: 0.15; color: #48BB78 !important;"></i>
                            </div>
                            <p class="fs-5 fst-italic mb-4" style="color: #2D3748;">"I can now stand on my own and help others."</p>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px; background: linear-gradient(135deg, #48BB78 0%, #38A169 100%);">
                                    <i class="bi bi-person text-white fs-3"></i>
                                </div>
                                <div>
                                    <div class="fw-bold" style="color: #2D3748;">Aisha</div>
                                    <small class="text-muted">Widow Empowerment Program</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Impact Message -->
            <div class="text-center mt-5">
                <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f7fafc 0%, #ffffff 100%);">
                    <div class="card-body p-5">
                        <i class="bi bi-infinity fs-1 mb-3 d-block" style="color: #6B46C1;"></i>
                        <p class="lead mb-2" style="color: #2D3748;">Every life supported is a chain of mercy.</p>
                        <p class="fs-5 text-muted mb-0">Every contribution echoes in eternity. Together, we turn faith into action and compassion into lasting change.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FINAL CTA SECTION -->
<section class="py-5" style="background: linear-gradient(135deg, #6B46C1 0%, #48BB78 100%);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center text-white">
                <i class="bi bi-heart-fill fs-1 mb-4 d-block" style="opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mb-4">Be Part of Our Impact Story</h2>
                <p class="lead mb-4" style="opacity: 0.95;">Your generosity creates ripples of mercy that reach far beyond what numbers can measure. Join us in transforming lives, one soul at a time.</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center">
                    <a href="/donation" class="btn btn-light btn-lg px-5 shadow">
                        <i class="bi bi-gift me-2"></i>Donate Now
                    </a>
                    <a href="{{ route('contact.us') }}" class="btn btn-outline-light btn-lg px-5">
                        <i class="bi bi-envelope-heart me-2"></i>Get Involved
                    </a>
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
