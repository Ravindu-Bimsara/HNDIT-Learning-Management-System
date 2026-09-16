<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['grade_submission'])) {
    $submission_id = $_POST['submission_id'] ?? '';
    $marks = $_POST['marks'] ?? '';
    if (!empty($submission_id) && $marks !== '') {
        $stmt = $pdo->prepare("UPDATE submissions SET marks = ? WHERE id = ?");
        if ($stmt->execute([$marks, $submission_id]))
            $message = "Marks updated successfully.";
        else
            $error = "Failed to update marks.";
    }
}

// Fetch all submissions with course/semester info
$assignment_id   = isset($_GET['assignment_id']) ? (int)$_GET['assignment_id'] : 0;
$filter_lecturer = isset($_GET['lecturer_name']) ? trim($_GET['lecturer_name']) : '';

// Fetch distinct lecturer names from assignments
$lecturers = $pdo->query("SELECT DISTINCT lecturer_name FROM assignments WHERE lecturer_name IS NOT NULL AND lecturer_name != '' ORDER BY lecturer_name ASC")->fetchAll();

$params = [];
$where  = [];
if ($assignment_id > 0)   { $where[] = 's.assignment_id = ?'; $params[] = $assignment_id; }
if ($filter_lecturer !== '') { $where[] = 'a.lecturer_name = ?'; $params[] = $filter_lecturer; }
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "
    SELECT s.*, u.name, u.reg_number,
           a.title as assignment_title, a.semester, a.deadline,
           c.subject_code, c.title as course_title,
           a.lecturer_name
    FROM submissions s
    JOIN users u ON s.student_id = u.id
    JOIN assignments a ON s.assignment_id = a.id
    LEFT JOIN courses c ON a.course_id = c.id
    $whereSQL
    ORDER BY a.semester ASC, c.subject_code ASC, s.submitted_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$allSubs = $stmt->fetchAll();

// Group by semester -> course -> assignment
$grouped = [];
foreach ($allSubs as $row) {
    $sem    = $row['semester'] ?? 'Unknown';
    $course = ($row['subject_code'] && $row['course_title'])
              ? $row['subject_code'] . ' — ' . $row['course_title']
              : 'General';
    $assign = $row['assignment_title'];
    $grouped[$sem][$course][$assign][] = $row;
}

$semOrder = ['1st','2nd','3rd','4th'];
$activeSem = '';
foreach ($semOrder as $s) { if (!empty($grouped[$s])) { $activeSem = $s; break; } }

$totalSubs   = count($allSubs);
$gradedCount = count(array_filter($allSubs, fn($r) => $r['marks'] !== null && $r['marks'] !== ''));
?>

<style>
.sub-card{display:flex;align-items:center;gap:12px;padding:12px 14px;background:rgba(255,255,255,.025);border-radius:10px;margin-bottom:7px;border:1px solid rgba(255,255,255,.05);transition:background .2s;}
.sub-card:hover{background:rgba(255,255,255,.05);}
.marks-form{display:flex;gap:6px;align-items:center;}
.marks-form input[type=number]{width:65px;padding:5px 8px;border-radius:7px;}
.marks-form button{padding:5px 10px;border-radius:7px;}
.stat-pill{display:flex;align-items:center;gap:6px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:10px;padding:8px 16px;font-size:.82rem;}

/* Subject dropdown */
.subject-select-wrap{padding:16px 20px;border-bottom:1px solid var(--card-border);}
.subject-select-wrap select{width:100%;max-width:480px;padding:9px 14px;border-radius:10px;font-size:.88rem;background:var(--admin-surface2);border:1px solid var(--admin-border);color:var(--admin-text);cursor:pointer;-webkit-appearance:none;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 8L1 3h10z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;padding-right:32px;}
.subject-select-wrap select:focus{outline:none;border-color:var(--admin-accent);box-shadow:0 0 0 2px var(--admin-glow);}
.subject-select-wrap select option{background:var(--admin-surface2);color:var(--admin-text);}

/* Subject detail panel */
.subject-detail{display:none;padding:20px;}
.subject-detail.active{display:block;}

