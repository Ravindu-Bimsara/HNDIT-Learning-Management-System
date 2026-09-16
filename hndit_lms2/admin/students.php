<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$message = '';
$error   = '';

// ── ADD ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $name       = trim($_POST['name']       ?? '');
    $email      = trim($_POST['email']      ?? '');
    $reg_number = trim($_POST['reg_number'] ?? '');
    $password   = $_POST['password']        ?? '';
    $role       = trim($_POST['role']       ?? 'student');

    if (!empty($name) && !empty($email) && !empty($reg_number) && !empty($password)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email=? OR reg_number=? LIMIT 1");
        $check->execute([$email, $reg_number]);
        if ($check->fetch()) {
            $error = 'Email or Registration Number already exists.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, reg_number, role) VALUES (?,?,?,?,?)");
            if ($stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $reg_number, $role]))
                $message = 'User added successfully.';
            else $error = 'Failed to add user.';
        }
    } else $error = 'All fields are required.';
}

// ── EDIT ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_student'])) {
    $id         = (int)($_POST['edit_id']   ?? 0);
    $name       = trim($_POST['name']       ?? '');
    $email      = trim($_POST['email']      ?? '');
    $reg_number = trim($_POST['reg_number'] ?? '');
    $password   = trim($_POST['password']   ?? '');
    $role       = trim($_POST['role']       ?? 'student');

    if ($id > 0 && !empty($name) && !empty($email) && !empty($reg_number)) {
        // Check duplicates excluding current user
        $check = $pdo->prepare("SELECT id FROM users WHERE (email=? OR reg_number=?) AND id != ? LIMIT 1");
        $check->execute([$email, $reg_number, $id]);
        if ($check->fetch()) {
            $error = 'Email or Registration Number already used by another account.';
        } else {
            if (!empty($password)) {
                // Update with new password
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, reg_number=?, password=?, role=? WHERE id=?");
                $ok = $stmt->execute([$name, $email, $reg_number, password_hash($password, PASSWORD_DEFAULT), $role, $id]);
            } else {
                // Keep existing password
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, reg_number=?, role=? WHERE id=?");
                $ok = $stmt->execute([$name, $email, $reg_number, $role, $id]);
            }
            if ($ok) {
                if ($id === (int)$_SESSION['user_id']) {
                    $_SESSION['user_role'] = $role;
                    $_SESSION['user_name'] = $name;
                }
                $message = 'User updated successfully.';
            }
            else $error = 'Failed to update user.';
        }
    } else $error = 'Name, email and registration number are required.';
}

// ── DELETE ────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id === (int)$_SESSION['user_id']) {
        $error = 'You cannot delete your own account.';
    } else {
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        $message = 'User deleted.';
    }
}

$allStudents = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
$adminCount   = 0;
$studentCountTab = 0;
foreach ($allStudents as $r) {
    if ($r['role'] === 'admin') $adminCount++; else $studentCountTab++;
}
?>

