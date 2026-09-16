<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$message = '';
$error   = '';

// ── Courses list (reused) ──
$coursesList = $pdo->query("SELECT id, title, subject_code, semester FROM courses ORDER BY semester ASC, title ASC")->fetchAll();

// ── UPLOAD ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_material'])) {
    $course_id = (int)($_POST['course_id']    ?? 0);
    $title     = trim($_POST['title']         ?? '');
    $semester  = $_POST['semester']           ?? '1st';
    $type      = $_POST['material_type']      ?? 'lecture';

    if ($course_id && !empty($title)) {
        if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
            $allowed = ['pdf','doc','docx','ppt','pptx','zip','xls','xlsx'];
            $ext     = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $dir   = '../uploads/materials/';
                if (!file_exists($dir)) mkdir($dir, 0777, true);
                $fname = 'mat_' . $course_id . '_' . time() . '.' . $ext;
                if (move_uploaded_file($_FILES['file']['tmp_name'], $dir . $fname)) {
                    $stmt = $pdo->prepare("INSERT INTO materials (course_id, title, file_path, uploaded_by, semester, material_type) VALUES (?,?,?,?,?,?)");
                    if ($stmt->execute([$course_id, $title, 'uploads/materials/' . $fname, $user_id, $semester, $type]))
                        $message = 'Material uploaded successfully.';
                    else $error = 'Database error.';
                } else $error = 'File upload failed.';
            } else $error = 'Invalid file type (PDF/DOC/DOCX/PPT/PPTX/ZIP/XLS/XLSX only).';
        } else $error = 'Please select a file.';
    } else $error = 'Course and title are required.';
}

// ── EDIT ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_material'])) {
    $id        = (int)($_POST['edit_id']      ?? 0);
    $course_id = (int)($_POST['course_id']    ?? 0);
    $title     = trim($_POST['title']         ?? '');
    $semester  = $_POST['semester']           ?? '1st';
    $type      = $_POST['material_type']      ?? 'lecture';

    // Fetch existing file path
    $ex = $pdo->prepare("SELECT file_path FROM materials WHERE id=?");
    $ex->execute([$id]);
    $old = $ex->fetch();
    $file_path = $old['file_path'] ?? '';

    // Replace file if new one provided
    if (!empty($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
        $allowed = ['pdf','doc','docx','ppt','pptx','zip','xls','xlsx'];
        $ext     = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $dir = '../uploads/materials/';
            if (!file_exists($dir)) mkdir($dir, 0777, true);
            $fname = 'mat_' . $course_id . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['file']['tmp_name'], $dir . $fname)) {
                // Delete old file
                if ($file_path && file_exists('../' . $file_path)) unlink('../' . $file_path);
                $file_path = 'uploads/materials/' . $fname;
            } else $error = 'File upload failed.';
        } else $error = 'Invalid file type.';
    }

    if (empty($error) && $id > 0 && $course_id && !empty($title)) {
        $stmt = $pdo->prepare("UPDATE materials SET course_id=?, title=?, semester=?, material_type=?, file_path=? WHERE id=?");
        if ($stmt->execute([$course_id, $title, $semester, $type, $file_path, $id]))
            $message = 'Material updated successfully.';
        else $error = 'Database error.';
    }
}

// ── DELETE ────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $r = $pdo->prepare("SELECT file_path FROM materials WHERE id=?");
    $r->execute([$id]);
    $m = $r->fetch();
    if ($m && $m['file_path'] && file_exists('../' . $m['file_path'])) unlink('../' . $m['file_path']);
    $pdo->prepare("DELETE FROM materials WHERE id=?")->execute([$id]);
    $message = 'Material deleted.';
}

$allMats = $pdo->query("SELECT m.*, c.subject_code, c.title as course_title FROM materials m JOIN courses c ON m.course_id=c.id ORDER BY m.date DESC")->fetchAll();
?>

