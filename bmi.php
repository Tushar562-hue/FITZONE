<?php include 'header.php'; ?>

<section class="bmi-page">
    <div class="bmi-hero">
        <span class="section-tag">Health Tool</span>
        <h1>BMI <span style="color:var(--red)">Calculator</span></h1>
        <p>Understand your body composition and take the first step towards better health</p>
    </div>

    <div class="container">
        <div style="max-width:960px; margin:0 auto; padding:60px 24px 80px;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; align-items:start;">

                <!-- Calculator Card -->
                <div class="bmi-calculator glass reveal" style="margin:0">
                    <h2>Calculate Your BMI</h2>

                    <div class="input-group">
                        <label for="height">Height (cm)</label>
                        <input type="number" id="height" placeholder="e.g. 170" min="50" max="250">
                    </div>

                    <div class="input-group">
                        <label for="weight">Weight (kg)</label>
                        <input type="number" id="weight" placeholder="e.g. 65" min="20" max="300">
                    </div>

                    <button class="btn btn-primary" onclick="calculateBMI()">
                        <i class="fas fa-calculator"></i> Calculate
                    </button>

                    <div id="result" class="bmi-result"></div>
                </div>

                <!-- Categories -->
                <div class="glass reveal" style="padding:36px; border-radius:12px; margin:0;" data-delay="100">
                    <h3 style="font-family:var(--font-head); font-size:1.3rem; font-weight:800; margin-bottom:20px;">BMI Categories</h3>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div class="bmi-category-card underweight" style="text-align:left; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <h4>Underweight</h4>
                                <p style="margin-top:2px;">May need to gain weight</p>
                            </div>
                            <strong>&lt;18.5</strong>
                        </div>
                        <div class="bmi-category-card normal" style="text-align:left; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <h4>Normal Weight</h4>
                                <p style="margin-top:2px;">Healthy range</p>
                            </div>
                            <strong>18.5–24.9</strong>
                        </div>
                        <div class="bmi-category-card overweight" style="text-align:left; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <h4>Overweight</h4>
                                <p style="margin-top:2px;">May need to lose weight</p>
                            </div>
                            <strong>25–29.9</strong>
                        </div>
                        <div class="bmi-category-card obese" style="text-align:left; display:flex; justify-content:space-between; align-items:center;">
                            <div>
                                <h4>Obese</h4>
                                <p style="margin-top:2px;">Consult a doctor</p>
                            </div>
                            <strong>30+</strong>
                        </div>
                    </div>

                    <div style="margin-top:28px; padding-top:24px; border-top:1px solid var(--border);">
                        <p style="font-size:0.82rem; color:var(--text-muted); line-height:1.65;">
                            <strong style="color:var(--text-muted);">Note:</strong> BMI is a general screening tool and does not account for muscle mass, bone density, or other individual factors. Always consult a healthcare professional for personalised advice.
                        </p>
                    </div>
                </div>
            </div>

            <!-- CTA -->
            <div class="glass reveal" style="margin-top:24px; padding:36px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap; border-color:var(--border-red);">
                <div>
                    <h3 style="font-family:var(--font-head); font-size:1.4rem; font-weight:800; margin-bottom:6px;">Want a personalised fitness plan?</h3>
                    <p style="color:var(--text-muted); font-size:0.9rem;">Our certified trainers create customised programmes based on your goals and body composition.</p>
                </div>
                <a href="contact.php" class="btn btn-primary" style="white-space:nowrap;">Talk to a Trainer</a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
