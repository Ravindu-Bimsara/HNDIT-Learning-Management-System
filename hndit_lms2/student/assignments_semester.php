<?php
include 'header.php';
include 'sidebar.php';

$semName = $_GET['sem'] ?? '1st';
$validSemesters = ['1st', '2nd', '3rd', '4th'];
if (!in_array($semName, $validSemesters)) {
    $semName = '1st';
}

$aStmt = $pdo->prepare("SELECT a.*, c.title as course_title, c.subject_code FROM assignments a LEFT JOIN courses c ON a.course_id = c.id WHERE a.semester = ? ORDER BY a.date DESC");
$aStmt->execute([$semName]);
$assignments = $aStmt->fetchAll();

// Group assignments by course
$assignmentsByCourse = [];
foreach ($assignments as $assignment) {
    $courseId = $assignment['course_id'] ?? 'uncategorized';
    $courseTitle = $assignment['course_title'] ?? 'Uncategorized';
    $courseCode = $assignment['subject_code'] ?? '';
    
    if (!isset($assignmentsByCourse[$courseId])) {
        $assignmentsByCourse[$courseId] = [
            'title' => $courseTitle,
            'code' => $courseCode,
            'assignments' => []
        ];
    }
    $assignmentsByCourse[$courseId]['assignments'][] = $assignment;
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
$modNums = ['1st'=>'01','2nd'=>'02','3rd'=>'03','4th'=>'04'];
$semLabels = ['1st'=>'1st Semester','2nd'=>'2nd Semester','3rd'=>'3rd Semester','4th'=>'4th Semester'];

$colorHex = $badgeColors[$semName];
$gradVal = $gradients[$semName];
$modNum = $modNums[$semName];
$semLabel = $semLabels[$semName];
$glowVal = $glows[$semName];

// Handle inline file submission
$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_assignment'])) {
    $assignment_id = $_POST['assignment_id'] ?? '';
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] == 0) {
        $allowed  = ['pdf', 'doc', 'docx', 'zip'];
        $filename = $_FILES['submission_file']['name'];
        $ext      = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if (!file_exists('../uploads/submissions/')) mkdir('../uploads/submissions/', 0777, true);
            $new_filename = 'ans_' . $assignment_id . '_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path  = '../uploads/submissions/' . $new_filename;
            if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $upload_path)) {
                $stmt = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, file_path) VALUES (?, ?, ?)");
                if ($stmt->execute([$assignment_id, $user_id, 'uploads/submissions/' . $new_filename]))
                    $message = "Assignment submitted successfully.";
                else $error = "Failed to save submission.";
            } else $error = "Failed to upload file.";
        } else $error = "Invalid file type. Only PDF, DOC, DOCX, ZIP allowed.";
    } else $error = "Please select a file.";
}
?>

<style>
.page-heading { margin-bottom: 36px; display:flex; align-items:center; gap:20px; }
.back-btn {
    width:44px; height:44px; border-radius:12px;
    background: var(--input-bg); border: 1px solid var(--card-border);
    display:flex; align-items:center; justify-content:center;
    color: var(--text-color); font-size:1.1rem; cursor:pointer;
    transition: all 0.2s ease; text-decoration: none;
}
.back-btn:hover { background: var(--card-bg); transform: translateX(-3px); }
.page-heading h1 { font-size:2rem;font-weight:800;color:var(--text-color);letter-spacing:-0.5px; margin:0; display:flex; align-items:center; gap:12px;}
.mod-badge {
    display:inline-flex;align-items:center;padding:4px 12px;border-radius:20px;
    font-size:0.75rem;font-weight:800;letter-spacing:1.5px;color:#fff;
    text-transform:uppercase; box-shadow:0 4px 12px rgba(0,0,0,0.2);
}
.empty-sem{text-align:center;padding:80px 20px;color:var(--text-muted);background:var(--input-bg);border-radius:20px;border:1px dashed var(--card-border);}
.empty-sem i{font-size:3.5rem;margin-bottom:18px;opacity:0.4;display:block;}

