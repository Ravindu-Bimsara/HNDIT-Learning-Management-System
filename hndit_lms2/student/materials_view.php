<?php
include 'header.php';
include 'sidebar.php';

$courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch();

if (!$course) {
    echo "<br><br><div style='padding:40px; text-align:center; color:#fff;'>Course not found.</div>";
    include 'footer.php';
    exit;
}

$semName = $course['semester'];

$mStmt = $pdo->prepare("SELECT * FROM materials WHERE course_id = ? ORDER BY date DESC");
$mStmt->execute([$course['id']]);
$materialsList = $mStmt->fetchAll();

$lectures = []; $notes = []; $papers = [];
foreach ($materialsList as $m) {
    if ($m['material_type'] == 'lecture') $lectures[] = $m;
    elseif ($m['material_type'] == 'short_note') $notes[] = $m;
    elseif ($m['material_type'] == 'past_paper') $papers[] = $m;
}

$badgeColors = [
    '1st' => '#3b82f6',
    '2nd' => '#10b981',
    '3rd' => '#f59e0b',
    '4th' => '#ec4899'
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
$colorHex = $badgeColors[$semName] ?? '#3b82f6';
$gradVal = $gradients[$semName] ?? $gradients['1st'];
$glowVal = $glows[$semName] ?? $glows['1st'];

function getFileIconClassAndColor($filePath) {
    $lower = strtolower($filePath);
    $ext = pathinfo($lower, PATHINFO_EXTENSION);
    if ($ext === 'pdf') {
        return ['icon' => 'far fa-file-pdf', 'color' => '#f87171'];
    } elseif ($ext === 'doc' || $ext === 'docx') {
        return ['icon' => 'far fa-file-word', 'color' => '#60a5fa'];
    } elseif ($ext === 'zip' || $ext === 'rar') {
        return ['icon' => 'far fa-file-archive', 'color' => '#fcd34d'];
    } elseif ($ext === 'ppt' || $ext === 'pptx') {
        return ['icon' => 'far fa-file-powerpoint', 'color' => '#fb923c'];
    } elseif ($ext === 'png' || $ext === 'jpg' || $ext === 'jpeg') {
        return ['icon' => 'far fa-file-image', 'color' => '#34d399'];
    } elseif ($ext === 'xls' || $ext === 'xlsx') {
        return ['icon' => 'far fa-file-excel', 'color' => '#4ade80'];
    }
    return ['icon' => 'far fa-file-alt', 'color' => '#9ca3af'];
}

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

// ── Project Proposal: individual project ideas (edit titles/descriptions as needed) ──
$individualProjects = [
    ['title' => 'Project Idea 1', 'desc' => 'Short description of the first project idea goes here.'],
    ['title' => 'Project Idea 2', 'desc' => 'Short description of the second project idea goes here.'],
    ['title' => 'Project Idea 3', 'desc' => 'Short description of the third project idea goes here.'],
    ['title' => 'Project Idea 4', 'desc' => 'Short description of the fourth project idea goes here.'],
];

$proposalPdfPath = 'uploads/mahapola/Template for ICT Projec tFinal Report[1].pdf';

function cleanMaterialTitle($title) {
    // If it contains Week followed by numbers/dashes, extract it
    if (preg_match('/(Week\s*[-_:#]?\s*\d+)/i', $title, $matches)) {
        return ucwords(strtolower($matches[1]));
    }
    // Otherwise, truncate it nicely
    if (strlen($title) > 12) {
        return substr($title, 0, 9) . '...';
    }
    return $title;
}
?>

<style>
/* ── Page Header ── */
.mv-page-header {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 1px solid var(--card-border);
}

.back-btn {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-color);
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    flex-shrink: 0;
}
.back-btn:hover {
    background: var(--card-bg-hover);
    border-color: var(--primary-color);
    transform: translateX(-3px);
}

.mv-header-info { flex: 1; min-width: 0; }

.mv-subject-code {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 8px;
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 1px;
    color: var(--text-muted);
    margin-bottom: 8px;
}

.mv-page-title {
    font-size: clamp(1.4rem, 3vw, 2rem);
    font-weight: 800;
    color: var(--text-color);
    letter-spacing: -0.5px;
    margin: 0 0 6px 0;
    line-height: 1.2;
}

.mv-page-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0;
}

.mv-header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-shrink: 0;
}

