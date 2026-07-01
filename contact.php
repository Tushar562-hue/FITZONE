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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = 'error';
    } else {
        if ($conn !== null) {
            $stmt = mysqli_prepare($conn, "INSERT INTO contacts(name,email,message) VALUES(?,?,?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }
        }

        $log = date('Y-m-d H:i:s') . " | Name: $name | Email: $email | Message: $message\n";
        file_put_contents('contact_requests.log', $log, FILE_APPEND | LOCK_EX);

        $body = "New Contact Form Submission\n\nName: $name\nEmail: $email\n\nMessage:\n$message";
        sendOwnerMail('New Contact Request - FitZone', $body);

        $msg = 'success';
    }
}
?>

<?php include 'header.php'; ?>

<section class="contact-page">
    <div class="contact-hero">
        <span class="section-tag">Get In Touch</span>
        <h1>Let's <span style="color:var(--red)">Talk</span></h1>
        <p>Questions, bookings, or just want to say hi — we're here for you</p>
    </div>

    <div class="container">
        <div class="contact-content">

            <!-- Contact Form -->
            <div class="contact-form glass reveal">
                <h2>Send Us a Message</h2>

                <?php if ($msg === "success"): ?>
                    <div class="success-msg" style="margin-bottom:24px; padding:20px; border-radius:12px; background:rgba(74,222,128,0.15); border:1px solid #4ade80; color:#4ade80;">
                        <i class="fas fa-check-circle"></i> 
                        Thank you! Your message has been received. We'll get back to you within 24 hours.
                    </div>
                <?php elseif ($msg === "error"): ?>
                    <div class="error-msg" style="margin-bottom:24px; padding:20px; border-radius:12px; background:rgba(248,113,113,0.15); border:1px solid #f87171;">
                        <i class="fas fa-exclamation-circle"></i> 
                        Please fill all fields correctly.
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" id="userName" placeholder="John Doe" required 
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="john@example.com" required 
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" placeholder="How can we help you?" rows="6" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" name="send" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info glass reveal" data-delay="100">
                <h2>Visit Us</h2>

                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Address</h4>
                        <p>Plot No. 45, Near Mumbai–Pune Highway<br>Khopoli, Maharashtra 410203</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Call Us</h4>
                        <p><a href="tel:+919876543210">+91 98765 43210</a><br>
                           <a href="tel:+918765432109">+91 87654 32109</a></p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fab fa-whatsapp" style="color:#25D366;"></i>
                    <div>
                        <h4>WhatsApp</h4>
                        <p><a href="https://wa.me/919209155642?text=Hi%20FitZone%2C%20I%27m%20interested%20in%20joining%20the%20gym." 
                              target="_blank" style="color:#25D366; font-weight:600;">
                            Chat with us on WhatsApp
                        </a></p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p><a href="mailto:info@fitzonegym.com">info@fitzonegym.com</a><br>
                           <a href="mailto:support@fitzonegym.com">support@fitzonegym.com</a></p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Monday – Sunday<br>6:00 AM – 10:00 PM</p>
                    </div>
                </div>

                <!-- Google Maps -->
                <div style="margin-top:32px; border-radius:12px; overflow:hidden; border:1px solid var(--border);">
                    <iframe width="100%" height="300" style="border:0;" loading="lazy" allowfullscreen 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3774.123456789012!2d73.12345678901234!3d18.76543210987654!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTjCsDQ1JzU1LjUiTiA3M8KwMDcnMzQuMiJF!5e0!3m2!1sen!2sin!4v1720000000000">
                    </iframe>
                </div>

                <div style="margin-top:28px; padding-top:24px; border-top:1px solid var(--border);">
                    <h4 style="font-family:var(--font-head); font-size:0.8rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-dim);">Follow Us</h4>
                    <div style="display:flex; gap:12px; margin-top:12px;">
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/919209155642?text=Hi%20FitZone%2C%20I%27m%20interested%20in%20joining%20the%20gym." 
   target="_blank"
   style="position:fixed; bottom:30px; right:30px; background:#25D366; color:white; width:60px; height:60px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:28px; box-shadow:0 4px 20px rgba(37,211,102,0.4); z-index:999; transition:all 0.3s;"
   onmouseover="this.style.transform='scale(1.1)'"
   onmouseout="this.style.transform='scale(1)'">
    <i class="fab fa-whatsapp"></i>
</a>

<?php include 'footer.php'; ?>