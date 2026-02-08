@extends('layout')

@section('title', 'Matchmaking')

@section('content')

<!-- Hero Section with Gradient Overlay -->
<section class="hero-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 0;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%%3E%3C/g%%3E%3C/svg%3E');"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="badge bg-white bg-opacity-25 text-white mb-3 px-3 py-2">
                    <i class="bi bi-heart-fill me-2"></i>Halal Matchmaking Service
                </div>
                <h1 class="display-4 fw-bold text-white mb-3">Find Your Perfect Match</h1>
                <p class="lead text-white mb-4" style="opacity: 0.95;">Building Halal unions rooted in faith, respect, and sincerity. A dignified matchmaking service that prioritizes character and long-term compatibility.</p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <div class="d-flex align-items-center text-white">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <span>Faith-Centered</span>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <span>Fully Supervised</span>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <span>100% Confidential</span>
                    </div>
                </div>
                <a href="{{ route('contact.us') }}" class="btn btn-light btn-lg px-4 py-3 shadow-sm">
                    <i class="bi bi-person-plus me-2"></i>Register Your Interest
                </a>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <div class="p-4">
                    <img src="{{ asset('images/home/matchmaking.jpeg') }}" class="img-fluid rounded-4 shadow-lg" alt="Matchmaking" style="max-height: 400px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-4" style="background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-people-fill fs-3 me-3"></i>
                    <div class="text-start">
                        <div class="fs-4 fw-bold">100+</div>
                        <small class="opacity-75">Successful Matches</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-shield-check fs-3 me-3"></i>
                    <div class="text-start">
                        <div class="fs-4 fw-bold">100%</div>
                        <small class="opacity-75">Privacy Protected</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-center">
                    <i class="bi bi-star-fill fs-3 me-3"></i>
                    <div class="text-start">
                        <div class="fs-4 fw-bold">Faith-First</div>
                        <small class="opacity-75">Approach</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container py-5">

    <!-- Our Approach -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Our Approach to Sacred Matchmaking</h2>
                <p class="lead text-muted">A bridge of hope and mercy, designed with care to help sincere individuals find righteous, compatible spouses</p>
            </div>
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f8f9ff 0%, #fff5f5 100%);">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex mb-3">
                        <i class="bi bi-heart-pulse text-primary fs-3 me-3"></i>
                        <div>
                            <p class="mb-0 fs-5">Our matchmaking service honors Allah, protects dignity, and nurtures strong, faith-centered families built on <strong>tranquility (sakeenah)</strong>, love, and mutual devotion. We focus on lasting compatibility over superficial attraction.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Features Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-book text-primary fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Faith-Centered</h5>
                    <p class="text-muted small mb-0">Deep alignment in iman and Islamic practice</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-shield-check text-success fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Fully Supervised</h5>
                    <p class="text-muted small mb-0">No private dating or unmoderated interactions</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-people text-info fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Family Involved</h5>
                    <p class="text-muted small mb-0">Guardian (wali) involvement respected</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm hover-lift">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-lock text-warning fs-2"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Confidential</h5>
                    <p class="text-muted small mb-0">Strict privacy - your trust is an amanah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- What We Look For -->
    <div class="row mb-5">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-list-check text-primary fs-3 me-3"></i>
                        <h4 class="fw-bold mb-0">What We Prioritize</h4>
                    </div>
                    <ul class="list-unstyled">
                        <li class="d-flex mb-3">
                            <i class="bi bi-chevron-right text-primary me-2 mt-1"></i>
                            <span><strong>Strength of faith (iman)</strong> and commitment to Islamic practice</span>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="bi bi-chevron-right text-primary me-2 mt-1"></i>
                            <span><strong>Shared values, character (akhlāq),</strong> and moral vision</span>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="bi bi-chevron-right text-primary me-2 mt-1"></i>
                            <span><strong>Life goals, family aspirations,</strong> and approach to deen and dunya</span>
                        </li>
                        <li class="d-flex">
                            <i class="bi bi-chevron-right text-primary me-2 mt-1"></i>
                            <span><strong>Emotional maturity, kindness,</strong> and capacity for mutual respect</span>
                        </li>
                    </ul>
                    <div class="alert alert-info bg-opacity-10 border-0 mt-3">
                        <small><i class="bi bi-info-circle me-2"></i>All interactions follow Islamic adab to protect dignity at every stage.</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-person-badge text-success fs-3 me-3"></i>
                        <h4 class="fw-bold mb-0">How to Register</h4>
                    </div>
                    <p class="mb-3">To register or discuss suitability, please <a href="{{ route('contact.us') }}" class="text-decoration-none fw-bold">contact us</a>. We use separate, respectful processes for brothers and sisters.</p>

                    <div class="bg-light rounded p-3 mb-3">
                        <h6 class="fw-bold mb-2"><i class="bi bi-file-text me-2"></i>Required Information:</h6>
                        <div class="row g-2 small">
                            <div class="col-6">
                                <i class="bi bi-check2 text-success me-1"></i>Age & Location
                            </div>
                            <div class="col-6">
                                <i class="bi bi-check2 text-success me-1"></i>Faith Practice
                            </div>
                            <div class="col-6">
                                <i class="bi bi-check2 text-success me-1"></i>Education
                            </div>
                            <div class="col-6">
                                <i class="bi bi-check2 text-success me-1"></i>Family Background
                            </div>
                            <div class="col-6">
                                <i class="bi bi-check2 text-success me-1"></i>Desired Qualities
                            </div>
                            <div class="col-6">
                                <i class="bi bi-check2 text-success me-1"></i>Consent Notice
                            </div>
                        </div>
                    </div>

                    <div class="text-center pt-3">
                        <a href="{{ route('contact.us') }}" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-envelope me-2"></i>Get Started Today
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- The Process -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-4">
                <h3 class="fw-bold">Our Matching Process</h3>
                <p class="text-muted">Simple, transparent, and faith-focused</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-4 fw-bold">1</span>
                        </div>
                        <h5 class="fw-bold">Profile Review</h5>
                        <p class="text-muted small">Our trained team carefully reviews each profile</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-4 fw-bold">2</span>
                        </div>
                        <h5 class="fw-bold">Compatibility Check</h5>
                        <p class="text-muted small">Assessment prioritizing deen and shared values</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-4 fw-bold">3</span>
                        </div>
                        <h5 class="fw-bold">Introduction</h5>
                        <p class="text-muted small">Respectful, supervised introductions via family channels</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fs-4 fw-bold">4</span>
                        </div>
                        <h5 class="fw-bold">Ongoing Support</h5>
                        <p class="text-muted small">Family involvement and guidance throughout</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guidelines & Ethics -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #fff9f0 0%, #fff 100%);">
                <div class="card-body p-4 p-md-5">
                    <h4 class="fw-bold mb-4 text-center">
                        <i class="bi bi-compass text-warning me-2"></i>Our Guidelines & Ethics
                    </h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-heart-fill text-danger me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Pure Intentions</h6>
                                    <small class="text-muted">Seeking marriage for Allah's pleasure</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-shield-fill-check text-success me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Fully Supervised</h6>
                                    <small class="text-muted">No private dating or unmoderated chats</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-people-fill text-primary me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Guardian Involvement</h6>
                                    <small class="text-muted">Wali participation respected</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <i class="bi bi-lock-fill text-warning me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Strict Confidentiality</h6>
                                    <small class="text-muted">Nothing shared without consent</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex">
                                <i class="bi bi-x-circle-fill text-danger me-3 mt-1"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Zero Tolerance</h6>
                                    <small class="text-muted">For pressure, disrespect, or inappropriate behavior</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Stories -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="text-center mb-4">
                <h3 class="fw-bold">Success Stories</h3>
                <p class="text-muted">Alhamdulillah for those who found their match</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex mb-3">
                                <i class="bi bi-quote text-primary" style="font-size: 3rem; opacity: 0.2;"></i>
                            </div>
                            <p class="fst-italic mb-3">"Alhamdulillah, after years of dua and patience, RMFF connected me with my husband through their respectful, faith-centered process. Our home is now filled with peace and barakah."</p>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Anonymous Sister</div>
                                    <small class="text-muted">Married 2023</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex mb-3">
                                <i class="bi bi-quote text-success" style="font-size: 3rem; opacity: 0.2;"></i>
                            </div>
                            <p class="fst-italic mb-3">"The process was respectful, dignified, and faith-focused every step of the way. We met through RMFF and now have a beautiful family. May Allah bless this work."</p>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-success"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Brother A.</div>
                                    <small class="text-muted">Married 2022</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Privacy & Final CTA -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-5 text-center text-white">
                    <i class="bi bi-shield-lock-fill fs-1 mb-3 d-block"></i>
                    <h4 class="fw-bold mb-3">Your Privacy is Our Amanah</h4>
                    <p class="mb-4">All information is strictly confidential, used only for matchmaking purposes, stored securely with encryption, and deleted upon request. We take the trust you place in us seriously.</p>
                    <a href="{{ route('contact.us') }}" class="btn btn-light btn-lg px-5">
                        <i class="bi bi-envelope-heart me-2"></i>Begin Your Journey Today
                    </a>
                    <p class="small mt-3 mb-0 opacity-75">Join our community of sincere believers seeking righteous companionship</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add custom styles for hover effects -->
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
