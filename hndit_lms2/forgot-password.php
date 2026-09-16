<?php
session_start();
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $success = 'If an account exists with that email, a reset link has been sent.';
    } else {
        $error = 'Please enter a valid email address.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Reset your HNDIT LMS account password.">
    <title>Reset Password — HNDIT LMS</title>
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
                <h2>Password Recovery</h2>
                <p>Don't worry — we'll help you get back into your account quickly and securely.</p>
                <ul class="auth-feature-list">
                    <li><i class="fas fa-shield-alt"></i> Secure reset process</li>
                    <li><i class="fas fa-envelope"></i> Link sent to your email</li>
                    <li><i class="fas fa-clock"></i> Link expires in 24 hours</li>
                </ul>
            </div>

            <div class="auth-form-panel">
                <div class="auth-card-inner">
                    <a href="login.php" class="auth-back-btn" title="Back to login" style="position:static;display:inline-flex;margin-bottom:20px;">
                        <i class="fas fa-arrow-left"></i>
                    </a>

                    <h1 class="form-card-title">Reset Password</h1>
                    <p class="auth-subtitle">Enter your registered email address</p>

                    <?php if ($error): ?>
                    <div class="auth-alert auth-alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                    <div class="auth-alert auth-alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                    <a href="login.php" class="glass-btn" style="width:100%;padding:13px;margin-top:8px;">
                        <i class="fas fa-sign-in-alt"></i> Back to Login
                    </a>
                    <?php else: ?>
                    <form action="forgot-password.php" method="POST">
                        <div class="form-group" style="margin-bottom:22px;">
                            <label for="email">Email Address</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-envelope field-icon"></i>
                                <input type="email" id="email" name="email" class="glass-input"
                                       required autocomplete="email" placeholder="your@email.com">
                            </div>
                        </div>
                        <button type="submit" class="glass-btn" style="width:100%;padding:13px;">
                            <i class="fas fa-paper-plane"></i> Send Reset Link
                        </button>
                    </form>
                    <?php endif; ?>

                    <div class="auth-footer-link">
                        Remember your password? <a href="login.php">Login here</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
