<?php
// ===============================================
// FitZone Gym - Login Page (Local + Production Ready)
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
 * Looks up a user by email in the users table.
 * Returns an assoc array (id, name, email, password) on success, or null if
 * no matching row exists or the lookup couldn't be performed.
 */
function fitzone_find_user_by_email(mysqli $conn, string $email): ?array
{
    try {
        $sql = 'SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1';
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            error_log('FitZone login lookup prepare failed: ' . $conn->error);
            return null;
        }

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    } catch (Throwable $e) {
        error_log('FitZone login lookup failed: ' . $e->getMessage());
        return null;
    }
}

$conn   = fitzone_get_db_connection();
$use_db = $conn !== null;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'error:Please fill in all fields.';
    } elseif ($use_db && $conn) {
        // Real account check against the users table
        $user = fitzone_find_user_by_email($conn, $email);

        if ($user === null) {
            $message = 'error:No account found with that email. Please register first.';
        } elseif (!password_verify($password, $user['password'])) {
            $message = 'error:Incorrect password. Please try again.';
        } else {
            $_SESSION['user']    = htmlspecialchars($user['name']);
            $_SESSION['user_id'] = (int) $user['id'];

            fitzone_write_log('login_logs.log', date('Y-m-d H:i:s') . " | Login: $email\n");

            header('Location: dashboard.php');
            exit();
        }
    } else {
        // Demo Mode (no database connection available): there is no real
        // account list to check against, so fall back to the original
        // demo behavior - any valid email + any password signs in.
        $_SESSION['user']    = ucfirst(explode('@', $email)[0]) ?: 'Member';
        $_SESSION['user_id'] = random_int(100, 999);

        fitzone_write_log('login_logs.log', date('Y-m-d H:i:s') . " | Login (demo): $email\n");

        header('Location: dashboard.php');
        exit();
    }
}
?>

<?php include 'header.php'; ?>

<section class="auth-page">
    <div class="auth-box glass" style="max-width:420px; margin:80px auto; padding:48px 36px; border-radius:16px;">
        <div style="text-align:center; margin-bottom:32px;">
            <div style="font-family:var(--font-display); font-size:2.2rem; letter-spacing:6px; color:var(--red); margin-bottom:12px;">FITZONE</div>
            <h2>Welcome Back</h2>
            <p class="auth-subtitle" style="color:var(--text-muted);">Sign in to continue your fitness journey</p>
        </div>

        <form method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="you@example.com" required 
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                       style="width:100%; padding:14px; border-radius:8px; border:1px solid var(--border); background:var(--bg);">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Your password" required 
                       style="width:100%; padding:14px; border-radius:8px; border:1px solid var(--border); background:var(--bg);">
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width:100%; padding:14px; margin-top:8px;">
                Sign In <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <?php if ($message): ?>
            <?php 
                list($type, $text) = explode(':', $message, 2); 
            ?>
            <div class="<?= $type === 'error' ? 'error-msg' : 'success-msg' ?>" style="margin-top:20px; padding:16px; border-radius:10px; text-align:center;">
                <?= htmlspecialchars($text) ?>
            </div>
        <?php endif; ?>

        <p style="text-align:center; margin-top:28px; font-size:0.9rem; color:var(--text-muted);">
            Don't have an account? <a href="register.php" style="color:var(--red);">Create one here</a>
        </p>

    </div>
</section>

<?php include 'footer.php'; ?>
