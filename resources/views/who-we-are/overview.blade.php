@extends('layout')

@section('title', 'Who We Are')

@section('content')

<style>
    /* Hero Banner - Full width */
    .who-hero-banner {
        background: linear-gradient(135deg, #6f42c1, #20c997);
        min-height: 50vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 60px 20px;
    }

    .who-hero-banner::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 0;
    }

    .who-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: #fff;
        max-width: 900px;
    }

    .who-hero-content h1 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1.3;
    }

    .who-hero-content .tagline {
        font-size: 26px;
        color: #20c997;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .who-hero-content .lead {
        font-size: 18px;
        color: #f0f8ff;
        margin: 0;
        font-weight: 500;
    }

    /* Main Introduction Section */
    .who-intro-section {
        background: linear-gradient(90deg, #f0fdf4, #f0f4f8);
        padding: 60px 30px;
        border-radius: 16px;
        margin: 60px 0;
        border-left: 5px solid #20c997;
    }

    .who-intro-section h2 {
        font-size: 32px;
        font-weight: 700;
        color: #20c997;
        margin-bottom: 30px;
        text-align: center;
    }

    .who-intro-section .org-name {
        font-size: 28px;
        font-weight: 700;
        color: #1a202c;
        text-align: center;
        margin-bottom: 10px;
    }

    .who-intro-section p {
        font-size: 17px;
        line-height: 1.9;
        color: #333;
        margin-bottom: 20px;
        text-align: justify;
    }

    .who-intro-section .section-text {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }

    /* Highlights/Features Section */
    .who-highlights {
        margin: 80px 0;
    }

    .who-highlights h3 {
        font-size: 28px;
        font-weight: 700;
        color: #6f42c1;
        margin-bottom: 40px;
        text-align: center;
        border-bottom: 3px solid #20c997;
        padding-bottom: 20px;
    }

    .highlight-item {
        display: flex;
        gap: 25px;
        align-items: flex-start;
        margin-bottom: 50px;
    }

    .highlight-item:nth-child(even) {
        flex-direction: row-reverse;
    }

    .highlight-icon {
        font-size: 48px;
        color: #20c997;
        flex-shrink: 0;
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(32, 201, 151, 0.1);
        border-radius: 12px;
    }

    .highlight-content h4 {
        font-size: 20px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 12px;
    }

    .highlight-content p {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    /* Images Grid Section */
    .who-images-section {
        margin: 80px 0;
    }

    .who-images-section h3 {
        font-size: 28px;
        font-weight: 700;
        color: #6f42c1;
        margin-bottom: 40px;
        text-align: center;
        border-bottom: 3px solid #20c997;
        padding-bottom: 20px;
    }

    .who-image-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .who-image-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        transition: all 0.35s ease;
        height: 350px;
    }

    .who-image-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .who-image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .who-image-card:hover img {
        transform: scale(1.08);
    }

    .who-image-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0));
        color: #fff;
        padding: 30px 20px 20px;
        z-index: 2;
    }

    .who-image-title {
        font-size: 18px;
        font-weight: 700;
    }

    /* Call to Action Section */
    .who-cta {
        background: linear-gradient(135deg, #6f42c1, #20c997);
        color: #fff;
        padding: 60px 30px;
        border-radius: 16px;
        text-align: center;
        margin: 80px 0;
    }

    .who-cta h2 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .who-cta p {
        font-size: 18px;
        line-height: 1.8;
        margin-bottom: 30px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .who-cta .btn-cta {
        background: #fff;
        color: #6f42c1;
        padding: 14px 40px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .who-cta .btn-cta:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    @media (max-width: 768px) {
        .who-hero-content h1 {
            font-size: 36px;
        }

        .who-hero-content .tagline {
            font-size: 22px;
        }

        .who-hero-content .lead {
            font-size: 16px;
        }

        .who-intro-section, .who-cta {
            padding: 40px 20px;
            margin: 40px 0;
        }

        .who-intro-section h2 {
            font-size: 26px;
        }

        .highlight-item {
            flex-direction: column !important;
            gap: 15px;
        }

        .who-image-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .who-image-card {
            height: 280px;
        }
    }

    @media (max-width: 480px) {
        .who-hero-banner {
            min-height: 35vh;
            padding: 40px 15px;
        }

        .who-hero-content h1 {
            font-size: 24px;
        }

        .who-hero-content .tagline {
            font-size: 18px;
        }

        .who-intro-section, .who-cta {
            padding: 30px 15px;
            margin: 30px 0;
        }

        .who-image-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .who-image-card {
            height: 250px;
        }
    }
</style>

<!-- HERO BANNER -->
<section class="who-hero-banner">
    <div class="who-hero-content">
        <h1>WHO WE ARE</h1>
        <p class="tagline">Faith in Action. Mercy in Motion.</p>
        <p class="lead">Renewed Muslim Faith Foundation (RMFF)</p>
    </div>
</section>

<!-- MAIN CONTAINER -->
<div class="container">

    <!-- INTRODUCTION SECTION -->
    <div class="who-intro-section">
        <div class="section-text">
            <h2 class="org-name">Renewed Muslim Faith Foundation (RMFF)</h2>

            <p>
                Renewed Muslim Faith Foundation (RMFF) is a heartfelt, faith-driven humanitarian and community development organization, deeply committed to serving the most vulnerable individuals and families with boundless compassion, unwavering dignity, profound integrity, and genuine love rooted in the timeless teachings of Islam.
            </p>

            <p>
                With hearts full of sincere devotion to Allah (SWT), RMFF transforms every act of charitable giving into life-changing, measurable impact addressing aching physical needs, soothing emotional wounds, and nurturing spiritual strength. We reach out to heal broken lives and revive weary hearts, ensuring no one suffers alone, forgotten, or without hope.
            </p>
        </div>
    </div>

    <!-- HIGHLIGHTS SECTION -->
    <div class="who-highlights">
        <h3>Our Work Brings Tender Mercy to Those in Deepest Pain</h3>

        <div class="highlight-item">
            <div class="highlight-icon">📚</div>
            <div class="highlight-content">
                <h4>Essential Educational Support</h4>
                <p>Providing out-of-school support to eager children denied education, equipping them with books, school supplies, skills, and renewed dreams for a brighter future.</p>
            </div>
        </div>

        <div class="highlight-item">
            <div class="highlight-icon">💪</div>
            <div class="highlight-content">
                <h4>Widow Empowerment</h4>
                <p>Empowering widows with dignity-restoring opportunities through skills training, sustainable income support, emotional care, and community belonging so they rise strong, independent, and cherished once more.</p>
            </div>
        </div>

        <div class="highlight-item">
            <div class="highlight-icon">❤️</div>
            <div class="highlight-content">
                <h4>Orphan Care & Support</h4>
                <p>Sheltering and uplifting orphans with loving protection, nutritious care, joyful companionship, and heartfelt guidance to grow into confident, faithful individuals who know they are valued and never truly alone.</p>
            </div>
        </div>

        <div class="highlight-item">
            <div class="highlight-icon">📖</div>
            <div class="highlight-content">
                <h4>Quranic Education</h4>
                <p>Offering inspiring Quran classes in nurturing environments, where young hearts memorize the words of Allah, find inner peace, build moral character, and light up their souls with the eternal beauty of the Quran.</p>
            </div>
        </div>

        <div class="highlight-item">
            <div class="highlight-icon">🕌</div>
            <div class="highlight-content">
                <h4>Sacred Community Spaces</h4>
                <p>Building and sustaining mosques and madrasahs as sacred beacons of worship, learning, unity, and hope places where communities gather in prayer, children thirst for knowledge, and the call to faith echoes as a source of comfort and strength for generations.</p>
            </div>
        </div>
    </div>

    <!-- IMAGES SECTION -->
    <div class="who-images-section">
        <h3>Witnessing Impact in Our Communities</h3>

        <div class="who-image-grid">
            <div class="who-image-card">
                <img src="{{ asset('images/who-we-are/reading.jpeg') }}" alt="Education Programs">
                <div class="who-image-overlay">
                    <div class="who-image-title">Education & Skills</div>
                </div>
            </div>

            <div class="who-image-card">
                <img src="{{ asset('images/who-we-are/children.jpeg') }}" alt="Community Care">
                <div class="who-image-overlay">
                    <div class="who-image-title">Community Support</div>
                </div>
            </div>

            <div class="who-image-card">
                <img src="{{ asset('images/who-we-are/women.jpeg') }}" alt="Humanitarian Aid">
                <div class="who-image-overlay">
                    <div class="who-image-title">Humanitarian Relief</div>
                </div>
            </div>

            <div class="who-image-card">
                <img src="{{ asset('images/who-we-are/me.jpeg') }}" alt="Spiritual Growth">
                <div class="who-image-overlay">
                    <div class="who-image-title">Spiritual Guidance</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA SECTION -->
    <div class="who-cta">
        <h2>Join Us in This Sacred Mission</h2>
        <p>Be part of a movement that brings real change to real lives. Your support transforms hope into reality, compassion into action, and faith into measurable, lasting impact.</p>
        <a href="/donation" class="btn-cta">Support Our Work</a>
    </div>

</div>

@endsection