/* Assignment block */
.assign-header{display:flex;align-items:center;gap:10px;margin:12px 0 8px;cursor:pointer;}
.assign-header-label{background:rgba(16,185,129,.1);color:#10b981;padding:3px 12px;border-radius:20px;font-size:.78rem;font-weight:700;white-space:nowrap;}
.assign-block{display:none;margin-bottom:10px;}

@media(max-width:768px){
    .sub-card{flex-wrap:wrap !important;gap:8px !important;}
    .marks-form{width:100%;margin-top:6px;}
    .marks-form input[type=number]{flex:1;}
    .stat-pill{font-size:.78rem;padding:6px 10px;}
    .edit-overlay{padding:10px !important;}
    .edit-modal{max-width:100% !important;border-radius:14px !important;}
}
@media(max-width:480px){
    .page-content{padding:10px !important;}
    .glass-panel{padding:12px !important;}
    .sub-card{padding:10px !important;}
}
</style>

<main class="main-content">
<?php $pageIcon='fas fa-inbox'; $pageTitle='Submission Grading'; $pageDesc='Review student work and assign marks.'; include 'topbar.php'; ?>
<div class="page-content">

<?php if($message): ?>
<div style="background:rgba(16,185,129,.1);color:#10b981;padding:13px 18px;border-radius:10px;margin-bottom:18px;border:1px solid rgba(16,185,129,.3);display:flex;align-items:center;gap:8px;">
    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>
<?php if($error): ?>
<div style="background:rgba(239,68,68,.1);color:#f87171;padding:13px 18px;border-radius:10px;margin-bottom:18px;border:1px solid rgba(239,68,68,.3);display:flex;align-items:center;gap:8px;">
    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
</div>
<?php endif; ?>

<!-- Stats Row -->
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px;">
    <div class="stat-pill"><i class="fas fa-paper-plane" style="color:#60a5fa;"></i> <strong><?php echo $totalSubs; ?></strong> Total Submissions</div>
    <div class="stat-pill"><i class="fas fa-check-circle" style="color:#10b981;"></i> <strong><?php echo $gradedCount; ?></strong> Graded</div>
    <div class="stat-pill"><i class="fas fa-hourglass-half" style="color:#fbbf24;"></i> <strong><?php echo $totalSubs - $gradedCount; ?></strong> Pending</div>
</div>

<!-- Lecturer Filter -->
<form method="GET" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:22px;">
    <?php if ($assignment_id > 0): ?>
    <input type="hidden" name="assignment_id" value="<?php echo $assignment_id; ?>">
    <?php endif; ?>
    <label style="font-size:.82rem;color:rgba(255,255,255,.5);white-space:nowrap;display:flex;align-items:center;gap:6px;">
        <i class="fas fa-chalkboard-teacher"></i> Filter by Lecturer:
    </label>
    <select name="lecturer_name" class="glass-input" style="min-width:200px;max-width:300px;padding:7px 12px;font-size:.85rem;" onchange="this.form.submit()">
        <option value="">All Lecturers</option>
        <?php foreach ($lecturers as $lec): ?>
        <option value="<?php echo htmlspecialchars($lec['lecturer_name']); ?>" <?php echo ($filter_lecturer === $lec['lecturer_name']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($lec['lecturer_name']); ?>
        </option>
        <?php endforeach; ?>
    </select>
    <?php if ($filter_lecturer !== ''): ?>
    <a href="submissions.php<?php echo $assignment_id > 0 ? '?assignment_id='.$assignment_id : ''; ?>"
       style="font-size:.8rem;color:#f87171;text-decoration:none;display:flex;align-items:center;gap:4px;">
        <i class="fas fa-times-circle"></i> Clear
    </a>
    <?php endif; ?>
</form>

<div class="glass-panel" style="padding:0;overflow:hidden;">
    <div style="padding:18px 22px 14px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;justify-content:space-between;">
        <h3 style="margin:0;font-size:1rem;display:flex;align-items:center;gap:8px;">
            <i class="fas fa-layer-group" style="color:#3b82f6;"></i> Submissions
        </h3>
        <span style="background:rgba(59,130,246,.1);color:#60a5fa;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700;"><?php echo $totalSubs; ?> Total</span>
    </div>

    <!-- Semester Tabs -->
    <div style="display:flex;gap:0;border-bottom:1px solid var(--card-border);overflow-x:auto;">
        <?php foreach ($semOrder as $s):
            $count = !empty($grouped[$s]) ? array_sum(array_map(fn($c) => array_sum(array_map('count', $c)), $grouped[$s])) : 0;
            $isActive = ($s === $activeSem);
        ?>
        <button onclick="switchSem('<?php echo $s; ?>')" id="tab-<?php echo $s; ?>"
            style="padding:12px 20px;border:none;background:<?php echo $isActive ? 'rgba(59,130,246,.12)' : 'transparent'; ?>;
            color:<?php echo $isActive ? '#60a5fa' : 'rgba(255,255,255,.45)'; ?>;
            border-bottom:2px solid <?php echo $isActive ? '#3b82f6' : 'transparent'; ?>;
            font-weight:700;font-size:.85rem;cursor:pointer;white-space:nowrap;transition:all .2s;display:flex;align-items:center;gap:7px;">
            <?php echo $s; ?> Semester
            <?php if ($count > 0): ?>
            <span style="background:rgba(59,130,246,.15);color:#60a5fa;padding:1px 7px;border-radius:10px;font-size:.72rem;"><?php echo $count; ?></span>
            <?php endif; ?>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Semester Panels -->
    <?php foreach ($semOrder as $s): ?>
    <div id="sem-panel-<?php echo $s; ?>" style="display:<?php echo ($s===$activeSem)?'block':'none'; ?>;">

        <?php if (empty($grouped[$s])): ?>
        <div style="text-align:center;padding:40px 20px;color:rgba(255,255,255,.3);">
            <i class="fas fa-folder-open" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
            No submissions for <?php echo $s; ?> semester yet.
        </div>
        <?php else: ?>

        <!-- Subject Dropdown -->
        <div class="subject-select-wrap">
            <label style="font-size:.8rem;color:rgba(255,255,255,.45);margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                <i class="fas fa-book-open"></i> Select a subject to view submissions
            </label>
            <select onchange="showSubject('<?php echo $s; ?>', this.value)" id="subj-select-<?php echo $s; ?>">
                <option value="">— Select Subject —</option>
                <?php $oi = 0; foreach ($grouped[$s] as $courseName => $assignments): 
                    $total = array_sum(array_map('count', $assignments));
                    $safe  = htmlspecialchars($courseName);
                ?>
                <option value="<?php echo $s.'_'.$oi; ?>"><?php echo $safe; ?> (<?php echo $total; ?> submission<?php echo $total!=1?'s':''; ?>)</option>
                <?php $oi++; endforeach; ?>
            </select>
        </div>

        <!-- Subject Detail Panels -->
        <?php $courseIdx = 0; foreach ($grouped[$s] as $courseName => $assignments): 
            $safeId = $s . '_' . $courseIdx;
            $totalSubs_course = array_sum(array_map('count', $assignments));
            $graded_course    = 0;
            foreach ($assignments as $subs) foreach ($subs as $r) if ($r['marks'] !== null && $r['marks'] !== '') $graded_course++;
        ?>
        <div class="subject-detail" id="detail-<?php echo $safeId; ?>">

            <!-- Course Info Bar -->
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:16px;padding:12px 16px;background:rgba(99,102,241,.08);border-radius:10px;border:1px solid rgba(99,102,241,.15);">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,#6366f1,#3b82f6);display:flex;align-items:center;justify-content:center;font-size:.9rem;">
                        <i class="fas fa-book-open" style="color:#fff;"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:.92rem;"><?php echo htmlspecialchars($courseName); ?></div>
                        <div style="font-size:.75rem;color:rgba(255,255,255,.45);"><?php echo $s; ?> Semester</div>
                    </div>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <span style="background:rgba(59,130,246,.12);color:#60a5fa;padding:4px 12px;border-radius:8px;font-size:.76rem;font-weight:700;">
                        <i class="fas fa-paper-plane"></i> <?php echo $totalSubs_course; ?> Submissions
                    </span>
                    <span style="background:rgba(16,185,129,.1);color:#10b981;padding:4px 12px;border-radius:8px;font-size:.76rem;font-weight:700;">
                        <i class="fas fa-check-circle"></i> <?php echo $graded_course; ?> Graded
                    </span>
                    <span style="background:rgba(245,158,11,.1);color:#fbbf24;padding:4px 12px;border-radius:8px;font-size:.76rem;font-weight:700;">
                        <i class="fas fa-hourglass-half"></i> <?php echo $totalSubs_course - $graded_course; ?> Pending
                    </span>
                </div>
            </div>

            <!-- Assignments inside this subject -->
            <?php foreach ($assignments as $assignTitle => $subs): ?>
            <div class="assign-header" onclick="toggleAssign(this)">
                <div style="flex:1;height:1px;background:rgba(255,255,255,.06);"></div>
                <span class="assign-header-label">
                    <i class="fas fa-tasks" style="margin-right:5px;font-size:.7rem;"></i>
                    <?php echo htmlspecialchars($assignTitle); ?>
                    <span style="opacity:.6;margin-left:5px;"><?php echo count($subs); ?> submission<?php echo count($subs)!=1?'s':''; ?></span>
                </span>
                <div style="flex:1;height:1px;background:rgba(255,255,255,.06);"></div>
                <i class="fas fa-chevron-down" style="color:rgba(255,255,255,.3);font-size:.72rem;transition:transform .25s;transform:rotate(-90deg);"></i>
            </div>
            <div class="assign-block">
            <?php foreach ($subs as $row):
                $isGraded  = ($row['marks'] !== null && $row['marks'] !== '');
                $isPastDue = strtotime($row['deadline']) < time();
            ?>
            <div class="sub-card">
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#6366f1);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.82rem;flex-shrink:0;">
                    <?php echo strtoupper(substr($row['name'],0,1)); ?>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.88rem;"><?php echo htmlspecialchars($row['name']); ?></div>
                    <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px;display:flex;gap:10px;flex-wrap:wrap;">
                        <span><i class="fas fa-id-card" style="margin-right:3px;font-size:.68rem;"></i><?php echo htmlspecialchars($row['reg_number']); ?></span>
                        <span><i class="fas fa-clock" style="margin-right:3px;font-size:.68rem;"></i><?php echo date('M d, Y h:i A', strtotime($row['submitted_at'])); ?></span>
                        <?php if ($row['lecturer_name']): ?>
                        <span><i class="fas fa-chalkboard-teacher" style="margin-right:3px;font-size:.68rem;"></i><?php echo htmlspecialchars($row['lecturer_name']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if ($isGraded): ?>
                <span style="background:rgba(16,185,129,.12);color:#10b981;padding:3px 10px;border-radius:8px;font-size:.76rem;font-weight:700;flex-shrink:0;">
                    <?php echo $row['marks']; ?>/100
                </span>
                <?php else: ?>
                <span style="background:rgba(245,158,11,.1);color:#fbbf24;padding:3px 10px;border-radius:8px;font-size:.76rem;font-weight:700;flex-shrink:0;">
                    Pending
                </span>
                <?php endif; ?>
                <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank"
                   style="width:30px;height:30px;border-radius:8px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.6);text-decoration:none;font-size:.78rem;flex-shrink:0;transition:all .2s;"
                   onmouseover="this.style.background='rgba(59,130,246,.15)';this.style.color='#60a5fa'"
                   onmouseout="this.style.background='rgba(255,255,255,.05)';this.style.color='rgba(255,255,255,.6)'">
                    <i class="fas fa-download"></i>
                </a>
                <form action="submissions.php" method="POST" class="marks-form">
                    <input type="hidden" name="grade_submission" value="1">
                    <input type="hidden" name="submission_id" value="<?php echo $row['id']; ?>">
                    <input type="number" name="marks" class="glass-input" min="0" max="100"
                           value="<?php echo htmlspecialchars((string)($row['marks'] ?? '')); ?>"
                           placeholder="0-100" required>
                    <button type="submit" class="glass-btn" title="Save marks"><i class="fas fa-check"></i></button>
                </form>
            </div>
            <?php endforeach; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php $courseIdx++; endforeach; ?>

        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

</div>
</main>

<script>
function switchSem(sem) {
    ['1st','2nd','3rd','4th'].forEach(s => {
        const tab   = document.getElementById('tab-' + s);
        const panel = document.getElementById('sem-panel-' + s);
        const active = (s === sem);
        panel.style.display    = active ? 'block' : 'none';
        tab.style.background   = active ? 'rgba(59,130,246,.12)' : 'transparent';
        tab.style.color        = active ? '#60a5fa' : 'rgba(255,255,255,.45)';
        tab.style.borderBottom = active ? '2px solid #3b82f6' : '2px solid transparent';
    });
}

function showSubject(sem, safeId) {
    // Hide all detail panels for this semester
    document.querySelectorAll('#sem-panel-' + sem + ' .subject-detail').forEach(el => {
        el.classList.remove('active');
    });
    if (!safeId) return;
    const panel = document.getElementById('detail-' + safeId);
    if (panel) panel.classList.add('active');
}

function toggleAssign(header) {
    const block = header.nextElementSibling;
    const icon  = header.querySelector('.fa-chevron-down');
    const isHidden = block.style.display === 'none' || block.style.display === '';
    block.style.display  = isHidden ? 'block' : 'none';
    icon.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(-90deg)';
}
</script>

<?php include 'footer.php'; ?>
