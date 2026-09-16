<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    
    if(!empty($name) && !empty($email)) {
        // Simple update logic
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        if($stmt->execute([$name, $email, $user_id])) {
            $_SESSION['user_name'] = $name;
            $user_name = $name; // update local var
            $success = "Profile updated successfully.";
        } else {
            $error = "Failed to update profile.";
        }
        
        // Password update logic if provided
        if(!empty($current_password) && !empty($new_password)) {
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            if(password_verify($current_password, $user['password'])) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $updatePass = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updatePass->execute([$hashed, $user_id]);
                $success = "Profile and password updated successfully.";
            } else {
                $error = "Current password is incorrect.";
            }
        }
    }
}

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$currentUser = $stmt->fetch();
?>

<style>
.page-heading { margin-bottom: 36px; }
.page-heading h1 { font-size:2rem;font-weight:800;color:var(--text-color);letter-spacing:-0.5px;display:flex;align-items:center;gap:12px; }
.page-heading h1 .head-icon { width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#fff;box-shadow:0 4px 16px rgba(99,102,241,0.4); }
.page-heading p { color:var(--text-muted);font-size:0.93rem;margin-top:8px;padding-left:56px; }

/* ── Profile layout ──────────────────────────────────────────── */
.profile-grid {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 30px;
}

.profile-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.profile-password-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

/* ── Tablet ──────────────────────────────────────────────────── */
@media (max-width: 900px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }

    .profile-overview {
        text-align: center;
    }
}

/* ── Mobile ──────────────────────────────────────────────────── */
@media (max-width: 600px) {
    .page-heading h1 { font-size: 1.5rem; }
    .page-heading p  { padding-left: 0; margin-top: 10px; }

    .profile-form-grid,
    .profile-password-grid {
        grid-template-columns: 1fr;
    }

    .profile-grid {
        gap: 20px;
    }
}
</style>

<main class="main-content">
    <div class="page-heading">
        <h1><span class="head-icon" style="background:linear-gradient(135deg,#06b6d4,#3b82f6);"><i class="fas fa-user-circle"></i></span>My Profile</h1>
        <p>Manage your personal information and security settings.</p>
    </div>


    <div class="profile-grid">
        <!-- Profile Picture & Overview -->
        <div class="glass-panel profile-overview" style="padding: 30px; text-align: center; height: fit-content;">
            <div style="width: 120px; height: 120px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; margin: 0 auto 20px auto; border: 4px solid var(--card-bg); box-shadow: var(--shadow);">
                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
            </div>
            <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($currentUser['name']); ?></h3>
            <p style="opacity: 0.7; margin-bottom: 20px; font-size: 0.9rem;"><?php echo htmlspecialchars($currentUser['reg_number']); ?></p>
            
            <span style="background: rgba(59, 130, 246, 0.1); color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; border: 1px solid var(--primary-color);">
                Active Student
            </span>
            
            <div style="margin-top: 30px; text-align: left; padding-top: 20px; border-top: 1px solid var(--card-border);">
                <p style="margin-bottom: 10px; font-size: 0.9rem;"><i class="fas fa-envelope" style="width: 25px; color: var(--primary-color);"></i> <?php echo htmlspecialchars($currentUser['email']); ?></p>
                <p style="margin-bottom: 10px; font-size: 0.9rem;"><i class="fas fa-calendar-alt" style="width: 25px; color: var(--primary-color);"></i> Joined <?php echo date('M Y', strtotime($currentUser['created_at'])); ?></p>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="glass-panel" style="padding: 30px;">
            <h3 style="margin-bottom: 25px; border-bottom: 1px solid var(--card-border); padding-bottom: 15px;">Edit Details</h3>
            
            <?php if($error): ?>
                <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ef4444;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #10b981;">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form action="profile.php" method="POST">
                <div class="profile-form-grid">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">Full Name</label>
                        <input type="text" name="name" class="glass-input" value="<?php echo htmlspecialchars($currentUser['name']); ?>" required>
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">Registration Number (Read-only)</label>
                        <input type="text" class="glass-input" value="<?php echo htmlspecialchars($currentUser['reg_number']); ?>" readonly style="opacity: 0.6; cursor: not-allowed;">
                    </div>
                </div>
                
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">Email Address</label>
                    <input type="email" name="email" class="glass-input" value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                </div>

                <h3 style="margin-bottom: 25px; border-bottom: 1px solid var(--card-border); padding-bottom: 15px; margin-top: 40px;">Change Password</h3>
                <p style="font-size: 0.85rem; opacity: 0.7; margin-bottom: 15px;">Leave blank if you do not want to change your password.</p>
                
                <div class="profile-password-grid">
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">Current Password</label>
                        <input type="password" name="current_password" class="glass-input" placeholder="••••••••">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">New Password</label>
                        <input type="password" name="new_password" class="glass-input" placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="glass-btn">Save Changes</button>
            </form>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
