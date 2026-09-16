<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<?php
$message = '';
$error   = '';

// ── CREATE ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_announcement'])) {
    $title      = trim($_POST['title']   ?? '');
    $msg        = trim($_POST['message'] ?? '');
    $category   = $_POST['category']    ?? 'other';
    $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;
    $image_path = null;

    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $ftype   = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($ftype, $allowed)) {
            $error = 'Invalid image type. JPG/PNG/GIF/WEBP only.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'Image exceeds 5 MB.';
        } else {
            $dir = '../uploads/announcements/';
            if (!file_exists($dir)) mkdir($dir, 0777, true);
            $ext  = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fname = uniqid('event_') . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . $fname)) {
                $image_path = 'uploads/announcements/' . $fname;
            } else { $error = 'Upload failed.'; }
        }
    }

    if (empty($error) && !empty($title) && !empty($msg)) {
        $stmt = $pdo->prepare("INSERT INTO announcements (title, message, category, posted_by, event_date, image_path) VALUES (?,?,?,?,?,?)");
        if ($stmt->execute([$title, $msg, $category, $user_id, $event_date, $image_path]))
            $message = 'Announcement published.';
        else $error = 'Database error.';
    }
}

// ── EDIT ──────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_announcement'])) {
    $id         = (int)($_POST['edit_id'] ?? 0);
    $title      = trim($_POST['title']   ?? '');
    $msg        = trim($_POST['message'] ?? '');
    $category   = $_POST['category']    ?? 'other';
    $event_date = !empty($_POST['event_date']) ? $_POST['event_date'] : null;

    // Fetch existing image
    $existing = $pdo->prepare("SELECT image_path FROM announcements WHERE id=?");
    $existing->execute([$id]);
    $old = $existing->fetch();
    $image_path = $old['image_path'] ?? null;

    // New image uploaded?
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $ftype   = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($ftype, $allowed)) {
            $error = 'Invalid image type.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'Image exceeds 5 MB.';
        } else {
            $dir = '../uploads/announcements/';
            if (!file_exists($dir)) mkdir($dir, 0777, true);
            $ext  = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fname = uniqid('event_') . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . $fname)) {
                // Delete old image
                if ($image_path && file_exists('../' . $image_path)) unlink('../' . $image_path);
                $image_path = 'uploads/announcements/' . $fname;
            } else { $error = 'Upload failed.'; }
        }
    }

    // Remove image if checkbox checked
    if (isset($_POST['remove_image'])) {
        if ($image_path && file_exists('../' . $image_path)) unlink('../' . $image_path);
        $image_path = null;
    }

    if (empty($error) && !empty($title) && !empty($msg) && $id > 0) {
        $stmt = $pdo->prepare("UPDATE announcements SET title=?, message=?, category=?, event_date=?, image_path=? WHERE id=?");
        if ($stmt->execute([$title, $msg, $category, $event_date, $image_path, $id]))
            $message = 'Announcement updated.';
        else $error = 'Database error.';
    }
}

// ── DELETE ────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $r = $pdo->prepare("SELECT image_path FROM announcements WHERE id=?");
    $r->execute([$id]);
    $ann = $r->fetch();
    if ($ann && $ann['image_path'] && file_exists('../' . $ann['image_path'])) unlink('../' . $ann['image_path']);
    $pdo->prepare("DELETE FROM announcements WHERE id=?")->execute([$id]);
    $message = 'Announcement deleted.';
}

// Fetch all for list
$allAnn = $pdo->query("SELECT * FROM announcements ORDER BY date DESC")->fetchAll();
?>