<style>
.edit-overlay{display:none;position:fixed;inset:0;background:rgba(5,10,25,.88);backdrop-filter:blur(10px);z-index:3000;align-items:center;justify-content:center;padding:20px;}
.edit-overlay.open{display:flex;}
.edit-modal{width:100%;max-width:520px;background:#0d1528;border:1px solid rgba(255,255,255,.09);border-radius:22px;overflow:hidden;animation:mIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes mIn{from{opacity:0;transform:translateY(18px) scale(.97)}to{opacity:1;transform:none}}
.edit-modal-head{padding:18px 22px 15px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;}
.edit-modal-head h3{margin:0;font-size:1.05rem;font-weight:700;display:flex;align-items:center;gap:9px;}
.edit-modal-body{padding:20px 22px 22px;max-height:80vh;overflow-y:auto;}
.mclose{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:rgba(255,255,255,.7);font-size:.82rem;transition:all .2s;}
.mclose:hover{background:rgba(239,68,68,.15);color:#f87171;border-color:rgba(239,68,68,.3);transform:rotate(90deg);}
.fg{margin-bottom:15px;}
.fg label{display:block;margin-bottom:7px;font-size:.85rem;font-weight:600;}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-bottom:15px;}
.pw-hint{font-size:.76rem;color:var(--text-muted);margin-top:5px;}

/* ── RESPONSIVE PATCH ─────────────────────────────── */
.resp-grid-1-2 { display:grid; grid-template-columns:1fr 2fr; gap:26px; align-items:start; min-width:0; }
.resp-grid-1-2 > * { min-width: 0; }
@media (max-width: 768px) {
    .resp-grid-1-2 { grid-template-columns: 1fr !important; gap: 16px !important; }
    .frow, .form-row { grid-template-columns: 1fr !important; }
    .admin-table { font-size: 0.78rem; }
    .edit-overlay { padding: 10px !important; }
    .edit-modal   { max-width: 100% !important; border-radius: 14px !important; }
    #role-tabs { -webkit-overflow-scrolling: touch; }
    .role-tab { padding: 10px 14px; font-size: 0.8rem; }
}
@media (max-width: 480px) {
    .page-content { padding: 10px !important; }
    .glass-panel  { padding: 12px !important; }
    h3 { font-size: 0.9rem !important; }
}

/* ── TABS (style matched to materials.php) ─────────── */
#role-tabs { display:flex; gap:0; border-bottom:1px solid var(--card-border); overflow-x:auto; }
.role-tab { padding:12px 20px; border:none; background:transparent; color:rgba(255,255,255,.45); border-bottom:2px solid transparent; font-weight:700; font-size:.85rem; cursor:pointer; white-space:nowrap; transition:all .2s; display:flex; align-items:center; gap:7px; font-family:'Outfit',sans-serif; }
.role-tab .count { background:rgba(6,182,212,.15); color:#22d3ee; padding:1px 7px; border-radius:10px; font-size:.72rem; }
</style>

<main class="main-content">
    <?php $pageIcon='fas fa-users'; $pageTitle='User Management'; $pageDesc='Manage student and administrator accounts.'; include 'topbar.php'; ?>
    <div class="page-content">
    <?php if ($message): ?>
    <div style="background:rgba(16,185,129,.1);color:#10b981;padding:13px 18px;border-radius:10px;margin-bottom:18px;border:1px solid rgba(16,185,129,.3);display:flex;align-items:center;gap:8px;">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div style="background:rgba(239,68,68,.1);color:#f87171;padding:13px 18px;border-radius:10px;margin-bottom:18px;border:1px solid rgba(239,68,68,.3);display:flex;align-items:center;gap:8px;">
        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>

    <div class="resp-grid-1-2">

        <!-- ADD FORM -->
        <div class="glass-panel" style="padding:24px;">
            <h3 style="margin-bottom:18px;border-bottom:1px solid var(--card-border);padding-bottom:13px;font-size:1rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-user-plus" style="color:#06b6d4;"></i> Add User
            </h3>
            <form action="students.php" method="POST">
                <input type="hidden" name="add_student" value="1">
                <div class="fg">
                    <label>Full Name *</label>
                    <input type="text" name="name" class="glass-input" required placeholder="User full name">
                </div>
                <div class="fg">
                    <label>Registration Number *</label>
                    <input type="text" name="reg_number" class="glass-input" required placeholder="e.g. STU-2024-001 or ADMIN-002">
                </div>
                <div class="fg">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="glass-input" required placeholder="user@example.com">
                </div>
                <div class="fg">
                    <label>Role *</label>
                    <select name="role" class="glass-input" required>
                        <option value="student">Student</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="fg">
                    <label>Password *</label>
                    <input type="password" name="password" class="glass-input" required placeholder="Set initial password">
                </div>
                <button type="submit" style="width:100%;background:linear-gradient(135deg,#06b6d4,#3b82f6);border:none;padding:12px;font-size:.92rem;font-weight:700;border-radius:11px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fas fa-user-plus"></i> Add User
                </button>
            </form>
        </div>

        <!-- LIST -->
        <div>
            <div class="glass-panel" style="padding:16px 20px;margin-bottom:18px;">
                <input type="text" id="student-search" class="glass-input" placeholder="Search by name, email or Reg No…" oninput="filterStudents()">
            </div>
            <div class="glass-panel" style="padding:0;overflow:hidden;">
                <div style="padding:16px 22px 12px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;justify-content:space-between;">
                    <h3 style="margin:0;font-size:1rem;display:flex;align-items:center;gap:8px;"><i class="fas fa-users" style="color:#06b6d4;"></i> <span id="list-title">Students</span></h3>
                    <span style="background:rgba(6,182,212,.1);color:#22d3ee;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700;" id="list-count"><?php echo $studentCountTab; ?> Total</span>
                </div>

                <!-- Role Tabs -->
                <div id="role-tabs">
                    <button type="button" class="role-tab" id="tab-student" onclick="setRoleTab('student',this)"
                        style="background:rgba(6,182,212,.12);color:#22d3ee;border-bottom:2px solid #22d3ee;">
                        <i class="fas fa-user-graduate"></i> Students <span class="count"><?php echo $studentCountTab; ?></span>
                    </button>
                    <button type="button" class="role-tab" id="tab-admin" onclick="setRoleTab('admin',this)">
                        <i class="fas fa-user-shield"></i> Admins <span class="count"><?php echo $adminCount; ?></span>
                    </button>
                </div>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Reg No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allStudents as $row): ?>
                            <tr data-role="<?php echo htmlspecialchars($row['role'], ENT_QUOTES); ?>">
                                <td style="font-weight:600;color:#22d3ee;"><?php echo htmlspecialchars($row['reg_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td style="font-size:.85rem;opacity:.8;"><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['role'] === 'admin' ? 'badge-purple' : 'badge-blue'; ?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td style="font-size:.82rem;opacity:.65;white-space:nowrap;"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                <td style="white-space:nowrap;">
                                    <button class="action-btn edit-btn" style="background:rgba(6,182,212,.15);color:#22d3ee;border:1px solid rgba(6,182,212,.25);"
                                        data-id="<?php echo $row['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($row['name'], ENT_QUOTES); ?>"
                                        data-email="<?php echo htmlspecialchars($row['email'], ENT_QUOTES); ?>"
                                        data-reg="<?php echo htmlspecialchars($row['reg_number'], ENT_QUOTES); ?>"
                                        data-role="<?php echo htmlspecialchars($row['role'], ENT_QUOTES); ?>">
                                        <i class="fas fa-edit"></i></button>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="action-btn btn-delete"
                                       onclick="return confirm('Delete this account?');"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
</main>

<!-- EDIT MODAL -->
<div class="edit-overlay" id="edit-overlay">
    <div class="edit-modal">
        <div class="edit-modal-head">
            <h3><i class="fas fa-user-edit" style="color:#06b6d4;"></i> Edit User</h3>
            <button class="mclose" onclick="closeEdit()"><i class="fas fa-times"></i></button>
        </div>
        <div class="edit-modal-body">
            <form action="students.php" method="POST">
                <input type="hidden" name="edit_student" value="1">
                <input type="hidden" name="edit_id" id="e-id">
                <div class="fg">
                    <label>Full Name *</label>
                    <input type="text" name="name" id="e-name" class="glass-input" required>
                </div>
                <div class="fg">
                    <label>Registration Number *</label>
                    <input type="text" name="reg_number" id="e-reg" class="glass-input" required>
                </div>
                <div class="fg">
                    <label>Email Address *</label>
                    <input type="email" name="email" id="e-email" class="glass-input" required>
                </div>
                <div class="fg">
                    <label>Role *</label>
                    <select name="role" id="e-role" class="glass-input" required>
                        <option value="student">Student</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="fg">
                    <label>New Password</label>
                    <input type="password" name="password" class="glass-input" placeholder="Leave blank to keep current">
                    <p class="pw-hint"><i class="fas fa-info-circle"></i> Only fill this to change the user's password.</p>
                </div>
                <div style="display:flex;gap:12px;margin-top:6px;">
                    <button type="button" onclick="closeEdit()" style="flex:1;padding:11px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.8);cursor:pointer;font-weight:600;">Cancel</button>
                    <button type="submit" style="flex:2;padding:11px;border-radius:10px;background:linear-gradient(135deg,#06b6d4,#3b82f6);border:none;color:#fff;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentRoleTab = 'student';
function setRoleTab(role, btn) {
    currentRoleTab = role;
    ['student','admin'].forEach(r => {
        const tab = document.getElementById('tab-' + r);
        const active = (r === role);
        tab.style.background    = active ? 'rgba(6,182,212,.12)' : 'transparent';
        tab.style.color         = active ? '#22d3ee' : 'rgba(255,255,255,.45)';
        tab.style.borderBottom  = active ? '2px solid #22d3ee' : '2px solid transparent';
    });
    document.getElementById('list-title').textContent = role === 'admin' ? 'Admins' : 'Students';
    filterStudents();
}
function filterStudents() {
    const q = document.getElementById('student-search').value.toLowerCase();
    let visibleCount = 0;
    document.querySelectorAll('.admin-table tbody tr').forEach(r => {
        const matchesRole = r.dataset.role === currentRoleTab;
        const matchesSearch = r.textContent.toLowerCase().includes(q);
        const show = matchesRole && matchesSearch;
        r.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    document.getElementById('list-count').textContent = visibleCount + ' Total';
}
document.addEventListener('DOMContentLoaded', filterStudents);
function openEdit(id, name, email, reg, role) {
    document.getElementById('e-id').value    = id;
    document.getElementById('e-name').value  = name;
    document.getElementById('e-email').value = email;
    document.getElementById('e-reg').value   = reg;
    document.getElementById('e-role').value  = role;
    document.getElementById('edit-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeEdit() {
    document.getElementById('edit-overlay').classList.remove('open');
    document.body.style.overflow = '';
}
document.getElementById('edit-overlay').addEventListener('click', function(e){ if(e.target===this) closeEdit(); });
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.edit-btn');
    if (!btn) return;
    openEdit(btn.dataset.id, btn.dataset.name, btn.dataset.email, btn.dataset.reg, btn.dataset.role);
});
</script>

<?php include 'footer.php'; ?>
