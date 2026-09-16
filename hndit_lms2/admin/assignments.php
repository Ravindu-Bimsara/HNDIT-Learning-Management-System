<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$message = '';
$error   = '';

// ── CREATE ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_assignment'])) {
    $title    = trim($_POST['title']         ?? '');
    $lecturer = trim($_POST['lecturer_name'] ?? '');
    $semester = $_POST['semester']           ?? '1st';
    $deadline = $_POST['deadline']           ?? '';
    $course_id = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
    $desc     = trim($_POST['description']   ?? '');
    $file_path = null;

    if (!empty($_FILES['assignment_file']['name'])) {
        $dir = '../uploads/assignments/';
        if (!file_exists($dir)) mkdir($dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['assignment_file']['name'], PATHINFO_EXTENSION));
        $fname = uniqid('assign_') . '_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['assignment_file']['tmp_name'], $dir . $fname)) {
            $file_path = 'uploads/assignments/' . $fname;
        } else {
            $error = 'File upload failed.';
        }
    }

    if (empty($error)) {
        if (!empty($title) && !empty($deadline)) {
            $stmt = $pdo->prepare("INSERT INTO assignments (title, lecturer_name, description, semester, deadline, uploaded_by, file_path, course_id) VALUES (?,?,?,?,?,?,?,?)");
            if ($stmt->execute([$title, $lecturer, $desc, $semester, $deadline, $user_id, $file_path, $course_id]))
                $message = 'Assignment created successfully.';
            else $error = 'Database error.';
        } else $error = 'Title and deadline are required.';
    }
}

// ── EDIT ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_assignment'])) {
    $id       = (int)($_POST['edit_id']      ?? 0);
    $title    = trim($_POST['title']         ?? '');
    $lecturer = trim($_POST['lecturer_name'] ?? '');
    $semester = $_POST['semester']           ?? '1st';
    $deadline = $_POST['deadline']           ?? '';
    $course_id = !empty($_POST['course_id']) ? (int)$_POST['course_id'] : null;
    $desc     = trim($_POST['description']   ?? '');

    $existing = $pdo->prepare("SELECT file_path FROM assignments WHERE id=?");
    $existing->execute([$id]);
    $old = $existing->fetch();
    $file_path = $old['file_path'] ?? null;

    if (!empty($_FILES['assignment_file']['name'])) {
        $dir = '../uploads/assignments/';
        if (!file_exists($dir)) mkdir($dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['assignment_file']['name'], PATHINFO_EXTENSION));
        $fname = uniqid('assign_') . '_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['assignment_file']['tmp_name'], $dir . $fname)) {
            if ($file_path && file_exists('../' . $file_path)) unlink('../' . $file_path);
            $file_path = 'uploads/assignments/' . $fname;
        } else {
            $error = 'File upload failed.';
        }
    }

    if (empty($error)) {
        if ($id > 0 && !empty($title) && !empty($deadline)) {
            $stmt = $pdo->prepare("UPDATE assignments SET title=?, lecturer_name=?, description=?, semester=?, deadline=?, file_path=?, course_id=? WHERE id=?");
            if ($stmt->execute([$title, $lecturer, $desc, $semester, $deadline, $file_path, $course_id, $id]))
                $message = 'Assignment updated successfully.';
            else $error = 'Database error.';
        } else $error = 'Title and deadline are required.';
    }
}

// ── DELETE ────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $r = $pdo->prepare("SELECT file_path FROM assignments WHERE id=?");
    $r->execute([$id]);
    $assign = $r->fetch();
    if ($assign && $assign['file_path'] && file_exists('../' . $assign['file_path'])) {
        unlink('../' . $assign['file_path']);
    }
    $pdo->prepare("DELETE FROM assignments WHERE id=?")->execute([$id]);
    $message = 'Assignment deleted.';
}

$allAssign = $pdo->query("SELECT a.*, c.subject_code, c.title as course_title, (SELECT COUNT(*) FROM submissions s WHERE s.assignment_id=a.id) as sub_count FROM assignments a LEFT JOIN courses c ON a.course_id=c.id ORDER BY a.deadline DESC")->fetchAll();

// Fetch courses for dropdown
$courses = $pdo->query("SELECT id, subject_code, title, semester FROM courses ORDER BY semester ASC, title ASC")->fetchAll();
?>

