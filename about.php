<?php include 'header.php'; ?>

<section class="about-page">
    <div class="about-hero">
        <span class="section-tag">Est. 2020</span>
        <h1>About <span style="color:var(--red)">FitZone</span> Gym</h1>
        <p>Building Stronger Bodies &amp; Stronger Communities Since 2020</p>
    </div>

    <div class="container">
        <!-- Our Story -->
        <div class="about-section glass" style="border-radius:12px; margin:60px auto;">
            <div class="about-grid">
                <div class="about-text">
                    <span class="section-tag">Our Story</span>
                    <h2 class="section-title">From a Small Space<br>to <span style="color:var(--red)">Something Big</span></h2>
                    <p>Founded in 2020 in Pune during challenging times, FitZone started with a simple yet powerful vision: to create more than just a gym — a sanctuary where people transform not only their bodies but their entire lives.</p>
                    <p>From a modest 2,000 sq.ft space to a premium 15,000 sq.ft fitness facility, our journey has been fueled by unwavering dedication, an incredible community, and thousands of real success stories.</p>
                    <div style="margin-top:28px; display:flex; gap:12px; flex-wrap:wrap;">
                        <a href="membership.php" class="btn btn-primary">Join the Community</a>
                        <a href="contact.php" class="btn btn-outline">Contact Us</a>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=800"
                         alt="FitZone Gym Interior"
                         onerror="this.src='https://via.placeholder.com/600x400/1a1a2e/ff4757?text=FitZone+Gym'">
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-strip reveal" style="border-radius:12px; margin-bottom:24px;">
            <div class="stat-item">
                <div class="stat-num" data-target="1200" data-suffix="+">1200+</div>
                <div class="stat-label">Members Trained</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-target="12" data-suffix="+">12+</div>
                <div class="stat-label">Expert Trainers</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-target="15000" data-suffix=" sqft">15000 sqft</div>
                <div class="stat-label">Facility Size</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-target="5">5</div>
                <div class="stat-label">Years Strong</div>
            </div>
        </div>

        <!-- Mission & Vision -->
        <div class="mission-vision" style="margin-bottom:80px;">
            <div class="mission-card glass reveal">
                <div class="mission-icon">🎯</div>
                <h3>Our Mission</h3>
                <p>To empower individuals of all ages and fitness levels to achieve their personal health and wellness goals in a supportive, inclusive, and professional environment that fosters long-term success and confidence.</p>
            </div>
            <div class="mission-card glass reveal" data-delay="120">
                <div class="mission-icon">🌟</div>
                <h3>Our Vision</h3>
                <p>To become Maharashtra's most trusted fitness brand — recognised not just for exceptional results, but for building a vibrant community where every member feels valued, motivated, and inspired to live their strongest life.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
