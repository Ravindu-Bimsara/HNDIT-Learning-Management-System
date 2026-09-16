<?php
include 'header.php';
include 'sidebar.php';

$semName = $_GET['sem'] ?? '1st';
$validSemesters = ['1st', '2nd', '3rd', '4th'];
if (!in_array($semName, $validSemesters)) {
    $semName = '1st';
}

$cStmt = $pdo->prepare("SELECT * FROM courses WHERE semester = ? ORDER BY title ASC");
$cStmt->execute([$semName]);
$semCourses = $cStmt->fetchAll();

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
$modNums = ['1st'=>'01','2nd'=>'02','3rd'=>'03','4th'=>'04'];
$semLabels = ['1st'=>'1st Semester','2nd'=>'2nd Semester','3rd'=>'3rd Semester','4th'=>'4th Semester'];

$colorHex = $badgeColors[$semName];
$gradVal = $gradients[$semName];
$modNum = $modNums[$semName];
$semLabel = $semLabels[$semName];
$glowVal = $glows[$semName];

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

function cleanMaterialTitle($title) {
    if (preg_match('/(Week\s*[-_:#]?\s*\d+)/i', $title, $matches)) {
        return ucwords(strtolower($matches[1]));
    }
    if (strlen($title) > 12) {
        return substr($title, 0, 9) . '...';
    }
    return $title;
}

function extractWeekNumber($title) {
    if (preg_match('/Week\s*[-_:#]?\s*(\d+)/i', $title, $matches)) {
        return (int)$matches[1];
    }
    return PHP_INT_MAX; // items without a week number go to the end
}

function sortByWeekNumber($items) {
    usort($items, function($a, $b) {
        return extractWeekNumber($a['title']) <=> extractWeekNumber($b['title']);
    });
    return $items;
}
?>

<style>
.page-heading { margin-bottom: 36px; display:flex; align-items:center; gap:20px; }
.back-btn {
    width:44px; height:44px; border-radius:12px;
    background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
    display:flex; align-items:center; justify-content:center;
    color: var(--text-color); font-size:1.1rem; cursor:pointer;
    transition: all 0.2s ease; text-decoration: none;
}
.back-btn:hover { background: rgba(255,255,255,0.1); transform: translateX(-3px); }
.page-heading h1 { font-size:2rem;font-weight:800;color:var(--text-color);letter-spacing:-0.5px; margin:0; display:flex; align-items:center; gap:12px;}
.mod-badge {
    display:inline-flex;align-items:center;padding:4px 12px;border-radius:20px;
    font-size:0.75rem;font-weight:800;letter-spacing:1.5px;color:#fff;
    text-transform:uppercase; box-shadow:0 4px 12px rgba(0,0,0,0.2);
}

.empty-sem{text-align:center;padding:80px 20px;color:rgba(156,163,175,0.55);background:rgba(255,255,255,0.02);border-radius:20px;border:1px dashed rgba(255,255,255,0.1);}
.empty-sem i{font-size:3.5rem;margin-bottom:18px;opacity:0.4;display:block;}

/* Subject Grid UI */
.subject-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 24px;
}
.subj-card {
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    position: relative;
}
.subj-card:hover {
    transform: translateY(-8px);
    border-color: var(--primary-color);
    box-shadow: 0 20px 40px var(--shadow), 0 0 0 1px var(--primary-glow);
}
.subj-card-body {
    padding: 24px;
    flex: 1;
    position: relative;
    z-index: 2;
}
/* Subtle background glow icon on hover */
.subj-card::before {
    content: '\f5fc'; /* book open */
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    bottom: -20px; right: -10px;
    font-size: 8rem;
    color: var(--text-muted);
    opacity: 0.05;
    z-index: 1;
    transform: rotate(-10deg);
    transition: all 0.4s ease;
    pointer-events: none;
}
.subj-card:hover::before {
    opacity: 0.08;
    transform: rotate(0deg) scale(1.05);
}

