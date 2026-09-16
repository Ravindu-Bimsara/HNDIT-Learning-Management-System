<?php include 'header.php'; ?>

<?php
$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_assignment'])) {
    $assignment_id = $_POST['assignment_id'] ?? '';
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] == 0) {
        $allowed  = ['pdf', 'doc', 'docx', 'zip'];
        $filename = $_FILES['submission_file']['name'];
        $ext      = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if (!file_exists('../uploads/submissions/')) mkdir('../uploads/submissions/', 0777, true);
            $new_filename = 'ans_' . $assignment_id . '_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path  = '../uploads/submissions/' . $new_filename;
            if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $upload_path)) {
                $stmt = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?)");
                if ($stmt->execute([$assignment_id, $user_id, 'uploads/submissions/' . $new_filename]))
                    $message = "Assignment submitted successfully.";
                else $error = "Failed to save submission.";
            } else $error = "Failed to upload file.";
        } else $error = "Invalid file type. Only PDF, DOC, DOCX, ZIP allowed.";
    } else $error = "Please select a file.";
}

$urgentStmt = $pdo->prepare("
    SELECT a.* FROM assignments a
    LEFT JOIN submissions s ON a.id = s.assignment_id AND s.student_id = ?
    WHERE s.id IS NULL AND a.deadline > NOW()
    ORDER BY a.deadline ASC LIMIT 1
");
$urgentStmt->execute([$user_id]);
$urgentAsgn = $urgentStmt->fetch();

$semesters = [
    ['num' => '1st', 'label' => '1st Semester', 'mod' => '01', 'key' => 'S01',
     'badge' => 'linear-gradient(135deg,#3b82f6,#6366f1)', 'glow' => 'rgba(99,102,241,0.35)',
     'color' => '#3b82f6', 'rgba' => 'rgba(59,130,246,0.15)',
     'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=80'],
    ['num' => '2nd', 'label' => '2nd Semester', 'mod' => '02', 'key' => 'S02',
     'badge' => 'linear-gradient(135deg,#10b981,#06b6d4)', 'glow' => 'rgba(16,185,129,0.35)',
     'color' => '#10b981', 'rgba' => 'rgba(16,185,129,0.15)',
     'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80'],
    ['num' => '3rd', 'label' => '3rd Semester', 'mod' => '03', 'key' => 'S03',
     'badge' => 'linear-gradient(135deg,#f59e0b,#ef4444)', 'glow' => 'rgba(245,158,11,0.35)',
     'color' => '#f59e0b', 'rgba' => 'rgba(245,158,11,0.15)',
     'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800&q=80'],
    ['num' => '4th', 'label' => '4th Semester', 'mod' => '04', 'key' => 'S04',
     'badge' => 'linear-gradient(135deg,#8b5cf6,#ec4899)', 'glow' => 'rgba(139,92,246,0.35)',
     'color' => '#8b5cf6', 'rgba' => 'rgba(139,92,246,0.15)',
     'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800&q=80'],
];

foreach ($semesters as &$sem) {
    $total = $pdo->prepare("SELECT COUNT(*) FROM assignments WHERE semester = ?");
    $total->execute([$sem['num']]);
    $sem['total'] = (int)$total->fetchColumn();

    $pending = $pdo->prepare("
        SELECT COUNT(*) FROM assignments a
        LEFT JOIN submissions s ON a.id = s.assignment_id AND s.student_id = ?
        WHERE a.semester = ? AND s.id IS NULL AND a.deadline > NOW()
    ");
    $pending->execute([$user_id, $sem['num']]);
    $sem['pending'] = (int)$pending->fetchColumn();
}
unset($sem);
?>

<main class="main-content fade-in">
<div class="assign-page">

    <?php
    $heroTitle    = 'Assignments';
    $heroSubtitle = 'View, download, and submit your semester assignments on time.';
    $heroIcon     = 'fa-tasks';
    $heroVariant  = 'green';
    $heroLabel    = 'Student Portal';
    ?>

    <?php if($message): ?>
    <div class="portal-alert portal-alert-success scroll-reveal" data-dir="up"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="portal-alert portal-alert-error scroll-reveal" data-dir="up"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($urgentAsgn):
        $now = new DateTime();
        $deadline = new DateTime($urgentAsgn['deadline']);
        $diff = $now->diff($deadline);
        $timeStr = $diff->days > 0 ? $diff->days . 'd ' . $diff->h . 'h' : $diff->h . 'h ' . $diff->i . 'm';
    ?>
    <div class="urgent-banner scroll-reveal" data-dir="up">
        <div class="urgent-left">
            <i class="fas fa-clock"></i>
        </div>
        <div class="urgent-right">
            <div class="urgent-top-row">
                <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                    <span class="urgent-pill">URGENT ACTION REQUIRED</span>
                    <span class="sem-pill"><i class="fas fa-graduation-cap"></i> <?= htmlspecialchars($urgentAsgn['semester']) ?> Semester</span>
                </div>
                <span class="urgent-time"><i class="far fa-clock"></i> Due in: <?= $timeStr ?></span>
            </div>
            <h3 class="urgent-title"><?= htmlspecialchars($urgentAsgn['title']) ?></h3>
            <div class="urgent-desc">
                <?= nl2br(htmlspecialchars(substr($urgentAsgn['description'], 0, 250))) ?><?= strlen($urgentAsgn['description']) > 250 ? '...' : '' ?>
            </div>

            <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <button class="urgent-btn" onclick="document.getElementById('urgent-upload').style.display = document.getElementById('urgent-upload').style.display === 'block' ? 'none' : 'block'">
                    <i class="fas fa-cloud-upload-alt"></i> Submit Your Answer
                </button>
                <?php if($urgentAsgn['file_path']): ?>
                <a href="../<?= htmlspecialchars($urgentAsgn['file_path']) ?>" target="_blank" class="urgent-btn urgent-btn-secondary">
                    <i class="fas fa-download"></i> Download Brief
                </a>
                <?php endif; ?>
            </div>

            <div class="inline-upload-panel" id="urgent-upload">
                <form action="assignments.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="submit_assignment" value="1">
                    <input type="hidden" name="assignment_id" value="<?= $urgentAsgn['id'] ?>">
                    <div class="upload-row">
                        <input type="file" name="submission_file" class="glass-input" required style="flex:1;padding:10px 14px;font-size:0.9rem;">
                        <button type="submit" class="btn-sm btn-primary" style="padding:10px 20px;font-size:0.9rem;">
                            <i class="fas fa-upload"></i> Upload & Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="portal-section-label scroll-reveal" data-dir="up">Browse by Semester</div>
    <div class="semester-grid">
        <?php foreach($semesters as $idx => $s):
            // Continuous wave delay (matches announcements.php) so the 4 semester
            // cards visibly cascade in one after another instead of popping in together.
            $revealDelay = min($idx * 0.15, 1.05);
        ?>
        <a href="assignments_semester.php?sem=<?= urlencode($s['num']) ?>"
           class="sem-hero-card scroll-reveal" data-dir="up"
           style="--glow:<?= $s['glow'] ?>;--grad:<?= $s['badge'] ?>;--light-color:<?= $s['color'] ?>;--rgba-color:<?= $s['rgba'] ?>;--reveal-delay:<?= $revealDelay ?>s;">

            <div class="sem-hero-bar"></div>

            <div class="sem-card-image-wrap">
                <div class="sem-card-img" style="background-image:url('<?= $s['image'] ?>');"></div>
                <div class="sem-card-img-overlay"></div>
                <div class="sem-hero-top">
                    <span class="sem-mod-pill">MODULE <?= $s['mod'] ?></span>
                    <span class="sem-hndit-pill"><i class="fas fa-clipboard-list"></i> TASKS</span>
                </div>
            </div>

            <div class="sem-hero-content">
                <div class="sem-ghost-num"><?= $s['mod'] ?></div>
                <h2 class="sem-hero-title"><?= $s['label'] ?></h2>
                <p class="sem-hero-sub">Assignments · Submissions · Deadlines</p>

                <div class="sem-hero-chips">
                    <div class="sem-chip">
                        <i class="fas fa-file-alt"></i>
                        <span><?= $s['total'] ?> Total</span>
                    </div>
                    <div class="sem-chip" style="<?= $s['pending'] > 0 ? 'border-color:rgba(245,158,11,0.4);color:var(--warning-color);' : '' ?>">
                        <i class="fas fa-hourglass-half"></i>
                        <span><?= $s['pending'] ?> Pending</span>
                    </div>
                </div>

                <div class="sem-card-footer">
                    <span class="portal-cta-text">Access Assignments</span>
                    <div class="portal-arrow-circle"><i class="fas fa-arrow-right"></i></div>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

</div>
</main>

<script>
/* ── Scroll Reveal (mirrors materials.php implementation) ── */
document.addEventListener('DOMContentLoaded', function () {
    var revealEls = document.querySelectorAll('.scroll-reveal');
    if (!revealEls.length) return;

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2, rootMargin: '0px 0px -60px 0px' });

        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
});
</script>

<?php include 'footer.php'; ?>