<style>
.edit-overlay{display:none;position:fixed;inset:0;background:rgba(5,10,25,.88);backdrop-filter:blur(10px);z-index:3000;align-items:center;justify-content:center;padding:20px;}
.edit-overlay.open{display:flex;}
.edit-modal{width:100%;max-width:560px;background:#0d1528;border:1px solid rgba(255,255,255,.09);border-radius:22px;overflow:hidden;animation:mIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes mIn{from{opacity:0;transform:translateY(18px) scale(.97)}to{opacity:1;transform:none}}
.edit-modal-head{padding:18px 22px 15px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;}
.edit-modal-head h3{margin:0;font-size:1.05rem;font-weight:700;display:flex;align-items:center;gap:9px;}
.edit-modal-body{padding:20px 22px 22px;max-height:78vh;overflow-y:auto;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.08) transparent;}
.mclose{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:rgba(255,255,255,.7);font-size:.82rem;transition:all .2s;}
.mclose:hover{background:rgba(239,68,68,.15);color:#f87171;border-color:rgba(239,68,68,.3);transform:rotate(90deg);}
.fg{margin-bottom:15px;}
.fg label{display:block;margin-bottom:7px;font-size:.85rem;font-weight:600;}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-bottom:15px;}
.type-badge{padding:3px 9px;border-radius:6px;font-size:.76rem;font-weight:700;}
.type-lecture{background:rgba(59,130,246,.12);color:#60a5fa;}
.type-short_note{background:rgba(16,185,129,.12);color:#34d399;}
.type-past_paper{background:rgba(245,158,11,.12);color:#fbbf24;}
.cur-file-box{background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);border-radius:10px;padding:10px 14px;display:flex;align-items:center;gap:10px;font-size:.83rem;color:var(--text-muted);margin-bottom:10px;}
.cur-file-box i{font-size:1.1rem;color:#60a5fa;}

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
<?php $pageIcon='fas fa-folder-open'; $pageTitle='Material Management'; $pageDesc='Upload and manage lecture notes, slides, and resources.'; include 'topbar.php'; ?>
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

        <!-- UPLOAD FORM -->
        <div class="glass-panel" style="padding:24px;">
            <h3 style="margin-bottom:18px;border-bottom:1px solid var(--card-border);padding-bottom:13px;font-size:1rem;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-upload" style="color:#10b981;"></i> Upload Material
            </h3>
            <form action="materials.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="upload_material" value="1">
                <div class="fg">
                    <label>Title *</label>
                    <input type="text" name="title" class="glass-input" required placeholder="e.g. Week 01 - Introduction">
                </div>
                <div class="frow">
                    <div>
                        <label>Semester *</label>
                        <select name="semester" id="upload-semester" class="glass-input" required onchange="filterSubjects('upload')">
                            <option value="">-- Select Semester --</option>
                            <option value="1st">1st</option>
                            <option value="2nd">2nd</option>
                            <option value="3rd">3rd</option>
                            <option value="4th">4th</option>
                        </select>
                    </div>
                    <div>
                        <label>Type *</label>
                        <select name="material_type" class="glass-input" required>
                            <option value="lecture">Lecture Note</option>
                            <option value="short_note">Short Note</option>
                            <option value="past_paper">Past Paper</option>
                        </select>
                    </div>
                </div>
                <div class="fg">
                    <label>Course *</label>
                    <select name="course_id" id="upload-course-id" class="glass-input">
                        <option value="">-- Select Semester First --</option>
                    </select>
                </div>
                <div class="fg">
                    <label>File * <small style="font-weight:400;color:var(--text-muted);">(PDF/DOC/DOCX/PPT/ZIP)</small></label>
                    <input type="file" name="file" class="glass-input" style="padding:10px;" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.xls,.xlsx" required>
                </div>
                <button type="submit" style="width:100%;background:linear-gradient(135deg,#10b981,#06b6d4);border:none;padding:12px;font-size:.92rem;font-weight:700;border-radius:11px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Material
                </button>
            </form>
        </div>

        <!-- LIST -->
        <div class="glass-panel" style="padding:0;overflow:hidden;">
            <div style="padding:18px 22px 14px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;justify-content:space-between;">
                <h3 style="margin:0;font-size:1rem;display:flex;align-items:center;gap:8px;"><i class="fas fa-layer-group" style="color:#10b981;"></i> Materials</h3>
                <span style="background:rgba(16,185,129,.1);color:#10b981;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700;"><?php echo count($allMats); ?> Total</span>
            </div>

            <?php
            // Group materials by semester then by course
            $grouped = [];
            foreach ($allMats as $row) {
                $sem = $row['semester'];
                $course = $row['subject_code'] . ' — ' . $row['course_title'];
                $grouped[$sem][$course][] = $row;
            }
            $semOrder = ['1st','2nd','3rd','4th'];
            // Default active tab = first semester that has materials
            $activeSem = '';
            foreach ($semOrder as $s) { if (!empty($grouped[$s])) { $activeSem = $s; break; } }
            ?>

            <!-- Semester Tabs -->
            <div style="display:flex;gap:0;border-bottom:1px solid var(--card-border);overflow-x:auto;" id="sem-tabs">
                <?php foreach ($semOrder as $s):
                    $hasMats = !empty($grouped[$s]);
                    $count   = $hasMats ? array_sum(array_map('count', $grouped[$s])) : 0;
                    $isActive = ($s === $activeSem);
                ?>
                <button onclick="switchSem('<?php echo $s; ?>')"
                    id="tab-<?php echo $s; ?>"
                    style="padding:12px 20px;border:none;background:<?php echo $isActive ? 'rgba(16,185,129,.12)' : 'transparent'; ?>;
                    color:<?php echo $isActive ? '#10b981' : 'rgba(255,255,255,.45)'; ?>;
                    border-bottom:2px solid <?php echo $isActive ? '#10b981' : 'transparent'; ?>;
                    font-weight:700;font-size:.85rem;cursor:pointer;white-space:nowrap;transition:all .2s;display:flex;align-items:center;gap:7px;">
                    <?php echo $s; ?> Semester
                    <?php if ($count > 0): ?>
                    <span style="background:rgba(16,185,129,.15);color:#10b981;padding:1px 7px;border-radius:10px;font-size:.72rem;"><?php echo $count; ?></span>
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
                    No materials for <?php echo $s; ?> semester yet.
                </div>
                <?php else: ?>
                    <?php foreach ($grouped[$s] as $courseName => $mats): ?>
                    <div style="margin-bottom:22px;">
                        <!-- Course Header -->
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;cursor:pointer;"
                             onclick="toggleCourse(this)">
                            <div style="flex:1;height:1px;background:rgba(255,255,255,.07);"></div>
                            <span style="background:rgba(99,102,241,.12);color:#a5b4fc;padding:4px 13px;border-radius:20px;font-size:.78rem;font-weight:700;white-space:nowrap;">
                                <i class="fas fa-book-open" style="margin-right:5px;font-size:.72rem;"></i><?php echo htmlspecialchars($courseName); ?>
                                <span style="opacity:.6;margin-left:4px;">(<?php echo count($mats); ?>)</span>
                            </span>
                            <div style="flex:1;height:1px;background:rgba(255,255,255,.07);"></div>
                            <i class="fas fa-chevron-down" style="color:rgba(255,255,255,.3);font-size:.72rem;transition:transform .2s;transform:rotate(-90deg);"></i>
                        </div>
                        <!-- Materials for this course (collapsed by default) -->
                        <div class="course-mats-list" style="display:none;">
                        <?php foreach ($mats as $row):
                            $typeClass = 'type-' . $row['material_type'];
                            $typeLabel = ucfirst(str_replace('_', ' ', $row['material_type']));
                        ?>
                        <div style="display:flex;align-items:center;gap:12px;padding:10px 14px;background:rgba(255,255,255,.025);border-radius:10px;margin-bottom:7px;border:1px solid rgba(255,255,255,.05);transition:background .2s;" 
                             onmouseover="this.style.background='rgba(255,255,255,.05)'" 
                             onmouseout="this.style.background='rgba(255,255,255,.025)'">
                            <div style="width:34px;height:34px;border-radius:9px;background:rgba(16,185,129,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="far fa-file-alt" style="color:#10b981;font-size:.9rem;"></i>
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:600;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo htmlspecialchars($row['title']); ?></div>
                                <div style="font-size:.75rem;color:rgba(255,255,255,.4);margin-top:2px;"><?php echo date('M d, Y', strtotime($row['date'])); ?></div>
                            </div>
                            <span class="type-badge <?php echo $typeClass; ?>"><?php echo $typeLabel; ?></span>
                            <div style="display:flex;gap:6px;flex-shrink:0;">
                                <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="action-btn btn-view" style="text-decoration:none;width:30px;height:30px;font-size:.78rem;" title="View"><i class="fas fa-eye"></i></a>
                                <button class="action-btn edit-btn" style="background:rgba(59,130,246,.15);color:#60a5fa;border:1px solid rgba(59,130,246,.25);width:30px;height:30px;font-size:.78rem;"
                                    data-id="<?php echo htmlspecialchars($row['id'], ENT_QUOTES); ?>"
                                    data-course-id="<?php echo htmlspecialchars($row['course_id'], ENT_QUOTES); ?>"
                                    data-title="<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>"
                                    data-semester="<?php echo htmlspecialchars($row['semester'], ENT_QUOTES); ?>"
                                    data-type="<?php echo htmlspecialchars($row['material_type'], ENT_QUOTES); ?>"
                                    data-file-path="<?php echo htmlspecialchars($row['file_path'], ENT_QUOTES); ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Delete this material?');" style="width:30px;height:30px;font-size:.78rem;"><i class="fas fa-trash"></i></a>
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
        tab.style.background    = active ? 'rgba(16,185,129,.12)' : 'transparent';
        tab.style.color         = active ? '#10b981' : 'rgba(255,255,255,.45)';
        tab.style.borderBottom  = active ? '2px solid #10b981' : '2px solid transparent';
    });
}
function toggleCourse(header) {
    const list  = header.nextElementSibling;
    const icon  = header.querySelector('.fa-chevron-down');
    const open  = list.style.display !== 'none';
    list.style.display = open ? 'none' : 'block';
    icon.style.transform = open ? 'rotate(-90deg)' : 'rotate(0deg)';
    icon.style.transition = 'transform .2s';
}
</script>

