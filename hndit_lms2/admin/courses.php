<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$message = '';
$error   = '';

// ── ADD ───────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_course'])) {
    $subject_code = trim($_POST['subject_code'] ?? '');
    $title        = trim($_POST['title']        ?? '');
    $semester     = $_POST['semester']          ?? '1st';
    $category     = $_POST['category']          ?? 'Core';

    if (!empty($subject_code) && !empty($title)) {
        $stmt = $pdo->prepare("INSERT INTO courses (subject_code, title, semester, category) VALUES (?,?,?,?)");
        if ($stmt->execute([$subject_code, $title, $semester, $category]))
            $message = 'Course added successfully.';
        else $error = 'Failed to add course.';
    } else $error = 'Subject code and title are required.';
}

// ── EDIT ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_course'])) {
    $id           = (int)($_POST['edit_id']     ?? 0);
    $subject_code = trim($_POST['subject_code'] ?? '');
    $title        = trim($_POST['title']        ?? '');
    $semester     = $_POST['semester']          ?? '1st';
    $category     = $_POST['category']          ?? 'Core';

    if ($id > 0 && !empty($subject_code) && !empty($title)) {
        $stmt = $pdo->prepare("UPDATE courses SET subject_code=?, title=?, semester=?, category=? WHERE id=?");
        if ($stmt->execute([$subject_code, $title, $semester, $category, $id]))
            $message = 'Course updated successfully.';
        else $error = 'Failed to update course.';
    } else $error = 'All fields are required.';
}

// ── DELETE ────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([$id]);
    $message = 'Course deleted.';
}

$allCourses = $pdo->query("SELECT * FROM courses ORDER BY semester ASC, title ASC")->fetchAll();
$semCounts = ['1st' => 0, '2nd' => 0, '3rd' => 0, '4th' => 0];
foreach ($allCourses as $c) {
    if (isset($semCounts[$c['semester']])) $semCounts[$c['semester']]++;
}
?>

