<?php
// ===============================================
// FitZone Gym - Register Page
// ===============================================

session_start();

/**
 * Attempts to open a database connection from db.php.
 * Returns a connected mysqli instance, or null if unavailable/unreachable.
 * Never throws - any failure here just means we fall back to demo mode.
 */
function fitzone_get_db_connection(): ?mysqli
{
    if (!file_exists(__DIR__ . '/db.php')) {
        return null;
    }

    try {
        // db.php is expected to define $conn as a mysqli instance
        include __DIR__ . '/db.php';

        if (!isset($conn) || !($conn instanceof mysqli)) {
            return null;
        }

        // mysqli_ping() was removed in PHP 8.4 - a lightweight query
        // is the modern, version-safe way to confirm the link is alive.
        $alive = @$conn->query('SELECT 1');
        if (!$alive) {
            return null;
        }

        return $conn;
    } catch (Throwable $e) {
        error_log('FitZone DB connection failed: ' . $e->getMessage());
        return null;
    }
}

/**
 * Appends a line to a log file in the same directory as this script.
 * Failures are caught and logged via error_log(), never surfaced to the user.
 */
function fitzone_write_log(string $filename, string $line): void
{
    try {
        $path = __DIR__ . '/' . $filename;
        @file_put_contents($path, $line, FILE_APPEND | LOCK_EX);
    } catch (Throwable $e) {
        error_log("FitZone log write failed ($filename): " . $e->getMessage());
    }
}

/**
 * Inserts a new user into the users table, if a DB connection is available.
 * Safe to call with $conn === null (no-op, demo mode).
 */
function fitzone_save_user(?mysqli $conn, string $name, string $email, string $password): void
{
    if ($conn === null) {
        return;
    }

    try {
        $sql = 'INSERT INTO users (name, email, password) VALUES (?, ?, ?)';
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            error_log('FitZone register prepare failed: ' . $conn->error);
            return;
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param('sss', $name, $email, $hashed);
        $stmt->execute();
        $stmt->close();
    } catch (Throwable $e) {
        error_log('FitZone register insert failed: ' . $e->getMessage());
    }
}

/**
 * Validates the registration form input.
 * Returns an array of human-readable error strings (empty if valid).
 */
function fitzone_validate_registration(string $name, string $email, string $password, string $confirmPassword): array
{
    $errors = [];

    if ($name === '') {
        $errors[] = 'Full name is required.';
    }
    if ($email === '') {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    return $errors;
}

$conn   = fitzone_get_db_connection();
$use_db = $conn !== null;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $errors = fitzone_validate_registration($name, $email, $password, $confirm_password);

    if (empty($errors)) {
        // Success - Demo Mode
        $_SESSION['user']    = htmlspecialchars($name);
        $_SESSION['user_id'] = random_int(100, 999);

        $message = 'success:Account created successfully!';

        $logEntry = sprintf(
            "%s | Registered: %s | %s\n",
            date('Y-m-d H:i:s'),
            $name,
            $email
        );
        fitzone_write_log('registrations.log', $logEntry);

        fitzone_save_user($conn, $name, $email, $password);

        // Auto redirect
        echo '<script>setTimeout(() => { window.location.href = "dashboard.php"; }, 1200);</script>';
    } else {
        $message = 'error:' . implode('<br>', $errors);
    }
}
?>

<?php include 'header.php'; ?>

<section class="auth-page">
    <div class="auth-box glass">
        <div class="text-center mb-8">
            <div class="logo-brand">FITZONE</div>
            <h2>Join FitZone</h2>
            <p class="auth-subtitle">Create your account and start your transformation</p>
        </div>

        <?php if ($message): 
            list($type, $text) = explode(':', $message, 2); ?>
            <div class="<?= $type === 'success' ? 'success-msg' : 'error-msg' ?>">
                <?= $text ?>
                <?php if ($type === 'success'): ?>
                    <br><a href="dashboard.php" style="color:var(--red); font-weight:600;">→ Go to Dashboard</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" id="registerForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe" required 
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" required 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" placeholder="Minimum 6 characters" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter your password" required>
            </div>

            <button type="submit" name="register" class="btn btn-primary w-full">
                Create Account <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <p class="text-center mt-6 text-muted">
            Already have an account? <a href="login.php" style="color:var(--red);">Sign in here</a>
        </p>
    </div>
</section>

<script>
// Live password confirmation feedback
const passwordInput = document.getElementById('password');
const confirmInput = document.getElementById('confirm_password');

if (confirmInput && passwordInput) {
    confirmInput.addEventListener('input', () => {
        if (confirmInput.value && passwordInput.value) {
            confirmInput.style.borderColor = (confirmInput.value === passwordInput.value) ? '#4ade80' : 'var(--red)';
        }
    });
}
</script>

<?php include 'footer.php'; ?>
