<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$studentCount    = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$courseCount     = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$materialCount   = $pdo->query("SELECT COUNT(*) FROM materials")->fetchColumn();
$assignmentCount = $pdo->query("SELECT COUNT(*) FROM assignments")->fetchColumn();
?>

<main class="main-content">

    <!-- ── TOPBAR ─────────────────────────────────────── -->
    <?php $pageIcon='fas fa-chart-line'; $pageTitle='Dashboard'; $pageDesc='Welcome back, ' . htmlspecialchars($user_name) . '. Here\'s your overview.'; include 'topbar.php'; ?>

    <!-- ── PAGE CONTENT ───────────────────────────────── -->
    <div class="page-content">

        <!-- Stat Cards -->
        <div class="card-grid">
            <div class="stat-card" style="--stat-color:#10b981;--stat-bg:rgba(16,185,129,0.1);">
                <div class="stat-card-info">
                    <p>Total Students</p>
                    <h3><?php echo $studentCount; ?></h3>
                    <div class="stat-trend"><i class="fas fa-arrow-up"></i> Active learners</div>
                </div>
                <div class="stat-card-icon"><i class="fas fa-users"></i></div>
            </div>
            <div class="stat-card" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,0.1);">
                <div class="stat-card-info">
                    <p>Total Courses</p>
                    <h3><?php echo $courseCount; ?></h3>
                    <div class="stat-trend" style="color:#60a5fa;"><i class="fas fa-book-open"></i> Subjects enrolled</div>
                </div>
                <div class="stat-card-icon" style="--stat-color:#3b82f6;--stat-bg:rgba(59,130,246,0.1);"><i class="fas fa-book-open"></i></div>
            </div>
            <div class="stat-card" style="--stat-color:#8b5cf6;--stat-bg:rgba(139,92,246,0.1);">
                <div class="stat-card-info">
                    <p>Total Materials</p>
                    <h3><?php echo $materialCount; ?></h3>
                    <div class="stat-trend" style="color:#a78bfa;"><i class="fas fa-file-alt"></i> Resources available</div>
                </div>
                <div class="stat-card-icon" style="--stat-color:#8b5cf6;--stat-bg:rgba(139,92,246,0.1);"><i class="fas fa-folder-open"></i></div>
            </div>
            <div class="stat-card" style="--stat-color:#f59e0b;--stat-bg:rgba(245,158,11,0.1);">
                <div class="stat-card-info">
                    <p>Assignments</p>
                    <h3><?php echo $assignmentCount; ?></h3>
                    <div class="stat-trend" style="color:#fbbf24;"><i class="fas fa-tasks"></i> Published tasks</div>
                </div>
                <div class="stat-card-icon" style="--stat-color:#f59e0b;--stat-bg:rgba(245,158,11,0.1);"><i class="fas fa-tasks"></i></div>
            </div>
        </div>

        <!-- Bottom Grid: Recent Submissions + Quick Actions -->
        <div class="resp-grid-2-1">

            <!-- Recent Submissions -->
            <div class="glass-panel" style="overflow:hidden;">
                <div style="padding:18px 22px 14px;border-bottom:1px solid var(--admin-border);display:flex;align-items:center;justify-content:space-between;">
                    <h3 style="font-size:0.95rem;font-weight:700;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-inbox" style="color:var(--admin-accent);"></i> Recent Submissions
                    </h3>
                    <a href="submissions.php" style="font-size:0.78rem;color:var(--admin-accent);text-decoration:none;">View all →</a>
                </div>
                <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Assignment</th>
                            <th>Submitted</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT s.*, u.name as student_name, a.title as assignment_title FROM submissions s JOIN users u ON s.student_id = u.id JOIN assignments a ON s.assignment_id = a.id ORDER BY s.submitted_at DESC LIMIT 6");
                        while($row = $stmt->fetch()):
                        ?>
                        <tr>
                            <td style="font-weight:600;"><?php echo htmlspecialchars($row['student_name']); ?></td>
                            <td style="color:var(--admin-muted);max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($row['assignment_title']); ?></td>
                            <td style="color:var(--admin-muted);font-size:0.82rem;white-space:nowrap;"><?php echo date('M d, h:i A', strtotime($row['submitted_at'])); ?></td>
                            <td>
                                <?php if($row['marks'] !== null): ?>
                                    <span class="badge badge-green"><i class="fas fa-check" style="font-size:0.6rem;margin-right:3px;"></i>Graded</span>
                                <?php else: ?>
                                    <span class="badge badge-amber">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="glass-panel" style="padding:22px;">
                <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:18px;display:flex;align-items:center;gap:8px;border-bottom:1px solid var(--admin-border);padding-bottom:14px;">
                    <i class="fas fa-bolt" style="color:#f59e0b;"></i> Quick Actions
                </h3>

                <a href="announcements.php" style="display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:11px;margin-bottom:10px;background:linear-gradient(135deg,rgba(16,185,129,0.12),rgba(6,182,212,0.08));border:1px solid rgba(16,185,129,0.2);text-decoration:none;transition:all .2s;" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width:36px;height:36px;border-radius:9px;background:rgba(16,185,129,0.15);display:flex;align-items:center;justify-content:center;color:#10b981;flex-shrink:0;"><i class="fas fa-bullhorn"></i></div>
                    <div><div style="font-weight:600;font-size:0.88rem;color:var(--admin-text);">New Announcement</div><div style="font-size:0.74rem;color:var(--admin-muted);margin-top:1px;">Publish a notice</div></div>
                </a>

                <a href="materials.php" style="display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:11px;margin-bottom:10px;background:rgba(139,92,246,0.07);border:1px solid rgba(139,92,246,0.15);text-decoration:none;transition:all .2s;" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width:36px;height:36px;border-radius:9px;background:rgba(139,92,246,0.15);display:flex;align-items:center;justify-content:center;color:#a78bfa;flex-shrink:0;"><i class="fas fa-cloud-upload-alt"></i></div>
                    <div><div style="font-weight:600;font-size:0.88rem;color:var(--admin-text);">Upload Material</div><div style="font-size:0.74rem;color:var(--admin-muted);margin-top:1px;">Add lecture notes</div></div>
                </a>

                <a href="assignments.php" style="display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:11px;margin-bottom:10px;background:rgba(59,130,246,0.07);border:1px solid rgba(59,130,246,0.15);text-decoration:none;transition:all .2s;" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width:36px;height:36px;border-radius:9px;background:rgba(59,130,246,0.15);display:flex;align-items:center;justify-content:center;color:#60a5fa;flex-shrink:0;"><i class="fas fa-clipboard-list"></i></div>
                    <div><div style="font-weight:600;font-size:0.88rem;color:var(--admin-text);">Create Assignment</div><div style="font-size:0.74rem;color:var(--admin-muted);margin-top:1px;">Set a new task</div></div>
                </a>

                <a href="https://hndit-kegalle.blogspot.com" target="_blank" style="display:flex;align-items:center;gap:12px;padding:13px 14px;border-radius:11px;background:rgba(249,115,22,0.07);border:1px solid rgba(249,115,22,0.15);text-decoration:none;transition:all .2s;" onmouseover="this.style.transform='translateX(4px)'" onmouseout="this.style.transform=''">
                    <div style="width:36px;height:36px;border-radius:9px;background:rgba(249,115,22,0.15);display:flex;align-items:center;justify-content:center;color:#f97316;flex-shrink:0;"><i class="fas fa-blog"></i></div>
                    <div><div style="font-weight:600;font-size:0.88rem;color:var(--admin-text);">Study Hub Blog</div><div style="font-size:0.74rem;color:var(--admin-muted);margin-top:1px;">View HNDIT Study Blog</div></div>
                </a>
            </div>

        </div>
    </div><!-- /page-content -->
</main>

<?php include 'footer.php'; ?>