.assignments-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 24px; }
.asgn-card { background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; overflow: hidden; display: flex; flex-direction: column; transition: all 0.3s ease; box-shadow: var(--shadow); }
.asgn-card:hover { transform: translateY(-5px); border-color: var(--primary-color); box-shadow: 0 15px 35px var(--shadow); }
.card-accent-bar { height: 4px; width: 100%; background: <?= $gradVal ?>; }
.asgn-top { padding: 24px; flex: 1; display: flex; flex-direction: column; }
.asgn-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.badge-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; }
.pill-danger { background: rgba(239,68,68,0.15); color: #ef4444; }
.pill-success { background: rgba(16,185,129,0.15); color: #10b981; }
.pill-blue { background: rgba(59,130,246,0.15); color: #3b82f6; }
.pill-warn { background: rgba(245,158,11,0.15); color: #f59e0b; }
.asgn-title { font-size: 1.3rem; font-weight: 800; color: var(--text-color); margin-bottom: 10px; line-height: 1.3; letter-spacing: -0.3px; }
.asgn-meta { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 16px; display: flex; align-items: center; gap: 12px; font-weight: 500; }
.asgn-meta i { color: var(--primary-color); }
.asgn-desc { font-size: 0.95rem; line-height: 1.6; color: var(--text-color); opacity: 0.85; margin-bottom: 0; }
.asgn-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 18px 24px; border-top: 1px solid var(--card-border); background: var(--input-bg); }
.btn-sm{padding:7px 16px;border-radius:8px;font-size:0.82rem;font-weight:600;cursor:pointer;border:none;display:inline-flex;align-items:center;gap:6px;text-decoration:none;transition:all 0.2s ease;}
.btn-primary{background:#2563eb;color:#fff;}
.btn-primary:hover{background:#1d4ed8;transform:translateY(-1px);box-shadow:0 4px 14px rgba(37,99,235,0.4);}
.btn-outline{background:transparent;color:var(--text-color);border:1px solid var(--card-border);}
.btn-outline:hover{background:var(--input-bg);color:var(--primary-color);border-color:var(--primary-color);}
.alert-success,.alert-error{padding:12px 18px;border-radius:10px;font-size:0.87rem;font-weight:500;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.alert-success{background:rgba(16,185,129,0.1);color:#34d399;border:1px solid rgba(16,185,129,0.3);}
.alert-error{background:rgba(239,68,68,0.1);color:#f87171;border:1px solid rgba(239,68,68,0.3);}

/* Tab Navigation Styles */
.subjects-tabs-container{background:var(--card-bg);border:1px solid var(--card-border);border-radius:24px;overflow:hidden;}
.tabs-navigation{display:flex;gap:0;border-bottom:1px solid var(--card-border);background:var(--input-bg);overflow-x:auto;padding:0 8px;}
.tab-btn{flex:0 0 auto;padding:16px 20px;background:transparent;border:none;border-bottom:3px solid transparent;color:var(--text-muted);font-size:0.9rem;font-weight:600;cursor:pointer;transition:all 0.25s ease;display:flex;align-items:center;gap:10px;white-space:nowrap;}
.tab-btn:hover{color:var(--text-color);background:rgba(255,255,255,0.03);}
.tab-btn.active{color:var(--primary-color);border-bottom-color:var(--primary-color);background:rgba(59,130,246,0.05);}
.tab-code{font-size:0.75rem;font-weight:700;letter-spacing:0.5px;background:rgba(59,130,246,0.1);color:#3b82f6;padding:3px 8px;border-radius:6px;}
.tab-title{font-size:0.9rem;font-weight:600;}
.tab-count{font-size:0.72rem;font-weight:700;background:rgba(59,130,246,0.15);color:#3b82f6;padding:3px 8px;border-radius:12px;min-width:24px;text-align:center;}
.tab-content{display:none;padding:24px 28px;}
.tab-content.active{display:block;}
.assignments-list{display:flex;flex-direction:column;gap:16px;}
.assignments-list .asgn-card{margin:0;}

/* ── Submit Modal ── */
.submit-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.55);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);z-index:9000;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:opacity 0.25s ease;}
.submit-modal-overlay.active{opacity:1;pointer-events:all;}
.submit-modal{background:var(--card-bg);border:1px solid var(--card-border);border-radius:24px;width:100%;max-width:500px;margin:16px;box-shadow:0 30px 80px rgba(0,0,0,0.4);transform:scale(0.92) translateY(20px);transition:transform 0.3s cubic-bezier(0.16,1,0.3,1),opacity 0.3s ease;opacity:0;}
.submit-modal-overlay.active .submit-modal{transform:scale(1) translateY(0);opacity:1;}
.submit-modal-head{padding:24px 24px 0;display:flex;align-items:flex-start;justify-content:space-between;gap:12px;}
.submit-modal-head h3{font-size:1.15rem;font-weight:800;color:var(--text-color);line-height:1.4;margin:0;flex:1;}
.modal-close-x{width:34px;height:34px;border-radius:10px;border:1px solid var(--card-border);background:var(--input-bg);color:var(--text-muted);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;transition:all 0.2s;}
.modal-close-x:hover{background:rgba(239,68,68,0.15);color:#ef4444;border-color:rgba(239,68,68,0.3);}
.submit-modal-body{padding:20px 24px 24px;}
.submit-modal-sub{font-size:0.82rem;color:var(--text-muted);margin:4px 0 18px;}
.drop-zone{border:2px dashed var(--card-border);border-radius:14px;padding:32px 20px;text-align:center;cursor:pointer;transition:all 0.25s ease;background:var(--input-bg);position:relative;}
.drop-zone:hover,.drop-zone.dragover{border-color:var(--primary-color);background:rgba(59,130,246,0.06);}
.drop-zone i{font-size:2.2rem;color:var(--primary-color);margin-bottom:10px;display:block;opacity:0.8;}
.drop-zone p{margin:0;font-size:0.88rem;color:var(--text-muted);}
.drop-zone strong{color:var(--primary-color);}
.drop-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.drop-zone-filename{margin-top:10px;font-size:0.82rem;font-weight:600;color:var(--text-color);display:none;}
.file-types-hint{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0 20px;}
.ftype{padding:3px 10px;border-radius:6px;font-size:0.72rem;font-weight:700;letter-spacing:0.5px;background:rgba(59,130,246,0.1);color:var(--primary-color);border:1px solid rgba(59,130,246,0.2);}
.modal-submit-btn{width:100%;padding:13px;border-radius:12px;background:linear-gradient(135deg,#2563eb,#6366f1);color:#fff;font-size:0.95rem;font-weight:700;border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all 0.25s ease;box-shadow:0 4px 16px rgba(37,99,235,0.35);}
.modal-submit-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(37,99,235,0.45);}
.modal-submit-btn:disabled{opacity:0.6;cursor:not-allowed;transform:none;}
.modal-progress{height:4px;border-radius:2px;background:var(--input-bg);margin-top:14px;overflow:hidden;display:none;}
.modal-progress-fill{height:100%;width:0%;background:linear-gradient(90deg,#2563eb,#6366f1);border-radius:2px;transition:width 0.4s ease;}
@keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<br>
<main class="main-content fade-in">
    <div class="page-heading reveal">
        <a href="assignments.php" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div>
            <h1>
                <span class="mod-badge" style="background: <?= $gradVal ?>;">MODULE <?= $modNum ?></span>
                <?= $semLabel ?> — Assignments
            </h1>
            <p style="margin-top:8px; margin-bottom:0; padding-left:0; color:var(--text-muted); font-size:0.95rem;">Review and submit your required academic tasks.</p>
        </div>
    </div>

    <?php if($message): ?>
    <div class="alert-success reveal"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert-error reveal"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="subjects-tabs-container reveal reveal-delay-1">
        <?php if(empty($assignmentsByCourse)): ?>
        <div class="empty-sem reveal">
            <i class="fas fa-inbox"></i>
            <p style="font-size:1.05rem;font-weight:600;color:var(--text-color);">No assignments yet.</p>
            <p style="font-size:0.88rem;margin-top:6px;">Check back later for new tasks.</p>
        </div>
        <?php else: ?>
        <div class="tabs-navigation">
            <!-- All tab always first -->
            <button class="tab-btn active" data-tab="tab-all" onclick="switchTab(this)">
                <span class="tab-code" style="background:rgba(139,92,246,0.12);color:#8b5cf6;">ALL</span>
                <span class="tab-count" style="background:rgba(139,92,246,0.15);color:#8b5cf6;"><?= array_sum(array_map(fn($c) => count($c['assignments']), $assignmentsByCourse)) ?></span>
            </button>
            <?php $first = true; foreach($assignmentsByCourse as $courseId => $courseData): ?>
            <button class="tab-btn <?= $first ? '' : '' ?>" data-tab="tab-<?= $courseId ?>" onclick="switchTab(this)">
                <span class="tab-code"><?= htmlspecialchars($courseData['code']) ?></span>
                <span class="tab-count"><?= count($courseData['assignments']) ?></span>
            </button>
            <?php $first = false; endforeach; ?>
        </div>

        <!-- ALL tab content: pending first, submitted last -->
        <div class="tab-content active" id="tab-all">
            <?php
            // Flatten all assignments, tag each with submission status
            $allAssignments = [];
            foreach($assignmentsByCourse as $courseId => $courseData) {
                foreach($courseData['assignments'] as $row) {
                    $subStmt2 = $pdo->prepare("SELECT * FROM submissions WHERE assignment_id=? AND student_id=?");
                    $subStmt2->execute([$row['id'], $user_id]);
                    $row['_submission'] = $subStmt2->fetch();
                    $row['_courseCode'] = $courseData['code'];
                    $allAssignments[] = $row;
                }
            }
            // Sort: pending (no submission, not overdue) first, then overdue, then submitted last
            usort($allAssignments, function($a, $b) {
                $now = new DateTime();
                $aSubmitted  = (bool)$a['_submission'];
                $bSubmitted  = (bool)$b['_submission'];
                $aOverdue    = !$aSubmitted && (new DateTime($a['deadline'])) < $now;
                $bOverdue    = !$bSubmitted && (new DateTime($b['deadline'])) < $now;
                $aPending    = !$aSubmitted && !$aOverdue;
                $bPending    = !$bSubmitted && !$bOverdue;
                $aRank = $aPending ? 0 : ($aOverdue ? 1 : 2);
                $bRank = $bPending ? 0 : ($bOverdue ? 1 : 2);
                if ($aRank !== $bRank) return $aRank - $bRank;
                // Within same group, sort by deadline ascending
                return strtotime($a['deadline']) - strtotime($b['deadline']);
            });
            ?>
            <div class="assignments-list">
            <?php
            $cardIdx = 0;
            $cardDelays = ['', ' reveal-delay-1', ' reveal-delay-2', ' reveal-delay-3', ' reveal-delay-4'];
            foreach($allAssignments as $row):
                $cardDelay = $cardDelays[$cardIdx % 5]; $cardIdx++;
                $submission = $row['_submission'];
                $now = new DateTime(); $deadline = new DateTime($row['deadline']);
                $isOverdue = $now > $deadline;
                if($submission)    $statusClass = 'pill-success';
                elseif($isOverdue) $statusClass = 'pill-danger';
                else               $statusClass = 'pill-blue';
                if($submission)    $statusText = '<i class="fas fa-check"></i> Submitted';
                elseif($isOverdue) $statusText = '<i class="fas fa-exclamation-circle"></i> Overdue';
                else { $diff=$now->diff($deadline); $statusText='<i class="far fa-clock"></i> Due in '.$diff->days.'d '.$diff->h.'h'; }
            ?>
            <div class="asgn-card reveal<?= $cardDelay ?>">
                <div class="card-accent-bar"></div>
                <div class="asgn-top">
                    <div class="asgn-badges">
                        <?php if(!$submission && !$isOverdue): ?>
                        <span class="badge-pill pill-danger">URGENT</span>
                        <?php endif; ?>
                        <span class="badge-pill <?= $statusClass ?>"><?= $statusText ?></span>
                        <span class="badge-pill pill-blue" style="background:rgba(139,92,246,0.12);color:#8b5cf6;"><?= htmlspecialchars($row['_courseCode']) ?></span>
                    </div>
                    <div class="asgn-title"><?= htmlspecialchars($row['title']) ?></div>
                    <div class="asgn-meta">
                        <span><i class="fas fa-user-edit"></i> <?= htmlspecialchars($row['lecturer_name']) ?></span>
                        <span><i class="far fa-calendar-alt"></i> <?= date('M d, Y h:i A', strtotime($row['deadline'])) ?></span>
                    </div>
                    <div class="asgn-desc"><?= nl2br(htmlspecialchars(substr($row['description'],0,200))) ?><?= strlen($row['description'])>200?'...':'' ?></div>
                </div>
                <div class="asgn-footer">
                    <div>
                        <?php if($row['file_path']): ?>
                        <a href="../<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn-sm btn-outline">
                            <i class="fas fa-paperclip"></i> Download Brief
                        </a>
                        <?php endif; ?>
                    </div>
                    <div>
                        <?php if($submission): ?>
                        <span style="color:#10b981;font-size:0.88rem;font-weight:600;">
                            <i class="fas fa-check-circle"></i> Submitted
                            <?php if($submission['marks']!==null): ?>
                            &nbsp;<span style="background:rgba(59,130,246,0.15);color:#3b82f6;padding:3px 10px;border-radius:8px;font-size:0.82rem;"><?= $submission['marks'] ?>/100</span>
                            <?php endif; ?>
                        </span>
                        <?php elseif($isOverdue): ?>
                        <span style="color:#ef4444;font-size:0.88rem;font-weight:600;"><i class="fas fa-times-circle"></i> Closed</span>
                        <?php else: ?>
                        <button class="btn-sm btn-primary" data-assign-id="<?= $row['id'] ?>" data-assign-title="<?= htmlspecialchars($row['title'], ENT_QUOTES) ?>" onclick="openSubmitModal(this)">
                            <i class="fas fa-cloud-upload-alt"></i> Submit Answer
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
        </div>

        <?php foreach($assignmentsByCourse as $courseId => $courseData): ?>
        <div class="tab-content" id="tab-<?= $courseId ?>">
            <div class="assignments-list">
                <?php
                $cardDelays = ['', ' reveal-delay-1', ' reveal-delay-2', ' reveal-delay-3', ' reveal-delay-4'];
                $cardIdx = 0;
                foreach($courseData['assignments'] as $row):
                    $cardDelay = $cardDelays[$cardIdx % 5];
                    $cardIdx++;
                    $subStmt = $pdo->prepare("SELECT * FROM submissions WHERE assignment_id=? AND student_id=?");
                    $subStmt->execute([$row['id'], $user_id]);
                    $submission = $subStmt->fetch();
                    $now = new DateTime(); $deadline = new DateTime($row['deadline']);
                    $isOverdue = $now > $deadline;
                    if($submission)          $statusClass = 'pill-success';
                    elseif($isOverdue)       $statusClass = 'pill-danger';
                    else                     $statusClass = 'pill-blue';
                    if($submission)          $statusText  = '<i class="fas fa-check"></i> Submitted';
                    elseif($isOverdue)       $statusText  = '<i class="fas fa-exclamation-circle"></i> Overdue';
                    else { $diff=$now->diff($deadline); $statusText='<i class="far fa-clock"></i> Due in '.$diff->days.'d '.$diff->h.'h'; }
                ?>
                <div class="asgn-card reveal<?= $cardDelay ?>">
                    <div class="card-accent-bar"></div>
                    <div class="asgn-top">
                        <div class="asgn-badges">
                            <?php if(!$submission && !$isOverdue): ?>
                            <span class="badge-pill pill-danger">URGENT</span>
                            <?php endif; ?>
                            <span class="badge-pill <?= $statusClass ?>"><?= $statusText ?></span>
                        </div>
                        <div class="asgn-title"><?= htmlspecialchars($row['title']) ?></div>
                        <div class="asgn-meta">
                            <span><i class="fas fa-user-edit"></i> <?= htmlspecialchars($row['lecturer_name']) ?></span>
                            <span><i class="far fa-calendar-alt"></i> <?= date('M d, Y h:i A', strtotime($row['deadline'])) ?></span>
                        </div>
                        <div class="asgn-desc"><?= nl2br(htmlspecialchars(substr($row['description'],0,200))) ?><?= strlen($row['description'])>200?'...':'' ?></div>
                    </div>

                    <div class="asgn-footer">
                        <div>
                            <?php if($row['file_path']): ?>
                            <a href="../<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn-sm btn-outline">
                                <i class="fas fa-paperclip"></i> Download Brief
                            </a>
                            <?php endif; ?>
                        </div>
                        <div>
                            <?php if($submission): ?>
                            <span style="color:#10b981;font-size:0.88rem;font-weight:600;">
                                <i class="fas fa-check-circle"></i> Submitted
                                <?php if($submission['marks']!==null): ?>
                                &nbsp;<span style="background:rgba(59,130,246,0.15);color:#3b82f6;padding:3px 10px;border-radius:8px;font-size:0.82rem;">
                                    <?= $submission['marks'] ?>/100
                                </span>
                                <?php endif; ?>
                            </span>
                            <?php elseif($isOverdue): ?>
                            <span style="color:#ef4444;font-size:0.88rem;font-weight:600;">
                                <i class="fas fa-times-circle"></i> Closed
                            </span>
                            <?php else: ?>
                            <button class="btn-sm btn-primary" data-assign-id="<?= $row['id'] ?>" data-assign-title="<?= htmlspecialchars($row['title'], ENT_QUOTES) ?>" onclick="openSubmitModal(this)">
                                <i class="fas fa-cloud-upload-alt"></i> Submit Answer
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; endif; ?>
    </div>
</main>

</div><!-- /layout-container -->
<?php $layoutContainerClosed = true; ?>

<!-- ── Submit Assignment Modal (root-level, direct child of body) ── -->
<div class="submit-modal-overlay" id="submitModalOverlay">
    <div class="submit-modal" id="submitModal">
        <div class="submit-modal-head">
            <h3 id="modalAssignTitle">Submit Assignment</h3>
            <button class="modal-close-x" onclick="closeSubmitModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="submit-modal-body">
            <p class="submit-modal-sub">Upload your answer file. Accepted formats shown below.</p>
            <div class="drop-zone" id="dropZone">
                <i class="fas fa-cloud-upload-alt"></i>
                <p><strong>Click to browse</strong> or drag &amp; drop your file here</p>
                <input type="file" id="modalFileInput" name="submission_file" accept=".pdf,.doc,.docx,.zip">
                <div class="drop-zone-filename" id="dropZoneFilename"></div>
            </div>
            <div class="file-types-hint">
                <span class="ftype">PDF</span>
                <span class="ftype">DOC</span>
                <span class="ftype">DOCX</span>
                <span class="ftype">ZIP</span>
            </div>
            <input type="hidden" id="modalAssignId" value="">
            <button class="modal-submit-btn" id="modalSubmitBtn" onclick="submitModalForm()">
                <i class="fas fa-upload"></i> Upload &amp; Submit
            </button>
            <div class="modal-progress" id="modalProgress">
                <div class="modal-progress-fill" id="modalProgressFill"></div>
            </div>
        </div>
    </div>
</div>

<script>
// ── Tab Switching ──
function switchTab(btn) {
    const tabId = btn.getAttribute('data-tab');
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab-btn').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.remove('active');
    });
    
    // Activate clicked tab
    btn.classList.add('active');
    
    // Show corresponding content
    const tabContent = document.getElementById(tabId);
    if (tabContent) {
        tabContent.classList.add('active');
    }
}

// ── Modal helpers ──
function openSubmitModal(btn) {
    const id = btn.getAttribute('data-assign-id');
    const title = btn.getAttribute('data-assign-title');
    document.getElementById('modalAssignId').value = id;
    document.getElementById('modalAssignTitle').textContent = title;
    document.getElementById('modalFileInput').value = '';
    document.getElementById('dropZoneFilename').style.display = 'none';
    document.getElementById('dropZoneFilename').textContent = '';
    document.getElementById('modalProgress').style.display = 'none';
    document.getElementById('modalProgressFill').style.width = '0%';
    const submitBtn = document.getElementById('modalSubmitBtn');
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fas fa-upload"></i> Upload & Submit';
    document.getElementById('submitModalOverlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSubmitModal() {
    document.getElementById('submitModalOverlay').classList.remove('active');
    document.body.style.overflow = '';
}

// Close on overlay click
document.getElementById('submitModalOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeSubmitModal();
});

// ESC key
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSubmitModal(); });

// File input label update
document.getElementById('modalFileInput').addEventListener('change', function() {
    const fname = document.getElementById('dropZoneFilename');
    if (this.files.length) {
        fname.textContent = '\uD83D\uDCCE ' + this.files[0].name;
        fname.style.display = 'block';
    } else {
        fname.style.display = 'none';
    }
});

// Drag & drop
const dz = document.getElementById('dropZone');
dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('dragover'); });
dz.addEventListener('dragleave', () => dz.classList.remove('dragover'));
dz.addEventListener('drop', e => {
    e.preventDefault(); dz.classList.remove('dragover');
    const fi = document.getElementById('modalFileInput');
    fi.files = e.dataTransfer.files;
    fi.dispatchEvent(new Event('change'));
});

// AJAX submit
function submitModalForm() {
    const assignmentId = document.getElementById('modalAssignId').value;
    const fileInput = document.getElementById('modalFileInput');
    if (!fileInput.files.length) { alert('Please select a file first.'); return; }

    const allowed = ['pdf','doc','docx','zip'];
    const ext = fileInput.files[0].name.split('.').pop().toLowerCase();
    if (!allowed.includes(ext)) { alert('Invalid file type. Only PDF, DOC, DOCX, ZIP allowed.'); return; }

    const btn = document.getElementById('modalSubmitBtn');
    const progress = document.getElementById('modalProgress');
    const fill = document.getElementById('modalProgressFill');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
    progress.style.display = 'block';
    fill.style.width = '30%';

    const fd = new FormData();
    fd.append('assignment_id', assignmentId);
    fd.append('submission_file', fileInput.files[0]);

    fetch('upload_submission.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            fill.style.width = '100%';
            setTimeout(() => {
                if (data.success) {
                    closeSubmitModal();
                    // Update card footer button
                    const cards = document.querySelectorAll('.asgn-card');
                    cards.forEach(card => {
                        const btns = card.querySelectorAll('.btn-primary');
                        btns.forEach(b => {
                            if (b.getAttribute('onclick') && b.getAttribute('onclick').includes('openSubmitModal(' + assignmentId + ',')) {
                                b.closest('div').innerHTML = `<span style="color:#10b981;font-size:0.88rem;font-weight:600;"><i class="fas fa-check-circle"></i> Submitted</span>`;
                            }
                        });
                    });
                    // Toast
                    const toast = document.createElement('div');
                    toast.className = 'alert-success';
                    toast.style.cssText = 'position:fixed;top:24px;right:24px;z-index:9999;max-width:340px;animation:fadeIn 0.3s ease;';
                    toast.innerHTML = '<i class="fas fa-check-circle"></i> Assignment submitted successfully!';
                    document.body.appendChild(toast);
                    setTimeout(() => toast.remove(), 4000);
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-upload"></i> Upload & Submit';
                    progress.style.display = 'none';
                    alert(data.message || 'Upload failed. Please try again.');
                }
            }, 400);
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-upload"></i> Upload & Submit';
            progress.style.display = 'none';
            alert('Network error. Please try again.');
        });
}
</script>

<?php include 'footer.php'; ?>