<!-- EDIT MODAL -->
<div class="edit-overlay" id="edit-overlay">
    <div class="edit-modal">
        <div class="edit-modal-head">
            <h3><i class="fas fa-edit" style="color:#10b981;"></i> Edit Material</h3>
            <button class="mclose" onclick="closeEdit()"><i class="fas fa-times"></i></button>
        </div>
        <div class="edit-modal-body">
            <form action="materials.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_material" value="1">
                <input type="hidden" name="edit_id" id="e-id">
                <div class="fg">
                    <label>Title *</label>
                    <input type="text" name="title" id="e-title" class="glass-input" required>
                </div>
                <div class="frow">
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
                    <div>
                        <label>Type *</label>
                        <select name="material_type" id="e-type" class="glass-input">
                            <option value="lecture">Lecture Note</option>
                            <option value="short_note">Short Note</option>
                            <option value="past_paper">Past Paper</option>
                        </select>
                    </div>
                </div>
                <div class="fg">
                    <label>Course *</label>
                    <select name="course_id" id="e-course-id" class="glass-input">
                        <option value="">-- Select Semester First --</option>
                    </select>
                </div>
                <div class="fg">
                    <label>Current File</label>
                    <div class="cur-file-box" id="e-cur-file">
                        <i class="far fa-file-alt"></i>
                        <span id="e-cur-file-name">—</span>
                        <a id="e-cur-file-link" href="#" target="_blank" style="margin-left:auto;color:#60a5fa;font-size:.78rem;text-decoration:none;"><i class="fas fa-external-link-alt"></i> View</a>
                    </div>
                </div>
                <div class="fg">
                    <label>Replace File <small style="font-weight:400;color:var(--text-muted);">(leave blank to keep current)</small></label>
                    <input type="file" name="file" class="glass-input" style="padding:10px;" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip,.xls,.xlsx">
                </div>
                <div style="display:flex;gap:12px;margin-top:6px;">
                    <button type="button" onclick="closeEdit()" style="flex:1;padding:11px;border-radius:10px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:rgba(255,255,255,.8);cursor:pointer;font-weight:600;">Cancel</button>
                    <button type="submit" style="flex:2;padding:11px;border-radius:10px;background:linear-gradient(135deg,#10b981,#06b6d4);border:none;color:#fff;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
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
    foreach($coursesList as $course): 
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

