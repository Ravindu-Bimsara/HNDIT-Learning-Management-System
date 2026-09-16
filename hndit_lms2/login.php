<?php
session_start();
require_once 'config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['name'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: student/dashboard.php");
            }
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to HNDIT LMS — Higher National Diploma in Information Technology, ATI Kegalle.">
    <title>Login — HNDIT LMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/theme.js"></script>
</head>
<body class="auth-page">
    <button type="button" id="theme-toggle" class="theme-toggle-btn theme-toggle-floating" aria-label="Switch theme" title="Switch theme">
        <i class="fas fa-sun"></i>
    </button>
    <div class="auth-container-fullscreen">
        <div class="auth-split">

            <div class="auth-brand-panel">
                <a href="index.php" class="auth-brand-logo" style="color:#fff;text-decoration:none;">
                    <i class="fas fa-graduation-cap"></i> HNDIT LMS
                </a>
                <h2>Your Learning Journey Starts Here</h2>
                <p>Access course materials, submit assignments, and track your academic progress — all in one place.</p>
                <ul class="auth-feature-list">
                    <li><i class="fas fa-book-open"></i> Course materials by semester</li>
                    <li><i class="fas fa-tasks"></i> Assignment submissions</li>
                    <li><i class="fas fa-chart-line"></i> Results & GPA tracking</li>
                    <li><i class="fas fa-bullhorn"></i> Real-time announcements</li>
                </ul>
            </div>

            <div class="auth-form-panel">
                <div class="auth-card-inner">
                    <a href="index.php" class="auth-back-btn" id="btn-back-to-landing" title="Back to home" style="position:static;display:inline-flex;margin-bottom:20px;">
                        <i class="fas fa-arrow-left"></i>
                    </a>

                    <h1 class="form-card-title">Welcome Back</h1>
                    <p class="auth-subtitle">Sign in to your HNDIT LMS account</p>

                    <?php if ($error): ?>
                    <div class="auth-alert auth-alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="form-group" style="margin-bottom:18px;">
                            <label for="email">Email Address</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-envelope field-icon"></i>
                                <input type="email" id="email" name="email" class="glass-input"
                                       required autocomplete="email" placeholder="your@email.com">
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom:24px;">
                            <label for="password">Password</label>
                            <div class="input-icon-wrap password-wrap">
                                <i class="fas fa-lock field-icon"></i>
                                <input type="password" id="password" name="password" class="glass-input"
                                       required autocomplete="current-password" placeholder="••••••••">
                                <button type="button" class="password-toggle" aria-label="Show password" data-target="password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="glass-btn" style="width:100%;padding:13px;">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </button>
                    </form>

                    <div class="auth-links-row">
                        <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
                        <a href="register.php" class="register-link">Register Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script>
    document.querySelectorAll('.password-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
    </script>
</body>
</html>
