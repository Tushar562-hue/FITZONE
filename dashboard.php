<?php
// ===============================================
// FitZone Gym - Dashboard Page (Clean & Fixed)
// ===============================================

session_start();

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['user'] ?? 'Member');

// Optional DB include (for future features)
$use_db = false;
$conn = null;
if (file_exists('db.php')) {
    try {
        include 'db.php';
        if ($conn && mysqli_ping($conn)) {
            $use_db = true;
        }
    } catch (Exception $e) {
        $use_db = false;
    }
}
?>

<?php include 'header.php'; ?>

<section class="dashboard-page">
    <div class="container">
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:40px; padding-bottom:32px; border-bottom:1px solid var(--border);">
            <div>
                <p style="font-family:var(--font-head); font-size:0.8rem; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:var(--red); margin-bottom:6px;">Member Dashboard</p>
                <h2 style="font-family:var(--font-head); font-size:2.2rem; font-weight:800; line-height:1.1;">Welcome back, <?= $username ?> 👋</h2>
                <p style="color:var(--text-muted); margin-top:6px;">Here's your fitness overview.</p>
            </div>
            <a href="logout.php" class="btn btn-outline">
                <i class="fas fa-sign-out-alt"></i> Sign Out
            </a>
        </div>

        <div class="dashboard-grid">
            <div class="dash-card glass reveal">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <div style="width:44px;height:44px;border-radius:8px;background:rgba(232,0,13,0.1);border:1px solid var(--border-red);display:flex;align-items:center;justify-content:center;color:var(--red);font-size:1rem;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Your Progress</h3>
                </div>
                <p style="font-size:0.9rem; color:var(--text-muted); line-height:1.7;">Keep pushing! Track your workouts and celebrate every milestone. Consistency is the key to transformation.</p>
            </div>

            <div class="dash-card glass reveal" data-delay="80">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <div style="width:44px;height:44px;border-radius:8px;background:rgba(232,0,13,0.1);border:1px solid var(--border-red);display:flex;align-items:center;justify-content:center;color:var(--red);font-size:1rem;">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Current Plan</h3>
                </div>
                <p style="font-size:1.2rem; font-family:var(--font-head); font-weight:700; color:var(--red); margin-bottom:6px;">Premium Member</p>
                <p style="font-size:0.85rem; color:var(--text-muted);">Unlimited classes, 4 PT sessions / month, nutrition guidance &amp; progress tracking.</p>
            </div>

            <div class="dash-card glass reveal" data-delay="160">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <div style="width:44px;height:44px;border-radius:8px;background:rgba(232,0,13,0.1);border:1px solid var(--border-red);display:flex;align-items:center;justify-content:center;color:var(--red);font-size:1rem;">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <h3>Quick Actions</h3>
                </div>
                <div style="display:flex; flex-direction:column; gap:10px; margin-top:4px;">
                    <a href="bmi.php" class="btn btn-outline" style="font-size:0.82rem; padding:9px 16px;">
                        <i class="fas fa-calculator"></i> BMI Calculator
                    </a>
                    <a href="trainers.php" class="btn btn-outline" style="font-size:0.82rem; padding:9px 16px;">
                        <i class="fas fa-user-tie"></i> Book a Trainer
                    </a>
                    <a href="contact.php" class="btn btn-outline" style="font-size:0.82rem; padding:9px 16px;">
                        <i class="fas fa-envelope"></i> Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>