/* Accent top band like modal */
.mv-accent-band {
    height: 4px;
    border-radius: 4px 4px 0 0;
    background: <?= $gradVal ?>;
    margin-bottom: 0;
}

/* ── Stats Row ── */
.mv-stats-row {
    display: flex;
    gap: 14px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}
.mv-stat-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 50px;
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text-muted);
    transition: all 0.2s ease;
}
.mv-stat-chip i { font-size: 0.8rem; }
.mv-stat-chip strong { color: var(--text-color); }

/* ── Columns ── */
.columns-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
@media (max-width: 1024px) { .columns-container { grid-template-columns: 1fr; } }

.column-track {
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    min-height: 520px;
    transition: box-shadow 0.3s ease;
}
.column-track:hover {
    box-shadow: 0 12px 36px rgba(0,0,0,0.25);
}

.column-top-band {
    height: 3px;
    width: 100%;
}

.column-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 20px 16px;
    border-bottom: 1px solid var(--card-border);
}

.column-title {
    font-size: 1rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.column-icon-box {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.column-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

/* ── File List ── */
.file-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 16px;
    overflow-y: auto;
    flex: 1;
}
.file-list::-webkit-scrollbar { width: 5px; }
.file-list::-webkit-scrollbar-track { background: transparent; }
.file-list::-webkit-scrollbar-thumb { background: var(--card-border); border-radius: 10px; }
.file-list::-webkit-scrollbar-thumb:hover { background: var(--card-border-hover); }

/* ── File Item Card ── */
.file-item-card {
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    border-radius: 12px;
    padding: 10px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}
.file-item-card::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: var(--file-accent, var(--primary-color));
    opacity: 0;
    transition: opacity 0.2s ease;
    border-radius: 0 2px 2px 0;
}
.file-item-card:hover {
    background: var(--card-bg-hover);
    border-color: var(--card-border-hover);
    transform: translateX(3px);
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}
.file-item-card:hover::before { opacity: 1; }

.file-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1;
}

.file-icon-box {
    width: 34px; height: 34px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
}

.file-title {
    color: var(--text-color);
    font-size: 0.85rem;
    font-weight: 700;
    line-height: 1.3;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 100%;
}

.file-actions {
    display: flex;
    gap: 6px;
    align-items: center;
    flex-shrink: 0;
}

.file-action-circle {
    width: 30px; height: 30px;
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    background: rgba(6,182,212,0.1);
    color: #06b6d4;
    font-size: 0.72rem;
    transition: all 0.2s ease;
    text-decoration: none;
    border: 1px solid rgba(6,182,212,0.2);
}
.file-action-circle:hover {
    background: rgba(6,182,212,0.2);
    transform: scale(1.1);
}

.file-action-circle-primary {
    width: 30px; height: 30px;
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    background: <?= $gradVal ?>;
    color: #fff;
    font-size: 0.72rem;
    transition: all 0.2s ease;
    text-decoration: none;
    border: none;
    box-shadow: 0 3px 8px <?= $glowVal ?>;
}
.file-action-circle-primary:hover {
    filter: brightness(1.15);
    transform: scale(1.1);
}

/* ── Empty Placeholder ── */
.empty-placeholder {
    background: var(--input-bg);
    border: 1px dashed var(--card-border);
    border-radius: 16px;
    padding: 44px 20px;
    text-align: center;
    margin: 4px;
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.empty-placeholder i {
    font-size: 2.2rem;
    color: var(--text-muted);
    opacity: 0.4;
    margin-bottom: 14px;
    display: block;
}
.empty-placeholder-title {
    font-weight: 800;
    color: var(--text-color);
    font-size: 0.95rem;
    margin-bottom: 5px;
}
.empty-placeholder-desc {
    font-size: 0.8rem;
    color: var(--text-muted);
    line-height: 1.5;
    max-width: 180px;
    margin: 0 auto;
}

/* ── Badge pill ── */
.badge-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.4px; }
.pill-blue  { background: rgba(59,130,246,0.15); color: #60a5fa; }

/* ── Project Proposal Section ── */
.pp-section {
    margin-top: 36px;
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    border-radius: 20px;
    overflow: hidden;
}
.pp-top-band {
    height: 3px;
    width: 100%;
    background: linear-gradient(90deg,#8b5cf6,#ec4899);
}
.pp-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--card-border);
}
.pp-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.pp-icon-box {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    background: rgba(139,92,246,0.12);
    color: #8b5cf6;
}
.pp-download-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 12px;
    background: linear-gradient(135deg,#8b5cf6,#ec4899);
    color: #fff;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(139,92,246,0.3);
    transition: all 0.2s ease;
}
.pp-download-btn:hover {
    filter: brightness(1.1);
    transform: translateY(-1px);
}
.pp-body { padding: 22px 24px 26px; }
.pp-subtitle {
    font-size: 0.9rem;
    color: var(--text-muted);
    margin: 0 0 20px 0;
    line-height: 1.6;
}

