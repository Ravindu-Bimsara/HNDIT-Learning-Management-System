<?php include 'header.php'; ?>

<?php
$badgeColors = [
    '1st' => '#3b82f6',
    '2nd' => '#10b981',
    '3rd' => '#f59e0b',
    '4th' => '#ec4899'
];
$watermarks = ['1st' => 'S01', '2nd' => 'S02', '3rd' => 'S03', '4th' => 'S04'];
$images = [
    '1st' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
    '2nd' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80',
    '3rd' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
    '4th' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=80',
];
$gradients = [
    '1st' => 'linear-gradient(135deg,#3b82f6,#6366f1)',
    '2nd' => 'linear-gradient(135deg,#10b981,#06b6d4)',
    '3rd' => 'linear-gradient(135deg,#f59e0b,#ef4444)',
    '4th' => 'linear-gradient(135deg,#8b5cf6,#ec4899)',
];
$glows = [
    '1st' => 'rgba(99,102,241,0.35)',
    '2nd' => 'rgba(16,185,129,0.35)',
    '3rd' => 'rgba(245,158,11,0.35)',
    '4th' => 'rgba(139,92,246,0.35)',
];
$modNums = ['1st'=>'01','2nd'=>'02','3rd'=>'03','4th'=>'04'];
$semLabels = ['1st'=>'1st Semester','2nd'=>'2nd Semester','3rd'=>'3rd Semester','4th'=>'4th Semester'];

$semStats = [];
foreach (['1st', '2nd', '3rd', '4th'] as $semName) {
    $courseCountQuery = $pdo->prepare("SELECT COUNT(*) FROM courses WHERE semester = ?");
    $courseCountQuery->execute([$semName]);
    $modulesCount = $courseCountQuery->fetchColumn();

    $semStats[$semName] = [
        'modules'   => $modulesCount,
        'color'     => $badgeColors[$semName],
        'watermark' => $watermarks[$semName],
        'image'     => $images[$semName],
        'grad'      => $gradients[$semName],
        'glow'      => $glows[$semName],
        'mod'       => $modNums[$semName],
        'label'     => $semLabels[$semName],
    ];
}

$rgbaMap = [
    '1st' => 'rgba(59, 130, 246, 0.15)',
    '2nd' => 'rgba(16, 185, 129, 0.15)',
    '3rd' => 'rgba(245, 158, 11, 0.15)',
    '4th' => 'rgba(139, 92, 246, 0.15)',
];

// ── Project Proposal: structure steps ──
$proposalSteps = [
    ['title' => 'Title Page',        'desc' => 'Project title, team members, supervisor, date.'],
    ['title' => 'Introduction',      'desc' => 'Background, problem statement, motivation.'],
    ['title' => 'Objectives',        'desc' => 'Main goal and specific objectives of the project.'],
    ['title' => 'Scope',             'desc' => 'What is included and excluded from the project.'],
    ['title' => 'Methodology',       'desc' => 'Approach, tools, and technologies to be used.'],
    ['title' => 'Timeline',          'desc' => 'Gantt chart or milestone schedule.'],
    ['title' => 'Budget',            'desc' => 'Estimated cost / resource requirements (if any).'],
    ['title' => 'References',        'desc' => 'Sources and materials referred to.'],
];

// ── Project Proposal: individual project ideas ──
$individualProjects = [
    ['title' => 'Student Attendance System', 'desc' => 'A web or desktop app to mark, track, and report student attendance with login roles for teachers and admins.'],
    ['title' => 'Online Inventory Management System', 'desc' => 'Manage stock levels, suppliers, and sales for a small shop, with low-stock alerts and reports.'],
    ['title' => 'E-Channelling / Appointment Booking System', 'desc' => 'Lets users book appointments online (e.g. doctor, salon, vehicle service) with admin approval and reminders.'],
    ['title' => 'Library Management System', 'desc' => 'Track book borrowing, returns, and due dates, with search and member management features.'],
];

$proposalPdfPath = 'uploads/mahapola/Template for ICT Projec tFinal Report[1].pdf';
?>

