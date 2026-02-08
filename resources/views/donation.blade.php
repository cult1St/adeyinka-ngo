@extends('layout')

@section('title', 'Donate')

@section('content')
<style>
    /* Hero Banner - Full width */
    .hero-banner {
        background: linear-gradient(135deg, #6f42c1, #20c997);
        min-height: 50vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 60px 20px;
    }

    .hero-banner::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.35);
        z-index: 0;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: #fff;
        max-width: 900px;
    }

    .hero-content h1 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .hero-content .lead {
        font-size: 24px;
        color: #f0f8ff;
        margin: 0;
        font-weight: 600;
    }

    /* Donation Page Container Sections */
    .donation-intro {
        background: linear-gradient(90deg, #f0fdf4, #f0f4f8);
        padding: 60px 30px;
        border-radius: 16px;
        margin: 50px 0;
        border-left: 5px solid #20c997;
    }

    .donation-intro h2 {
        font-size: 32px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 20px;
        text-align: center;
    }

    .donation-intro p {
        font-size: 18px;
        line-height: 1.8;
        color: #333;
        margin-bottom: 20px;
    }

    .hadith-quote {
        background: rgba(32, 201, 151, 0.08);
        border-left: 4px solid #20c997;
        padding: 20px;
        margin: 30px 0;
        border-radius: 8px;
        font-size: 18px;
        font-style: italic;
        color: #2d3748;
    }

    /* Impact Sections with Images */
    .impact-section-donation {
        margin: 80px 0;
        padding: 40px 0;
    }

    .impact-text {
        line-height: 1.9;
        color: #333;
    }

    .impact-text h3 {
        font-size: 26px;
        font-weight: 700;
        color: #6f42c1;
        margin-bottom: 20px;
        border-bottom: 3px solid #20c997;
        padding-bottom: 15px;
    }

    .impact-text ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .impact-text li {
        margin: 15px 0;
        padding-left: 30px;
        position: relative;
        font-size: 16px;
    }

    .impact-text li::before {
        content: "🤲";
        position: absolute;
        left: 0;
    }

    .impact-image {
        width: 100%;
        height: 400px;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        object-fit: cover;
    }

    /* Ways to Give Section */
    .ways-to-give {
        background: linear-gradient(135deg, #f0fdf4 0%, #f0f4f8 100%);
        padding: 60px 30px;
        border-radius: 16px;
        margin: 80px 0;
        border-top: 5px solid #20c997;
    }

    .ways-to-give h2 {
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        color: #1a202c;
        margin-bottom: 15px;
    }

    .ways-subtitle {
        text-align: center;
        font-size: 18px;
        color: #555;
        margin-bottom: 50px;
    }

    .giving-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.35s ease;
        border: 2px solid #f0f0f0;
        height: 100%;
        margin-bottom: 30px;
    }

    .giving-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.15);
        border-color: #20c997;
        background: rgba(32, 201, 151, 0.02);
    }

    .giving-card h4 {
        font-size: 20px;
        font-weight: 700;
        color: #6f42c1;
        margin-bottom: 12px;
    }

    .giving-card p {
        font-size: 15px;
        line-height: 1.7;
        color: #555;
        margin-bottom: 15px;
    }

    .giving-card .btn {
        display: inline-block;
        background: #6f42c1;
        color: #fff;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .giving-card .btn:hover {
        background: #5d36b4;
        transform: translateX(5px);
    }

    /* Bank Details Section */
    .bank-details-section {
        background: linear-gradient(135deg, #f0fdf4, #f0f4f8);
        padding: 60px 30px;
        border-radius: 16px;
        margin: 80px 0;
        border: 2px solid #20c997;
    }

    .bank-details-section h2 {
        font-size: 32px;
        font-weight: 700;
        color: #1a202c;
        text-align: center;
        margin-bottom: 40px;
    }

    .bank-detail-item {
        background: #ffffff;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border-left: 4px solid #20c997;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .bank-detail-item .label {
        font-weight: 700;
        color: #20c997;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .bank-detail-item .value {
        font-size: 16px;
        color: #1a202c;
        font-weight: 600;
    }

    /* Testimonials Section */
    .testimonials {
        background: linear-gradient(135deg, #6f42c1, #20c997);
        color: #fff;
        padding: 60px 30px;
        border-radius: 16px;
        margin: 80px 0;
    }

    .testimonials h2 {
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 50px;
    }

    .testimonial-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 30px;
        height: 100%;
    }

    .testimonial-card p {
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .testimonial-author {
        font-weight: 700;
        font-size: 16px;
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Transparency Section */
    .transparency {
        background: #f8f9fa;
        padding: 60px 30px;
        border-radius: 16px;
        margin: 80px 0;
    }

    .transparency h2 {
        font-size: 32px;
        font-weight: 700;
        color: #1a202c;
        text-align: center;
        margin-bottom: 50px;
    }

    .transparency-item {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        height: 100%;
    }

    .transparency-item h4 {
        font-size: 18px;
        font-weight: 700;
        color: #6f42c1;
        margin-bottom: 12px;
    }

    .transparency-item p {
        font-size: 15px;
        line-height: 1.7;
        color: #555;
    }

    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #20c997, #6f42c1);
        color: #fff;
        padding: 60px 30px;
        border-radius: 16px;
        text-align: center;
        margin: 80px 0;
    }

    .cta-section h2 {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .cta-section p {
        font-size: 18px;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .cta-section .btn-donate {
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

    .cta-section .btn-donate:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    /* Help Section */
    .help-section {
        background: #fff3e0;
        padding: 40px 30px;
        border-radius: 12px;
        border-left: 4px solid #ff9800;
        margin: 50px 0;
    }

    .help-section h3 {
        color: #1a202c;
        font-size: 22px;
        margin-bottom: 15px;
    }

    .help-section p {
        color: #555;
        line-height: 1.8;
        margin: 10px 0;
    }

    .help-section a {
        color: #6f42c1;
        font-weight: 700;
    }

    /* Final Word */
    .final-word {
        background: linear-gradient(90deg, #ffffff, #f0f4f8);
        padding: 50px 30px;
        border-radius: 12px;
        text-align: center;
        margin: 50px 0;
    }

    .final-word h3 {
        font-size: 24px;
        font-weight: 700;
        color: #6f42c1;
        margin-bottom: 20px;
    }

    .final-word p {
        font-size: 16px;
        line-height: 1.8;
        color: #333;
    }

    .final-word .quran-verse {
        font-style: italic;
        color: #555;
        margin: 20px 0;
        padding: 15px;
        background: rgba(111, 66, 193, 0.08);
        border-radius: 8px;
    }

    @media(max-width: 768px) {
        .hero-content h1 {
            font-size: 36px;
        }

        .hero-content .lead {
            font-size: 18px;
        }

        .donation-intro, .ways-to-give, .bank-details-section, .transparency, .cta-section, .final-word {
            padding: 40px 20px;
            margin: 40px 0;
        }

        .impact-text h3 {
            font-size: 22px;
        }

        .impact-image {
            height: 300px;
            margin-top: 30px;
        }
    }

    @media(max-width: 480px) {
        .hero-banner {
            min-height: 35vh;
        }

        .hero-content h1 {
            font-size: 24px;
        }

        .hero-content .lead {
            font-size: 16px;
        }

        .donation-intro, .ways-to-give, .bank-details-section, .transparency, .cta-section, .final-word {
            padding: 30px 15px;
            margin: 30px 0;
        }

        .impact-text h3 {
            font-size: 20px;
        }
    }
</style>

<!-- HERO BANNER - Full Width -->
<section class="hero-banner">
    <div class="hero-content">
        <h1>Donate, Transform, and Witness Your Impact</h1>
        <p class="lead">🤲 Donate: Turn Your Faith Into Someone's Future</p>
    </div>
</section>

<!-- MAIN CONTAINER -->
<div class="container">

    <!-- DONATION INTRO -->
    <div class="donation-intro">
        <div class="hadith-quote">
            "The believer's shade on the Day of Resurrection will be his charity." (Hadith of the Prophet Muhammad ﷺ)
        </div>

        <p>Your donation is never just money — it is a sacred act of worship, a quiet dua answered, a lifeline extended in Allah's name. With every pound or naira you give through Renewed Muslim Faith Foundation (RMFF), you become the hands of mercy reaching across our communities:</p>
    </div>

    <!-- IMPACT SECTION 1 with IMAGE -->
    <div class="row align-items-center impact-section-donation">
        <div class="col-lg-6">
            <div class="impact-text">
                <h3>Orphans Finding Warmth & Care</h3>
                <ul>
                    <li>A warm blanket wrapping a shivering orphan in the cold nights of Maiduguri, easing fear and bringing comfort to a tiny heart.</li>
                    <li>A beautiful Qur'an placed gently in the hands of a new Muslim or eager learner, igniting a soul with the light of guidance and eternal peace.</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="{{ asset('images/donation/children.jpeg') }}" alt="Children with Quran" class="impact-image">
        </div>
    </div>

    <!-- IMPACT SECTION 2 with IMAGE -->
    <div class="row align-items-center impact-section-donation">
        <div class="col-lg-6 order-lg-2">
            <div class="impact-text">
                <h3>Healing & Hope Through Medicine</h3>
                <ul>
                    <li>Life-saving medicine delivered to a desperate mother in Borno, restoring breath, health, and hope to a family clinging to faith amid hardship.</li>
                    <li>A scholarship empowering a bright young mind from Maiduguri to become a future doctor, teacher, or leader for our Ummah — planting seeds of knowledge that bear fruit for generations.</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6 order-lg-1">
            <img src="{{ asset('images/donation/treat.jpeg') }}" alt="Medical Care" class="impact-image">
        </div>
    </div>

    <!-- IMPACT SECTION 3 with IMAGE -->
    <div class="row align-items-center impact-section-donation">
        <div class="col-lg-6">
            <div class="impact-text">
                <h3>Pure Water: Life-Giving Wells</h3>
                <ul>
                    <li>A deep water well flowing clean water in a parched community in Borno, quenching thirst, preventing disease, and becoming sadaqah jariyah that continues rewarding you long after this life.</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <img src="{{ asset('images/donation/help.jpeg') }}" alt="Water Well" class="impact-image">
        </div>
    </div>

    <!-- WAYS TO GIVE SECTION -->
    <div class="ways-to-give">
        <h2>Ways to Give That Match Your Heart's Capacity</h2>
        <p class="ways-subtitle">We make giving easy, secure, and deeply meaningful — tailored to your intention and means:</p>

        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>💳 Online Donations</h4>
                    <p>Secure, instant, fully trackable. Dedicate your gift in honor of a loved one, in memory of the departed, or simply for Allah's pleasure.</p>
                    <a href="#bank-details" class="btn">CLICK TO DONATE NOW</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>💎 Cryptocurrency</h4>
                    <p>Bitcoin, Ethereum, and major cryptos accepted. Shariah-approved pathways for modern wealth to become eternal reward.</p>
                    <a href="#bank-details" class="btn">DONATE CRYPTO HERE</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>📅 Monthly Giving</h4>
                    <p>Become a Sustainer of Hope with continuous barakah. £20/month can feed a child nourishing meals for 30 days.</p>
                    <a href="#bank-details" class="btn">BECOME A MONTHLY LIFELINE</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>📦 In-Kind Donations</h4>
                    <p>Books for eager learners, warm clothing for the vulnerable, medical supplies for healing, educational materials.</p>
                    <a href="#bank-details" class="btn">LEARN MORE</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>👨‍👩‍👧 Sponsor a Life</h4>
                    <p>Orphans, water wells, widows' business grants, emergency food packs, and more — choose your impact.</p>
                    <a href="#bank-details" class="btn">SPONSOR NOW</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>🏢 Corporate Partnerships</h4>
                    <p>Fulfill Zakat obligations, launch CSR initiatives, or enable employee matching — unite your team in reward.</p>
                    <a href="#bank-details" class="btn">PARTNER WITH US</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>💝 Legacy Giving</h4>
                    <p>Include RMFF in your will, donate property, or establish enduring Sadaqah Jariyah projects.</p>
                    <a href="#bank-details" class="btn">PLAN LEGACY</a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="giving-card">
                    <h4>🎓 Education Sponsorship</h4>
                    <p>Transform futures through education. Support scholarship programs for deserving students in Maiduguri and Borno.</p>
                    <a href="#bank-details" class="btn">SPONSOR STUDENT</a>
                </div>
            </div>
        </div>
    </div>

    <!-- BANK DETAILS SECTION -->
    <div class="bank-details-section" id="bank-details">
        <h2>Bank Transfer Details</h2>
        <p style="text-align: center; margin-bottom: 40px; font-size: 16px; color: #555;">
            Transfer your donation directly using the following bank account information:
        </p>

        <div class="row">
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">Account Name</div>
                    <div class="value">Renewed Muslim Faith Foundation</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">Account Number</div>
                    <div class="value">0013741243</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">Bank Name</div>
                    <div class="value">TAJ Bank Limited</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">Branch</div>
                    <div class="value">Ketu, Lagos, Nigeria</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">Bank Country</div>
                    <div class="value">Nigeria</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">SWIFT/BIC Code (11 characters)</div>
                    <div class="value">TAJJNGLAXXX</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bank-detail-item">
                    <div class="label">SWIFT/BIC Code (8 characters)</div>
                    <div class="value">TAJJNGLA</div>
                </div>
            </div>
        </div>
    </div>

    <!-- IMPACT IMAGE SECTION -->
    <div class="row align-items-center impact-section-donation">
        <div class="col-lg-6 order-lg-2">
            <div class="impact-text">
                <h3>See Your Impact in Action</h3>
                <p>Here are touching visuals that capture the profound impact of your generosity in our local communities — orphans finding warmth, children embracing the Qur'an with joy, mothers receiving healing care, and families gathering around life-giving wells in Borno and Maiduguri:</p>
            </div>
        </div>
        <div class="col-lg-6 order-lg-1">
            <img src="{{ asset("images/donation/hungry.jpeg") }}" alt="Community Impact" class="impact-image">
        </div>
    </div>

    <!-- TRANSPARENCY SECTION -->
    <div class="transparency">
        <h2>🔒 Our Promise of Transparency</h2>
        <p style="text-align: center; margin-bottom: 40px; color: #555;">We hold every gift as a sacred amanah:</p>

        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="transparency-item">
                    <h4>100% Zakat Distribution</h4>
                    <p>No administrative deductions from zakatable funds.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="transparency-item">
                    <h4>GPS Tracking & Confirmations</h4>
                    <p>See exactly where and how your donation reaches hearts in Maiduguri, Borno, and beyond with photo/video proof.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="transparency-item">
                    <h4>Monthly Reports & Audits</h4>
                    <p>Full accountability with annual third-party audits you can trust.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="transparency-item">
                    <h4>Islamic Scholar Oversight</h4>
                    <p>Respected Islamic Scholars ensure every step aligns with Shariah and sincerity.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- TESTIMONIALS SECTION -->
    <div class="testimonials">
        <h2>Real Voices: What Your Donation Creates</h2>

        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <p>"Your donation saved my baby. He is breathing stronger now — Allah answered my desperate dua through your generous hands. May He shade you on the Day when no shade exists but His."</p>
                    <div class="testimonial-author">— Umm Khadijah, Borno</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <p>"Your sponsorship gave me books, a uniform, and hope. Someone's faith in me paid off — now I study with joy, dreaming of serving the Ummah. JazakAllah khair."</p>
                    <div class="testimonial-author">— Brother Yusuf, Maiduguri</div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="testimonial-card">
                    <p>"This well changed everything for our community. Clean water means our children are healthy, our women don't walk for hours anymore. You gave us dignity. May Allah bless you abundantly."</p>
                    <div class="testimonial-author">— Hajia Amina, Borno</div>
                </div>
            </div>
        </div>

        <p style="text-align: center; margin-top: 40px; font-size: 16px;">These are not distant stories — they are living testimonies of mercy multiplied through your trust right here in our communities.</p>
    </div>

    <!-- CTA SECTION -->
    <div class="cta-section">
        <h2>Answer the Call Today</h2>
        <p>🟢 Your gift changes lives immediately — feeding, healing, teaching, sustaining, and drawing Allah's pleasure.</p>
        <a href="#bank-details" class="btn-donate">DONATE NOW WITH ONE CLICK</a>
    </div>

    <!-- HELP SECTION -->
    <div class="help-section">
        <h3>Need Help Donating?</h3>
        <p>For Zakat calculations, stocks/property donations, flexible payment plans, or corporate matching — our team is ready to assist with care and clarity.</p>
        <p><strong>Call/WhatsApp:</strong> <a href="tel:+2348067806277">+234 806 780 6277</a></p>
    </div>

    <!-- FINAL WORD -->
    <div class="final-word">
        <h3>This Is Your Opportunity</h3>
        <p class="hadith-quote">"Save yourself from Hellfire even with half a date." (Hadith of the Prophet ﷺ)</p>
        <p><strong>Give now. Give what you can. Give with a pure heart seeking only Allah's pleasure.</strong></p>
        <p class="quran-verse">"Those who spend their wealth in the way of Allah… their reward is with their Lord, and there will be no fear concerning them, nor will they grieve." (Surah Al-Baqarah 2:262)</p>
        <p><strong>Your mercy awaits — let it flow today.</strong></p>
        <p style="margin-top: 20px; font-weight: 700; color: #6f42c1;">May Allah accept it, multiply it beyond measure, and make it a shade for you on the Day of Judgment. Ameen. 🌿</p>
    </div>

</div>

@endsection