<style>
.img-drop-zone{border:2px dashed rgba(255,255,255,0.15);border-radius:12px;padding:22px 16px;text-align:center;cursor:pointer;transition:all .25s;background:rgba(255,255,255,0.02);position:relative;}
.img-drop-zone:hover,.img-drop-zone.drag-over{border-color:rgba(16,185,129,.5);background:rgba(16,185,129,.04);}
.img-drop-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.img-drop-zone i{font-size:1.8rem;opacity:.35;display:block;margin-bottom:6px;}
.img-drop-zone p{font-size:.8rem;color:var(--text-muted);margin:0;}
.img-prev-wrap{display:none;margin-top:10px;border-radius:10px;overflow:hidden;border:1px solid rgba(255,255,255,.08);position:relative;}
.img-prev-wrap img{width:100%;max-height:140px;object-fit:cover;display:block;}
.img-clear-btn{position:absolute;top:7px;right:7px;background:rgba(0,0,0,.6);border:none;color:#fff;width:26px;height:26px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:.78rem;transition:background .2s;}
.img-clear-btn:hover{background:rgba(239,68,68,.75);}
.ann-thumb{width:50px;height:36px;object-fit:cover;border-radius:7px;border:1px solid rgba(255,255,255,.08);display:block;}
.no-thumb{width:50px;height:36px;border-radius:7px;background:rgba(255,255,255,.03);border:1px dashed rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.2);font-size:.9rem;}
/* Edit Modal */
.edit-overlay{display:none;position:fixed;inset:0;background:rgba(5,10,25,.88);backdrop-filter:blur(10px);z-index:3000;align-items:center;justify-content:center;padding:20px;}
.edit-overlay.open{display:flex;}
.edit-modal{width:100%;max-width:620px;background:#0d1528;border:1px solid rgba(255,255,255,.09);border-radius:22px;overflow:hidden;animation:modalIn .3s cubic-bezier(.34,1.56,.64,1);}
@keyframes modalIn{from{opacity:0;transform:translateY(20px) scale(.97)}to{opacity:1;transform:none}}
.edit-modal-head{padding:20px 24px 16px;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;justify-content:space-between;}
.edit-modal-head h3{margin:0;font-size:1.1rem;font-weight:700;display:flex;align-items:center;gap:9px;}
.edit-modal-body{padding:22px 24px 24px;max-height:78vh;overflow-y:auto;scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.08) transparent;}
.modal-close-x{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:rgba(255,255,255,.7);font-size:.85rem;transition:all .2s;}
.modal-close-x:hover{background:rgba(239,68,68,.15);color:#f87171;border-color:rgba(239,68,68,.3);transform:rotate(90deg);}
.form-label{display:block;margin-bottom:7px;font-size:.86rem;font-weight:600;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.field-group{margin-bottom:16px;}
.cur-img-preview{width:100%;max-height:120px;object-fit:cover;border-radius:10px;border:1px solid rgba(255,255,255,.08);display:block;margin-bottom:10px;}
.remove-img-label{display:flex;align-items:center;gap:7px;font-size:.82rem;color:var(--text-muted);cursor:pointer;}
.remove-img-label input{accent-color:#f87171;}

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
<?php $pageIcon='fas fa-bullhorn'; $pageTitle='Announcement Management'; $pageDesc='Publish news, events, and important notices.'; include 'topbar.php'; ?>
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

        <!-- ── CREATE FORM ── -->
        <div class="glass-panel" style="padding:24px;">
            <h3 style="margin-bottom:18px;border-bottom:1px solid var(--card-border);padding-bottom:13px;display:flex;align-items:center;gap:9px;font-size:1rem;">
                <i class="fas fa-bullhorn" style="color:#10b981;"></i> New Announcement
            </h3>
            <form action="announcements.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="create_announcement" value="1">
                <div class="field-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="glass-input" required placeholder="Announcement title">
                </div>
                <div class="field-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message" class="glass-input" rows="5" required placeholder="Write your message…"></textarea>
                </div>
                <div class="form-row" style="margin-bottom:16px;">
                    <div>
                        <label class="form-label">Category</label>
                        <select name="category" class="glass-input">
                            <option value="other">Other</option>
                            <option value="academic">Academic</option>
                            <option value="events">Events</option>
                            <option value="sports">Sports</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Event Date</label>
                        <input type="date" name="event_date" class="glass-input">
                    </div>
                </div>
                <div class="field-group">
                    <label class="form-label"><i class="fas fa-image" style="color:#10b981;margin-right:5px;"></i>Cover Image <small style="font-weight:400;color:var(--text-muted);">(optional · 5 MB)</small></label>
                    <div class="img-drop-zone" id="c-drop">
                        <input type="file" name="image" id="c-img" accept="image/*">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click or drag &amp; drop</p>
                    </div>
                    <div class="img-prev-wrap" id="c-prev-wrap">
                        <img id="c-prev" src="" alt="">
                        <button type="button" class="img-clear-btn" id="c-clear"><i class="fas fa-times"></i></button>
                    </div>
                </div>
                <button type="submit" style="width:100%;background:linear-gradient(135deg,#10b981,#06b6d4);border:none;padding:12px;font-size:.92rem;font-weight:700;border-radius:11px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">
                    <i class="fas fa-paper-plane"></i> Publish
                </button>
            </form>
        </div>

        <!-- ── LIST ── -->
        <div class="glass-panel" style="padding:0;overflow:hidden;">
            <div style="padding:18px 22px 14px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;justify-content:space-between;">
                <h3 style="margin:0;display:flex;align-items:center;gap:8px;font-size:1rem;"><i class="fas fa-list" style="color:#10b981;"></i> Published</h3>
                <span style="background:rgba(16,185,129,.1);color:#10b981;padding:3px 12px;border-radius:20px;font-size:.76rem;font-weight:700;"><?php echo count($allAnn); ?> Total</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width:54px;">Image</th>
                            <th>Title &amp; Preview</th>
                            <th>Posted</th>
                            <th>Event Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($allAnn as $row): ?>
                        <tr>
                            <td>
                                <?php if (!empty($row['image_path']) && file_exists('../' . $row['image_path'])): ?>
                                    <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" class="ann-thumb" alt="">
                                <?php else: ?>
                                    <div class="no-thumb"><i class="far fa-image"></i></div>
                                <?php endif; ?>
                            </td>
                            <td style="font-weight:500;">
                                <?php echo htmlspecialchars($row['title']); ?>
                                <div style="font-size:.76rem;opacity:.6;margin-top:3px;">
                                    <?php echo htmlspecialchars(mb_substr($row['message'], 0, 60)); ?>…
                                </div>
                            </td>
                            <td style="font-size:.84rem;white-space:nowrap;"><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                            <td style="font-size:.84rem;">
                                <?php if ($row['event_date']): ?>
                                    <span style="color:var(--primary-color);"><i class="far fa-calendar-alt"></i> <?php echo date('M d, Y', strtotime($row['event_date'])); ?></span>
                                <?php else: echo '<span style="opacity:.4;">—</span>'; endif; ?>
                            </td>
                            <td style="white-space:nowrap;">
                                <button class="action-btn edit-btn" style="background:rgba(59,130,246,.15);color:#60a5fa;border:1px solid rgba(59,130,246,.25);"
                                    data-id="<?php echo $row['id']; ?>"
                                    data-title="<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>"
                                    data-message="<?php echo htmlspecialchars($row['message'], ENT_QUOTES); ?>"
                                    data-category="<?php echo htmlspecialchars($row['category'] ?? 'other', ENT_QUOTES); ?>"
                                    data-event-date="<?php echo htmlspecialchars($row['event_date'] ?? '', ENT_QUOTES); ?>"
                                    data-image-path="<?php echo htmlspecialchars($row['image_path'] ?? '', ENT_QUOTES); ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="action-btn btn-delete"
                                   onclick="return confirm('Delete this announcement?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
</main>

<!-- ── EDIT MODAL ── -->
<div class="edit-overlay" id="edit-overlay">
    <div class="edit-modal">
        <div class="edit-modal-head">
            <h3><i class="fas fa-edit" style="color:#3b82f6;"></i> Edit Announcement</h3>
            <button class="modal-close-x" onclick="closeEdit()"><i class="fas fa-times"></i></button>
        </div>
        <div class="edit-modal-body">
            <form action="announcements.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_announcement" value="1">
                <input type="hidden" name="edit_id" id="e-id">

                <div class="field-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" id="e-title" class="glass-input" required>
                </div>
                <div class="field-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message" id="e-message" class="glass-input" rows="5" required></textarea>
                </div>
                <div class="form-row" style="margin-bottom:16px;">
                    <div>
                        <label class="form-label">Category</label>
                        <select name="category" id="e-category" class="glass-input">
                            <option value="other">Other</option>
                            <option value="academic">Academic</option>
                            <option value="events">Events</option>
                            <option value="sports">Sports</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Event Date</label>
                        <input type="date" name="event_date" id="e-event-date" class="glass-input">
                    </div>
                </div>

                <!-- Current image -->
                <div class="field-group" id="e-cur-img-wrap" style="display:none;">
                    <label class="form-label">Current Image</label>
                    <img id="e-cur-img" src="" class="cur-img-preview" alt="">
                    <label class="remove-img-label">
                        <input type="checkbox" name="remove_image" id="e-remove-img"> Remove current image
                    </label>
                </div>

                <div class="field-group">
                    <label class="form-label"><i class="fas fa-image" style="color:#3b82f6;margin-right:5px;"></i>New Image <small style="font-weight:400;color:var(--text-muted);">(leave blank to keep current)</small></label>
                    <div class="img-drop-zone" id="e-drop">
                        <input type="file" name="image" id="e-img" accept="image/*">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click or drag &amp; drop</p>
                    </div>
                    <div class="img-prev-wrap" id="e-prev-wrap">
                        <img id="e-prev" src="" alt="">
                        <button type="button" class="img-clear-btn" id="e-clear"><i class="fas fa-times"></i></button>
                    </div>
                </div>

                <div style="display:flex;gap:12px;margin-top:8px;">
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
// ── Create form preview ──
(function(){
    const drop=document.getElementById('c-drop'), inp=document.getElementById('c-img'),
          wrap=document.getElementById('c-prev-wrap'), img=document.getElementById('c-prev'),
          clr=document.getElementById('c-clear');
    function show(file){ if(!file||!file.type.startsWith('image/'))return; const r=new FileReader(); r.onload=e=>{img.src=e.target.result;wrap.style.display='block';drop.style.display='none';}; r.readAsDataURL(file); }
    inp.addEventListener('change',()=>{ if(inp.files[0]) show(inp.files[0]); });
    clr.addEventListener('click',()=>{ inp.value='';img.src='';wrap.style.display='none';drop.style.display='block'; });
    drop.addEventListener('dragover',e=>{e.preventDefault();drop.classList.add('drag-over');});
    drop.addEventListener('dragleave',()=>drop.classList.remove('drag-over'));
    drop.addEventListener('drop',e=>{ e.preventDefault();drop.classList.remove('drag-over'); const f=e.dataTransfer.files[0]; if(f){const dt=new DataTransfer();dt.items.add(f);inp.files=dt.files;show(f);} });
})();

// ── Edit form preview ──
(function(){
    const drop=document.getElementById('e-drop'), inp=document.getElementById('e-img'),
          wrap=document.getElementById('e-prev-wrap'), img=document.getElementById('e-prev'),
          clr=document.getElementById('e-clear');
    function show(file){ if(!file||!file.type.startsWith('image/'))return; const r=new FileReader(); r.onload=e=>{img.src=e.target.result;wrap.style.display='block';drop.style.display='none';}; r.readAsDataURL(file); }
    inp.addEventListener('change',()=>{ if(inp.files[0]) show(inp.files[0]); });
    clr.addEventListener('click',()=>{ inp.value='';img.src='';wrap.style.display='none';drop.style.display='block'; });
    drop.addEventListener('dragover',e=>{e.preventDefault();drop.classList.add('drag-over');});
    drop.addEventListener('dragleave',()=>drop.classList.remove('drag-over'));
    drop.addEventListener('drop',e=>{ e.preventDefault();drop.classList.remove('drag-over'); const f=e.dataTransfer.files[0]; if(f){const dt=new DataTransfer();dt.items.add(f);inp.files=dt.files;show(f);} });
})();

// ── Modal open/close ──
function openEdit(id, title, message, category, eventDate, imagePath) {
    document.getElementById('e-id').value = id;
    document.getElementById('e-title').value = title;
    document.getElementById('e-message').value = message;
    document.getElementById('e-event-date').value = eventDate || '';
    document.getElementById('e-remove-img').checked = false;

    const cat = document.getElementById('e-category');
    for (let o of cat.options) o.selected = (o.value === category);

    const curWrap = document.getElementById('e-cur-img-wrap');
    const curImg  = document.getElementById('e-cur-img');
    if (imagePath) {
        curImg.src = '../' + imagePath;
        curWrap.style.display = 'block';
    } else {
        curWrap.style.display = 'none';
    }

    // Reset new-image preview
    document.getElementById('e-img').value = '';
    document.getElementById('e-prev').src = '';
    document.getElementById('e-prev-wrap').style.display = 'none';
    document.getElementById('e-drop').style.display = 'block';

    document.getElementById('edit-overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeEdit() {
    document.getElementById('edit-overlay').classList.remove('open');
    document.body.style.overflow = '';
}
document.getElementById('edit-overlay').addEventListener('click', function(e){
    if (e.target === this) closeEdit();
});
// Delegate edit button clicks via data attributes
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.edit-btn');
    if (!btn) return;
    openEdit(
        btn.dataset.id,
        btn.dataset.title,
        btn.dataset.message,
        btn.dataset.category,
        btn.dataset.eventDate,
        btn.dataset.imagePath
    );
});
</script>

<?php include 'footer.php'; ?>
