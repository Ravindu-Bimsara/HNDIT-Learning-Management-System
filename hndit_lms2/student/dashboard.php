<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$coursesCount = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn() ?: 5;

$pendingStmt = $pdo->prepare("
    SELECT COUNT(*) FROM assignments a
    LEFT JOIN submissions s ON a.id = s.assignment_id AND s.student_id = ?
    WHERE s.id IS NULL AND a.deadline > NOW()
");
$pendingStmt->execute([$user_id]);
$pendingCount = $pendingStmt->fetchColumn();

$materialsCount = $pdo->query("SELECT COUNT(*) FROM materials WHERE date >= DATE_SUB(NOW(), INTERVAL 14 DAY)")->fetchColumn();
if (!$materialsCount) {
    $materialsCount = $pdo->query("SELECT COUNT(*) FROM materials")->fetchColumn() ?: 0;
}

$gpaStmt = $pdo->prepare("SELECT AVG(marks) FROM submissions WHERE student_id = ? AND marks IS NOT NULL");
$gpaStmt->execute([$user_id]);
$avgMarks = $gpaStmt->fetchColumn();
$gpa = $avgMarks ? number_format(($avgMarks / 100) * 4.0, 2) : '—';
?>
<style>
    .scholarship-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

@media (max-width: 992px) {
    .scholarship-grid {
        grid-template-columns: 1fr;
    }
}

.sch-card {
    background: var(--glass-panel-bg);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid var(--glass-panel-border);
    border-radius: 24px;
    padding: 28px;
    box-shadow: var(--glass-panel-shadow);
    margin-bottom: 24px;
    transition: all 0.3s ease;
}

.sch-card:hover {
    border-color: var(--card-border-hover);
}

.sch-card h3 {
    font-size: 1.3rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0 0 16px 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.sch-card h3 i {
    color: var(--primary-color);
}

.sch-card p {
    color: var(--text-muted);
    font-size: 0.95rem;
    line-height: 1.65;
    margin-bottom: 16px;
}

.eligibility-badges {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-top: 24px;
}

@media (max-width: 576px) {
    .eligibility-badges {
        grid-template-columns: 1fr;
    }
}

.elig-badge {
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    border-radius: 16px;
    padding: 20px;
    transition: all 0.3s ease;
}

.elig-badge:hover {
    transform: translateY(-4px);
    border-color: var(--primary-hover);
    box-shadow: 0 8px 24px var(--primary-glow);
}

.elig-badge-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(59, 130, 246, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    font-size: 1.15rem;
    margin-bottom: 14px;
}

.elig-badge h4 {
    font-size: 0.98rem;
    font-weight: 750;
    color: var(--text-color);
    margin-bottom: 6px;
}

.elig-badge p {
    font-size: 0.84rem;
    color: var(--text-muted);
    margin: 0;
    line-height: 1.5;
}

/* Timeline */
.sch-timeline {
    position: relative;
    border-left: 2px solid var(--card-border);
    padding-left: 24px;
    margin: 20px 0 10px 8px;
}

.sch-timeline-item {
    position: relative;
    margin-bottom: 24px;
}

.sch-timeline-item::before {
    content: '';
    position: absolute;
    left: -33px;
    top: 4px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: var(--primary-color);
    border: 4px solid var(--portal-bg, #090b15);
    box-shadow: 0 0 10px var(--primary-glow);
}

.sch-timeline-item h4 {
    font-size: 1rem;
    font-weight: 750;
    color: var(--text-color);
    margin-bottom: 6px;
}

.sch-timeline-item p {
    font-size: 0.88rem;
    color: var(--text-muted);
    margin: 0;
    line-height: 1.5;
}

/* Downloads Table */
.sch-table {
    width: 100%;
    border-collapse: collapse;
}

.sch-table th, .sch-table td {
    padding: 16px;
    text-align: left;
    border-bottom: 1px solid var(--card-border);
}

.sch-table th {
    font-weight: 700;
    color: var(--text-color);
    background: var(--input-bg);
    font-size: 0.88rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.sch-table td {
    font-size: 0.92rem;
    color: var(--text-muted);
}

.sch-table tr:hover td {
    color: var(--text-color);
    background: rgba(255,255,255,0.01);
}

.file-icon {
    font-size: 1.2rem;
    margin-right: 8px;
    vertical-align: middle;
}

.file-icon.pdf {
    color: #ef4444;
}

.tab-pane {
    display: none;
}

.tab-pane.active {
    display: block;
    animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.announcement-card {
    border-left: 4px solid var(--primary-color);
    background: rgba(59, 130, 246, 0.05);
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 16px;
    transition: all 0.3s ease;
}

.announcement-card:hover {
    background: rgba(59, 130, 246, 0.08);
}

.announcement-card.urgent {
    border-left-color: #ef4444;
    background: rgba(239, 68, 68, 0.05);
}

.announcement-card.urgent:hover {
    background: rgba(239, 68, 68, 0.08);
}

.announcement-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 8px;
}

.announcement-title {
    font-weight: 750;
    font-size: 0.98rem;
    color: var(--text-color);
}

.announcement-date {
    font-size: 0.78rem;
    color: var(--text-muted);
}

.announcement-body {
    font-size: 0.86rem;
    color: var(--text-muted);
    line-height: 1.5;
}

.badge-tag {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
}

.badge-tag-primary {
    background: rgba(59, 130, 246, 0.15);
    color: var(--primary-color);
}

.badge-tag-danger {
    background: rgba(239, 68, 68, 0.15);
    color: #ef4444;
}
</style>

<main class="main-content fade-in">

    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="hero-slides">
            <div class="hero-slide active" style="background-image:url('https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1500&q=80');"></div>
            <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1920&q=80');"></div>
            <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1500&q=80');"></div>
            <div class="hero-slide" style="background-image:url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1500&q=80');"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">WELCOME, <span><?php echo strtoupper(htmlspecialchars(explode(' ', $user_name)[0])); ?></span></h1>
            <p class="hero-subtitle">Your gateway to becoming a professional IT leader at ATI Kegalle.</p>
            <div class="hero-buttons">
                <a href="materials.php" class="glass-btn"><i class="fas fa-graduation-cap"></i> Explore Courses</a>
                <a href="assignments.php" class="glass-btn-secondary hero-btn-light">
                    <i class="fas fa-tasks"></i> Assignments
                </a>
                <a href="https://hndit-kegalle.blogspot.com" target="_blank" class="glass-btn-secondary hero-btn-light">
                    <i class="fas fa-blog"></i> Study Blog
                </a>
            </div>
            <div class="hero-dots" role="tablist" aria-label="Slideshow controls">
                <button class="hero-dot active" aria-label="Slide 1"></button>
                <button class="hero-dot" aria-label="Slide 2"></button>
                <button class="hero-dot" aria-label="Slide 3"></button>
                <button class="hero-dot" aria-label="Slide 4"></button>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="portal-section-label scroll-reveal" data-dir="up">Overview</div>
    <div class="bento-grid">
        <div class="glass-panel bento-stat-card sem-1 scroll-reveal" data-dir="up" style="--reveal-delay:0.1s;">
            <div class="bento-stat-info">
                <p>Enrolled Subjects</p>
                <h3><?php echo htmlspecialchars($coursesCount); ?></h3>
            </div>
            <i class="fas fa-book-open bento-stat-icon" style="color:var(--primary-color);"></i>
        </div>
        <div class="glass-panel bento-stat-card sem-2 scroll-reveal" data-dir="up" style="--reveal-delay:0.2s;">
            <div class="bento-stat-info">
                <p>Pending Assignments</p>
                <h3><?php echo htmlspecialchars($pendingCount); ?></h3>
            </div>
            <i class="fas fa-tasks bento-stat-icon" style="color:var(--success-color);"></i>
        </div>
        <div class="glass-panel bento-stat-card sem-3 scroll-reveal" data-dir="up" style="--reveal-delay:0.3s;">
            <div class="bento-stat-info">
                <p>New Materials</p>
                <h3><?php echo htmlspecialchars($materialsCount); ?></h3>
            </div>
            <i class="fas fa-file-pdf bento-stat-icon" style="color:var(--warning-color);"></i>
        </div>
    </div>

    <!-- Features Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">Platform Features</div>
        <div class="features-grid">
        <div class="glass-panel feature-card scroll-reveal" data-dir="up" style="--reveal-delay:0.1s;">
            <div class="feature-icon"><i class="fas fa-book-open"></i></div>
            <h3>Course Materials</h3>
            <p>Browse lecture notes, slides, and resources organized by semester and subject code.</p>
            <a href="materials.php" class="glass-btn"><i class="fas fa-arrow-right"></i> Access</a>
        </div>
        <div class="glass-panel feature-card scroll-reveal" data-dir="up" style="--reveal-delay:0.2s;">
            <div class="feature-icon"><i class="fas fa-tasks"></i></div>
            <h3>Assignments</h3>
            <p>View deadlines, download briefs, and upload submissions directly through the portal.</p>
            <a href="assignments.php" class="glass-btn"><i class="fas fa-arrow-right"></i> View</a>
        </div>
        <div class="glass-panel feature-card scroll-reveal" data-dir="up" style="--reveal-delay:0.3s;">
            <div class="feature-icon"><i class="fas fa-bullhorn"></i></div>
            <h3>Announcements</h3>
            <p>Stay informed with real-time updates from lecturers and the administration.</p>
            <a href="announcements.php" class="glass-btn"><i class="fas fa-arrow-right"></i> Read</a>
        </div>
        <div class="glass-panel feature-card scroll-reveal" data-dir="up" style="--reveal-delay:0.4s;">
            <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
            <h3>Results & GPA</h3>
            <p>Track your academic performance, view marks, and monitor your semester GPA.</p>
            <a href="results.php" class="glass-btn"><i class="fas fa-arrow-right"></i> Check</a>
        </div>
        <div class="glass-panel feature-card scroll-reveal" data-dir="up" style="--reveal-delay:0.5s;">
            <div class="feature-icon"><i class="fas fa-award"></i></div>
            <h3>Mahapola Scholarship</h3>
            <p>Access eligibility, renewal procedures, and download forms for your scholarship.</p>
            <a href="mahapola.php" class="glass-btn"><i class="fas fa-arrow-right"></i> Explore</a>
        </div>
        <div class="glass-panel feature-card scroll-reveal" data-dir="up" style="--reveal-delay:0.6s;">
            <div class="feature-icon" style="color:#f97316;"><i class="fas fa-blog"></i></div>
            <h3>Study Hub Blog</h3>
            <p>Access HNDIT study guides, intake info, past papers, and IT tutorials on our blog.</p>
            <a href="https://hndit-kegalle.blogspot.com" target="_blank" class="glass-btn"><i class="fas fa-arrow-right"></i> Visit</a>
        </div>
    </div>
    </section>
    <!-- About Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">About HNDIT</div>
        <div class="about-split scroll-reveal" data-dir="up">
        <div class="about-content">
            <h3>Empowering Future IT Professionals</h3>
            <p>
                The Higher National Diploma in Information Technology (HNDIT) at Advanced Technological Institute, Kegalle
                prepares students with hands-on skills in software development, networking, databases, and web technologies.
            </p>
            <p>
                This LMS portal connects students and lecturers in a seamless digital environment — making learning
                accessible, organized, and efficient.
            </p>
            <ul class="about-list">
                <li><i class="fas fa-check-circle"></i> SLIATE-accredited HNDIT program</li>
                <li><i class="fas fa-check-circle"></i> 4-semester structured curriculum</li>
                <li><i class="fas fa-check-circle"></i> Industry-focused practical training</li>
                <li><i class="fas fa-check-circle"></i> Digital-first learning experience</li>
            </ul>
        </div>
        <div class="about-image" style="background-image:url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80');"></div>
    </div>
    </section>

        <!-- Stats Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">Platform Statistics</div>
        <div class="stats-row scroll-reveal" data-dir="up">
        <div class="glass-panel stat-block">
            <div class="stat-num">4</div>
            <div class="stat-label">Semesters</div>
        </div>
        <div class="glass-panel stat-block">
            <div class="stat-num">24+</div>
            <div class="stat-label">Subjects</div>
        </div>
        <div class="glass-panel stat-block">
            <div class="stat-num">100%</div>
            <div class="stat-label">Digital Access</div>
        </div>
        <div class="glass-panel stat-block">
            <div class="stat-num">24/7</div>
            <div class="stat-label">Portal Availability</div>
        </div>
    </div>
    </section>

    <!-- Mahapola Scholarship Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">Mahapola Scholarship</div>

        <!-- Main split -->
        <div class="about-split scroll-reveal" data-dir="up" style="--reveal-delay:0.1s; margin-top: 28px;">
            <div class="about-content">
                <h3>Mahapola Higher Education Scholarship</h3>
                <p>
                    The Mahapola Higher Education Scholarship Programme provides financial support to SLIATE students, 
                    paying a monthly stipend directly to your bank account throughout your course of study — subject to attendance, academic progress, and renewal compliance.
                </p>

                <!-- Urgent Announcement -->
                <div class="announcement-card urgent" style="margin: 18px 0;">
                    <div class="announcement-header">
                        <span class="announcement-title"><i class="fas fa-exclamation-triangle"></i> Renewal Deadline — Sem 2 &amp; 4</span>
                        <span class="announcement-date">June 20, 2026</span>
                    </div>
                    <div class="announcement-body">
                        Students in Semester 2 and 4 must submit their Annual Renewal Declaration Forms to the welfare office before <strong>July 15, 2026</strong>. Late submissions may result in payment delays.
                    </div>
                </div>

                <!-- Welfare Contact -->
                <div style="background:var(--input-bg);border:1px solid var(--card-border);border-radius:14px;padding:16px 20px;margin-bottom:18px;font-size:0.87rem;display:flex;flex-direction:column;gap:8px;color:var(--text-muted);">
                    <strong style="color:var(--text-color);margin-bottom:4px;"><i class="fas fa-phone-square-alt" style="color:var(--primary-color);margin-right:6px;"></i>Welfare Office Contact</strong>
                    <span><i class="fas fa-user-tie" style="width:16px;margin-right:6px;"></i> Mr. K.D. Silva</span>
                    <span><i class="fas fa-phone-alt" style="width:16px;margin-right:6px;"></i> +94 35 222 2000 (Ext. 104)</span>
                    <span><i class="fas fa-envelope" style="width:16px;margin-right:6px;"></i> welfare@sliatekegalle.lk</span>
                    <span><i class="fas fa-clock" style="width:16px;margin-right:6px;"></i> Mon – Fri &nbsp;|&nbsp; 8:30 AM – 4:00 PM</span>
                </div>
            </div>
            <div class="about-image" style="background-image:url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=900&q=80');"></div>
        </div>
    </section>

<style>
.mah-summary-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 4px;
}
@media (max-width: 900px) {
    .mah-summary-row { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
    .mah-summary-row { grid-template-columns: 1fr; }
}
.mah-summary-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 18px 20px;
    border-radius: 18px;
    transition: all 0.3s ease;
}
.mah-summary-card:hover {
    transform: translateY(-3px);
    border-color: var(--card-border-hover);
}
.mah-summary-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.mah-summary-info p {
    font-size: 0.78rem;
    color: var(--text-muted);
    margin: 0 0 3px 0;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}
.mah-summary-info h4 {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
}
</style>


    <!-- How It Works Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">How It Works</div>
        <div class="steps-grid">
        <div class="glass-panel step-card scroll-reveal" data-dir="up" style="--reveal-delay:0.1s;">
            <div class="step-num">1</div>
            <h3>Explore Materials</h3>
            <p>Browse lecture notes, slides, and resources by semester and subject.</p>
        </div>
        <div class="glass-panel step-card scroll-reveal" data-dir="up" style="--reveal-delay:0.2s;">
            <div class="step-num">2</div>
            <h3>Complete Assignments</h3>
            <p>View deadlines, download briefs, and upload submissions on time.</p>
        </div>
        <div class="glass-panel step-card scroll-reveal" data-dir="up" style="--reveal-delay:0.3s;">
            <div class="step-num">3</div>
            <h3>Track Progress</h3>
            <p>Monitor your grades, GPA, and academic performance in real-time.</p>
        </div>
        <div class="glass-panel step-card scroll-reveal" data-dir="up" style="--reveal-delay:0.4s;">
            <div class="step-num">4</div>
            <h3>Stay Updated</h3>
            <p>Check announcements and notifications from lecturers regularly.</p>
        </div>
    </div>
    </section>

    <!-- Programs Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">Curriculum</div>
        <div class="sem-preview-grid">
        <a href="materials.php" class="glass-panel sem-preview-card scroll-reveal" data-dir="up" style="--sem-color:#3b82f6;--reveal-delay:0.1s;">
            <div class="sem-num">Module 01</div>
            <h4>1st Semester</h4>
            <p>Programming fundamentals, communication skills, and IT essentials.</p>
        </a>
        <a href="materials.php" class="glass-panel sem-preview-card scroll-reveal" data-dir="up" style="--sem-color:#10b981;--reveal-delay:0.2s;">
            <div class="sem-num">Module 02</div>
            <h4>2nd Semester</h4>
            <p>Object-oriented programming, databases, and web design basics.</p>
        </a>
        <a href="materials.php" class="glass-panel sem-preview-card scroll-reveal" data-dir="up" style="--sem-color:#f59e0b;--reveal-delay:0.3s;">
            <div class="sem-num">Module 03</div>
            <h4>3rd Semester</h4>
            <p>Advanced web development, networking, and software engineering.</p>
        </a>
        <a href="materials.php" class="glass-panel sem-preview-card scroll-reveal" data-dir="up" style="--sem-color:#8b5cf6;--reveal-delay:0.4s;">
            <div class="sem-num">Module 04</div>
            <h4>4th Semester</h4>
            <p>Project work, emerging technologies, and industry preparation.</p>
        </a>
    </div>
    </section>
   
   
</main>
<main class="main-content fade-in">

    <!-- Page Heading -->

    <div class="portal-section-label scroll-reveal" data-dir="up">Activity Feed</div>
        <div class="dashboard-grid">

            <div class="glass-panel dashboard-panel scroll-reveal" data-dir="up" style="--reveal-delay:0.1s;">
                <h3>
                    <i class="fas fa-bullhorn" style="color:var(--primary-color);"></i> Recent Announcements
                </h3>
                <?php
                $stmt = $pdo->query("
                    SELECT a.*, u.name AS posted_by_name
                    FROM announcements a
                    JOIN users u ON a.posted_by = u.id
                    ORDER BY a.date DESC LIMIT 3
                ");
                $rows = $stmt->fetchAll();
                if ($rows):
                    foreach ($rows as $row): ?>
                <div class="announcement-item">
                    <p class="ann-title"><?php echo htmlspecialchars($row['title']); ?></p>
                    <div class="ann-meta">
                        <span><i class="far fa-clock"></i> <?php echo date('M d, Y', strtotime($row['date'])); ?></span>
                        <span><i class="far fa-user"></i> <?php echo htmlspecialchars($row['posted_by_name']); ?></span>
                    </div>
                    <p class="ann-body"><?php
                        $msg = htmlspecialchars($row['message']);
                        echo mb_strlen($msg) > 180 ? mb_substr($msg, 0, 180) . '…' : $msg;
                    ?></p>
                </div>
                <?php endforeach; else: ?>
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <p>No announcements yet.</p>
                </div>
                <?php endif; ?>
                <div style="margin-top:18px;">
                    <a href="announcements.php" class="glass-btn"><i class="fas fa-arrow-right"></i> View All</a>
                </div>
            </div>

            <div class="glass-panel dashboard-panel scroll-reveal" data-dir="up" style="--reveal-delay:0.2s;">
                <h3>
                    <i class="fas fa-history" style="color:var(--accent-color);"></i> Recent Activity
                </h3>
                <ul class="act-list">
                    <?php
                    $actStmt = $pdo->prepare("
                        SELECT s.submitted_at, a.title
                        FROM submissions s
                        JOIN assignments a ON s.assignment_id = a.id
                        WHERE s.student_id = ?
                        ORDER BY s.submitted_at DESC LIMIT 3
                    ");
                    $actStmt->execute([$user_id]);
                    foreach ($actStmt->fetchAll() as $act):
                        $diff = time() - strtotime($act['submitted_at']);
                        if ($diff < 60)      $when = 'Just now';
                        elseif ($diff < 3600)  $when = round($diff/60) . ' mins ago';
                        elseif ($diff < 86400) $when = round($diff/3600) . ' hrs ago';
                        else                   $when = date('M d, Y', strtotime($act['submitted_at']));
                    ?>
                    <li class="act-item">
                        <div class="act-icon green"><i class="fas fa-check"></i></div>
                        <div>
                            <p class="act-label">Submitted Assignment</p>
                            <p class="act-sub"><?php echo htmlspecialchars($act['title']); ?></p>
                            <span class="act-time"><i class="far fa-clock"></i> <?php echo $when; ?></span>
                        </div>
                    </li>
                    <?php endforeach; ?>
                    <li class="act-item">
                        <div class="act-icon blue"><i class="fas fa-sign-in-alt"></i></div>
                        <div>
                            <p class="act-label">Portal Session Started</p>
                            <p class="act-sub">Successfully authenticated.</p>
                            <span class="act-time"><i class="far fa-clock"></i> Active now</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

         <!-- Global Stats Section -->
    <section class="dashboard-section" style="margin-bottom: 60px;">
        <div class="portal-section-label scroll-reveal" data-dir="up">HNDIT at a Glance</div>
        <div class="stats-row scroll-reveal" data-dir="up">
            <div class="glass-panel stat-block">
                <div class="stat-num">2.5yrs</div>
                <div class="stat-label">Years Duration</div>
            </div>
            <div class="glass-panel stat-block">
                <div class="stat-num">100+</div>
                <div class="stat-label">Expert Lecturers</div>
            </div>
            <div class="glass-panel stat-block">
                <div class="stat-num">90%</div>
                <div class="stat-label">Employment Rate</div>
            </div>
            <div class="glass-panel stat-block">
                <div class="stat-num">5000+</div>
                <div class="stat-label">Alumni Network</div>
            </div>
        </div>
    </section>
    </main>

<?php include 'footer.php'; ?>