.subj-icon-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
}
.subj-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    color: #fff;
    box-shadow: 0 8px 16px var(--shadow);
}
.subj-code {
    background: var(--input-bg);
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 0.72rem;
    font-weight: 700;
    color: var(--text-color);
    letter-spacing: 0.8px;
    border: 1px solid var(--card-border);
    backdrop-filter: blur(4px);
}
.subj-title {
    font-size: 1.35rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0 0 10px 0;
    line-height: 1.3;
    letter-spacing: -0.3px;
}
.subj-meta {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}
.subj-card-footer {
    padding: 18px 24px;
    border-top: 1px solid var(--card-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--input-bg);
    position: relative;
    z-index: 2;
}
.subj-card-footer span {
    font-size: 0.85rem;
    font-weight: 600;
    color: rgba(156,163,175,0.7);
    transition: color 0.2s;
}
.subj-card:hover .subj-card-footer span {
    color: var(--primary-color);
}
.portal-arrow-circle {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: var(--input-bg);
    border: 1px solid var(--card-border);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem;
    color: var(--text-muted);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.subj-card:hover .portal-arrow-circle {
    background: var(--btn-color, #3b82f6);
    color: #fff;
    border-color: transparent;
    transform: translateX(5px);
    box-shadow: 0 4px 12px var(--btn-glow, rgba(59,130,246,0.4));
}

/* Modal and 3-Column Kanban Layout Styles */
.portal-overlay {
    display:none;
    position:fixed;
    inset:0;
    background:radial-gradient(circle at 50% 20%, rgba(30,41,59,0.55), rgba(0,0,0,0.82));
    z-index:99999;
    backdrop-filter:blur(16px) saturate(140%);
    -webkit-backdrop-filter:blur(16px) saturate(140%);
    overflow-y:auto;
    padding:24px;
    align-items:center;
    justify-content:center;
}
.portal-overlay.active{
    display:flex;
    justify-content:center;
    align-items:center;
}
.portal-modal {
    width:100%;
    max-width:1080px;
    max-height: calc(100vh - 80px);
    background:var(--bg-color);
    border:1px solid var(--card-border);
    border-radius:28px;
    overflow-y:auto;
    animation:modalIn 0.4s cubic-bezier(.34,1.56,.64,1) forwards;
    box-shadow:0 40px 100px rgba(0,0,0,0.45), 0 0 0 1px rgba(255,255,255,0.04) inset;
    position: relative;
}
.portal-modal::-webkit-scrollbar{width:7px;}
.portal-modal::-webkit-scrollbar-track{background:transparent;}
.portal-modal::-webkit-scrollbar-thumb{background:var(--card-border);border-radius:10px;}
@keyframes modalIn{from{opacity:0;transform:translateY(28px) scale(0.97)}to{opacity:1;transform:none}}
.modal-band{height:5px;background:var(--modal-grad,linear-gradient(90deg,#2563eb,#6366f1));border-radius:28px 28px 0 0;box-shadow:0 0 24px var(--modal-grad,rgba(37,99,235,0.5));}
.modal-header{
    display:flex;align-items:center;justify-content:space-between;
    padding:26px 32px;
    border-bottom:1px solid var(--card-border);
    background: linear-gradient(180deg, color-mix(in srgb, var(--card-bg) 92%, transparent), transparent);
}
.modal-header h2{font-size:1.45rem;font-weight:800;color:var(--text-color);display:flex;align-items:center;gap:16px;margin:0;letter-spacing:-0.3px;}
.modal-title-text{ line-height:1.2; }
.subj-code-badge {
    background: var(--input-bg);
    color: var(--text-muted);
    padding: 7px 14px;
    border-radius: 10px;
    font-size: 0.74rem;
    font-weight: 800;
    letter-spacing: 0.6px;
    border: 1px solid var(--card-border);
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}
.resources-count-badge {
    background: var(--modal-grad, linear-gradient(135deg,#2563eb,#6366f1));
    color: #fff;
    padding: 7px 16px;
    border-radius: 50px;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.8px;
    border: none;
    box-shadow: 0 6px 16px rgba(37,99,235,0.35);
    display:inline-flex; align-items:center; gap:6px;
}
.modal-close{
    width:38px;height:38px;border-radius:50%;
    border:1px solid var(--card-border);
    background:var(--card-bg);color:var(--text-muted);
    display:flex;align-items:center;justify-content:center;
    cursor:pointer;font-size:0.9rem;
    transition:all 0.25s cubic-bezier(.4,0,.2,1);
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.modal-close:hover{background:var(--danger-color);color:#ffffff;border-color:transparent;transform:rotate(90deg) scale(1.08);}
.modal-body{padding:28px 32px 32px;}

.material-items-grid { 
    display: grid; 
    grid-template-columns: 1fr; 
    gap: 10px; 
}
.columns-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    background: transparent; 
    border-radius: 20px;
    padding: 4px 0;
}
@media (max-width: 1024px) {
    .columns-container {
        grid-template-columns: 1fr;
    }
}

.column-track {
    background: linear-gradient(160deg, color-mix(in srgb, var(--card-bg) 96%, white 4%), var(--card-bg));
    border: 1px solid var(--card-border);
    border-radius: 22px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    min-height: 500px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.column-track:hover {
    box-shadow: 0 16px 40px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.column-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--card-border);
}

.column-title {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text-color);
    margin: 0;
    display: flex;
    align-items: center;
    letter-spacing: -0.2px;
}

.column-icon-box {
    width: 42px; height: 42px;
    border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    margin-right: 13px;
    font-size: 1.1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.column-badge {
    padding: 4px 11px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.6px;
    margin-left: 12px;
    text-transform: uppercase;
}

.file-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
    overflow-y: auto;
    max-height: 450px;
    padding-right: 6px;
}

.file-list::-webkit-scrollbar {
    width: 6px;
}
.file-list::-webkit-scrollbar-track {
    background: transparent;
}
.file-list::-webkit-scrollbar-thumb {
    background: var(--card-border);
    border-radius: 10px;
}
.file-list::-webkit-scrollbar-thumb:hover {
    background: var(--card-border-hover, rgba(255,255,255,0.25));
}

.file-item-card {
    background: var(--input-bg); 
    border: 1px solid var(--card-border);
    border-radius: 14px;
    padding: 11px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    transition: all 0.22s cubic-bezier(.4,0,.2,1);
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
    transition: opacity 0.22s ease;
}
.file-item-card:hover {
    background: var(--card-bg-hover, var(--card-bg));
    border-color: var(--file-accent, var(--primary-color));
    transform: translateX(4px) translateY(-1px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.file-item-card:hover::before { opacity: 1; }

.file-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1;
}

.file-title {
    color: var(--text-color); 
    font-size: 0.92rem;
    font-weight: 800;
    line-height: 1.25;
    margin-bottom: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    flex: 1;
    min-width: 0;
}

.file-actions {
    display: flex;
    gap: 5px;
    align-items: center;
    flex-shrink: 0;
}

.file-action-circle {
    width: 22px; height: 22px;
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    background: rgba(6, 182, 212, 0.12);
    color: #06b6d4;
    border: 1px solid rgba(6, 182, 212, 0.2);
    font-size: 0.62rem;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(.4,0,.2,1);
    text-decoration: none;
}
.file-action-circle:hover {
    background: #06b6d4;
    color: #fff;
    transform: scale(1.12);
    box-shadow: 0 4px 12px rgba(6,182,212,0.4);
}

.file-action-circle-primary {
    width: 22px; height: 22px;
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    background: #2563eb;
    color: #ffffff;
    border: none;
    font-size: 0.62rem;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(.4,0,.2,1);
    text-decoration: none;
    box-shadow: 0 3px 10px rgba(37,99,235,0.35);
}
.file-action-circle-primary:hover {
    filter: brightness(1.12);
    transform: scale(1.12);
    box-shadow: 0 6px 16px rgba(37,99,235,0.5);
}

.empty-placeholder {
    background: color-mix(in srgb, var(--input-bg) 70%, transparent);
    border: 1.5px dashed var(--card-border);
    border-radius: 18px;
    padding: 46px 22px;
    text-align: center;
    color: var(--text-muted);
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.empty-placeholder-icon-wrap {
    width: 64px; height: 64px;
    border-radius: 18px;
    background: var(--card-bg);
    border: 1px solid var(--card-border);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
}
.empty-placeholder i {
    font-size: 1.7rem;
    color: var(--text-muted);
    opacity: 0.55;
    margin-bottom: 0;
    display: block;
}
.empty-placeholder-title {
    font-weight: 800;
    color: var(--text-color);
    font-size: 0.98rem;
    margin-bottom: 6px;
}
.empty-placeholder-desc {
    font-size: 0.8rem;
    color: var(--text-muted);
    line-height: 1.55;
    max-width: 190px;
    margin: 0 auto;
}
</style>

<br><br>
<main class="main-content fade-in">
    <div class="page-heading">
        <a href="materials.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div>
            <h1>
                <span class="mod-badge" style="background: <?= $gradVal ?>;">MODULE <?= $modNum ?></span>
                <?= $semLabel ?> — Subjects
            </h1>
            <p style="margin-top:8px; margin-bottom:0; padding-left:0; color:var(--text-muted); font-size:0.95rem;">Select a subject to view its learning materials.</p>
        </div>
    </div>

    <div>
        <?php if(empty($semCourses)): ?>
        <div class="empty-sem">
            <i class="fas fa-inbox"></i>
            <p style="font-size:1.1rem;font-weight:600;color:#9ca3af;margin-bottom:0;">No subjects found.</p>
            <p style="font-size:0.9rem;margin-top:6px;">Check back later for new modules.</p>
        </div>
        <?php else: ?>
        <div class="subject-grid">
            <?php foreach($semCourses as $course):
                $mStmt = $pdo->prepare("SELECT COUNT(*) FROM materials WHERE course_id = ?");
                $mStmt->execute([$course['id']]);
                $totalFiles = $mStmt->fetchColumn();
            ?>
            <div class="subj-card" onclick="openPortal(<?= $course['id'] ?>)" style="--btn-color: <?= $colorHex ?>; --btn-glow: <?= $glowVal ?>;">
                <div class="subj-card-body">
                    <div class="subj-icon-wrap">
                        <div class="subj-icon" style="background: <?= $gradVal ?>;">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <span class="subj-code"><?= htmlspecialchars($course['subject_code']) ?></span>
                    </div>
                    <h3 class="subj-title"><?= htmlspecialchars($course['title']) ?></h3>
                    <p class="subj-meta"><i class="far fa-folder-open" style="color: <?= $colorHex ?>;"></i> <?= $totalFiles ?> Resources</p>
                </div>
                <div class="subj-card-footer">
                    <span>View Materials</span>
                    <div class="portal-arrow-circle"><i class="fas fa-arrow-right"></i></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</main>

<!-- ===== SUBJECT PORTALS (one per subject modal overlay) ===== -->
<?php foreach($semCourses as $course):
    $mStmt = $pdo->prepare("SELECT * FROM materials WHERE course_id = ? ORDER BY date DESC");
    $mStmt->execute([$course['id']]);
    $materialsList = $mStmt->fetchAll();

    $lectures = []; $notes = []; $papers = [];
    foreach ($materialsList as $m) {
        if ($m['material_type'] == 'lecture') $lectures[] = $m;
        elseif ($m['material_type'] == 'short_note') $notes[] = $m;
        elseif ($m['material_type'] == 'past_paper') $papers[] = $m;
    }
    $lectures = sortByWeekNumber($lectures);
    $notes    = sortByWeekNumber($notes);
    $papers   = sortByWeekNumber($papers);
?>
<div class="portal-overlay" id="portal-<?= $course['id'] ?>">
    <div class="portal-modal" style="--modal-grad: <?= $gradVal ?>;">
        <div class="modal-band"></div>
        <div class="modal-header">
            <h2>
                <span class="subj-code-badge"><?= htmlspecialchars($course['subject_code']) ?></span>
                <span class="modal-title-text"><?= htmlspecialchars($course['title']) ?></span>
            </h2>
            <div style="display: flex; align-items: center; gap: 15px;">
                <span class="resources-count-badge">
                    <?= count($materialsList) ?> RESOURCES
                </span>
                <button class="modal-close" onclick="closePortal(<?= $course['id'] ?>)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <div class="modal-body">
            <div class="columns-container">
                <?php 
                $categories = [
                    ['title' => 'Lecture Materials', 'icon' => 'fas fa-book-reader', 'items' => $lectures, 'theme' => 'blue'],
                    ['title' => 'Short Notes', 'icon' => 'fas fa-file-alt', 'items' => $notes, 'theme' => 'green'],
                    ['title' => 'Past Papers', 'icon' => 'fas fa-history', 'items' => $papers, 'theme' => 'yellow'],
                ];
                
                foreach($categories as $cat): 
                    $themeColor = '#3b82f6';
                    $themeBg = 'rgba(59, 130, 246, 0.1)';
                    if ($cat['theme'] == 'green') {
                        $themeColor = '#10b981';
                        $themeBg = 'rgba(16, 185, 129, 0.1)';
                    } elseif ($cat['theme'] == 'yellow') {
                        $themeColor = '#f59e0b';
                        $themeBg = 'rgba(245, 158, 11, 0.1)';
                    }
                ?>
                <div class="column-track">
                    <div class="column-header">
                        <h4 class="column-title">
                            <div class="column-icon-box" style="color: <?= $themeColor ?>; background: <?= $themeBg ?>;">
                                <i class="<?= $cat['icon'] ?>"></i>
                            </div>
                            <?= htmlspecialchars($cat['title']) ?>
                            <span class="column-badge" style="color: <?= $themeColor ?>; background: color-mix(in srgb, <?= $themeColor ?> 12%, transparent);"><?= count($cat['items']) ?> FILES</span>
                        </h4>
                    </div>
                    
                    <div class="file-list">
                        <?php if(empty($cat['items'])): ?>
                            <div class="empty-placeholder">
                                <div class="empty-placeholder-icon-wrap">
                                    <i class="fas fa-folder-open"></i>
                                </div>
                                <div class="empty-placeholder-title">No Files Available</div>
                                <div class="empty-placeholder-desc">No documents have been uploaded for this category yet.</div>
                            </div>
                        <?php else: ?>
                            <div class="material-items-grid">
                                <?php foreach($cat['items'] as $file): 
                                    $fileMeta = getFileIconClassAndColor($file['file_path'] ?? '');
                                ?>
                                    <div class="file-item-card">
                                        <div class="file-left">
                                            <div style="width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: color-mix(in srgb, <?= $fileMeta['color'] ?> 15%, transparent); color: <?= $fileMeta['color'] ?>; flex-shrink: 0;">
                                                <i class="<?= $fileMeta['icon'] ?>" style="font-size: 1rem;"></i>
                                            </div>
                                            <div class="file-title" title="<?= htmlspecialchars($file['title']) ?>"><?= htmlspecialchars(cleanMaterialTitle($file['title'])) ?></div>
                                        </div>
                                        <div class="file-actions">
                                            <a href="../<?= htmlspecialchars($file['file_path']) ?>" target="_blank" class="file-action-circle" title="View">
                                                <i class="far fa-eye" style="font-size: 0.7rem;"></i>
                                            </a>
                                            <a href="../<?= htmlspecialchars($file['file_path']) ?>" download class="file-action-circle-primary" title="Download" style="background: <?= $gradVal ?>;">
                                                <i class="fas fa-download" style="font-size: 0.7rem;"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<script>
function openPortal(courseId) {
    const portal = document.getElementById('portal-' + courseId);
    if (portal) {
        portal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}
function closePortal(courseId) {
    const portal = document.getElementById('portal-' + courseId);
    if (portal) {
        portal.classList.remove('active');
        document.body.style.overflow = '';
    }
}
document.addEventListener('DOMContentLoaded', function() {
    // Close on overlay click
    document.querySelectorAll('.portal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });
    // Escape key
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.portal-overlay.active').forEach(o => {
                o.classList.remove('active');
                document.body.style.overflow = '';
            });
        }
    });
});
</script>

<?php include 'footer.php'; ?>