<style>
.edit-overlay{display:none;position:fixed;inset:0;background:rgba(5,10,25,.88);backdrop-filter:blur(10px);z-index:3000;align-items:center;justify-content:center;padding:20px;}
.edit-overlay.open{display:flex;}
.edit-modal{width:100%;max-width:580px;background:#0d1528;border:1px solid rgba(255,255,255,.09);border-radius:22px;overflow:hidden;animation:mIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes mIn{from{opacity:0;transform:translateY(18px) scale(.97)}to{opacity:1;transform:none}}
.edit-modal-head{padding:18px 22px 15px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;}
.edit-modal-head h3{margin:0;font-size:1.05rem;font-weight:700;display:flex;align-items:center;gap:9px;}
.edit-modal-body{padding:20px 22px 22px;max-height:78vh;overflow-y:auto;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.08) transparent;}
.mclose{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:rgba(255,255,255,.7);font-size:.82rem;transition:all .2s;}
.mclose:hover{background:rgba(239,68,68,.15);color:#f87171;border-color:rgba(239,68,68,.3);transform:rotate(90deg);}
.fg{margin-bottom:15px;}
.fg label{display:block;margin-bottom:7px;font-size:.85rem;font-weight:600;}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-bottom:15px;}

/* ── RESPONSIVE PATCH ─────────────────────────────── */
@media (max-width: 768px) {
    /* Main two-column layout → stack */
    .page-content > div[style*="grid-template-columns:1fr 2fr"],
    .page-content > div[style*="grid-template-columns: 1fr 2fr"],
    .page-content > div[style*="grid-template-columns:2fr 1fr"],
    .page-content > div[style*="grid-template-columns: 2fr 1fr"],
    .page-content > div[style*="grid-template-columns: 1fr 1fr"],
    .page-content > div[style*="grid-template-columns:1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
    /* Form rows */
    .frow, .form-row {
        grid-template-columns: 1fr !important;
    }
    /* Reports cards */
    .card-grid[style*="repeat(3"] {
        grid-template-columns: 1fr !important;
    }
    /* Reports bottom grid */
    .page-content > div[style*="grid-template-columns: 1fr 1fr"] {
        grid-template-columns: 1fr !important;
    }
    /* Tables scroll */
    .admin-table {
        font-size: 0.78rem;
    }
    /* Modals full width */
    .edit-overlay { padding: 10px !important; }
    .edit-modal   { max-width: 100% !important; border-radius: 14px !important; }
    /* Submissions marks form stack */
    .sub-card { flex-wrap: wrap; gap: 8px !important; }
    .marks-form { width: 100%; justify-content: flex-end; }
    /* Stat pills wrap */
    div[style*="display:flex"][style*="gap:12px"] { flex-wrap: wrap; }
}
@media (max-width: 480px) {
    .page-content { padding: 10px !important; }
    .glass-panel  { padding: 12px !important; }
    h3 { font-size: 0.9rem !important; }
}


/* ── RESPONSIVE GRID CLASSES ───────────────────────── */
.resp-grid-1-2 { display:grid; grid-template-columns:1fr 2fr; gap:26px; align-items:start; }
.resp-grid-2-1 { display:grid; grid-template-columns:2fr 1fr; gap:20px; }
.resp-grid-1-1 { display:grid; grid-template-columns:1fr 1fr; gap:30px; }
@media (max-width: 768px) {
    .resp-grid-1-2,
    .resp-grid-2-1,
    .resp-grid-1-1 { grid-template-columns: 1fr !important; gap: 16px !important; }
}

</style>

<main class="main-content">
<?php $pageIcon='fas fa-tasks'; $pageTitle='Assignment Management'; $pageDesc='Create and manage semester assignments.'; include 'topbar.php'; ?>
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

        <!-- CREATE FORM -->
        <div class="glass-panel" style="padding:24px;">
            <h3 style="margin-bottom:18px;border-bottom:1px solid var(--card-border);padding-bottom:13px;font-size:1rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-plus-circle" style="color:#3b82f6;"></i> Create Assignment
            </h3>
            <form action="assignments.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="create_assignment" value="1">
                <div class="fg">
                    <label>Assignment Title *</label>
                    <input type="text" name="title" class="glass-input" required placeholder="e.g. OOP Assignment 1">
                </div>
                <div class="frow">
                    <div>
                        <label>Lecturer Name</label>
                        <input type="text" name="lecturer_name" class="glass-input" placeholder="Lecturer">
                    </div>
                    <div>
                        <label>Semester *</label>
                        <select name="semester" id="create-semester" class="glass-input" required onchange="filterSubjects('create')">
                            <option value="">-- Select Semester --</option>
                            <option value="1st">1st</option>
                            <option value="2nd">2nd</option>
                            <option value="3rd">3rd</option>
                            <option value="4th">4th</option>
                        </select>
                    </div>
                </div>
                <div class="fg">
                    <label>Subject Code</label>
                    <select name="course_id" id="create-course-id" class="glass-input">
                        <option value="">-- Select Semester First --</option>
                    </select>
                </div>
                <div class="fg">
                    <label>Deadline *</label>
                    <input type="datetime-local" name="deadline" class="glass-input" required>
                </div>
                <div class="fg">
                    <label>Assignment Document (PDF, Word, ZIP)</label>
                    <input type="file" name="assignment_file" class="glass-input" accept=".pdf,.doc,.docx,.zip,.rar">
                </div>
                <div class="fg">
                    <label>Description</label>
                    <textarea name="description" class="glass-input" rows="4" placeholder="Assignment details…"></textarea>
                </div>
                <button type="submit" style="width:100%;background:linear-gradient(135deg,#3b82f6,#6366f1);border:none;padding:12px;font-size:.92rem;font-weight:700;border-radius:11px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fas fa-paper-plane"></i> Publish Assignment
                </button>
            </form>
        </div>

        <!-- LIST -->
        <div class="glass-panel" style="padding:0;overflow:hidden;">
            <div style="padding:18px 22px 14px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;justify-content:space-between;">
                <h3 style="margin:0;font-size:1rem;display:flex;align-items:center;gap:8px;"><i class="fas fa-layer-group" style="color:#3b82f6;"></i> Assignments</h3>
                <span style="background:rgba(59,130,246,.1);color:#60a5fa;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700;"><?php echo count($allAssign); ?> Total</span>
            </div>

            <?php
            // Group assignments by semester then by course
            $grouped = [];
            foreach ($allAssign as $row) {
                $sem = $row['semester'];
                $course = ($row['subject_code'] && $row['course_title'])
                    ? $row['subject_code'] . ' — ' . $row['course_title']
                    : 'General';
                $grouped[$sem][$course][] = $row;
            }
            $semOrder = ['1st','2nd','3rd','4th'];
            $activeSem = '';
            foreach ($semOrder as $s) { if (!empty($grouped[$s])) { $activeSem = $s; break; } }
            ?>

            <!-- Semester Tabs -->
            <div style="display:flex;gap:0;border-bottom:1px solid var(--card-border);overflow-x:auto;" id="sem-tabs">
                <?php foreach ($semOrder as $s):
                    $count = !empty($grouped[$s]) ? array_sum(array_map('count', $grouped[$s])) : 0;
                    $isActive = ($s === $activeSem);
                ?>
                <button onclick="switchSem('<?php echo $s; ?>')"
                    id="tab-<?php echo $s; ?>"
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
            <div id="sem-panel-<?php echo $s; ?>" style="display:<?php echo ($s === $activeSem) ? 'block' : 'none'; ?>;padding:18px 20px;">
                <?php if (empty($grouped[$s])): ?>
                <div style="text-align:center;padding:40px 20px;color:rgba(255,255,255,.3);">
                    <i class="fas fa-folder-open" style="font-size:2rem;margin-bottom:10px;display:block;"></i>
                    No assignments for <?php echo $s; ?> semester yet.
                </div>
                <?php else: ?>
                    <?php foreach ($grouped[$s] as $courseName => $assigns): ?>
                    <div style="margin-bottom:22px;">
                        <!-- Course Header -->
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;cursor:pointer;"
                             onclick="toggleCourse(this)">
                            <div style="flex:1;height:1px;background:rgba(255,255,255,.07);"></div>
                            <span style="background:rgba(99,102,241,.12);color:#a5b4fc;padding:4px 13px;border-radius:20px;font-size:.78rem;font-weight:700;white-space:nowrap;">
                                <i class="fas fa-book-open" style="margin-right:5px;font-size:.72rem;"></i><?php echo htmlspecialchars($courseName); ?>
                                <span style="opacity:.6;margin-left:4px;">(<?php echo count($assigns); ?>)</span>
                            </span>
                            <div style="flex:1;height:1px;background:rgba(255,255,255,.07);"></div>
                            <i class="fas fa-chevron-down" style="color:rgba(255,255,255,.3);font-size:.72rem;transition:transform .2s;"></i>
                        </div>
                        <!-- Assignments for this course -->
                        <div class="course-assign-list">
                        <?php foreach ($assigns as $row):
                            $deadlineTs   = strtotime($row['deadline']);
                            $isPast       = $deadlineTs < time();
                            $deadlineColor = $isPast ? '#f87171' : '#34d399';
                        ?>
                        <div style="display:flex;align-items:center;gap:12px;padding:12px 14px;background:rgba(255,255,255,.025);border-radius:10px;margin-bottom:7px;border:1px solid rgba(255,255,255,.05);transition:background .2s;"
                             onmouseover="this.style.background='rgba(255,255,255,.05)'"
                             onmouseout="this.style.background='rgba(255,255,255,.025)'">
                            <div style="width:34px;height:34px;border-radius:9px;background:rgba(59,130,246,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fas fa-tasks" style="color:#60a5fa;font-size:.9rem;"></i>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($row['title']); ?></div>
                                <div style="font-size:.75rem;margin-top:3px;display:flex;align-items:center;gap:10px;">
                                    <?php if ($row['lecturer_name']): ?>
                                    <span style="color:rgba(255,255,255,.4);"><i class="fas fa-user" style="margin-right:3px;font-size:.7rem;"></i><?php echo htmlspecialchars($row['lecturer_name']); ?></span>
                                    <?php endif; ?>
                                    <span style="color:<?php echo $deadlineColor; ?>;"><i class="fas fa-clock" style="margin-right:3px;font-size:.7rem;"></i><?php echo date('M d, Y H:i', $deadlineTs); ?></span>
                                </div>
                            </div>
                            <span style="background:rgba(59,130,246,.1);color:#60a5fa;padding:3px 9px;border-radius:6px;font-size:.76rem;font-weight:700;flex-shrink:0;">
                                <i class="fas fa-paper-plane" style="margin-right:3px;font-size:.7rem;"></i><?php echo $row['sub_count']; ?>
                            </span>
                            <div style="display:flex;gap:6px;flex-shrink:0;">
                                <a href="submissions.php?assignment_id=<?php echo $row['id']; ?>" class="action-btn btn-view" style="text-decoration:none;width:30px;height:30px;font-size:.78rem;" title="Submissions"><i class="fas fa-eye"></i></a>
                                <button class="action-btn edit-btn" style="background:rgba(59,130,246,.15);color:#60a5fa;border:1px solid rgba(59,130,246,.25);width:30px;height:30px;font-size:.78rem;"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-title="<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>"
                                    data-lecturer="<?php echo htmlspecialchars($row['lecturer_name'] ?? '', ENT_QUOTES); ?>"
                                    data-semester="<?php echo $row['semester']; ?>"
                                    data-deadline="<?php echo date('Y-m-d\TH:i', strtotime($row['deadline'])); ?>"
                                    data-desc="<?php echo htmlspecialchars($row['description'] ?? '', ENT_QUOTES); ?>"
                                    data-filepath="<?php echo htmlspecialchars($row['file_path'] ?? '', ENT_QUOTES); ?>"
                                    data-course-id="<?php echo $row['course_id'] ?? ''; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this assignment?');" style="width:30px;height:30px;font-size:.78rem;"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    </div>
</main>

<script>
function switchSem(sem) {
    ['1st','2nd','3rd','4th'].forEach(s => {
        const tab   = document.getElementById('tab-' + s);
        const panel = document.getElementById('sem-panel-' + s);
        const active = (s === sem);
        panel.style.display = active ? 'block' : 'none';
        tab.style.background   = active ? 'rgba(59,130,246,.12)' : 'transparent';
        tab.style.color        = active ? '#60a5fa' : 'rgba(255,255,255,.45)';
        tab.style.borderBottom = active ? '2px solid #3b82f6' : '2px solid transparent';
    });
}
function toggleCourse(header) {
    const list = header.nextElementSibling;
    const icon = header.querySelector('.fa-chevron-down');
    const open = list.style.display !== 'none';
    list.style.display = open ? 'none' : 'block';
    icon.style.transform = open ? 'rotate(-90deg)' : 'rotate(0deg)';
}
</script>

<!-- EDIT MODAL -->
<div class="edit-overlay" id="edit-overlay">
    <div class="edit-modal">
        <div class="edit-modal-head">
            <h3><i class="fas fa-edit" style="color:#3b82f6;"></i> Edit Assignment</h3>
            <button class="mclose" onclick="closeEdit()"><i class="fas fa-times"></i></button>
        </div>
        <div class="edit-modal-body">
            <form action="assignments.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_assignment" value="1">
                <input type="hidden" name="edit_id" id="e-id">
                <div class="fg">
                    <label>Assignment Title *</label>
                    <input type="text" name="title" id="e-title" class="glass-input" required>
                </div>
                <div class="frow">
                    <div>
                        <label>Lecturer Name</label>
                        <input type="text" name="lecturer_name" id="e-lecturer" class="glass-input">
                    </div>
                    <div>
                        <label>Semester *</label>
                        <select name="semester" id="e-semester" class="glass-input" onchange="filterSubjects('edit')">
                            <option value="">-- Select Semester --</option>
                            <option value="1st">1st</option>
                            <option value="2nd">2nd</option>
                            <option value="3rd">3rd</option>
                            <option value="4th">4th</option>
                        </select>
                    </div>
                </div>
                <div class="fg">
                    <label>Subject Code</label>
                    <select name="course_id" id="e-course-id" class="glass-input">
                        <option value="">-- Select Semester First --</option>
                    </select>
                </div>
                <div class="fg">
                    <label>Deadline *</label>
                    <input type="datetime-local" name="deadline" id="e-deadline" class="glass-input" required>
                </div>
                <div class="fg">
                    <label>Update Document (Optional)</label>
                    <input type="file" name="assignment_file" class="glass-input" accept=".pdf,.doc,.docx,.zip,.rar">
                    <div id="e-current-file" style="margin-top:8px;font-size:0.8rem;"></div>
                </div>
                <div class="fg">
                    <label>Description</label>
                    <textarea name="description" id="e-desc" class="glass-input" rows="4"></textarea>
                </div>
                <div style="display:flex;gap:12px;margin-top:6px;">
                    <button type="button" onclick="closeEdit()" style="flex:1;padding:11px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.8);cursor:pointer;font-weight:600;">Cancel</button>
                    <button type="submit" style="flex:2;padding:11px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#6366f1);border:none;color:#fff;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Courses data organized by semester
const coursesBySemester = {
    <?php 
    $groupedCourses = [];
    foreach($courses as $course): 
        if(!isset($groupedCourses[$course['semester']])) {
            $groupedCourses[$course['semester']] = [];
        }
        $groupedCourses[$course['semester']][] = $course;
    endforeach;
    
    foreach($groupedCourses as $semester => $semesterCourses): 
    ?>
    '<?= $semester ?>': [
        <?php foreach($semesterCourses as $course): ?>
        { id: <?= $course['id'] ?>, code: '<?= htmlspecialchars($course['subject_code'], ENT_QUOTES) ?>', title: '<?= htmlspecialchars($course['title'], ENT_QUOTES) ?>' },
        <?php endforeach; ?>
    ],
    <?php endforeach; ?>
};

// Function to filter subjects based on semester
function filterSubjects(formType) {
    const semesterSelect = document.getElementById(formType + '-semester');
    const courseSelect = document.getElementById(formType + '-course-id');
    const selectedSemester = semesterSelect.value;
    
    // Clear existing options
    courseSelect.innerHTML = '<option value="">-- Select Subject --</option>';
    
    if (!selectedSemester) {
        courseSelect.innerHTML = '<option value="">-- Select Semester First --</option>';
        return;
    }
    
    // Get courses for selected semester
    const courses = coursesBySemester[selectedSemester] || [];
    
    // Add filtered courses to dropdown
    courses.forEach(course => {
        const option = document.createElement('option');
        option.value = course.id;
        option.textContent = course.code + ' - ' + course.title;
        courseSelect.appendChild(option);
    });
}

function openEdit(id, title, lecturer, semester, deadline, desc, filepath, courseId) {
    document.getElementById('e-id').value = id;
    document.getElementById('e-title').value = title;
    document.getElementById('e-lecturer').value = lecturer;
    document.getElementById('e-deadline').value = deadline;
    document.getElementById('e-desc').value = desc;
    
    const fileContainer = document.getElementById('e-current-file');
    if (filepath) {
        fileContainer.innerHTML = 'Current File: <a href="../' + filepath + '" target="_blank" style="color:#60a5fa;text-decoration:none;"><i class="fas fa-download"></i> Download</a>';
    } else {
        fileContainer.innerHTML = '<span style="color:#9ca3af;">No document attached</span>';
    }

    const sel = document.getElementById('e-semester');
    for (let o of sel.options) o.selected = (o.value === semester);

    // Filter subjects based on semester (using actual edit modal IDs)
    const courseSel = document.getElementById('e-course-id');
    courseSel.innerHTML = '<option value="">-- Select Subject --</option>';
    const semCourses = coursesBySemester[semester] || [];
    semCourses.forEach(course => {
        const option = document.createElement('option');
        option.value = course.id;
        option.textContent = course.code + ' - ' + course.title;
        courseSel.appendChild(option);
    });

    // Select the course after filtering
    for (let o of courseSel.options) o.selected = (String(o.value) === String(courseId));
    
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
    openEdit(btn.dataset.id, btn.dataset.title, btn.dataset.lecturer, btn.dataset.semester, btn.dataset.deadline, btn.dataset.desc, btn.dataset.filepath, btn.dataset.courseId);
});
</script>

<?php include 'footer.php'; ?>
