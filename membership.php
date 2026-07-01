<?php
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

function sendOwnerMail($subject, $body)
{
    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // CHANGE THESE
        $mail->Username   = 'madagunakitushar@gmail.com';
        $mail->Password   = 'nwyv wafp bqdx nmuz';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('madagunakitushar@gmail.com', 'FitZone Gym');
        $mail->addAddress('madagunakitushar@gmail.com');

        $mail->Subject = $subject;
        $mail->Body    = $body;

        return $mail->send();

    } catch (Exception $e) {
        error_log("Mail Error: " . $mail->ErrorInfo);
        return false;
    }
}

$msg = '';
$errorMsg = '';
$joinedPlan = '';

$validPlans = ['Basic', 'Premium', 'Elite'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join'])) {

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $plan  = trim($_POST['plan'] ?? '');

    if (
        empty($name) ||
        empty($email) ||
        empty($plan)
    ) {

        $errorMsg = 'Please fill all fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errorMsg = 'Please enter a valid email address.';

    } elseif (!in_array($plan, $validPlans, true)) {

        $errorMsg = 'Invalid membership plan selected.';

    } else {

        // Save in database
        if ($conn !== null) {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO memberships(name,email,plan)
                 VALUES(?,?,?)"
            );

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "sss",
                    $name,
                    $email,
                    $plan
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        // Save log
        $log = date('Y-m-d H:i:s') .
            " | Plan: $plan | Name: $name | Email: $email\n";

        file_put_contents(
            'membership_requests.log',
            $log,
            FILE_APPEND | LOCK_EX
        );

        // Email owner
        $body =
            "New Membership Request\n\n" .
            "Name: $name\n" .
            "Email: $email\n" .
            "Selected Plan: $plan";

        sendOwnerMail(
            'New Membership Request - FitZone',
            $body
        );

        $msg = 'success';
        $joinedPlan = $plan;
    }
}
?>


<?php include 'header.php'; ?>