function openEdit(id, courseId, title, semester, type, filePath) {
    document.getElementById('e-id').value = id;
    document.getElementById('e-title').value = title;
    
    const sem = document.getElementById('e-semester');
    for (let o of sem.options) o.selected = (o.value === semester);

    // Filter subjects based on semester (using actual edit modal IDs)
    const courseSelect = document.getElementById('e-course-id');
    courseSelect.innerHTML = '<option value="">-- Select Subject --</option>';
    const courses = coursesBySemester[semester] || [];
    courses.forEach(course => {
        const option = document.createElement('option');
        option.value = course.id;
        option.textContent = course.code + ' - ' + course.title;
        courseSelect.appendChild(option);
    });

    // Select the course after filtering
    for (let o of courseSelect.options) o.selected = (parseInt(o.value) === parseInt(courseId));
    
    const typ = document.getElementById('e-type');
    for (let o of typ.options) o.selected = (o.value === type);
    const fname = filePath ? filePath.split('/').pop() : '—';
    document.getElementById('e-cur-file-name').textContent = fname;
    document.getElementById('e-cur-file-link').href = filePath ? '../' + filePath : '#';
    document.getElementById('edit-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeEdit() {
    document.getElementById('edit-overlay').classList.remove('open');
    document.body.style.overflow = '';
}
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('edit-overlay');
    if (overlay) {
        overlay.addEventListener('click', function(e){ if(e.target===this) closeEdit(); });
    }
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.edit-btn');
        if (!btn) return;
        openEdit(btn.dataset.id, btn.dataset.courseId, btn.dataset.title, btn.dataset.semester, btn.dataset.type, btn.dataset.filePath);
    });
});
</script>

<?php include 'footer.php'; ?>