<style>
.materials-hero-list {
    display: flex;
    flex-direction: column;
    gap: 0;
    max-width: 1080px;
    margin: 0 auto;
}

.sem-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 48px;
    padding: 46px 8px;
    border-bottom: 1px solid var(--card-border);
    position: relative;
}
.sem-row:last-child { border-bottom: none; }

/* Alternate sides: even rows flip image to the right */
.sem-row.flip { direction: rtl; }
.sem-row.flip .sem-row-inner { direction: ltr; }

.sem-row-visual {
    position: relative;
}

.sem-card-mini {
    position: relative;
    border-radius: 22px;
    overflow: hidden;
    border: 1px solid var(--card-border);
    box-shadow: 0 20px 50px var(--shadow, rgba(0,0,0,0.25));
    background: var(--card-bg);
    aspect-ratio: 16/10.5;
}
.sem-card-mini-img {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
}
.sem-card-mini-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.05) 0%, rgba(0,0,0,0.55) 75%, rgba(0,0,0,0.8) 100%);
}
.sem-card-mini-top {
    position: absolute;
    top: 14px; left: 14px; right: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    z-index: 2;
}
.sem-mini-pill {
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
    font-size: 0.65rem;
    font-weight: 800;
    letter-spacing: 1px;
    padding: 5px 10px;
    border-radius: 8px;
    text-transform: uppercase;
}
.sem-mini-pill.hndit {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.sem-card-mini-content {
    position: absolute;
    left: 22px; right: 22px; bottom: 18px;
    z-index: 2;
    color: #fff;
}
.sem-card-mini-content h3 {
    font-size: 1.5rem;
    font-weight: 800;
    margin: 0 0 4px 0;
    letter-spacing: -0.4px;
}
.sem-card-mini-content p {
    margin: 0 0 10px 0;
    font-size: 0.8rem;
    color: rgba(255,255,255,0.75);
    font-weight: 500;
}
.sem-mini-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.sem-mini-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 5px 11px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
}
.sem-mini-ghost {
    position: absolute;
    right: -6px; bottom: -22px;
    font-size: 5.5rem;
    font-weight: 900;
    color: rgba(255,255,255,0.08);
    line-height: 1;
    z-index: 1;
    pointer-events: none;
}

.sem-row-text { padding: 0 4px; }
.sem-row-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    padding: 5px 12px;
    border-radius: 20px;
    margin-bottom: 16px;
}
.sem-row-text h2 {
    font-size: 1.7rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0 0 14px 0;
    letter-spacing: -0.5px;
}
.sem-row-text p {
    color: var(--text-muted);
    font-size: 0.95rem;
    line-height: 1.65;
    margin: 0 0 10px 0;
}
.sem-row-cta {
    margin-top: 22px;
    display: inline-flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.92rem;
    color: var(--text-color);
    padding: 12px 22px;
    border-radius: 14px;
    border: 1px solid var(--card-border);
    background: var(--card-bg);
    transition: all 0.25s ease;
}
.sem-row-cta .arrow-circle {
    width: 30px; height: 30px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.8rem;
    color: #fff;
    transition: transform 0.25s ease;
}
.sem-row-cta:hover {
    border-color: var(--rgba-color);
    transform: translateX(2px);
}
.sem-row-cta:hover .arrow-circle { transform: translateX(4px); }

@media (max-width: 860px) {
    .sem-row, .sem-row.flip {
        grid-template-columns: 1fr;
        direction: ltr;
        gap: 22px;
        padding: 30px 4px;
    }
}

/* Smooth native page scrolling */
html {
    scroll-behavior: smooth;
}

