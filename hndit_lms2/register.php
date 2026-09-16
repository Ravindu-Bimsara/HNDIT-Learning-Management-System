<?php
session_start();
require_once 'config/db.php';
require_once 'config/validation.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $reg_number       = trim($_POST['reg_number'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate registration using our secure helper function
    $validation = validate_student_registration($name, $email, $reg_number, $password, $confirm_password, $pdo);

    if (!$validation['status']) {
        $error = $validation['error'];
    } else {
        // Hashing password securely using bcrypt
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert query to register student
        $ins = $pdo->prepare("INSERT INTO users (name, email, password, reg_number, role) VALUES (?, ?, ?, ?, 'student')");
        if ($ins->execute([$name, $email, $hashed, $reg_number])) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create a new student account on the HNDIT LMS portal.">
    <title>Register — HNDIT LMS</title>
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
                <h2>Join the HNDIT Community</h2>
                <p>Create your student account and get instant access to all learning resources at ATI Kegalle.</p>
                <ul class="auth-feature-list">
                    <li><i class="fas fa-check"></i> SLIATE-accredited program</li>
                    <li><i class="fas fa-check"></i> 4-semester curriculum</li>
                    <li><i class="fas fa-check"></i> Free portal access</li>
                    <li><i class="fas fa-check"></i> Assignment submissions</li>
                    <li><i class="fas fa-check"></i> Real-time announcements</li>
                </ul>
            </div>

            <div class="auth-form-panel">
                <div class="auth-card-inner">
                    <a href="login.php" class="auth-back-btn" title="Back to login" style="position:static;display:inline-flex;margin-bottom:20px;">
                        <i class="fas fa-arrow-left"></i>
                    </a>

                    <h1 class="form-card-title">Create Account</h1>
                    <p class="auth-subtitle">Register as an HNDIT student</p>

                    <?php if ($error): ?>
                    <div class="auth-alert auth-alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                    <div class="auth-alert auth-alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($success); ?>
                            <a href="login.php" style="color:var(--primary-color);font-weight:600;"> Go to Login →</a>
                        </span>
                    </div>
                    <?php else: ?>

                    <form action="register.php" method="POST">
                        <div class="form-group" style="margin-bottom:14px;">
                            <label for="name">Full Name</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-user field-icon"></i>
                                <input type="text" id="name" name="name" class="glass-input"
                                       required autocomplete="name" placeholder="Ravindu Bimsara"
                                       pattern="^[a-zA-Z\s.]+$" title="Only letters, spaces, and dots are allowed. Minimum 3 characters."
                                       minlength="3"
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-grid-2" style="margin-bottom:14px;">
                            <div class="form-group">
                                <label for="reg_number">Reg. Number</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-id-card field-icon"></i>
                                    <input type="text" id="reg_number" name="reg_number" class="glass-input"
                                           required autocomplete="off" placeholder="KEG/IT/2324/F/00"
                                           pattern="^[a-zA-Z]{3,4}/IT/\d{2,4}/[FP]/\d{1,4}$" 
                                           title="Format must be like: KEG/IT/2324/F/01"
                                           value="<?php echo htmlspecialchars($_POST['reg_number'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-envelope field-icon"></i>
                                    <input type="email" id="email" name="email" class="glass-input"
                                           required autocomplete="email" placeholder="Ravindu@example.com"
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-grid-2" style="margin-bottom:24px;">
                            <div class="form-group">
                                <label for="password">Password</label>
                                <div class="input-icon-wrap password-wrap">
                                    <i class="fas fa-lock field-icon"></i>
                                    <input type="password" id="password" name="password" class="glass-input"
                                           required autocomplete="new-password" placeholder="Min. 6 chars">
                                    <button type="button" class="password-toggle" aria-label="Show password" data-target="password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <div class="input-icon-wrap password-wrap">
                                    <i class="fas fa-lock field-icon"></i>
                                    <input type="password" id="confirm_password" name="confirm_password" class="glass-input"
                                           required autocomplete="new-password" placeholder="••••••••">
                                    <button type="button" class="password-toggle" aria-label="Show password" data-target="confirm_password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="glass-btn" style="width:100%;padding:13px;">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                    </form>

                    <?php endif; ?>

                    <div class="auth-footer-link">
                        Already have an account? <a href="login.php">Login here</a>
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