<section class="membership-page">
    <div class="membership-hero">
        <span class="section-tag">Membership Plans</span>
        <h1>Choose Your <span style="color:var(--red)">Plan</span></h1>
        <p>Invest in yourself. Flexible plans. Cancel anytime.</p>
    </div>

    <div class="container">

        <?php if ($msg === 'success'): ?>
            <div class="success-msg" style="max-width:640px; margin:32px auto; text-align:center; padding:24px; border-radius:12px; background:rgba(74,222,128,0.15); border:1px solid #4ade80; color:#4ade80;">
                <i class="fas fa-check-circle fa-2x" style="margin-bottom:12px;"></i><br>
                <strong><?= htmlspecialchars($joinedPlan) ?> Plan</strong> request received successfully!<br>
                Our team will contact you within 24 hours.
            </div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="error-msg" style="max-width:640px; margin:32px auto; text-align:center; padding:20px; border-radius:12px; background:rgba(248,113,113,0.15); border:1px solid #f87171;">
                <?= htmlspecialchars($errorMsg) ?>
            </div>
        <?php endif; ?>

        <div class="pricing-grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(340px, 1fr)); gap:28px; margin:60px 0;">

            <!-- Basic -->
            <div class="pricing-card glass" style="border-radius:16px; overflow:hidden; transition:0.3s;">
                <div class="plan-header" style="padding:36px 28px 24px; text-align:center; background:var(--bg2);">
                    <h3>Basic</h3>
                    <h2 style="font-size:2.6rem; color:var(--red); margin:12px 0 8px;">₹999</h2>
                    <p style="color:var(--text-muted);">/ month</p>
                </div>
                <ul style="padding:28px; list-style:none; margin:0; background:var(--bg);">
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ 24/7 Access</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Basic Equipment</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ 2 Group Classes/mo</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ WiFi + Locker</li>
                    <li style="padding:11px 0; color:#666; opacity:0.6;">❌ Personal Training</li>
                    <li style="padding:11px 0; color:#666; opacity:0.6;">❌ Nutrition Plan</li>
                </ul>
                <div style="padding:28px;">
                    <form method="POST">
                        <input type="hidden" name="plan" value="Basic">
                        <input type="text" name="name" placeholder="Full Name" required 
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" 
                               style="width:100%; padding:14px; margin-bottom:12px; border-radius:8px; border:1px solid var(--border);">
                        <input type="email" name="email" placeholder="Email Address" required 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               style="width:100%; padding:14px; margin-bottom:20px; border-radius:8px; border:1px solid var(--border);">
                        <button type="submit" name="join" class="btn btn-outline" style="width:100%; padding:14px;">Join Basic</button>
                    </form>
                </div>
            </div>

            <!-- Premium (Popular) -->
            <div class="pricing-card glass popular" style="border-radius:16px; overflow:hidden; transform:scale(1.04); box-shadow:0 25px 50px -12px rgba(232,0,13,0.25); border:2px solid var(--red); position:relative;">
                <div style="position:absolute; top:-14px; left:50%; transform:translateX(-50%); background:var(--red); color:white; padding:6px 32px; border-radius:50px; font-weight:700; font-size:0.85rem;">MOST POPULAR</div>
                
                <div class="plan-header" style="padding:36px 28px 24px; text-align:center; background:var(--bg2);">
                    <h3>Premium</h3>
                    <h2 style="font-size:2.6rem; color:var(--red); margin:12px 0 8px;">₹1,499</h2>
                    <p style="color:var(--text-muted);">/ month</p>
                </div>
                <ul style="padding:28px; list-style:none; margin:0; background:var(--bg);">
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Everything in Basic</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Unlimited Classes</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ 4 PT Sessions/mo</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Nutrition Guidance</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Progress Tracking</li>
                    <li style="padding:11px 0; color:#666; opacity:0.6;">❌ Private Locker</li>
                </ul>
                <div style="padding:28px;">
                    <form method="POST">
                        <input type="hidden" name="plan" value="Premium">
                        <input type="text" name="name" placeholder="Full Name" required 
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" 
                               style="width:100%; padding:14px; margin-bottom:12px; border-radius:8px; border:1px solid var(--border);">
                        <input type="email" name="email" placeholder="Email Address" required 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               style="width:100%; padding:14px; margin-bottom:20px; border-radius:8px; border:1px solid var(--border);">
                        <button type="submit" name="join" class="btn btn-primary" style="width:100%; padding:14px;">Join Premium</button>
                    </form>
                </div>
            </div>

            <!-- Elite -->
            <div class="pricing-card glass" style="border-radius:16px; overflow:hidden; transition:0.3s;">
                <div class="plan-header" style="padding:36px 28px 24px; text-align:center; background:var(--bg2);">
                    <h3>Elite</h3>
                    <h2 style="font-size:2.6rem; color:var(--red); margin:12px 0 8px;">₹2,499</h2>
                    <p style="color:var(--text-muted);">/ month</p>
                </div>
                <ul style="padding:28px; list-style:none; margin:0; background:var(--bg);">
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Everything in Premium</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Unlimited PT</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Private Locker</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Recovery Zone</li>
                    <li style="padding:11px 0; border-bottom:1px solid var(--border);">✅ Monthly Analysis</li>
                    <li style="padding:11px 0;">✅ Priority Booking</li>
                </ul>
                <div style="padding:28px;">
                    <form method="POST">
                        <input type="hidden" name="plan" value="Elite">
                        <input type="text" name="name" placeholder="Full Name" required 
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" 
                               style="width:100%; padding:14px; margin-bottom:12px; border-radius:8px; border:1px solid var(--border);">
                        <input type="email" name="email" placeholder="Email Address" required 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                               style="width:100%; padding:14px; margin-bottom:20px; border-radius:8px; border:1px solid var(--border);">
                        <button type="submit" name="join" class="btn btn-outline" style="width:100%; padding:14px;">Join Elite</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="glass" style="max-width:700px; margin:60px auto; padding:48px 40px; text-align:center; border-radius:16px;">
            <h3 style="font-size:1.6rem; margin-bottom:16px;">💯 No Contracts • Cancel Anytime</h3>
            <p style="color:var(--text-muted); line-height:1.7;">Not satisfied? Get a full refund within first 7 days. Zero risk.</p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