/* Scroll reveal base states, alternating directions handled via data attribute */
.scroll-reveal {
    opacity: 0;
    filter: blur(6px);
    transition:
        opacity 1.1s cubic-bezier(0.22, 1, 0.36, 1),
        transform 1.1s cubic-bezier(0.22, 1, 0.36, 1),
        filter 1.1s cubic-bezier(0.22, 1, 0.36, 1);
    transition-delay: var(--reveal-delay, 0s);
    will-change: opacity, transform, filter;
}
.scroll-reveal[data-dir="left"]  { transform: translateX(-90px) scale(0.96); }
.scroll-reveal[data-dir="right"] { transform: translateX(90px) scale(0.96); }
.scroll-reveal[data-dir="up"]    { transform: translateY(60px) scale(0.96); }
.scroll-reveal.is-visible {
    opacity: 1;
    transform: none;
    filter: blur(0);
}

/* Subtle continuous parallax drift while in view, layered on top of reveal */
.sem-row-visual .sem-card-mini {
    transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
}

</style>

<main class="main-content fade-in">
    
    <!-- Project Proposal Section -->
    <div class="portal-section-label scroll-reveal" data-dir="up" style="max-width: 1080px; margin: 0 auto 18px auto;">Project Proposal</div>
    
    <div class="about-grid" style="max-width: 1080px; margin: 0 auto 36px auto;">
        <div class="about-card scroll-reveal" data-dir="up" style="--reveal-delay:0.1s; grid-column: 1 / -1;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
                <div>
                    <h3 style="margin-bottom:6px; font-size:1.15rem; font-weight:800;"><i class="fas fa-lightbulb"></i> Project Proposal Guide</h3>
                    <p style="margin:0; font-size:0.9rem; color:var(--text-muted);">A guide on how to structure your project proposal, along with a few individual project ideas you can build on.</p>
                </div>
                <a href="../<?= htmlspecialchars($proposalPdfPath) ?>" target="_blank" class="glass-btn" style="text-decoration:none;">
                    <i class="fas fa-file-pdf"></i> Download Proposal Template
                </a>
            </div>
        </div>
    </div>

    <div class="portal-section-label scroll-reveal" data-dir="up" style="max-width: 1080px; margin: 0 auto 18px auto;">Proposal Structure</div>
    <div class="curriculum-timeline" style="max-width: 1080px; margin: 0 auto 36px auto;">
        <?php 
        $colors = ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#3b82f6', '#10b981', '#f59e0b'];
        foreach ($proposalSteps as $i => $step): 
            $color = $colors[$i % count($colors)];
            $delay = 0.1 + ($i * 0.05);
        ?>
        <div class="curriculum-step scroll-reveal" data-dir="up" style="--step-color: <?= $color ?>; --reveal-delay: <?= $delay ?>s;">
            <div class="curriculum-step__num" style="background: <?= $color ?>;">Step 0<?= $i + 1 ?></div>
            <h4 style="font-size:0.95rem; font-weight:800; color:var(--text-color); margin-bottom:8px;"><?= htmlspecialchars($step['title']) ?></h4>
            <p style="font-size:0.82rem; line-height:1.6; color:var(--text-muted); margin:0;"><?= htmlspecialchars($step['desc']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="portal-section-label scroll-reveal" data-dir="up" style="max-width: 1080px; margin: 0 auto 18px auto;">Individual Project Ideas</div>
    <div class="info-cards-grid" style="max-width: 1080px; margin: 0 auto 48px auto;">
        <?php foreach ($individualProjects as $i => $proj): 
            $delay = 0.1 + ($i * 0.08);
        ?>
        <div class="info-card scroll-reveal" data-dir="up" style="--reveal-delay: <?= $delay ?>s;">
            <div class="info-card__icon" style="background: linear-gradient(135deg, #8b5cf6, #ec4899); box-shadow: 0 6px 20px rgba(139,92,246,0.3);"><i class="fas fa-folder-open"></i></div>
            <h4 style="font-size:0.98rem; font-weight:800; color:var(--text-color); margin-bottom:8px;"><?= htmlspecialchars($proj['title']) ?></h4>
            <p style="font-size:0.85rem; line-height:1.6; color:var(--text-muted); margin:0;"><?= htmlspecialchars($proj['desc']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="portal-section-label scroll-reveal" data-dir="up" style="max-width: 1080px; margin: 0 auto 18px auto;">Course Semesters</div>
    <div class="materials-hero-list">
        <?php
        $idx = 0;
        foreach ($semStats as $semName => $stats):
            $colorHex = $badgeColors[$semName];
            $rgbaVal  = $rgbaMap[$semName];
            $flip     = ($idx % 2 === 1);
            $dirImage = $flip ? 'right' : 'left';
            $dirText  = $flip ? 'left' : 'right';
            $idx++;
        ?>
        <div class="sem-row<?= $flip ? ' flip' : '' ?>">
            <div class="sem-row-inner sem-row-visual scroll-reveal" data-dir="<?= $dirImage ?>" style="--reveal-delay: 0s;">
                <a href="materials_subjects.php?sem=<?= urlencode($semName) ?>" style="text-decoration:none; display:block;">
                    <div class="sem-card-mini" style="box-shadow: 0 20px 50px <?= $stats['glow'] ?>;">
                        <div class="sem-card-mini-img" style="background-image:url('<?= $stats['image'] ?>');"></div>
                        <div class="sem-card-mini-overlay"></div>
                        <div class="sem-card-mini-top">
                            <span class="sem-mini-pill">MODULE <?= $stats['mod'] ?></span>
                            <span class="sem-mini-pill hndit"><i class="fas fa-graduation-cap"></i> HNDIT</span>
                        </div>
                        <div class="sem-mini-ghost"><?= $stats['mod'] ?></div>
                        <div class="sem-card-mini-content">
                            <h3><?= $stats['label'] ?></h3>
                            <p>Lectures · Notes · Past Papers</p>
                            <div class="sem-mini-foot">
                                <span class="sem-mini-chip"><i class="fas fa-book-open"></i> <?= $stats['modules'] ?> Subjects</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="sem-row-inner sem-row-text scroll-reveal" data-dir="<?= $dirText ?>" style="--reveal-delay: 0.15s;">
                <span class="sem-row-eyebrow" style="background: <?= $rgbaVal ?>; color: <?= $colorHex ?>;">
                    Module <?= $stats['mod'] ?> · <?= $stats['modules'] ?> Subjects
                </span>
                <h2><?= $stats['label'] ?></h2>
                <p>Access lecture notes, presentations, documents, and other learning resources provided by lecturers to support your studies.</p>
                <p>Browse and download educational resources, including lecture notes, tutorials, assignments, and reference materials for your courses.</p>
                <a href="materials_subjects.php?sem=<?= urlencode($semName) ?>" class="sem-row-cta">
                    View Subjects
                    <span class="arrow-circle" style="background: <?= $stats['grad'] ?>;"><i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</main>

<script>
/* Smooth alternating scroll-reveal for the materials list */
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

    /* Gentle, buttery scroll-linked parallax on the image cards.
       Uses requestAnimationFrame + lerp so movement never feels jumpy. */
    var cards = Array.prototype.slice.call(document.querySelectorAll('.sem-row-visual .sem-card-mini'));
    if (cards.length && 'requestAnimationFrame' in window) {
        var state = cards.map(function () { return { current: 0, target: 0 }; });
        var ticking = false;

        function computeTargets() {
            var vh = window.innerHeight;
            cards.forEach(function (card, i) {
                var rect = card.getBoundingClientRect();
                var centerOffset = (rect.top + rect.height / 2) - vh / 2;
                // Normalize and clamp so the drift stays subtle
                var ratio = Math.max(-1, Math.min(1, centerOffset / vh));
                state[i].target = ratio * -14; // px of drift
            });
            ticking = false;
        }

        function onScroll() {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(computeTargets);
            }
        }

        function animate() {
            state.forEach(function (s, i) {
                s.current += (s.target - s.current) * 0.08; // easing factor = smoothness
                cards[i].style.transform = 'translateY(' + s.current.toFixed(2) + 'px)';
            });
            requestAnimationFrame(animate);
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        onScroll();
        animate();
    }
});
</script>

<?php include 'footer.php'; ?>
