<?php include 'header.php'; ?>

<section class="gallery-page">

    <div class="gallery-hero">
        <span class="section-tag">Our Gallery</span>
        <h1>Strength in <span style="color:var(--red)">Every Frame</span></h1>
        <p>Capturing moments of strength, sweat, and transformation</p>
    </div>

    <div class="container">

        <!-- Filters -->
        <div class="gallery-filters">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="workout">Workout</button>
            <button class="filter-btn" data-filter="yoga">Yoga</button>
            <button class="filter-btn" data-filter="cardio">Cardio</button>
            <button class="filter-btn" data-filter="strength">Strength</button>
        </div>

        <!-- Gallery Grid -->
        <div class="gallery-grid" id="galleryGrid">

            <!-- Workout -->
            <div class="gallery-item" data-category="workout">
                <img src="https://images.pexels.com/photos/841130/pexels-photo-841130.jpeg" alt="Workout">
                <div class="gallery-overlay">
                    <h4>Workout</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <div class="gallery-item" data-category="workout">
                <img src="https://images.pexels.com/photos/1552242/pexels-photo-1552242.jpeg" alt="Workout">
                <div class="gallery-overlay">
                    <h4>Workout</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <!-- Yoga -->
            <div class="gallery-item" data-category="yoga">
                <img src="https://images.pexels.com/photos/3822622/pexels-photo-3822622.jpeg" alt="Yoga">
                <div class="gallery-overlay">
                    <h4>Yoga</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <div class="gallery-item" data-category="yoga">
                <img src="https://images.pexels.com/photos/1812964/pexels-photo-1812964.jpeg" alt="Yoga">
                <div class="gallery-overlay">
                    <h4>Yoga</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <!-- Cardio -->
            <div class="gallery-item" data-category="cardio">
                <img src="https://images.pexels.com/photos/3768916/pexels-photo-3768916.jpeg" alt="Cardio">
                <div class="gallery-overlay">
                    <h4>Cardio</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <div class="gallery-item" data-category="cardio">
                <img src="https://images.pexels.com/photos/28080/pexels-photo.jpg" alt="Cardio">
                <div class="gallery-overlay">
                    <h4>Cardio</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <!-- Strength -->
            <div class="gallery-item" data-category="strength">
                <img src="https://images.pexels.com/photos/949129/pexels-photo-949129.jpeg" alt="Strength Training">
                <div class="gallery-overlay">
                    <h4>Strength</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <div class="gallery-item" data-category="strength">
                <img src="https://images.pexels.com/photos/2261485/pexels-photo-2261485.jpeg" alt="Weight Training">
                <div class="gallery-overlay">
                    <h4>Strength</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <div class="gallery-item" data-category="strength">
                <img src="https://images.pexels.com/photos/1431282/pexels-photo-1431282.jpeg" alt="Gym Strength">
                <div class="gallery-overlay">
                    <h4>Strength</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

            <div class="gallery-item" data-category="strength">
                <img src="https://images.pexels.com/photos/416778/pexels-photo-416778.jpeg" alt="Power Training">
                <div class="gallery-overlay">
                    <h4>Strength</h4>
                    <p>FitZone Gym</p>
                </div>
            </div>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>