<style>
.edit-overlay{display:none;position:fixed;inset:0;background:rgba(5,10,25,.88);backdrop-filter:blur(10px);z-index:3000;align-items:center;justify-content:center;padding:20px;}
.edit-overlay.open{display:flex;}
.edit-modal{width:100%;max-width:520px;background:#0d1528;border:1px solid rgba(255,255,255,.09);border-radius:22px;overflow:hidden;animation:mIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes mIn{from{opacity:0;transform:translateY(18px) scale(.97)}to{opacity:1;transform:none}}
.edit-modal-head{padding:18px 22px 15px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;}
.edit-modal-head h3{margin:0;font-size:1.05rem;font-weight:700;display:flex;align-items:center;gap:9px;}
.edit-modal-body{padding:20px 22px 22px;}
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
    #sem-tabs { -webkit-overflow-scrolling: touch; }
    .sem-tab { padding: 10px 14px; font-size: 0.8rem; }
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
.resp-grid-1-2 { display:grid; grid-template-columns:1fr 2fr; gap:26px; align-items:start; min-width:0; }
.resp-grid-2-1 { display:grid; grid-template-columns:2fr 1fr; gap:20px; min-width:0; }
.resp-grid-1-1 { display:grid; grid-template-columns:1fr 1fr; gap:30px; min-width:0; }
.resp-grid-1-2 > *, .resp-grid-2-1 > *, .resp-grid-1-1 > * { min-width: 0; }
@media (max-width: 768px) {
    .resp-grid-1-2,
    .resp-grid-2-1,
    .resp-grid-1-1 { grid-template-columns: 1fr !important; gap: 16px !important; }
}

/* ── SEMESTER TABS (style matched to materials.php) ── */
#sem-tabs { display:flex; gap:0; border-bottom:1px solid var(--card-border); overflow-x:auto; }
.sem-tab { padding:12px 20px; border:none; background:transparent; color:rgba(255,255,255,.45); border-bottom:2px solid transparent; font-weight:700; font-size:.85rem; cursor:pointer; white-space:nowrap; transition:all .2s; display:flex; align-items:center; gap:7px; font-family:'Outfit',sans-serif; }
.sem-tab .count { background:rgba(139,92,246,.15); color:#a78bfa; padding:1px 7px; border-radius:10px; font-size:.72rem; }

</style>

<main class="main-content">
    <?php $pageIcon='fas fa-book-open'; $pageTitle='Course Management'; $pageDesc='Add, update, and manage academic courses.'; include 'topbar.php'; ?>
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
                <i class="fas fa-plus" style="color:#8b5cf6;"></i> Add Subject
            </h3>
            <form action="courses.php" method="POST">
                <input type="hidden" name="add_course" value="1">
                <div class="fg">
                    <label>Subject Code *</label>
                    <input type="text" name="subject_code" class="glass-input" required placeholder="e.g. HNDIT1012">
                </div>
                <div class="fg">
                    <label>Course Title *</label>
                    <input type="text" name="title" class="glass-input" required placeholder="Course name">
                </div>
                <div class="frow">
                    <div>
                        <label>Semester *</label>
                        <select name="semester" class="glass-input" required>
                            <option value="1st">1st</option>
                            <option value="2nd">2nd</option>
                            <option value="3rd">3rd</option>
                            <option value="4th">4th</option>
                        </select>
                    </div>
                    <div>
                        <label>Category</label>
                        <select name="category" class="glass-input">
                            <option value="Core">Core</option>
                            <option value="Elective">Elective</option>
                        </select>
                    </div>
                </div>
                <button type="submit" style="width:100%;background:linear-gradient(135deg,#8b5cf6,#6366f1);border:none;padding:12px;font-size:.92rem;font-weight:700;border-radius:11px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fas fa-plus-circle"></i> Add Course
                </button>
            </form>
        </div>

        <!-- LIST -->
        <div>
            <div class="glass-panel" style="padding:16px 20px;margin-bottom:18px;">
                <input type="text" id="course-search" class="glass-input" placeholder="Search by code, title or semester…" oninput="filterCourses()">
            </div>
            <div class="glass-panel" style="padding:0;overflow:hidden;">
                <div style="padding:16px 22px 12px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;justify-content:space-between;">
                    <h3 style="margin:0;font-size:1rem;display:flex;align-items:center;gap:8px;"><i class="fas fa-list" style="color:#8b5cf6;"></i> <span id="list-title">1st Semester</span></h3>
                    <span style="background:rgba(139,92,246,.12);color:#a78bfa;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700;" id="list-count"><?php echo $semCounts['1st']; ?> Total</span>
                </div>

                <!-- Semester Tabs -->
                <div id="sem-tabs">
                    <button type="button" class="sem-tab" id="tab-1st" onclick="setSemTab('1st',this)"
                        style="background:rgba(139,92,246,.12);color:#a78bfa;border-bottom:2px solid #a78bfa;">
                        <i class="fas fa-layer-group"></i> 1st Semester <span class="count"><?php echo $semCounts['1st']; ?></span>
                    </button>
                    <button type="button" class="sem-tab" id="tab-2nd" onclick="setSemTab('2nd',this)">
                        <i class="fas fa-layer-group"></i> 2nd Semester <span class="count"><?php echo $semCounts['2nd']; ?></span>
                    </button>
                    <button type="button" class="sem-tab" id="tab-3rd" onclick="setSemTab('3rd',this)">
                        <i class="fas fa-layer-group"></i> 3rd Semester <span class="count"><?php echo $semCounts['3rd']; ?></span>
                    </button>
                    <button type="button" class="sem-tab" id="tab-4th" onclick="setSemTab('4th',this)">
                        <i class="fas fa-layer-group"></i> 4th Semester <span class="count"><?php echo $semCounts['4th']; ?></span>
                    </button>
                </div>
                <div style="overflow-x:auto;">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Semester</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($allCourses as $row): ?>
                            <tr data-semester="<?php echo htmlspecialchars($row['semester'], ENT_QUOTES); ?>">
                                <td style="font-weight:600;color:#a78bfa;"><?php echo htmlspecialchars($row['subject_code']); ?></td>
                                <td style="font-size:.9rem;"><?php echo htmlspecialchars($row['title']); ?></td>
                                <td><span style="background:rgba(99,102,241,.12);color:#a5b4fc;padding:3px 9px;border-radius:6px;font-size:.78rem;font-weight:700;"><?php echo $row['semester']; ?></span></td>
                                <td style="font-size:.84rem;opacity:.75;"><?php echo htmlspecialchars($row['category'] ?? 'Core'); ?></td>
                                <td style="white-space:nowrap;">
                                    <button class="action-btn edit-btn" style="background:rgba(139,92,246,.15);color:#a78bfa;border:1px solid rgba(139,92,246,.25);"
                                        data-id="<?php echo $row['id']; ?>"
                                        data-code="<?php echo htmlspecialchars($row['subject_code'], ENT_QUOTES); ?>"
                                        data-title="<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>"
                                        data-semester="<?php echo $row['semester']; ?>"
                                        data-category="<?php echo htmlspecialchars($row['category'] ?? 'Core', ENT_QUOTES); ?>">
                                        <i class="fas fa-edit"></i></button>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="action-btn btn-delete"
                                       onclick="return confirm('Delete this course? All related materials will also be removed.');"><i class="fas fa-trash"></i></a>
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
            <h3><i class="fas fa-edit" style="color:#8b5cf6;"></i> Edit Course</h3>
            <button class="mclose" onclick="closeEdit()"><i class="fas fa-times"></i></button>
        </div>
        <div class="edit-modal-body">
            <form action="courses.php" method="POST">
                <input type="hidden" name="edit_course" value="1">
                <input type="hidden" name="edit_id" id="e-id">
                <div class="fg">
                    <label>Subject Code *</label>
                    <input type="text" name="subject_code" id="e-code" class="glass-input" required>
                </div>
                <div class="fg">
                    <label>Course Title *</label>
                    <input type="text" name="title" id="e-title" class="glass-input" required>
                </div>
                <div class="frow">
                    <div>
                        <label>Semester *</label>
                        <select name="semester" id="e-semester" class="glass-input">
                            <option value="1st">1st</option>
                            <option value="2nd">2nd</option>
                            <option value="3rd">3rd</option>
                            <option value="4th">4th</option>
                        </select>
                    </div>
                    <div>
                        <label>Category</label>
                        <select name="category" id="e-category" class="glass-input">
                            <option value="Core">Core</option>
                            <option value="Elective">Elective</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex;gap:12px;margin-top:6px;">
                    <button type="button" onclick="closeEdit()" style="flex:1;padding:11px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.8);cursor:pointer;font-weight:600;">Cancel</button>
                    <button type="submit" style="flex:2;padding:11px;border-radius:10px;background:linear-gradient(135deg,#8b5cf6,#6366f1);border:none;color:#fff;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentSemTab = '1st';
const semLabels = {'1st':'1st Semester','2nd':'2nd Semester','3rd':'3rd Semester','4th':'4th Semester'};
function setSemTab(sem, btn) {
    currentSemTab = sem;
    ['1st','2nd','3rd','4th'].forEach(s => {
        const tab = document.getElementById('tab-' + s);
        const active = (s === sem);
        tab.style.background    = active ? 'rgba(139,92,246,.12)' : 'transparent';
        tab.style.color         = active ? '#a78bfa' : 'rgba(255,255,255,.45)';
        tab.style.borderBottom  = active ? '2px solid #a78bfa' : '2px solid transparent';
    });
    document.getElementById('list-title').textContent = semLabels[sem];
    filterCourses();
}
function filterCourses() {
    const q = document.getElementById('course-search').value.toLowerCase();
    let visibleCount = 0;
    document.querySelectorAll('.admin-table tbody tr').forEach(r => {
        const matchesSem = r.dataset.semester === currentSemTab;
        const matchesSearch = r.textContent.toLowerCase().includes(q);
        const show = matchesSem && matchesSearch;
        r.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });
    document.getElementById('list-count').textContent = visibleCount + ' Total';
}
document.addEventListener('DOMContentLoaded', filterCourses);
function openEdit(id, code, title, semester, category) {
    document.getElementById('e-id').value    = id;
    document.getElementById('e-code').value  = code;
    document.getElementById('e-title').value = title;
    for (let o of document.getElementById('e-semester').options) o.selected = (o.value === semester);
    for (let o of document.getElementById('e-category').options) o.selected = (o.value === category);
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
    openEdit(btn.dataset.id, btn.dataset.code, btn.dataset.title, btn.dataset.semester, btn.dataset.category);
});
</script>

<?php include 'footer.php'; ?>