/* Structure steps */
.pp-structure-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 12px;
    margin-bottom: 28px;
}
.pp-step-card {
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    border-radius: 14px;
    padding: 16px;
    display: flex;
    gap: 12px;
    align-items: flex-start;
}
.pp-step-num {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg,#8b5cf6,#ec4899);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.pp-step-title {
    font-size: 0.84rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0 0 4px 0;
}
.pp-step-desc {
    font-size: 0.76rem;
    color: var(--text-muted);
    line-height: 1.4;
    margin: 0;
}

/* Individual projects */
.pp-section-label {
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--text-muted);
    margin: 0 0 14px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.pp-section-label i { color: #8b5cf6; }

.pp-projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 14px;
}
.pp-project-card {
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    border-radius: 14px;
    padding: 16px;
    transition: all 0.2s ease;
}
.pp-project-card:hover {
    border-color: #8b5cf6;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(139,92,246,0.15);
}
.pp-project-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0 0 6px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.pp-project-title i { color: #8b5cf6; font-size: 0.8rem; }
.pp-project-desc {
    font-size: 0.78rem;
    color: var(--text-muted);
    line-height: 1.5;
    margin: 0;
}
</style>

<br><br>
<main class="main-content fade-in">

    <!-- Accent band -->
    <div class="mv-accent-band"></div>

    <!-- Page Header -->
    <div class="mv-page-header scroll-reveal" data-dir="up" style="--reveal-delay:0s;">
        <a href="materials_subjects.php?sem=<?= urlencode($semName) ?>" class="back-btn" title="Back to Subjects">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="mv-header-info">
            <div class="mv-subject-code"><?= htmlspecialchars($course['subject_code']) ?></div>
            <h1 class="mv-page-title"><?= htmlspecialchars($course['title']) ?></h1>
            <p class="mv-page-subtitle">Browse lectures, short notes, and past papers side by side.</p>
        </div>
        <div class="mv-header-actions">
            <span class="mv-stat-chip" style="border-color: color-mix(in srgb, <?= $colorHex ?> 30%, transparent); color: <?= $colorHex ?>; background: color-mix(in srgb, <?= $colorHex ?> 8%, transparent);">
                <i class="fas fa-layer-group"></i>
                <strong><?= count($materialsList) ?></strong> Resources
            </span>
            <button class="back-btn" onclick="openNotesAndLectures()" title="Open in new windows">
                <i class="fas fa-external-link-alt"></i>
            </button>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="mv-stats-row scroll-reveal" data-dir="up" style="--reveal-delay:0.08s;">
        <div class="mv-stat-chip">
            <i class="fas fa-book-reader" style="color:#3b82f6;"></i>
            <strong><?= count($lectures) ?></strong> Lectures
        </div>
        <div class="mv-stat-chip">
            <i class="fas fa-file-alt" style="color:#10b981;"></i>
            <strong><?= count($notes) ?></strong> Notes
        </div>
        <div class="mv-stat-chip">
            <i class="fas fa-history" style="color:#f59e0b;"></i>
            <strong><?= count($papers) ?></strong> Past Papers
        </div>
    </div>

    <!-- 3-column layout -->
    <div class="columns-container scroll-reveal" data-dir="up" style="--reveal-delay:0.15s;">
        <?php 
        $categories = [
            [
                'title'  => 'Lecture Materials',
                'icon'   => 'fas fa-book-reader',
                'items'  => $lectures,
                'color'  => '#3b82f6',
                'bg'     => 'rgba(59,130,246,0.1)',
                'grad'   => 'linear-gradient(90deg,#3b82f6,#6366f1)',
                'anchor' => 'lectures',
            ],
            [
                'title'  => 'Short Notes',
                'icon'   => 'fas fa-file-alt',
                'items'  => $notes,
                'color'  => '#10b981',
                'bg'     => 'rgba(16,185,129,0.1)',
                'grad'   => 'linear-gradient(90deg,#10b981,#06b6d4)',
                'anchor' => 'notes',
            ],
            [
                'title'  => 'Past Papers',
                'icon'   => 'fas fa-history',
                'items'  => $papers,
                'color'  => '#f59e0b',
                'bg'     => 'rgba(245,158,11,0.1)',
                'grad'   => 'linear-gradient(90deg,#f59e0b,#ef4444)',
                'anchor' => 'papers',
            ],
        ];
        
        foreach ($categories as $cat): ?>
        <div class="column-track" id="<?= $cat['anchor'] ?>">

            <!-- Colored top band -->
            <div class="column-top-band" style="background: <?= $cat['grad'] ?>;"></div>

            <div class="column-header">
                <h4 class="column-title">
                    <div class="column-icon-box"
                         style="color:<?= $cat['color'] ?>; background:<?= $cat['bg'] ?>;">
                        <i class="<?= $cat['icon'] ?>"></i>
                    </div>
                    <?= $cat['title'] ?>
                </h4>
                <span class="column-badge"
                      style="color:<?= $cat['color'] ?>; background: color-mix(in srgb,<?= $cat['color'] ?> 12%, transparent);">
                    <?= count($cat['items']) ?> FILES
                </span>
            </div>

            <div class="file-list">
                <?php if (empty($cat['items'])): ?>
                    <div class="empty-placeholder">
                        <i class="fas fa-folder-open"></i>
                        <div class="empty-placeholder-title">No Files Yet</div>
                        <div class="empty-placeholder-desc">No documents have been uploaded for this category.</div>
                    </div>
                <?php else: foreach ($cat['items'] as $file):
                    $fileMeta = getFileIconClassAndColor($file['file_path'] ?? '');
                ?>
                    <div class="file-item-card" style="--file-accent: <?= $fileMeta['color'] ?>;">
                        <div class="file-left">
                            <div class="file-icon-box"
                                 style="background: color-mix(in srgb,<?= $fileMeta['color'] ?> 14%, transparent);
                                        color: <?= $fileMeta['color'] ?>;">
                                <i class="<?= $fileMeta['icon'] ?>"></i>
                            </div>
                            <div class="file-title" title="<?= htmlspecialchars($file['title']) ?>">
                                <?= htmlspecialchars(cleanMaterialTitle($file['title'])) ?>
                            </div>
                        </div>
                        <div class="file-actions">
                            <a href="../<?= htmlspecialchars($file['file_path']) ?>"
                               target="_blank"
                               class="file-action-circle"
                               title="View">
                                <i class="far fa-eye"></i>
                            </a>
                            <a href="../<?= htmlspecialchars($file['file_path']) ?>"
                               download
                               class="file-action-circle-primary"
                               title="Download">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Project Proposal Section -->
    <div class="pp-section">
        <div class="pp-top-band"></div>
        <div class="pp-header">
            <h3 class="pp-title">
                <span class="pp-icon-box"><i class="fas fa-file-signature"></i></span>
                Project Proposal
            </h3>
            <a href="../<?= htmlspecialchars($proposalPdfPath) ?>" target="_blank" class="pp-download-btn">
                <i class="far fa-file-pdf"></i> View PDF
            </a>
        </div>
        <div class="pp-body">
            <p class="pp-subtitle">Use this structure when preparing your project proposal document.</p>

            <div class="pp-structure-grid">
                <?php foreach ($proposalSteps as $i => $step): ?>
                <div class="pp-step-card">
                    <div class="pp-step-num"><?= $i + 1 ?></div>
                    <div>
                        <p class="pp-step-title"><?= htmlspecialchars($step['title']) ?></p>
                        <p class="pp-step-desc"><?= htmlspecialchars($step['desc']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <p class="pp-section-label"><i class="fas fa-lightbulb"></i> Individual Project Ideas</p>
            <div class="pp-projects-grid">
                <?php foreach ($individualProjects as $proj): ?>
                <div class="pp-project-card">
                    <p class="pp-project-title"><i class="fas fa-diagram-project"></i> <?= htmlspecialchars($proj['title']) ?></p>
                    <p class="pp-project-desc"><?= htmlspecialchars($proj['desc']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</main>

<script>
function openNotesAndLectures() {
    const base = 'materials_view.php?course_id=<?= urlencode($course['id']) ?>';
    // Open notes and lectures in two separate windows/tabs
    window.open(base + '#notes', '_blank', 'noopener');
    window.open(base + '#lectures', '_blank', 'noopener');
}
</script>

<script>
/* ── Scroll Reveal ── */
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
